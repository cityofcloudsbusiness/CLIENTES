import fs from 'node:fs/promises';
import path from 'node:path';
import sharp from 'sharp';

const rawDir = path.resolve('src/assets/raw');
const outDir = path.resolve('public/images');

await fs.mkdir(outDir, { recursive: true });

const files = (await fs.readdir(rawDir)).filter((f) => /\.(jpe?g|png)$/i.test(f));
const manifest = {};

for (const file of files) {
  const inputPath = path.join(rawDir, file);
  const baseName = path.parse(file).name;
  const img = sharp(inputPath).rotate();
  const meta = await img.metadata();

  // Primary high-res WebP (max 1080px wide)
  const mainTargetW = Math.min(meta.width || 1080, 1080);
  const mainOut = path.join(outDir, `${baseName}.webp`);
  const mainInfo = await sharp(inputPath)
    .rotate()
    .resize({ width: mainTargetW, withoutEnlargement: true })
    .webp({ quality: 82, effort: 5 })
    .toFile(mainOut);

  // Mobile/card responsive WebP (560px wide)
  const smTargetW = Math.min(meta.width || 560, 560);
  const smOut = path.join(outDir, `${baseName}-sm.webp`);
  const smInfo = await sharp(inputPath)
    .rotate()
    .resize({ width: smTargetW, withoutEnlargement: true })
    .webp({ quality: 78, effort: 5 })
    .toFile(smOut);

  manifest[baseName] = {
    width: mainInfo.width,
    height: mainInfo.height,
    sizeKB: Math.round(mainInfo.size / 1024),
    smWidth: smInfo.width,
    smHeight: smInfo.height,
    smSizeKB: Math.round(smInfo.size / 1024),
  };
}

console.log(JSON.stringify(manifest, null, 2));
