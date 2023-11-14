import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue'

export default defineConfig({
    plugins: [
        vue(),
        laravel({
            input: [
                'resources/js/app/themes/default.js',
                'resources/js/pages/widgets.js'
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/views/',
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
