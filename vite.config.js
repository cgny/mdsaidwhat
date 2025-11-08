import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
    resolve: {
        alias: {
            'ziggy-js': '../../vendor/tightenco/ziggy',
        },
    },
    plugins: [
        tailwindcss(),
        laravel({
            input: [
                'resources/js/app.js',
              //  'resources/css/app.css', // Existing app.css
                'resources/css/main.css', // Add your main.css here
            ],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
});
