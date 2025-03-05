import { terser } from 'rollup-plugin-terser';
import postcss from 'rollup-plugin-postcss';
import sass from 'rollup-plugin-sass';

// rollup.config.js (building more than one bundle)
// Rollup will only resolve relative module IDs by default.

export default [
  //js
  {
    input: 'resources/assets/js/jss.js',
    output: {
      file: 'public/js/jss.js',
      format: 'iife',
    },
    plugins: [
      terser(), // Add Terser as a plugin for JavaScript
    ],
  },
  {
    input: 'resources/assets/js/page-editor.js',
    output: {
      file: 'public/js/page-editor.js',
      format: 'iife',
    },
    plugins: [
      terser(),
      postcss({
        minimize: true,
      }),
    ],
  },
  {
    input: 'resources/assets/js/plugins/highlight/highlight.js',
    output: {
      file: 'public/js/plugins/highlight/highlight.min.js',
      format: 'iife',
    },
    plugins: [terser()],
  },
  {
    input: 'resources/assets/js/auth.js',
    output: {
      file: 'public/js/auth.js',
      format: 'iife',
    },
    plugins: [terser()],
  },
  // css
  {
    input: 'resources/assets/css/client-common-components.scss',
    output: [
      {
        file: 'public/css/client-common-components.js',
        extend: true,
      },
    ],
    plugins: [
      sass({
        output: true,
        options: {
          outputStyle: 'expanded',
          silenceDeprecations: ['import', 'legacy-js-api'],
        },
      }),
    ],
  },
  {
    input: 'resources/assets/css/client-common-components.scss',
    output: [
      {
        file: 'public/css/client-common-components.min.js',
        extend: true,
      },
    ],
    plugins: [
      sass({
        output: true,
        options: {
          outputStyle: 'compressed',
          silenceDeprecations: ['import', 'legacy-js-api'],
        },
      }),
    ],
  },
  {
    input: 'resources/assets/js/plugins/highlight/highlight.css',
    output: [
      {
        file: 'public/js/plugins/highlight/highlight.css',
        format: 'umd',
        name: 'highlight',
        extend: true,
      },
    ],
    plugins: [
      postcss({
        extract: true, // Use 'true' to enable automatic extraction
        minimize: true,
      }),
    ],
  },
  {
    input: 'resources/assets/js/check-coupon.js',
    output: {
      file: 'public/js/check-coupon.js',
      format: 'iife',
    },
    plugins: [
      terser(), // Add Terser as a plugin for JavaScript
    ],
  },
];
