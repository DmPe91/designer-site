import { defineConfig } from 'vite';

export default defineConfig({
    build: {
        outDir: 'dist',
        rollupOptions: {
            input: {
                style: 'src/scss/style.scss',
                main: 'src/js/main.js'
            },
            output: {
                entryFileNames: 'js/[name].js',
                assetFileNames: (assetInfo) => {
                    if (assetInfo.name?.endsWith('.css')) return 'css/[name].css';
                    return 'css/[name].[ext]';
                }
            }
        }
    },
    // Отключаем HTML-режим (мы не SPA)
    appType: 'custom'
});
