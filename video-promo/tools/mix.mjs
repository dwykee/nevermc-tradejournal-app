// Pure Node.js procedural stereo WAV mixer (48 kHz 16-bit PCM): ambient synth pad + soft pluck + UI SFX
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const cj = JSON.parse(fs.readFileSync(path.join(ROOT, 'data/cues.json'), 'utf8'));
const SR = 48000;
const DUR = Number(cj.duration) || 30;
const N = Math.ceil(DUR * SR);
const L = new Float32Array(N);
const R = new Float32Array(N);

function addMono(buf, startSec, gain, pan = 0) {
  const st = Math.max(0, Math.floor(startSec * SR));
  const gl = gain * Math.cos((pan + 1) * Math.PI / 4);
  const gr = gain * Math.sin((pan + 1) * Math.PI / 4);
  for (let i = 0; i < buf.length && st + i < N; i++) {
    L[st + i] += buf[i] * gl;
    R[st + i] += buf[i] * gr;
  }
}

// Music bed: warm 100 BPM chord progression (Am - F - C - G) with soft pluck arpeggio
const beat = 60 / 100;
const bar = beat * 4;
const chords = [
  [220.0, 261.63, 329.63],
  [174.61, 220.0, 261.63],
  [261.63, 329.63, 392.0],
  [196.0, 246.94, 293.66],
];
const bars = Math.ceil(DUR / bar) + 1;
for (let b = 0; b < bars; b++) {
  const ch = chords[b % 4];
  const st = b * bar;
  const n = Math.floor(bar * SR);
  const pad = new Float32Array(n);
  for (let i = 0; i < n; i++) {
    const t = i / SR;
    const env = Math.min(1, t / 0.45) * Math.min(1, (bar - t) / 0.45);
    let s = 0;
    for (const f of ch) {
      s += Math.sin(2 * Math.PI * (f * 0.5) * t) * 0.45 + Math.sin(2 * Math.PI * f * t) * 0.16;
    }
    pad[i] = s * env * 0.085;
  }
  addMono(pad, st, 1.0, 0);

  // Soft eighth-note plucks
  const order = [0, 1, 2, 1, 2, 0, 1, 2];
  for (let k = 0; k < 8; k++) {
    const f = ch[order[k]] * (k % 4 === 2 ? 2 : 1);
    const pn = Math.floor(0.45 * SR);
    const pl = new Float32Array(pn);
    for (let i = 0; i < pn; i++) {
      const t = i / SR;
      const env = Math.min(1, t / 0.006) * Math.exp(-t * 7.5);
      pl[i] = (Math.sin(2 * Math.PI * f * t) + 0.25 * Math.sin(4 * Math.PI * f * t)) * env * 0.095;
    }
    addMono(pl, st + k * (beat / 2), 1.0, (k % 2 === 0 ? -0.25 : 0.25));
  }
}

// Soft UI Sound Effects from data/cues.json
for (const cue of cj.cues || []) {
  const t0 = Number(cue.t) || 0;
  if (cue.type === 'whoosh') {
    const d = 0.32, n = Math.floor(d * SR), b = new Float32Array(n);
    let lp = 0;
    for (let i = 0; i < n; i++) {
      const k = i / n;
      const env = Math.sin(Math.PI * k) ** 1.6;
      const white = (Math.random() * 2 - 1);
      lp += (white - lp) * (0.04 + 0.14 * env);
      b[i] = lp * env * 0.28;
    }
    addMono(b, t0, 0.85, 0);
  } else if (cue.type === 'pop') {
    const d = 0.11, n = Math.floor(d * SR), b = new Float32Array(n);
    let ph = 0;
    for (let i = 0; i < n; i++) {
      const k = i / n;
      const f = 540 * Math.pow(0.42, k);
      ph += 2 * Math.PI * f / SR;
      const env = Math.min(1, i / (0.004 * SR)) * Math.exp(-k * 6.5);
      b[i] = Math.sin(ph) * env * 0.22;
    }
    addMono(b, t0, 0.9, 0.1);
  } else if (cue.type === 'sparkle') {
    const notes = [523.25, 659.25, 783.99, 1046.5];
    notes.forEach((f, idx) => {
      const d = 0.38, n = Math.floor(d * SR), b = new Float32Array(n);
      for (let i = 0; i < n; i++) {
        const t = i / SR;
        const env = Math.min(1, t / 0.005) * Math.exp(-t * 8);
        b[i] = Math.sin(2 * Math.PI * f * t) * env * 0.11;
      }
      addMono(b, t0 + idx * 0.075, 0.9, (idx - 1.5) * 0.2);
    });
  }
}

// Master fade in/out + soft limiter + write 16-bit stereo WAV
const fadeIn = Math.floor(0.4 * SR), fadeOut = Math.floor(1.2 * SR);
const pcm = Buffer.alloc(44 + N * 4);
pcm.write('RIFF', 0);
pcm.writeUInt32LE(36 + N * 4, 4);
pcm.write('WAVE', 8);
pcm.write('fmt ', 12);
pcm.writeUInt32LE(16, 16);
pcm.writeUInt16LE(1, 20);
pcm.writeUInt16LE(2, 22);
pcm.writeUInt32LE(SR, 24);
pcm.writeUInt32LE(SR * 4, 28);
pcm.writeUInt16LE(4, 32);
pcm.writeUInt16LE(16, 34);
pcm.write('data', 36);
pcm.writeUInt32LE(N * 4, 40);

for (let i = 0; i < N; i++) {
  let g = 1;
  if (i < fadeIn) g = i / fadeIn;
  else if (i > N - fadeOut) g = (N - i) / fadeOut;
  const sl = Math.tanh(L[i] * g * 1.15);
  const sr = Math.tanh(R[i] * g * 1.15);
  pcm.writeInt16LE(Math.max(-32767, Math.min(32767, Math.round(sl * 32767))), 44 + i * 4);
  pcm.writeInt16LE(Math.max(-32767, Math.min(32767, Math.round(sr * 32767))), 44 + i * 4 + 2);
}

fs.writeFileSync(path.join(ROOT, 'data/mix.wav'), pcm);
console.log(`data/mix.wav written (${DUR.toFixed(2)}s, ${(pcm.length / 1e6).toFixed(2)} MB)`);
