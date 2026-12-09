import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: 'localhost',
        port: 5173,
        strictPort: true,
        cors: true,
        proxy: {
            '^/$': {
                target: 'http://127.0.0.1:8000',
                changeOrigin: true,
            },
            '^/api': {
                target: 'http://127.0.0.1:8000',
                changeOrigin: true,
            },
            '^/audio': {
                target: 'http://127.0.0.1:8000',
                changeOrigin: true,
            },
            '^/images': {
                target: 'http://127.0.0.1:8000',
                changeOrigin: true,
            },
        },
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
