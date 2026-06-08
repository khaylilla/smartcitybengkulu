/**
 * model.js — Chatbot Semantic Embedding Module
 * Menggunakan Xenova/all-MiniLM-L6-v2 via transformers.js CDN
 * TRUE lazy-load: model hanya diinisialisasi saat pertama kali dibutuhkan
 */

import { pipeline, env } from 'https://cdn.jsdelivr.net/npm/@xenova/transformers@2.17.2/dist/transformers.min.js';

// Konfigurasi CDN
env.allowLocalModels = false;
env.useBrowserCache  = true;      // Manfaatkan browser cache agar tidak re-download

let _embedder    = null;
let _loading     = false;
let _loadPromise = null;

// Cache embedding per-text agar tidak menghitung ulang untuk paragraph yang sama
const _embedCache = new Map(); // text -> Float32Array

// Ambang similarity default (dapat diimport oleh chatbot.js)
export const SIMILARITY_THRESHOLD = 0.5;

// Callbacks yang menunggu model siap
let _readyListeners = [];

/**
 * Inisialisasi pipeline embedding (lazy — hanya dipanggil saat benar-benar butuh).
 * @returns {Promise<pipeline>}
 */
async function loadModel() {
    if (_embedder) return _embedder;
    if (_loadPromise) return _loadPromise;

    _loading = true;
    _notifyLoading(true);

    _loadPromise = pipeline('feature-extraction', 'Xenova/all-MiniLM-L6-v2', {
        quantized: true,          // model lebih kecil, loading lebih cepat
    }).then(instance => {
        _embedder = instance;
        _loading  = false;
        _loadPromise = null;
        _notifyLoading(false);
        _readyListeners.forEach(fn => fn());
        _readyListeners = [];
        return instance;
    }).catch(err => {
        _loading     = false;
        _loadPromise = null;
        _notifyLoading(false);
        throw err;
    });

    return _loadPromise;
}

function _notifyLoading(state) {
    // Kirim event ke UI agar bisa menampilkan/menyembunyikan loading bar
    window.dispatchEvent(new CustomEvent('cb-model-loading', { detail: { loading: state } }));
}

/* ─────────────────────────────────────────────
   Public API
───────────────────────────────────────────── */

/**
 * Hitung embedding untuk teks (trigger lazy-load model jika belum siap).
 * @param {string} text
 * @returns {Promise<Float32Array>}
 */
export async function getEmbedding(text) {
    if (!text) return new Float32Array();

    // Kembalikan dari cache jika ada
    const key = String(text);
    if (_embedCache.has(key)) return _embedCache.get(key);

    const embedder = await loadModel();
    const output   = await embedder(text, { pooling: 'mean', normalize: true });
    // Simpan salinan vektor ke cache agar tidak tergantung pada objek internal
    const vec = new Float32Array(output.data);
    try { _embedCache.set(key, vec); } catch { /* ignore cache errors */ }
    return vec;
}

/**
 * Bulk-embed an array of texts. Returns array of Float32Array in same order.
 * This helps precomputing paragraph embeddings once.
 */
export async function embedMany(texts) {
    return await Promise.all(texts.map(t => getEmbedding(t)));
}

/**
 * Cosine similarity antara dua vektor.
 * @param {Float32Array} a
 * @param {Float32Array} b
 * @returns {number}
 */
export function cosineSimilarity(a, b) {
    let dot = 0, normA = 0, normB = 0;
    for (let i = 0; i < a.length; i++) {
        dot   += a[i] * b[i];
        normA += a[i] * a[i];
        normB += b[i] * b[i];
    }
    if (normA === 0 || normB === 0) return 0;
    return dot / (Math.sqrt(normA) * Math.sqrt(normB));
}

/**
 * Apakah model sedang loading?
 */
export function isModelLoading() { return _loading; }

/**
 * Apakah model sudah siap?
 */
export function isModelReady() { return !!_embedder; }

/**
 * Trigger lazy-load — panggil ini saat user pertama kali mengirim pesan.
 * Tidak memblokir, cocok untuk preload setelah interaksi pertama.
 */
export function warmupModel() {
    if (_embedder || _loading) return;
    loadModel().catch(() => {
        console.warn('[Chatbot] Model embedding gagal dimuat. Keyword fallback aktif.');
    });
}
