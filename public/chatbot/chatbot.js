/**
 * chatbot.js — Chatbot Core Logic
 * Fitur:
 *  - Query ke backend API Laravel
 *  - Semantic fallback via transformers.js (lazy-loaded)
 *  - Keyword fallback jika model belum siap
 *  - Simpan & load riwayat chat per user di localStorage
 */

import { getEmbedding, embedMany, cosineSimilarity, warmupModel, isModelReady, SIMILARITY_THRESHOLD } from './model.js';

/* ─────────────────────────────────────────────
   Konstanta
───────────────────────────────────────────── */
const API_ENDPOINT    = '/chatbot/query';
const CONTEXT_URL     = '/chatbot/context.txt';
const HISTORY_PREFIX  = 'chat_history_';
const MAX_HISTORY     = 150;     // maksimum pesan yang disimpan per user

const DEFAULT_ANSWERS = {
    greeting: 'Halo! 👋 Saya adalah asisten virtual resmi Smart City Kota Bengkulu. Silakan tanyakan apa pun seputar layanan online dan informasi Kota Bengkulu. Ada yang bisa saya bantu?',
    notFound: 'Maaf, saya belum menemukan informasi terkait pertanyaan Anda. Silakan hubungi Diskominfo Kota Bengkulu secara langsung untuk informasi lebih lanjut.',
    error:    'Terjadi gangguan koneksi. Silakan coba beberapa saat lagi.',
};

const GREETINGS = [
    'halo', 'hai', 'hello', 'hi', 'selamat', 'pagi', 'siang', 'sore', 'malam',
    'assalamualaikum', 'permisi', 'hei', 'hy',
];

/* ─────────────────────────────────────────────
   Chat History (localStorage)
───────────────────────────────────────────── */

/**
 * Kunci localStorage untuk history user tertentu.
 */
function historyKey(userId) {
    return HISTORY_PREFIX + userId;
}

/**
 * Load history chat dari localStorage.
 * @param {string} userId
 * @returns {Array<{role: string, text: string, time: string, source?: string}>}
 */
export function loadHistory(userId) {
    if (!userId) return [];
    try {
        const raw = localStorage.getItem(historyKey(userId));
        if (!raw) return [];
        const parsed = JSON.parse(raw);
        return Array.isArray(parsed) ? parsed : [];
    } catch {
        return [];
    }
}

/**
 * Simpan satu pesan ke history.
 * @param {string} userId
 * @param {{ role: string, text: string, time: string, source?: string }} entry
 */
function saveMessageLegacy(userId, entry) {
    if (!userId) return;
    try {
        const history = loadHistory(userId);
        history.push(entry);
        // Potong jika melebihi limit
        const trimmed = history.slice(-MAX_HISTORY);
        localStorage.setItem(historyKey(userId), JSON.stringify(trimmed));
    } catch {
        // QuotaExceededError: abaikan
    }
}

/**
 * Hapus semua history user (opsional, bisa dipanggil dari luar).
 * @param {string} userId
 */
export function clearHistory(userId) {
    if (!userId) return;
    try { localStorage.removeItem(historyKey(userId)); } catch {}
}

/* ─────────────────────────────────────────────
   Anonymous guest user + simple API (frontend)
   - Provides: getUserId(), loadChat(), saveMessage(text,sender), clearChat()
   - Stores userId in `chatbot_user_id` and histories under `chat_history_{userId}`
───────────────────────────────────────────── */

/**
 * Ambil atau buat anonymous user ID
 * - disimpan di localStorage dengan key `chatbot_user_id`
 * - menambahkan prefix `guest_` untuk kemudahan debugging
 */
export async function getUserId() {
    try {
        const res = await fetch('/api/user', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } });
        if (!res.ok) return null;
        const data = await res.json();
        // Expecting { id, name, email }
        return data && data.id ? data.id : null;
    } catch {
        return null;
    }
}

/**
 * Load chat messages for current anonymous user.
 * Returns array of { text, sender }
 */
export async function loadChat() {
    try {
        // Use localStorage-based history (avoid calling /chat/history endpoint)
        const uid = await getUserId();
        if (!uid) return [];
        const raw = loadHistory(uid);
        return Array.isArray(raw) ? raw.map(r => ({ text: String(r.text ?? r.message ?? ''), sender: String(r.role ?? r.sender ?? 'user'), time: r.time ?? null })) : [];
    } catch {
        return [];
    }
}

/**
 * Save a message for current anonymous user.
 * Keeps storage trimmed to MAX_HISTORY items.
 */
export async function saveMessage(text, sender) {
    try {
        // Forward to main chatbot flow to avoid calling the legacy /chat endpoint.
        // This keeps callers compatible while ensuring replies come from processMessage().
        return await processMessage(String(text));
    } catch {
        return null;
    }
}

