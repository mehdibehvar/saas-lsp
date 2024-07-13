module.exports = {
    parser: 'vue-eslint-parser',
    parserOptions: {
      parser: '@typescript-eslint/parser',
      ecmaVersion: 2020,
      sourceType: 'module',
    },
    extends: [
      'eslint:recommended',
      'plugin:vue/vue3-recommended',
      'plugin:@typescript-eslint/recommended',
      'airbnb-base',
      'prettier',
      'plugin:prettier/recommended',
    ],
    plugins: [
      'vue',
      '@typescript-eslint',
      'prettier',
    //   'solidity',
      'complexity',
    ],
    rules: {
      'prettier/prettier': 'error',
      '@typescript-eslint/explicit-module-boundary-types': 'off',
      '@typescript-eslint/no-explicit-any': 'off',
      'complexity': ['error', { max: 10 }],
      'max-lines-per-function': ['error', { max: 10 }],
      'no-undefined': 'error',
      'no-unused-vars': ['error', { vars: 'all', args: 'after-used', ignoreRestSiblings: false }],
      'no-var': 'error',
      'prefer-const': 'error',
      'consistent-return': 'error',
      'no-param-reassign': 'error',
      'eqeqeq': ['error', 'always'],
      'require-return': 'error',
      'no-else-return': ['error', { allowElseIf: false }],
      'prefer-template': 'error',
      'no-useless-concat': 'error',
      'no-restricted-syntax': [
        'error',
        {
          selector: 'Literal[value.type="string"]',
          message: 'All string literals must be assigned to a const variable.',
        },
      ],
    },
  };
  