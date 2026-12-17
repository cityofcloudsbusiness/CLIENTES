import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import tailwindcss from '@tailwindcss/vite';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const laravelRoot = path.resolve(__dirname, 'logtrf-app');
const publicDir = __dirname;

export default defineConfig({
    root: laravelRoot,
    publicDir,
    base: '/build/',
    plugins: [
        react(),
        tailwindcss(),
    ],
    build: {
        outDir: path.resolve(publicDir, 'build'),
        emptyOutDir: true,
        copyPublicDir: false,
        manifest: 'manifest.json',
        cssMinify: true,
        sourcemap: false,
        rollupOptions: {
            input: [
                path.resolve(laravelRoot, 'resources/css/app.css'),
                path.resolve(laravelRoot, 'resources/js/main.jsx'),
            ],
            output: {
                manualChunks(id) {
                    if (id.includes('node_modules/react') || id.includes('node_modules/react-dom')) {
                        return 'vendor-react';
                    }
                    if (id.includes('node_modules/framer-motion')) {
                        return 'vendor-motion';
                    }
                    if (id.includes('node_modules/lucide-react')) {
                        return 'vendor-icons';
                    }
                },
            },
        },
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
