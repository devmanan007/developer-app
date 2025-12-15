import crypto from 'node:crypto';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

// Vite v7 expects Node with crypto.hash; provide a fallback for older Node versions
if (!crypto.hash) {
    crypto.hash = (algorithm, data, encoding = 'hex') =>
        crypto.createHash(algorithm).update(data).digest(encoding);
}

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
