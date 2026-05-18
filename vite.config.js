import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/scss/main.scss',
                'resources/js/main.js'
            ],
            refresh: true,
        }),
    ],

    server: {

    },

    esbuild: {
        logOverride: { 'css-syntax-error': 'silent' }
    },

    build: {
        chunkSizeWarningLimit: 1000,
    }
});
