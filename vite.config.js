import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import CompressionPlugin from 'vite-plugin-compression';
import ckeditor5 from '@ckeditor/vite-plugin-ckeditor5';
import {
  appCssInputs,
  appJsInputs,
  chartsInputs,
  forClientsInputs,
  pagesInputs,
  pluginsCssInputs,
  pluginsJsInputs,
} from './vite-inputs';
import path from 'path';
import dotenv from 'dotenv';
import postcssNesting from 'postcss-nesting';

// مسیر فایل env لاراول را مشخص کنید
const envPath = path.resolve(__dirname, './.env');
// Load environment variables from .env file and put them in proccess.env
dotenv.config({ path: envPath });

export default defineConfig({
  plugins: [
    ckeditor5({
      theme: require.resolve('@ckeditor/ckeditor5-theme-lark'),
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
      filter: '/\.(js|mjs|json|css|html|png)$/i',
    }),
  ],
  resolve: {
    alias: {
      '@': '/resources/views/',
      '@assets': '/resources/assets',
      vue: 'vue/dist/vue.esm-bundler.js',
      $: 'jQuery',
      'ziggy-js': path.resolve('vendor/tightenco/ziggy'),
    },
  },
  optimizeDeps: {
    esbuildOptions: {
      legalComments: 'none',
    },
    include: ['vue', 'axios'],
  },
  build: {
    rollupOptions: {
      output: {
        globals: {
          jquery: '$', // Make jQuery global
        },
      },
      plugins: [],
    },
  },
  define: {
    'import.meta.env.APP_URL': process.env.APP_URL
      ? JSON.stringify(process.env.APP_URL)
      : null,
    'import.meta.env.API_BASE_URL': process.env.API_BASE_URL
      ? JSON.stringify(process.env.API_BASE_URL)
      : null,
    'import.meta.env.CLIENT_URL': process.env.CLIENT_URL
      ? JSON.stringify(process.env.CLIENT_URL)
      : null,
  },
  css: {
    postcss: {
      plugins: [postcssNesting()],
    },
    preprocessorOptions: {
      scss: {
        api: 'legacy',
        quietDeps: true,
        silenceDeprecations: [
          'call-string',
          'elseif',
          'moz-document',
          'relative-canonical',
          'new-global',
          'color-module-compat',
          'slash-div',
          'bogus-combinators',
          'strict-unary',
          'function-units',
          'duplicate-var-flags',
          'null-alpha',
          'abs-percent',
          'fs-importer-cwd',
          'css-function-mixin',
          'mixed-decls',
          'feature-exists',
          'color-4-api',
          'color-functions',
          'legacy-js-api',
          'import',
          'global-builtin',
        ],
      },
    },
  },
});
