import fs from "node:fs";
import path from "node:path";

const rootDir = process.cwd();
const outDir = path.join(rootDir, "out");

if (!fs.existsSync(outDir)) {
  console.error("[sync-hostinger] Pasta 'out/' não encontrada. Rode 'next build' primeiro.");
  process.exit(1);
}

// Copia recursiva segura para Windows + OneDrive (evita falhas de fs.cpSync)
function copyRecursive(src, dest) {
  const stat = fs.statSync(src);
  if (stat.isDirectory()) {
    fs.mkdirSync(dest, { recursive: true });
    for (const child of fs.readdirSync(src)) {
      if (child === ".htaccess") continue;
      copyRecursive(path.join(src, child), path.join(dest, child));
    }
  } else {
    fs.mkdirSync(path.dirname(dest), { recursive: true });
    fs.copyFileSync(src, dest);
  }
}

// Pastas e arquivos gerados anteriormente na raiz que serão substituídos a cada build
const generatedEntriesToClean = [
  "_next",
  "_not-found",
  "404",
  "images",
  "index.html",
  "index.txt",
  "404.html",
  "404.txt",
  "__next._full.txt",
  "__next._head.txt",
  "__next._index.txt",
  "__next._tree.txt",
  "__next.__PAGE__.txt",
  "robots.txt",
  "sitemap.xml",
  "favicon.ico",
  "favicon-32x32.png",
  "apple-touch-icon.png",
  "icon-192.png",
];

for (const entry of generatedEntriesToClean) {
  const target = path.join(rootDir, entry);
  if (fs.existsSync(target)) {
    fs.rmSync(target, { recursive: true, force: true });
  }
}

// Copia tudo de out/ para a raiz do repositório (exceto .htaccess)
const outEntries = fs.readdirSync(outDir, { withFileTypes: true });
for (const entry of outEntries) {
  if (entry.name === ".htaccess") continue;

  const srcPath = path.join(outDir, entry.name);
  const destPath = path.join(rootDir, entry.name);

  copyRecursive(srcPath, destPath);
}

// Garante 404.html na raiz caso o Next exporte apenas 404/index.html (com trailingSlash: true)
const nested404 = path.join(rootDir, "404", "index.html");
const root404 = path.join(rootDir, "404.html");
if (fs.existsSync(nested404) && !fs.existsSync(root404)) {
  fs.copyFileSync(nested404, root404);
}

console.log(
  `[sync-hostinger] Build estático sincronizado na raiz (${outEntries.length} itens de 'out/' prontos para public_html na Hostinger).`
);
