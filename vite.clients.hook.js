import { terser } from 'rollup-plugin-terser';
import postcss from 'rollup-plugin-postcss';
import scss from 'rollup-plugin-scss'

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
    // css
	{
		input: 'resources/assets/css/clients/hook/landing.scss',
		output: [
			{
				file: 'public/css/clients/hook/landing.css',
				format: 'iife',
				name: 'landing',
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
];
