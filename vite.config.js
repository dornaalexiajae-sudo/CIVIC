import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/css/brand.css', 'resources/css/status.css', 'resources/css/staff.css', 'resources/css/interactions.css', 'resources/css/app-shell.css','resources/js/app.js', 'resources/js/components.js', 'resources/js/motion.js', 'resources/js/interactions.js', 'resources/js/readable-text.js',
                'resources/css/pages/adminlogin.css', 'resources/css/pages/techlogin.css', 'resources/css/pages/faq.css',
                'resources/css/pages/map.css', 'resources/css/pages/portal.css', 'resources/css/pages/report.css',
                'resources/css/pages/tech.css', 'resources/css/pages/track.css', 'resources/css/pages/intro.css', 'resources/css/pages/about.css', 'resources/css/pages/home.css', 'resources/css/pages/resident.css', 'resources/css/pages/advisories.css'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
