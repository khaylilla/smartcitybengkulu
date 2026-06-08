const puppeteer = require('puppeteer');

(async () => {
  const base = 'http://127.0.0.1:8000';
  const pagePath = '/admin/berita';
  const fs = require('fs');
  // try to locate Chrome on Windows
  const possible = [
    process.env.CHROME_PATH,
    process.env.CHROME_BIN,
    'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
    'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe'
  ].filter(Boolean);
  let exe = null;
  for (const p of possible) {
    try { if (p && fs.existsSync(p)) { exe = p; break; } } catch (e) {}
  }
  const launchOpts = { headless: true, args: ['--no-sandbox'] };
  if (exe) launchOpts.executablePath = exe;
  const browser = await puppeteer.launch(launchOpts);
  const page = await browser.newPage();
  page.setDefaultTimeout(30000);

  try {
    console.log('Opening', base + pagePath);
    await page.goto(base + pagePath, { waitUntil: 'networkidle2' });

    // clear seen keys to force BARU badge
    await page.evaluate(() => localStorage.removeItem('seenTrendingIds'));
    await page.reload({ waitUntil: 'networkidle2' });

    // wait for at least one LIHAT WARTA button
    const [btn] = await page.$x("//button[contains(normalize-space(.), 'LIHAT WARTA')]");
    if (!btn) throw new Error('LIHAT WARTA button not found');

    // find the ancestor card element for the button
    const cardHandle = await page.evaluateHandle((b) => {
      let el = b;
      while (el && el.nodeName !== 'DIV') el = el.parentElement;
      return el;
    }, btn);

    // check BARU badge exists inside that card
    const baruBefore = await page.evaluate((card) => {
      return !!card.querySelector('span') && Array.from(card.querySelectorAll('span')).some(s => s.textContent.trim() === 'BARU');
    }, cardHandle);

    console.log('BARU present before click?', baruBefore);

    // click the button
    await btn.click();
    await page.waitForTimeout(800);

    // check again inside the same card
    const baruAfter = await page.evaluate((card) => {
      return !!card.querySelector('span') && Array.from(card.querySelectorAll('span')).some(s => s.textContent.trim() === 'BARU');
    }, cardHandle);

    console.log('BARU present after click?', baruAfter);

    if (baruBefore && !baruAfter) {
      console.log('TEST PASSED: BARU cleared after click');
      await browser.close();
      process.exit(0);
    } else {
      console.error('TEST FAILED: BARU not cleared (before, after)=', baruBefore, baruAfter);
      await browser.close();
      process.exit(2);
    }
  } catch (err) {
    console.error('ERROR', err);
    await browser.close();
    process.exit(3);
  }
})();
