import { readFileSync, writeFileSync } from 'node:fs';

// Lightning CSS color conversion differs slightly between Windows and Linux.
// Round only the two OKLab chromatic coordinates, preserving lightness and alpha.
const path = 'public/build/community.css';
const css = readFileSync(path, 'utf8');
const round = value => Number(Number(value).toFixed(5));
const normalized = css.replace(
    /oklab\(([\d.]+%) (-?[\d.]+) (-?[\d.]+)(?=[/)])/g,
    (_, lightness, a, b) => `oklab(${lightness} ${round(a)} ${round(b)}`,
);
writeFileSync(path, normalized);
