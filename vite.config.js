import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['themes/css/app.css', 'themes/js/app.js'],
            refresh: true,
        }),
    ],
});
