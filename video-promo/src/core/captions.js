// Captions tailored for NeverMC Liquid Glass vertical showcase (lower safe zone y=1690)
import { ctx, clamp, lerp, seg, eob } from './lib.js';
import { T, lineWords } from './timing.js';

export const CAP = { y: 1690, size: 112, maxW: 920 };
let caps = [];

export function buildCaptions(script) {
  caps = [];
  script.lines.forEach((ln, i) => {
    const chunks = (ln.caps || ln.text.toUpperCase()).split('|').map((s) => s.trim()).filter(Boolean);
    const ws = lineWords(i);
    if (!ws.length) return;
    const start = T.lines[i].start, end = T.lines[i].end, dur = end - start;
    chunks.forEach((c, j) => {
      const s = start + (j / chunks.length) * dur;
      const e = start + ((j + 1) / chunks.length) * dur;
      caps.push({
        line: i, s, e,
        words: c.split(/\s+/).map((w) => ({ txt: w.replace('*', ''), hi: w.startsWith('*') })),
      });
    });
  });
  return caps;
}
export const captionList = () => caps;

export function drawCaption(t) {
  const c = caps.find((c) => t >= c.s && t < c.e);
  if (!c) return;
  const lt = t - c.s, size = CAP.size;
  ctx.font = `900 ${size}px Inter`;
  ctx.letterSpacing = '-2px';
  const sp = size * 0.25;
  c.words.forEach((w) => (w.w = ctx.measureText(w.txt).width));
  const width = (ws) => ws.reduce((a, w) => a + w.w, 0) + sp * (ws.length - 1);
  const fit = Math.min(1, CAP.maxW / width(c.words));
  const sc = (lt < 0.22 ? lerp(0.74, 1, eob(seg(lt, 0, 0.22))) : 1) * fit;
  ctx.save();
  ctx.translate(540, CAP.y);
  ctx.scale(sc, sc);
  ctx.textBaseline = 'middle';
  ctx.textAlign = 'left';
  ctx.lineJoin = 'round';
  let x = -width(c.words) / 2;
  for (const w of c.words) {
    ctx.lineWidth = 22;
    ctx.strokeStyle = '#07090e';
    ctx.strokeText(w.txt, x, 8);
    ctx.strokeText(w.txt, x, 0);
    ctx.fillStyle = w.hi ? '#34d399' : '#FFFFFF';
    ctx.fillText(w.txt, x, 0);
    x += w.w + sp;
  }
  ctx.letterSpacing = '0px';
  ctx.restore();
}
