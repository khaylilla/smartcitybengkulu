/**
 * ui.js — Floating Chatbot UI (v2)
 * Fitur baru: Login overlay, branding Smart City, history chat, lazy model loading
 */

import { processMessage, getUserId, loadChat, clearChat } from './chatbot.js';

/* ─────────────────────────────────────────────
   Konstanta
───────────────────────────────────────────── */
const BOT_NAME     = 'SmartCity AI';
const BOT_SUBTITLE = 'Smart City Kota Bengkulu';
const GREETING     = 'Halo! 👋 Saya adalah asisten virtual resmi Smart City Kota Bengkulu. Silakan tanyakan apa pun seputar layanan online dan informasi Kota Bengkulu. Ada yang bisa saya bantu?';

// LocalStorage key: apakah greeting sudah pernah ditampilkan (per user)
const GREETING_KEY_PREFIX = 'cb_greeted_';

/* ─────────────────────────────────────────────
   HTML Template
───────────────────────────────────────────── */
const CHATBOT_HTML = `
<style>
  /* Overlay Login agar presisi di tengah window chat */
  .cb-login-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    padding: 20px;
    box-sizing: border-box;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    backdrop-filter: blur(2px);
  }

  .cb-login-box {
    background: white;
    padding: 24px;
    border-radius: 15px;
    text-align: center;
    width: 100%;
    max-width: 460px;
    max-height: calc(100vh - 80px);
    overflow: auto;
    -webkit-overflow-scrolling: touch;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  }

  .cb-login-box h3 { margin: 0 0 10px 0; font-size: 1.1rem; color: #333; }
  .cb-login-box p  { font-size: 0.9rem; color: #666; margin-bottom: 20px; }

  /* Styling Tombol Login */
  .cb-login-btn {
    display: flex; align-items: center; justify-content: center;
    width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd;
    border-radius: 8px; background: white; cursor: pointer; font-weight: 500;
    transition: all 0.2s; gap: 10px;
  }
  .cb-login-btn:hover { background: #f8f9fa; border-color: #bbb; }

  #cb-login-google { color: #444; }
  #cb-login-facebook { background: #1877F2; color: white; border: none; }

  /* Container utama agar footer tidak tertutup */
  #cb-window { display: flex; flex-direction: column; overflow: hidden; }
</style>
<div id="cb-wrap" aria-live="polite">

  <!-- Floating Button -->
  <button id="cb-toggle" aria-label="Buka chatbot Smart City" title="Tanya SmartCity AI">
    <span id="cb-icon-open">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
      </svg>
    </span>
    <span id="cb-icon-close" style="display:none;">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
      </svg>
    </span>
    <span id="cb-badge" style="display:none;"></span>
  </button>

  <!-- Chat Window -->
  <div id="cb-window" class="cb-closed" role="dialog" aria-label="Chat Smart City Bengkulu" aria-modal="true">

    <!-- Header -->
    <div id="cb-header">
      <div id="cb-header-avatar">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
        </svg>
      </div>
      <div id="cb-header-info">
        <div id="cb-header-name">${BOT_NAME}</div>
        <div id="cb-header-status">
          <span class="cb-status-dot"></span>
          <span id="cb-status-text">${BOT_SUBTITLE}</span>
        </div>
      </div>
      <div id="cb-header-actions">
        <button id="cb-close-btn" aria-label="Tutup chatbot">&times;</button>
      </div>
    </div>

    <!-- Login Modal (shown when user not authenticated) -->
    <div id="cb-login-modal" class="cb-login-overlay" style="display:flex;">
      <div class="cb-login-box">
      
        <p>Silakan login untuk mulai menggunakan fitur chatbot kami.</p>

        <button id="cb-login-google" class="cb-login-btn">
          <img src="https://www.gstatic.com/images/branding/product/1x/gsa_512dp.png" width="18" alt="G"/>
          Login dengan Google
        </button>

        <button id="cb-login-facebook" class="cb-login-btn">
          <svg width="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
          Login dengan Facebook
        </button>
      </div>
    </div>

    <!-- Messages -->
    <div id="cb-messages" role="log" aria-label="Percakapan chatbot"></div>

    <!-- Model loading indicator (event-driven) -->
    <div id="cb-model-bar" style="display:none;">
      <div class="cb-model-bar-inner">
        <div class="cb-spinner-sm"></div>
        <span>AI sedang menyiapkan jawaban...</span>
      </div>
    </div>

    <!-- Input -->
    <div id="cb-input-area">
      <textarea
        id="cb-input"
        placeholder="Ketik pertanyaan Anda..."
        rows="1"
        maxlength="500"
        aria-label="Tulis pesan"
        autocomplete="off"
      ></textarea>
      <button id="cb-send" aria-label="Kirim pesan" disabled>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
          <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
        </svg>
      </button>
    </div>

    <!-- Footer -->
    <div id="cb-footer">Didukung oleh Smart City Bengkulu &bull; Diskominfo</div>
  </div>

</div>
`;

