import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const laravelRoot = path.resolve(__dirname, 'MAIN');
const publicDir = __dirname;

export default defineConfig({
    root: laravelRoot,
    publicDir,
    plugins: [
        tailwindcss(),
    ],
    build: {
        outDir: path.resolve(publicDir, 'build'),
        emptyOutDir: true,
        copyPublicDir: false,
        manifest: 'manifest.json',
        cssMinify: true,
        rollupOptions: {
            input: [
                path.resolve(laravelRoot, 'resources/css/app.css'),
                path.resolve(laravelRoot, 'resources/js/app.js'),
            ],
        },
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
