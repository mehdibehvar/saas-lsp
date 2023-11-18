import { terser } from 'rollup-plugin-terser';
import postcss from 'rollup-plugin-postcss';
// rollup.config.js (building more than one bundle)
// Rollup will only resolve relative module IDs by default.

export default [
	//js
	{
		input: 'resources/assets/js/jss.js',
		output: {
			file: 'public/js/jss.js',
			format: 'iife'
		},
		plugins: [
			terser(), // Add Terser as a plugin for JavaScript
		],
	},
	{
		input: 'resources/assets/js/page-editor.js',
		output: {
			file: 'public/js/page-editor.js',
			format: 'iife'
		},
		plugins: [
			terser(), 
		],
	},
	{
		input: 'resources/assets/js/plugins/highlight/highlight.js',
		output: {
			file: 'public/js/plugins/highlight/highlight.min.js',
			format: 'iife'
		},
		plugins: [
			terser(), 
		],
	},
	{
		input: 'resources/assets/js/auth.js',
		output: {
			file: 'public/js/auth.js',
			format: 'iife'
		},
		plugins: [
			terser(), 
		],
	},
	{
		input: 'resources/assets/js/configs/ckeditor-mini.js',
		output: {
			file: 'public/js/plugins/ckeditor/ckeditor-mini.js',
			format: 'iife',
			name: 'ckeditor-mini',
			extend: true,
		},
		plugins: [
			terser(),
		],
	},
	{
		input: 'resources/assets/js/configs/ckeditor.js',
		output: {
			file: 'public/js/plugins/ckeditor/ckeditor.js',
			format: 'iife',
			name: 'ckeditor',
			extend: true,
		},
		plugins: [
			terser(), 
		],
	},
    //css
	{
		input: 'resources/assets/css/client-common-components.scss',
		output: [
			{
				file: 'public/css/client-common-components.css',
				format: 'iife',
				name: 'client-common-components',
				extend: true,
			},
		],
		plugins: [
			postcss({
				extract: true,
			}),
		],
	},
	{
		input: 'resources/assets/css/client-common-components.scss',
		output: [
			{
				file: 'public/css/client-common-components.min.css',
				format: 'umd',
				name: 'client-common-components',
				extend: true,
			},
		],
		plugins: [
			postcss({
				extract: true, // Use 'true' to enable automatic extraction
				minimize: true, // Minimize the CSS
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
				minimize: true, // Minimize the CSS
			}),
		],
	}
];
