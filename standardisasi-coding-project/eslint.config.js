export default [
    {
        files: ['**/*.js'],
        languageOptions: {
            ecmaVersion: 'latest',
            sourceType: 'module',
            globals: {
                console: 'readonly',
                process: 'readonly',
            },
        },
        rules: {
            eqeqeq: 'error',
            'no-unused-vars': 'error',
            semi: ['error', 'always'],
            quotes: ['error', 'single'],
        },
    },
];