/**
 * Clear chat for current anonymous user
 */
export function clearChat() {
    const userId = getUserId();
    try { localStorage.removeItem(historyKey(userId)); } catch {}
}

// Backwards-compatible export name used by UI: export `saveMessage` as the frontend signature
// exported saveMessage is defined above (server-backed)

/* ─────────────────────────────────────────────
   Context.txt Cache
───────────────────────────────────────────── */

let _contextParagraphs = null;

async function loadContext() {
    if (_contextParagraphs) return _contextParagraphs;
    try {
        const res  = await fetch(CONTEXT_URL);
        const text = await res.text();
        _contextParagraphs = text
            .split('\n')
            .map(p => p.trim())
            .filter(p => p.length > 30);
        return _contextParagraphs;
    } catch {
        _contextParagraphs = [];
        return [];
    }
}

/* ─────────────────────────────────────────────
   Backend API
───────────────────────────────────────────── */

async function queryBackend(message) {
    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const res = await fetch(API_ENDPOINT, {
            method:  'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type':  'application/json',
                'Accept':        'application/json',
                'X-CSRF-TOKEN':  csrfToken,
            },
            body: JSON.stringify({ message }),
        });

        if (!res.ok) return null;
        const data = await res.json();

        if (data?.answer && data.answer.trim().length > 0) {
            return { answer: data.answer, source: data.source || 'database' };
        }
        return null;
    } catch {
        return null;
    }
}

/* ─────────────────────────────────────────────
   Semantic + Keyword Fallback
───────────────────────────────────────────── */

async function queryContext(message) {
    const paragraphs = await loadContext();
    if (paragraphs.length === 0) return DEFAULT_ANSWERS.notFound;

    // ── Coba semantic similarity (hanya jika model sudah siap) ──────
    if (isModelReady()) {
        try {
            const queryEmbed = await getEmbedding(message);
            // Precompute paragraph embeddings once (cached internally)
            const paraEmbeds = await embedMany(paragraphs);

            let best = { score: -1, text: '' };
            for (let i = 0; i < paragraphs.length; i++) {
                const score = cosineSimilarity(queryEmbed, paraEmbeds[i]);
                if (score > best.score) best = { score, text: paragraphs[i] };
            }

            // Jika best.score dibawah ambang, kembalikan fallback yang lebih tepat
            if (best.score >= SIMILARITY_THRESHOLD) return best.text;
            return 'Maaf, saya belum memiliki informasi yang relevan.';
        } catch {
            // Lanjut ke keyword fallback
        }
    }

    // ── Keyword fallback (cepat, tidak butuh model) ─────────────────
    const lowerMsg = message.toLowerCase();
    const words    = lowerMsg.split(/\s+/).filter(w => w.length > 3);
    let bestMatch  = { count: 0, text: '' };

    for (const para of paragraphs) {
        const lowerPara = para.toLowerCase();
        const count = words.filter(w => lowerPara.includes(w)).length;
        if (count > bestMatch.count) {
            bestMatch = { count, text: para };
        }
    }

    return bestMatch.count > 0 ? bestMatch.text : DEFAULT_ANSWERS.notFound;
}

/* ─────────────────────────────────────────────
   Main Export
───────────────────────────────────────────── */

/**
 * Proses pesan user dan kembalikan jawaban.
 * Saat pertama dipanggil, model AI akan mulai di-load di background.
 *
 * @param {string} message
 * @returns {Promise<{answer: string, source: string}>}
 */
export async function processMessage(message) {
    // Trigger lazy-load model saat pertama kali user mengirim pesan
    warmupModel();

    const trimmed = message.trim();
    if (!trimmed) {
        return { answer: DEFAULT_ANSWERS.greeting, source: 'system' };
    }

    const lower = trimmed.toLowerCase();

    // ── Deteksi salam ────────────────────────────────────────────────
    if (GREETINGS.some(g => lower === g || lower.startsWith(g + ' '))) {
        return { answer: DEFAULT_ANSWERS.greeting, source: 'system' };
    }

    // ── Prioritas 1: Backend database ────────────────────────────────
    try {
        const apiResult = await queryBackend(trimmed);
        // Only accept DB answer when it contains a non-empty answer
        if (apiResult && apiResult.answer) return apiResult;
        // else fallthrough to context fallback
    } catch {
        // Lanjut ke fallback
    }

    // ── Prioritas 2: Context.txt (semantic atau keyword) ─────────────
    const contextAnswer = await queryContext(trimmed);
    return { answer: contextAnswer, source: 'context' };
}

// Preload context.txt di background (ringan, tidak muat model)
loadContext();
