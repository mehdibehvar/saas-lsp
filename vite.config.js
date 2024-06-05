import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import CompressionPlugin from 'vite-plugin-compression';
import ckeditor5 from '@ckeditor/vite-plugin-ckeditor5';
import { appCssInputs, appJsInputs, chartsInputs, forClientsInputs, pagesInputs, pluginsCssInputs, pluginsJsInputs } from './vite-inputs';
import path from 'path'

export default defineConfig({
    plugins: [
        ckeditor5({
            theme: require.resolve('@ckeditor/ckeditor5-theme-lark')
        }),
        vue(),
        laravel({
            input: [
                  // css
                  ...appCssInputs,
                  ...pluginsCssInputs,
                  // js
                  ...appJsInputs,
                  ...pagesInputs,
                  ...chartsInputs,
                  ...pluginsJsInputs,
                  ///for clients
                  ...forClientsInputs,
            ],
            refresh: true,
        }),
        CompressionPlugin({
            ext: '.gz', // Set the extension for compressed files
            algorithm: 'gzip',
            threshold: 307200, // Only compress files larger than 300kb
            filter: '/\.(js|mjs|json|css|html|png)$/i'
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/views/',
            vue: 'vue/dist/vue.esm-bundler.js',
            '$': 'jQuery',
            'ziggy-js': path.resolve('vendor/tightenco/ziggy'),
        }
    },
    optimizeDeps: {
        esbuildOptions: {
            legalComments: 'none'
        },
        include: [
            'vue',
            'axios',
        ]
    },
    build: {
        rollupOptions: {
            external: [
                '@ckeditor/ckeditor5-core',
                '@ckeditor/ckeditor5-upload',
                'ckeditor5-video-uploader'
              ],
            output: {
                globals: {
                    'jquery': '$', // Make jQuery global
                    '@ckeditor/ckeditor5-core': 'CKEditor5Core',
                    '@ckeditor/ckeditor5-upload': 'CKEditor5Upload',
                    'ckeditor5-video-uploader': 'CKEditor5VideoUploader'
                }
            }
        }
    }
});
