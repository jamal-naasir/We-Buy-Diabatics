import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css',
                 'resources/css/style.css',
                 'resources/js/app.js',
                 'public/assets/plugins/global/plugins.bundle.css',
                 'public/assets/css/style.bundle.css',
                 'public/css/style.bundle.css',
                 'public/js/scripts.bundle.js', // Metronic scripts
                'public/js/plugins.bundle.js', // Metronic plugins
                'public/assets/plugins/custom/datatables/datatables.bundle.js', // DataTables
                'public/assets/js/custom/apps/ecommerce/sales/listing.js' // Custom DataTable logic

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
    resolve: {
        alias: {
            '@': '/resources/js',
            '~': '/public/assets'
        },
    },
});
