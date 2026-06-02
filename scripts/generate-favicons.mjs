/**
 * Regenerate crisp favicons from img/logo.png (wide logo → square pad → resize).
 * Run: npm install && npm run favicons
 */
import sharp from 'sharp';
import { copyFile } from 'fs/promises';
import { fileURLToPath } from 'url';
import { dirname, join } from 'path';

const __dirname = dirname(fileURLToPath(import.meta.url));
const imgDir = join(__dirname, '..', 'img');
const input = join(imgDir, 'logo.png');

const meta = await sharp(input).metadata();
const w = meta.width;
const h = meta.height;
const cropW = Math.min(w, Math.round(w * 0.52));

const side = Math.max(cropW, h);
const padTop = Math.max(0, Math.floor((side - h) / 2));
const padBottom = side - h - padTop;

const squarePng = await sharp(input)
  .ensureAlpha()
  .extract({ left: 0, top: 0, width: cropW, height: h })
  .extend({
    top: padTop,
    bottom: padBottom,
    left: 0,
    right: side - cropW,
    background: { r: 0, g: 0, b: 0, alpha: 0 },
  })
  .png()
  .toBuffer();

const sizes = [
  [16, 'favicon-16.png'],
  [32, 'favicon-32.png'],
  [48, 'favicon-48.png'],
  [180, 'apple-touch-icon.png'],
];

for (const [size, name] of sizes) {
  await sharp(squarePng)
    .resize(size, size, {
      fit: 'fill',
      kernel: sharp.kernel.lanczos3,
    })
    .png({ compressionLevel: 9, effort: 10 })
    .toFile(join(imgDir, name));
  console.log('wrote', name);
}

// Chrome/legacy clients request /favicon.ico at site root; PNG payload is widely accepted.
const rootOut = join(__dirname, '..', 'favicon.ico');
await copyFile(join(imgDir, 'favicon-32.png'), rootOut);
console.log('wrote favicon.ico (copy of favicon-32.png)');
