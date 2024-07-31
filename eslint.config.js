const vueEslintParser = require('vue-eslint-parser'); 
const typescriptEslintParser = require('@typescript-eslint/parser'); 
const eslintPluginVue = require('eslint-plugin-vue');
const eslintPluginTypescript = require('@typescript-eslint/eslint-plugin'); // Importing @typescript-eslint/eslint-plugin module
const eslintPluginPrettier = require('eslint-plugin-prettier'); 
const eslintPluginComplexity = require('eslint-plugin-complexity'); 

module.exports = [
    {
        files: [
            "**/*.ts",
            "**/*.js",
            "**/*.vue",
            "**/*.jsx",
        ],
        languageOptions: {
            parser: vueEslintParser, // Specifies the parser for Vue files
            parserOptions: {
                parser: typescriptEslintParser, // Specifies the TypeScript parser
                ecmaVersion: 2020, 
                sourceType: 'module', // Specifies module type
            },
        },
        plugins: {
            vue: eslintPluginVue, // Configures eslint-plugin-vue for Vue files
            '@typescript-eslint': eslintPluginTypescript, // Configures @typescript-eslint/eslint-plugin for TypeScript files
            prettier: eslintPluginPrettier, // Integrates Prettier with ESLint
            complexity: eslintPluginComplexity, // Configures eslint-plugin-complexity
        },
        rules: {
            'prettier/prettier': 'error', // Enforces Prettier formatting rules
            '@typescript-eslint/explicit-module-boundary-types': 'off', // Disables explicit-module-boundary-types rule
            '@typescript-eslint/no-explicit-any': 'off', // Disables no-explicit-any rule
            'complexity': ['error', { max: 10 }], 
            'max-lines-per-function': ['error', { max: 50 }], // Limits maximum lines per function
            'no-undefined': 'error', // Disallows use of undefined as identifier
            'no-unused-vars': ['error', { vars: 'all', args: 'after-used', ignoreRestSiblings: false }], // Configures unused-vars rule
            'no-var': 'error', // Disallows use of var
            'prefer-const': 'error', // Prefers const over let
            'consistent-return': 'error', // Ensures consistent return values
            'no-param-reassign': 'error', // Disallows reassignment of function parameters
            'eqeqeq': ['error', 'always'], // Enforces strict equality
            'no-else-return': ['error', { allowElseIf: false }], // Disallows else after return
            'prefer-template': 'error', // Prefers template literals
            'no-useless-concat': 'error', // Disallows unnecessary string concatenation
            'no-restricted-syntax': [
                'error',
                {
                    selector: 'Literal[value.type="string"]',
                    message: 'All string literals must be assigned to a const variable.',
                },
            ], // Restricts certain syntax patterns
        },
        ignores: ["resources/assets/js/plugins/**/*"], // Ignores specified paths
        settings: {
            'import/resolver': {
                node: {
                    extensions: ['.js', '.jsx', '.ts', '.tsx', '.vue'], // Specifies file extensions
                },
            },
        },
    }
];
