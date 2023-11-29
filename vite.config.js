import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import CompressionPlugin from 'vite-plugin-compression';
import ckeditor5 from '@ckeditor/vite-plugin-ckeditor5';
import postcss from 'rollup-plugin-postcss';
import postcssNesting from 'postcss-nesting';

export default defineConfig({
    plugins: [
        vue(),
        postcss({
            extract: true, // Use 'true' to enable automatic extraction
            minimize: true, // Minimize the CSS
            plugins: [
                postcssNesting
            ],
        }),
        ckeditor5({
            theme: require.resolve( '@ckeditor/ckeditor5-theme-lark' )
        }),
        laravel({
            input: [
                // css
                // ----- app
                'resources/assets/css/app.scss',
                'resources/assets/css/client-common-components.scss',
                'resources/assets/css/custom/hlms/style.scss',
                // ----- plugins
                'resources/assets/icons/sl/style.css',
                'node_modules/swiper/swiper.min.css',
                'resources/assets/js/plugins/tooltip/tooltip.css',
                'resources/assets/js/plugins/datepicker/datepicker.css',
                'resources/assets/js/plugins/highlight/highlight.css',
                'node_modules/video.js/dist/video-js.css',
                // js
                // ----- app\
                'resources/assets/js/jquery.js',
                'resources/assets/js/app.js',
                'resources/assets/js/jss.js',
                'resources/assets/js/app/vuejs/themes/default.js',
                'resources/assets/js/charts/aggregate-sales-statistics.js',
                'resources/assets/js/configs/just-validate.js',
                'resources/assets/js/page-editor.js',
                'resources/assets/js/configs/simplebar.js',
                'resources/assets/js/validations.js',
                'resources/assets/js/helpers.js',
                'resources/assets/js/auth.js',
                'resources/assets/js/pages/lms-product-screen.js',
                'resources/assets/js/pages/select2/users-select2.js',
                'resources/assets/js/pages/workflow-tasks.js',
                ///pages
                'resources/assets/js/pages/accounting-script.js',
                'resources/assets/js/pages/bank-account-form.js',
                'resources/assets/js/pages/location-address-form.js',
                'resources/assets/js/pages/notif-global-form.js',
                'resources/assets/js/pages/platform-icon.js',
                'resources/assets/js/pages/quiz-form.js',
                'resources/assets/js/pages/notification-instant-form.js',
                'resources/assets/js/pages/dashboard-manager.js',
                'resources/assets/js/pages/gamification-unit.js',
                //charts
                'resources/assets/js/charts/crm-follow-up-statistics.js',
                'resources/assets/js/charts/customer-purchase-time.js',
                'resources/assets/js/charts/turnover.js',
                'resources/assets/js/charts/system-registration-charts.js',
                'resources/assets/js/charts/support-thread-statistics.js',
                'resources/assets/js/charts/statistics-of-users.js',
                'resources/assets/js/charts/canvas-chart.js',
                'resources/assets/js/charts/radar-chart.js',
                'resources/assets/js/charts/pieChart.js',
                'resources/assets/js/charts/support-pieChart.js',
                'resources/assets/js/charts/radar-multiple-series.js',
                'resources/assets/js/charts/chartsBlade.js',
                'resources/assets/js/charts/widgets-charts.js',
                'resources/assets/js/charts/chart-small.js',
                'resources/assets/js/charts/hr-employees-chart.js',
                'resources/assets/js/charts/hr-position-chart.js',
                // ----- plugins
                'resources/assets/js/page-editor.js',
                'node_modules/quill/dist/quill.js',
                'resources/assets/js/plugins/highlight/highlight.js',
                'node_modules/highlight.js/es/common.js',
                'node_modules/just-validate/dist/just-validate.es.js',
                'resources/assets/js/plugins/tooltip/tooltip.js',
                'resources/assets/js/plugins/editorjs/editorjs.js',
                'resources/assets/js/configs/swiper.js',
                'resources/assets/js/configs/uikit-just-validate.js',
                'node_modules/apexcharts/dist/apexcharts.js',
                'resources/assets/js/configs/videojs.js',
                'resources/assets/js/configs/jalali-pd.js',
                'resources/assets/js/plugins/datepicker/jquery-1.10.1-min.js',
                'resources/assets/js/plugins/datepicker/datepicker.js',
                'resources/assets/js/plugins/ckeditor/ckeditor.js',

                ///for clients
                'resources/assets/js/clients-pageEditor.js',
                'resources/assets/js/clients-base.js',
            ],
            refresh: true,
        }),
        CompressionPlugin({
            ext: '.gz', // Set the extension for compressed files
            algorithm: 'gzip',
            threshold: 307200, // Only compress files larger than 300kb
            filter:'/\.(js|mjs|json|css|html|png)$/i'
          }),
    ],
    resolve: {
        alias: {
            '@': '/resources/views/',
            vue: 'vue/dist/vue.esm-bundler.js',
            '$':  'jQuery',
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
            output: {
                globals: {
                    'jquery': '$' // Make jQuery global
                }
            }
        }
    }
});
