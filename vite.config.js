import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const laravelRoot = path.resolve(__dirname, 'advocacia');
const publicHtmlDir = path.resolve(__dirname, 'public_html');
const homeBladePath = path.resolve(laravelRoot, 'resources/views/home.blade.php');

function renderHomeBlade(origin) {
  let html = fs.readFileSync(homeBladePath, 'utf8');

  html = html.replace(/\{\{--[\s\S]*?--\}\}/g, '');

  html = html.replace(
    /@vite\(\[[^\]]+\]\)/,
    [
      '<link rel="stylesheet" href="/resources/css/app.css">',
      '    <script type="module" src="/resources/js/app.js"></script>',
    ].join('\n')
  );

  html = html.replace(/\{\{\s*asset\('([^']+)'\)\s*\}\}/g, (_, assetPath) => `/${assetPath.replace(/^\/+/, '')}`);
  html = html.replace(/\{\{\s*url\('\/([^']*)'\)\s*\}\}/g, (_, subPath) => `${origin}/${subPath}`);
  html = html.replace(
    /\{\{\s*\\Illuminate\\Support\\Js::from\(url\('\/'\)\)\s*\}\}/g,
    JSON.stringify(`${origin}/`)
  );
  html = html.replace(/\{\{\s*date\('Y'\)\s*\}\}/g, String(new Date().getFullYear()));
  html = html.replace(/@@/g, '@');

  return html;
}

function laravelBladeDevPlugin() {
  return {
    name: 'laravel-blade-dev-preview',
    apply: 'serve',
    configureServer(server) {
      server.watcher.add(path.resolve(laravelRoot, 'resources/views'));

      server.watcher.on('change', (changedPath) => {
        if (changedPath.endsWith('.blade.php')) {
          server.ws.send({ type: 'full-reload' });
        }
      });

      server.middlewares.use(async (req, res, next) => {
        const urlPath = (req.url || '/').split('?')[0];
        if (urlPath !== '/' && urlPath !== '/index.html') {
          return next();
        }

        try {
          const host = req.headers.host || 'localhost:5173';
          const origin = `http://${host}`;
          const rawHtml = renderHomeBlade(origin);
          const transformed = await server.transformIndexHtml(req.url || '/', rawHtml);

          res.statusCode = 200;
          res.setHeader('Content-Type', 'text/html; charset=utf-8');
          res.end(transformed);
        } catch (err) {
          next(err);
        }
      });
    },
  };
}

export default defineConfig({
  root: laravelRoot,
  publicDir: publicHtmlDir,
  plugins: [laravelBladeDevPlugin()],
  server: {
    host: 'localhost',
    port: 5173,
    open: true,
    fs: {
      allow: [__dirname],
    },
  },
  build: {
    outDir: path.resolve(publicHtmlDir, 'build'),
    emptyOutDir: true,
    copyPublicDir: false,
    manifest: 'manifest.json',
    rollupOptions: {
      input: [
        path.resolve(laravelRoot, 'resources/css/app.css'),
        path.resolve(laravelRoot, 'resources/js/app.js'),
      ],
    },
  },
});
