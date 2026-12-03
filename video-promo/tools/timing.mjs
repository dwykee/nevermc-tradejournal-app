// Generates data/lines.json and data/words.json from script.json (captions-only deterministic timing)
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const script = JSON.parse(fs.readFileSync(path.join(ROOT, 'script.json'), 'utf8'));
const lines = [];
const words = [];
let t = 0;

script.lines.forEach((ln, i) => {
  const dur = ln.dur || 3.5;
  const start = +t.toFixed(3);
  const end = +(t + dur).toFixed(3);
  lines.push({ i, text: ln.text, start, end });
  const ws = ln.text.split(/\s+/).filter(Boolean);
  const step = dur / Math.max(1, ws.length);
  ws.forEach((w, j) => {
    words.push({ w, line: i, s: +(start + j * step).toFixed(3), e: +(start + (j + 1) * step).toFixed(3) });
  });
  t += dur;
});

fs.mkdirSync(path.join(ROOT, 'data'), { recursive: true });
fs.writeFileSync(path.join(ROOT, 'data/lines.json'), JSON.stringify({ duration: +t.toFixed(3), lines }, null, 2));
fs.writeFileSync(path.join(ROOT, 'data/words.json'), JSON.stringify(words, null, 2));
console.log(`Timing generated: ${lines.length} lines, ${t.toFixed(2)}s`);