/* ─────────────────────────────────────────────
   State
───────────────────────────────────────────── */
let isOpen   = false;
let isTyping = false;
let _currentUser = null;   // { userId, userName, loginType }

/* ─────────────────────────────────────────────
   Helpers
───────────────────────────────────────────── */
function escapeHtml(text) {
    const d = document.createElement('div');
    d.appendChild(document.createTextNode(text));
    return d.innerHTML;
}

function linkify(text) {
    return escapeHtml(text).replace(
        /(https?:\/\/[^\s<>"]+)/g,
        '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>'
    );
}

function formatTime(dateStr) {
    const d = dateStr ? new Date(dateStr) : new Date();
    return d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
}

/* ─────────────────────────────────────────────
   Message Rendering
───────────────────────────────────────────── */

/**
 * Render satu pesan ke area chat (tanpa menyimpan ke history).
 */
function renderMessage(role, text, time, sourceBadge = null) {
    const messagesEl = document.getElementById('cb-messages');
    if (!messagesEl) return;

    const row = document.createElement('div');
    row.className = `cb-msg-row cb-${role}`;

    const bubble = document.createElement('div');
    bubble.className = 'cb-bubble';
    bubble.innerHTML = linkify(text);

    const meta = document.createElement('div');
    meta.className = 'cb-meta';

    let metaContent = formatTime(time);
    if (sourceBadge === 'database') {
        metaContent += ' <span class="cb-source-tag cb-src-db">Database</span>';
    } else if (sourceBadge === 'context') {
        metaContent += ' <span class="cb-source-tag cb-src-ctx">Konteks</span>';
    }
    meta.innerHTML = metaContent;

    row.appendChild(bubble);
    row.appendChild(meta);
    messagesEl.appendChild(row);
    messagesEl.scrollTo({ top: messagesEl.scrollHeight, behavior: 'smooth' });
}

/**
 * Tambah pesan baru: render + simpan ke history.
 */
function addMessage(role, text, sourceBadge = null) {
    const time = new Date().toISOString();
    renderMessage(role, text, time, sourceBadge);
}

/**
 * Muat ulang history dari localStorage dan render ke UI.
 */
async function loadAndRenderHistory(userId) {
    const messagesEl = document.getElementById('cb-messages');
    if (!messagesEl) return;
    messagesEl.innerHTML = '';

    const history = await loadChat();
    if (!history || history.length === 0) return;
    history.forEach(entry => {
        renderMessage(entry.sender, entry.text, entry.time ?? null, null);
    });
}

/* ─────────────────────────────────────────────
   Typing Indicator
───────────────────────────────────────────── */
function showTypingIndicator() {
    const el = document.getElementById('cb-messages');
    if (!el) return;
    const row = document.createElement('div');
    row.className = 'cb-msg-row cb-bot';
    row.id = 'cb-typing';
    row.innerHTML = `
      <div class="cb-bubble cb-typing-bubble">
        <span class="cb-dot"></span><span class="cb-dot"></span><span class="cb-dot"></span>
      </div>`;
    el.appendChild(row);
    el.scrollTo({ top: el.scrollHeight, behavior: 'smooth' });
}

function removeTypingIndicator() {
    document.getElementById('cb-typing')?.remove();
}

/* ─────────────────────────────────────────────
   Input helpers
───────────────────────────────────────────── */
function setInputEnabled(enabled) {
    const input = document.getElementById('cb-input');
    const send  = document.getElementById('cb-send');
    if (!input || !send) return;
    input.disabled = !enabled;
    send.disabled  = !enabled || input.value.trim().length === 0;
}

function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 120) + 'px';
}

/* Login modal helpers */
function showLoginModal() {
  const m = document.getElementById('cb-login-modal');
  if (!m) return;
  m.style.display = 'flex';
  setInputEnabled(false);
}

function hideLoginModal() {
  const m = document.getElementById('cb-login-modal');
  if (!m) return;
  m.style.display = 'none';
  setInputEnabled(true);
}

/* Login overlay removed — anonymous mode */

/**
 * Cek apakah greeting sudah pernah ditampilkan untuk user ini.
 */
function hasGreeted(userId) {
    try { return localStorage.getItem(GREETING_KEY_PREFIX + userId) === '1'; } catch { return false; }
}
function markGreeted(userId) {
    try { localStorage.setItem(GREETING_KEY_PREFIX + userId, '1'); } catch {}
}

/**
 * Setelah login berhasil: init sesi chatbot.
 */
