import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js.blade.php/app.js.blade.php'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
