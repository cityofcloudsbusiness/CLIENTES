import fs from 'node:fs';
import path from 'node:path';
import { defineConfig } from 'vite';

const STATIC_ASSETS = ['images', 'video', 'favicon.svg', 'robots.txt', 'sitemap.xml'];

function copyRecursive(src, dest) {
  const stat = fs.statSync(src);
  if (stat.isDirectory()) {
    fs.mkdirSync(dest, { recursive: true });
    for (const item of fs.readdirSync(src)) {
      copyRecursive(path.join(src, item), path.join(dest, item));
    }
  } else {
    fs.mkdirSync(path.dirname(dest), { recursive: true });
    fs.copyFileSync(src, dest);
  }
}

function copyRootStaticAssets() {
  return {
    name: 'copy-root-static-assets',
    closeBundle() {
      const outDir = path.resolve('dist');
      for (const entry of STATIC_ASSETS) {
        const src = path.resolve(entry);
        const dest = path.join(outDir, entry);
        if (fs.existsSync(src)) {
          copyRecursive(src, dest);
        }
      }
    },
  };
}

export default defineConfig({
  base: './',
  publicDir: false,
  build: {
    outDir: 'dist',
    assetsInlineLimit: 4096,
    cssMinify: true,
    minify: 'esbuild',
  },
  plugins: [copyRootStaticAssets()],
});
