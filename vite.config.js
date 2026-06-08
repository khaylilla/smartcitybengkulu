import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            // Sesuaikan input dengan file utama kamu, 
            // tadi saya lihat di log kamu pakai main.tsx atau app.js? 
            // Pastikan path ini benar sesuai folder resources kamu
            input: ['resources/css/app.css', 'resources/js/main.tsx'], 
            refresh: true,
        }),
        react(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});