// Salin aset OCR (Tesseract.js) ke public/ agar Scan Struk berjalan tanpa CDN.
import { cpSync, mkdirSync, readdirSync } from 'node:fs';

const out = 'public/vendor/tesseract';
mkdirSync(`${out}/core`, { recursive: true });
mkdirSync(`${out}/lang`, { recursive: true });
cpSync('node_modules/tesseract.js/dist/worker.min.js', `${out}/worker.min.js`);
for (const f of readdirSync('node_modules/tesseract.js-core').filter((f) => f.endsWith('.wasm.js'))) {
    cpSync(`node_modules/tesseract.js-core/${f}`, `${out}/core/${f}`);
}
for (const lang of ['ind', 'eng']) {
    cpSync(`node_modules/@tesseract.js-data/${lang}/4.0.0_best_int/${lang}.traineddata.gz`, `${out}/lang/${lang}.traineddata.gz`);
}
console.log('OCR assets copied to', out);
