import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue'

export default defineConfig({
    plugins: [
        vue(),
        laravel({
            input: [
                'resources/js/themes/default.js',
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/views/app',
            vue: 'vue/dist/vue.esm-bundler.js',
        }
    },
    optimizeDeps: {
        include: [
            'vue',
            'axios',
        ]
    },
});
