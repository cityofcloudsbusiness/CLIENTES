import fs from 'node:fs';
import path from 'node:path';

const dist = path.resolve('dist');
const html = fs.readFileSync(path.join(dist, 'index.html'), 'utf8');

// 1. Validate JSON-LD structured data
const ldMatch = html.match(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/);
if (!ldMatch) {
  throw new Error('Missing JSON-LD script block');
}
const ld = JSON.parse(ldMatch[1]);
console.log(`JSON-LD valid: ${ld['@type']} | ${ld.name} | Rating ${ld.aggregateRating.ratingValue}/5 (${ld.aggregateRating.reviewCount} reviews)`);

// 2. Collect all local asset references
const refs = new Set();
for (const m of html.matchAll(/(?:src|href|poster|data-full)="(\.\/[^"]+)"/g)) {
  refs.add(m[1]);
}
for (const m of html.matchAll(/srcset="([^"]+)"/g)) {
  for (const part of m[1].split(',')) {
    const url = part.trim().split(/\s+/)[0];
    if (url.startsWith('./')) refs.add(url);
  }
}

const missing = [];
for (const ref of refs) {
  const fullPath = path.join(dist, ref.replace(/^\.\//, ''));
  if (!fs.existsSync(fullPath)) missing.push(ref);
}

console.log(`Checked ${refs.size} local asset references inside dist/.`);
if (missing.length > 0) {
  console.error('MISSING ASSETS:', missing);
  process.exit(1);
}

// 3. Verify SEO files
for (const extra of ['robots.txt', 'sitemap.xml', 'favicon.svg']) {
  if (!fs.existsSync(path.join(dist, extra))) {
    throw new Error(`Missing required SEO/brand file: dist/${extra}`);
  }
}

console.log('ALL CHECKS PASSED: HTML, JSON-LD, WebP images, video, CSS, JS, robots.txt, sitemap.xml, favicon.svg verified!');
