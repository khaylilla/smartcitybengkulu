/**
 * auth.js — Simulasi Login Sosial untuk Chatbot
 * Menyimpan sesi user ke localStorage tanpa backend OAuth
 *
 * Keys:
 *   cb_user_id      → unique ID (timestamp + random)
 *   cb_user_name    → nama yang diinput user
 *   cb_login_type   → 'whatsapp' | 'facebook' | 'instagram'
 */

const AUTH_KEYS = {
    userId:    'cb_user_id',
    userName:  'cb_user_name',
    loginType: 'cb_login_type',
};

/* ────────────────────────────────────────────────
   Read / Write helpers
──────────────────────────────────────────────── */

function _get(key)         { try { return localStorage.getItem(key); }         catch { return null; } }
function _set(key, value)  { try { localStorage.setItem(key, value); }          catch {} }
function _del(key)         { try { localStorage.removeItem(key); }               catch {} }

/* ────────────────────────────────────────────────
   Public API
──────────────────────────────────────────────── */

/**
 * Generate unique user ID.
 */
function generateUserId() {
    return 'u_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
}

/**
 * Cek apakah user sudah login.
 * @returns {boolean}
 */
export function isLoggedIn() {
    return !!(_get(AUTH_KEYS.userId) && _get(AUTH_KEYS.userName));
}

/**
 * Dapatkan data user yang login.
 * @returns {{ userId: string, userName: string, loginType: string } | null}
 */
export function getCurrentUser() {
    const userId    = _get(AUTH_KEYS.userId);
    const userName  = _get(AUTH_KEYS.userName);
    const loginType = _get(AUTH_KEYS.loginType) || 'unknown';
    if (!userId || !userName) return null;
    return { userId, userName, loginType };
}

/**
 * Proses login simulasi.
 * @param {string} loginType - 'whatsapp' | 'facebook' | 'instagram'
 * @returns {Promise<{userId, userName, loginType} | null>}
 *   Resolve null jika user membatalkan input nama.
 */
export function doLogin(loginType) {
    return new Promise((resolve) => {
        // Tampilkan modal minta nama
        showNameModal(loginType, (name) => {
            if (!name) { resolve(null); return; }

            const userId = generateUserId();
            _set(AUTH_KEYS.userId,    userId);
            _set(AUTH_KEYS.userName,  name);
            _set(AUTH_KEYS.loginType, loginType);

            resolve({ userId, userName: name, loginType });
        });
    });
}

/**
 * Logout — hapus semua data sesi.
 */
export function doLogout() {
    _del(AUTH_KEYS.userId);
    _del(AUTH_KEYS.userName);
    _del(AUTH_KEYS.loginType);
}

/* ────────────────────────────────────────────────
   Modal Minta Nama
──────────────────────────────────────────────── */

const PROVIDER_LABELS = {
    whatsapp:  { label: 'WhatsApp',  emoji: '💬', color: '#25d366' },
    facebook:  { label: 'Facebook',  emoji: '👤', color: '#1877f2' },
    instagram: { label: 'Instagram', emoji: '📸', color: '#e1306c' },
};

function showNameModal(loginType, callback) {
    // Hapus modal lama jika ada
    document.getElementById('cb-name-modal')?.remove();

    const provider = PROVIDER_LABELS[loginType] || { label: loginType, emoji: '👤', color: '#6b7280' };

    const overlay = document.createElement('div');
    overlay.id = 'cb-name-modal';
    overlay.innerHTML = `
      <div id="cb-name-modal-box">
        <div id="cb-name-modal-header" style="background:${provider.color}">
          <span class="cb-nm-emoji">${provider.emoji}</span>
          <div>
            <div class="cb-nm-title">Login via ${provider.label}</div>
            <div class="cb-nm-sub">Smart City Kota Bengkulu</div>
          </div>
        </div>
        <div id="cb-name-modal-body">
          <label for="cb-name-input" class="cb-nm-label">Masukkan nama Anda</label>
          <input
            id="cb-name-input"
            type="text"
            placeholder="Contoh: Budi Santoso"
            maxlength="60"
            autocomplete="name"
          />
          <div id="cb-nm-error" style="display:none"></div>
          <div class="cb-nm-actions">
            <button id="cb-nm-cancel">Batal</button>
            <button id="cb-nm-confirm" style="background:${provider.color}">Masuk</button>
          </div>
        </div>
      </div>
    `;

    document.body.appendChild(overlay);

    const input   = document.getElementById('cb-name-input');
    const confirm = document.getElementById('cb-nm-confirm');
    const cancel  = document.getElementById('cb-nm-cancel');
    const error   = document.getElementById('cb-nm-error');

    // Auto-focus
    setTimeout(() => input?.focus(), 80);

    function submit() {
        const val = input.value.trim();
        if (!val || val.length < 2) {
            error.textContent = 'Nama minimal 2 karakter.';
            error.style.display = 'block';
            input.focus();
            return;
        }
        overlay.remove();
        callback(val);
    }

    confirm.addEventListener('click', submit);
    cancel.addEventListener('click', () => { overlay.remove(); callback(null); });
    input.addEventListener('keydown', (e) => { if (e.key === 'Enter') submit(); });

    // Klik di luar modal = batal
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) { overlay.remove(); callback(null); }
    });
}
