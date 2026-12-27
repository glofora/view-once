import { mkdirSync, copyFileSync, readdirSync, readFileSync, writeFileSync } from 'node:fs';
import { basename } from 'node:path';

mkdirSync('public/build', { recursive: true });
for (const file of [
    'dompurify/dist/purify.min.js',
    'marked/lib/marked.umd.js',
    'heic2any/dist/heic2any.min.js',
    'qrcodejs/qrcode.min.js',
]) {
    copyFileSync('node_modules/' + file, 'public/build/' + basename(file));
}

const notices = [];
for (const name of ['tailwindcss', 'heic2any', 'qrcodejs', 'dompurify', 'marked']) {
    const dir = 'node_modules/' + name;
    for (const file of readdirSync(dir).filter(f => /^license/i.test(f)).sort()) {
        notices.push(name + ' ' + file + '\n' + readFileSync(dir + '/' + file, 'utf8').trim());
    }
}
writeFileSync('public/build/NOTICE.txt', notices.join('\n\n') + '\n');