function initChatSession(user) {
  _currentUser = user;
  // Muat history
  loadAndRenderHistory(user.userId);

    // Tampilkan greeting hanya sekali
    if (!hasGreeted(user.userId)) {
        setTimeout(() => {
            addMessage('bot', GREETING, 'system');
            markGreeted(user.userId);
        }, 300);
    } else {
        // Jika sudah pernah, tampilkan sapaan singkat saja (tidak disimpan)
        const el = document.getElementById('cb-messages');
        if (el && el.children.length === 0) {
            // Jika history ada maka sudah dirender, jika kosong tampilkan greeting lagi
            setTimeout(() => addMessage('bot', GREETING, 'system'), 300);
            markGreeted(user.userId);
        }
    }

    setInputEnabled(true);
    document.getElementById('cb-input')?.focus();
}

/* ─────────────────────────────────────────────
   Window Toggle
───────────────────────────────────────────── */
function toggleWindow() {
    const win   = document.getElementById('cb-window');
    const iconO = document.getElementById('cb-icon-open');
    const iconC = document.getElementById('cb-icon-close');
    const badge = document.getElementById('cb-badge');
    if (!win) return;

    isOpen = !isOpen;
    if (isOpen) {
        win.classList.remove('cb-closed');
        win.classList.add('cb-open');
        if (iconO) iconO.style.display = 'none';
        if (iconC) iconC.style.display = 'block';
        if (badge) badge.style.display = 'none';

      // If user not authenticated, show login modal and disable input
      if (!_currentUser) {
        showLoginModal();
        return;
      }

      // If authenticated, ensure modal hidden and focus input
      hideLoginModal();
      document.getElementById('cb-input')?.focus();
    } else {
        win.classList.remove('cb-open');
        win.classList.add('cb-closed');
        if (iconO) iconO.style.display = 'block';
        if (iconC) iconC.style.display = 'none';
    }
}

/* ─────────────────────────────────────────────
   Send Message
───────────────────────────────────────────── */
async function handleSend() {
    const input   = document.getElementById('cb-input');
    const message = input.value.trim();
    if (!message || isTyping) return;

    isTyping = true;
    setInputEnabled(false);
    input.value = '';
    autoResize(input);

    addMessage('user', message);
    showTypingIndicator();

  try {
    // Use main chatbot flow (processMessage) as primary path for replies
    const res = await processMessage(message);
    removeTypingIndicator();

    const reply = res?.answer ?? res?.reply ?? null;
    if (reply) {
      addMessage('bot', reply, res?.source ?? 'database');
    } else {
      addMessage('bot', 'Maaf, terjadi kesalahan. Silakan coba lagi.');
    }
  } catch (e) {
    removeTypingIndicator();
    addMessage('bot', 'Maaf, terjadi kesalahan. Silakan coba lagi.');
  }

    isTyping = false;
    setInputEnabled(true);
    input.focus();
}

/* ─────────────────────────────────────────────
   Init
───────────────────────────────────────────── */
function init() {
    // Inject HTML
    const container = document.createElement('div');
    container.innerHTML = CHATBOT_HTML;
    document.body.appendChild(container);

    /* ─── Event: Model loading bar (event-driven dari model.js) ─── */
    window.addEventListener('cb-model-loading', (e) => {
        const bar = document.getElementById('cb-model-bar');
        if (!bar) return;
        bar.style.display = e.detail.loading ? 'block' : 'none';
    });

    /* ─── Event: Toggle button ──────────────────────────────────── */
    document.getElementById('cb-toggle')?.addEventListener('click', toggleWindow);
    document.getElementById('cb-close-btn')?.addEventListener('click', toggleWindow);

    /* login buttons removed — always use anonymous guest ID */

    /* logout not used in anonymous mode */

    /* ─── Event: Input ──────────────────────────────────────────── */
    const input = document.getElementById('cb-input');
    const send  = document.getElementById('cb-send');

    input?.addEventListener('input', () => {
        autoResize(input);
        if (send) send.disabled = input.value.trim().length === 0 || isTyping;
    });

    input?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            handleSend();
        }
    });

    send?.addEventListener('click', handleSend);

    /* ─── Initial state ─────────────────────────────────────────── */
    // Login buttons: redirect to provider endpoints
    document.getElementById('cb-login-google')?.addEventListener('click', () => {
        window.location.href = '/auth/google';
    });
    document.getElementById('cb-login-facebook')?.addEventListener('click', () => {
        window.location.href = '/auth/facebook';
    });

    // Ensure authenticated user session (no auto-redirect)
    (async () => {
      const uid = await getUserId();
      if (!uid) {
        _currentUser = null;
        // keep login modal visible and inputs disabled
        showLoginModal();
        setInputEnabled(false);
      } else {
        _currentUser = { userId: uid };
        await loadAndRenderHistory(uid);
        initChatSession(_currentUser);
        hideLoginModal();
      }
    })();

    // Badge notifikasi setelah 3 detik jika window belum dibuka
    setTimeout(() => {
        if (!isOpen) {
            const badge = document.getElementById('cb-badge');
            if (badge) {
                badge.textContent = '1';
                badge.style.display = 'flex';
            }
        }
    }, 3000);
}

// Jalankan setelah DOM siap
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
