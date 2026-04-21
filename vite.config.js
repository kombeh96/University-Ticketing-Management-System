import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'https://cdn.jsdelivr.net/npm/tailadmin@2.1.0/css/tailadmin.css'],
            refresh: true,
        }),
    ],
});
