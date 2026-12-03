// NeverMC — Cobalt Liquid Glass Motion Graphic Product Showcase (8 scenes, 1080x1920 @ 30fps)
import { W, H, ctx, clamp, lerp, seg, eo, eio, eob, rr, circle, line, fillAll, TAU } from './core/lib.js';
import { L } from './core/timing.js';

const P = {
  bg: '#07090e',
  canvas: '#0b0d12',
  cobalt: '#3D63FF',
  cobaltDeep: '#2c4ee0',
  indigo: '#4e46e5',
  violet: '#7c6aff',
  primary: '#aac4ff',
  win: '#34d399',
  loss: '#f87171',
  ink: '#e6eaf5',
  muted: 'rgba(230,234,245,0.58)',
  faint: 'rgba(255,255,255,0.08)',
};

// ── Shared Liquid Glass Canvas Primitives ──────────────────────────────────
function drawBackdrop(t, mode = 'dark') {
  fillAll(P.bg);
  // Animated ambient orbs
  const ox1 = 180 + Math.sin(t * 0.7) * 55;
  const oy1 = 360 + Math.cos(t * 0.6) * 40;
  const g1 = ctx.createRadialGradient(ox1, oy1, 10, ox1, oy1, 520);
  g1.addColorStop(0, mode === 'emerald' ? 'rgba(52,211,153,0.22)' : 'rgba(61,99,255,0.26)');
  g1.addColorStop(1, 'rgba(61,99,255,0)');
  ctx.fillStyle = g1;
  ctx.fillRect(0, 0, W, H);

  const ox2 = 900 + Math.cos(t * 0.55) * 50;
  const oy2 = 1220 + Math.sin(t * 0.65) * 45;
  const g2 = ctx.createRadialGradient(ox2, oy2, 10, ox2, oy2, 500);
  g2.addColorStop(0, 'rgba(124,106,255,0.22)');
  g2.addColorStop(1, 'rgba(124,106,255,0)');
  ctx.fillStyle = g2;
  ctx.fillRect(0, 0, W, H);
}

function glassCard(x, y, w, h, r = 36, opts = {}) {
  ctx.save();
  ctx.shadowColor = 'rgba(0,0,0,0.48)';
  ctx.shadowBlur = 42;
  ctx.shadowOffsetY = 18;
  rr(x, y, w, h, r);
  const g = ctx.createLinearGradient(x, y, x + w, y + h);
  g.addColorStop(0, opts.tint || 'rgba(255,255,255,0.11)');
  g.addColorStop(0.5, 'rgba(20,26,44,0.72)');
  g.addColorStop(1, 'rgba(11,14,24,0.86)');
  ctx.fillStyle = g;
  ctx.fill();
  ctx.restore();

  // Fresnel rim
  rr(x, y, w, h, r);
  const rim = ctx.createLinearGradient(x, y, x + w, y + h);
  rim.addColorStop(0, 'rgba(255,255,255,0.38)');
  rim.addColorStop(0.4, 'rgba(170,196,255,0.18)');
  rim.addColorStop(1, opts.rimEnd || 'rgba(124,106,255,0.32)');
  ctx.strokeStyle = rim;
  ctx.lineWidth = 2;
  ctx.stroke();
}

function glassPill(x, y, w, h, text, opts = {}) {
  rr(x, y, w, h, h / 2);
  if (opts.fill) {
    ctx.fillStyle = opts.fill;
  } else {
    const g = ctx.createLinearGradient(x, y, x + w, y + h);
    g.addColorStop(0, 'rgba(255,255,255,0.14)');
    g.addColorStop(1, opts.tint || 'rgba(61,99,255,0.16)');
    ctx.fillStyle = g;
  }
  ctx.fill();
  ctx.strokeStyle = opts.border || 'rgba(255,255,255,0.28)';
  ctx.lineWidth = 1.8;
  ctx.stroke();

  ctx.fillStyle = opts.color || '#ffffff';
  ctx.font = `${opts.weight || 600} ${opts.size || 24}px Inter`;
  ctx.textAlign = opts.align || 'center';
  ctx.textBaseline = 'middle';
  ctx.fillText(text, opts.align === 'left' ? x + 28 : x + w / 2, y + h / 2 + 1);
}

function drawBrandBar(y = 95, stepLabel = '') {
  // Concentric NeverMC Pill
  glassPill(68, y, 250, 74, '', { tint: 'rgba(16,22,38,0.68)' });
  const bg = ctx.createLinearGradient(80, y + 10, 134, y + 64);
  bg.addColorStop(0, P.cobalt);
  bg.addColorStop(1, P.violet);
  circle(107, y + 37, 26, bg);
  // Pulse line icon
  line([[92, y + 37], [100, y + 37], [104, y + 25], [110, y + 48], [115, y + 37], [122, y + 37]], '#ffffff', 4);
  ctx.fillStyle = '#ffffff';
  ctx.font = '700 28px Inter';
  ctx.textAlign = 'left';
  ctx.textBaseline = 'middle';
  ctx.fillText('NeverMC', 148, y + 38);

  if (stepLabel) {
    glassPill(W - 350, y + 11, 282, 52, stepLabel, { size: 20, color: P.primary, tint: 'rgba(61,99,255,0.18)' });
  }
}

function drawCursor(x, y, click = 0) {
  if (click > 0) {
    ctx.save();
    ctx.beginPath();
    ctx.arc(x, y, lerp(14, 62, eo(click)), 0, TAU);
    ctx.strokeStyle = `rgba(170,196,255,${(1 - click) * 0.85})`;
    ctx.lineWidth = 4;
    ctx.stroke();
    ctx.restore();
  }
  ctx.save();
  ctx.translate(x, y);
  const sc = 1 - Math.sin(click * Math.PI) * 0.18;
  ctx.scale(sc, sc);
  ctx.shadowColor = 'rgba(0,0,0,0.5)';
  ctx.shadowBlur = 16;
  ctx.beginPath();
  ctx.moveTo(0, 0);
  ctx.lineTo(0, 44);
  ctx.lineTo(12, 34);
  ctx.lineTo(22, 52);
  ctx.lineTo(30, 47);
  ctx.lineTo(20, 30);
  ctx.lineTo(34, 28);
  ctx.closePath();
  ctx.fillStyle = '#ffffff';
  ctx.fill();
  ctx.strokeStyle = '#0b0d12';
  ctx.lineWidth = 3;
  ctx.stroke();
  ctx.restore();
}

function drawWaves(yBase, t) {
  const layers = [
    { amp: 24, freq: 0.0055, speed: 1.4, dy: -22, color: 'rgba(52,211,153,0.32)' },
    { amp: 28, freq: 0.0046, speed: -1.1, dy: -8, color: 'rgba(124,106,255,0.38)' },
    { amp: 20, freq: 0.0062, speed: 1.8, dy: 6, color: 'rgba(170,196,255,0.26)' },
    { amp: 22, freq: 0.0042, speed: 0.9, dy: 20, color: '#3D63FF' },
  ];
  for (const ly of layers) {
    ctx.beginPath();
    ctx.moveTo(-40, H + 40);
    for (let x = -40; x <= W + 40; x += 24) {
      const y = yBase + ly.dy + Math.sin(x * ly.freq + t * ly.speed) * ly.amp;
      ctx.lineTo(x, y);
    }
    ctx.lineTo(W + 40, H + 40);
    ctx.closePath();
    ctx.fillStyle = ly.color;
    ctx.fill();
  }
}

export function buildShots() {
  const cues = [];
  const cue = (t, type) => cues.push({ t: +t.toFixed(3), type });

  const shots = [
    // ── SHOT 1: LANDING HERO BAND ───────────────────────────────────────────
    {
      id: 'S1', at: L(0), zoom: 0.05, note: 'Landing Page Hero Band + CTA Tap',
      draw(lt, d, t) {
        drawBackdrop(t);
        // Full-bleed rounded cobalt hero band
        const bandH = 1220;
        const g = ctx.createLinearGradient(0, 0, W, bandH);
        g.addColorStop(0, '#3D63FF');
        g.addColorStop(0.55, '#2c4ee0');
        g.addColorStop(1, '#4e46e5');
        rr(0, -60, W, bandH + 60, 72);
        ctx.fillStyle = g;
        ctx.fill();

        // Top highlight glow
        const hg = ctx.createRadialGradient(540, 120, 40, 540, 120, 620);
        hg.addColorStop(0, 'rgba(170,196,255,0.38)');
        hg.addColorStop(1, 'rgba(170,196,255,0)');
        ctx.fillStyle = hg;
        ctx.fillRect(0, 0, W, bandH);

        drawBrandBar(95, '01 · LANDING');

        // Giant Hero Display Title
        const p1 = eo(seg(lt, 0.1, 0.75));
        ctx.save();
        ctx.globalAlpha = p1;
        ctx.translate(0, lerp(36, 0, p1));
        ctx.fillStyle = '#ffffff';
        ctx.font = '900 108px Inter';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.letterSpacing = '-4px';
        ctx.fillText('Stop margin-call,', 540, 480);
        ctx.fillText('trade with proof.', 540, 600);
        ctx.letterSpacing = '0px';
        ctx.fillStyle = 'rgba(255,255,255,0.88)';
        ctx.font = '500 34px Inter';
        ctx.fillText('One journal with receipts for every execution.', 540, 725);
        ctx.restore();

        // Light CTA Pill
        const btnP = eob(seg(lt, 0.55, 1.1));
        const clickP = seg(lt, 2.25, 2.65);
        ctx.save();
        ctx.translate(540, 865);
        ctx.scale(btnP * (1 - Math.sin(clickP * Math.PI) * 0.06), btnP * (1 - Math.sin(clickP * Math.PI) * 0.06));
        glassPill(-220, -48, 440, 96, 'Start free journal', { fill: '#ffffff', color: P.canvas, size: 30, weight: 700, align: 'left' });
        circle(172, 0, 34, P.win);
        ctx.fillStyle = P.canvas;
        ctx.font = '900 30px Inter';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('→', 172, 2);
        ctx.restore();

        // Floating Mini Proof Chips below band
        const cP = eo(seg(lt, 0.9, 1.5));
        ctx.save();
        ctx.globalAlpha = cP;
        glassPill(96, 1295, 280, 72, '●  +$2,480 Net P&L', { size: 22, color: P.win, tint: 'rgba(52,211,153,0.14)' });
        glassPill(400, 1295, 270, 72, '●  64.2% Win Rate', { size: 22, color: P.primary, tint: 'rgba(170,196,255,0.14)' });
        glassPill(694, 1295, 290, 72, '●  Liquid Glass UI', { size: 22, color: '#ffffff', tint: 'rgba(124,106,255,0.18)' });
        ctx.restore();

        // Animated Cursor moving to CTA button and clicking
        const curP = eio(seg(lt, 1.35, 2.2));
        if (lt > 1.25) {
          drawCursor(lerp(860, 580, curP), lerp(1180, 875, curP), clickP);
        }
      },
    },

    // ── SHOT 2: FEATURES LIQUID GLASS BENTO ─────────────────────────────────
    {
      id: 'S2', at: L(1), zoom: 0.05, note: 'Asymmetric Liquid Glass Bento Pillars',
      draw(lt, d, t) {
        drawBackdrop(t);
        drawBrandBar(95, '02 · FEATURES');

        ctx.fillStyle = '#ffffff';
        ctx.font = '700 54px Inter';
        ctx.textAlign = 'left';
        ctx.fillText('Built for real execution.', 68, 255);

        const cards = [
          { x: 68,  y: 325, w: 944, h: 310, badge: '01 · Execution Log', title: 'No more chaos.', desc: 'Screenshots, setups, and rule checks in one place.', accent: P.loss, delay: 0.05 },
          { x: 68,  y: 665, w: 456, h: 380, badge: '02 · Visual Proof', title: 'Full proof.', desc: 'Before & after charts + heatmaps.', accent: P.win, delay: 0.25 },
          { x: 556, y: 665, w: 456, h: 380, badge: '03 · Psychology', title: 'Mindset.', desc: 'Tag emotions & daily lessons.', accent: P.primary, delay: 0.40 },
          { x: 68,  y: 1075, w: 944, h: 300, badge: '04 · Accounts & CSV', title: 'Multi-account, one view.', desc: 'Funded, challenge, and personal accounts side by side.', accent: P.violet, delay: 0.58 },
        ];

        cards.forEach((c, idx) => {
          const p = eob(seg(lt, c.delay, c.delay + 0.55));
          ctx.save();
          ctx.globalAlpha = clamp(p, 0, 1);
          ctx.translate(c.x + c.w / 2, c.y + c.h / 2 + lerp(48, 0, clamp(p, 0, 1)));
          ctx.scale(lerp(0.92, 1, clamp(p, 0, 1)), lerp(0.92, 1, clamp(p, 0, 1)));
          ctx.translate(-(c.x + c.w / 2), -(c.y + c.h / 2));

          glassCard(c.x, c.y, c.w, c.h, 40, { rimEnd: c.accent });
          glassPill(c.x + 34, c.y + 34, 240, 44, c.badge, { size: 18, color: c.accent, tint: 'rgba(255,255,255,0.08)' });

          ctx.fillStyle = '#ffffff';
          ctx.font = '700 42px Inter';
          ctx.textAlign = 'left';
          ctx.fillText(c.title, c.x + 36, c.y + 132);

          ctx.fillStyle = P.muted;
          ctx.font = '500 24px Inter';
          ctx.fillText(c.desc, c.x + 36, c.y + 188);

          // Mini visual accent pill on wide cards
          if (idx === 0) {
            glassPill(c.x + 36, c.y + 226, 175, 50, 'NQ +2.4R', { size: 20, color: P.win, tint: 'rgba(52,211,153,0.16)' });
            glassPill(c.x + 228, c.y + 226, 200, 50, 'Chart Proof ✓', { size: 20, color: '#fff', tint: 'rgba(170,196,255,0.16)' });
          } else if (idx === 3) {
            glassPill(c.x + 36, c.y + 216, 210, 50, 'Funded $100k', { size: 20, color: P.win, tint: 'rgba(52,211,153,0.16)' });
            glassPill(c.x + 262, c.y + 216, 185, 50, 'CSV Sync', { size: 20, color: P.primary, tint: 'rgba(61,99,255,0.22)' });
          } else {
            glassPill(c.x + 36, c.y + 286, 170, 56, 'Explore →', { fill: c.accent, color: P.canvas, size: 22, weight: 700 });
          }
          ctx.restore();
        });
      },
    },

    // ── SHOT 3: SPLIT-SCREEN LOGIN FLOW ─────────────────────────────────────
    {
      id: 'S3', at: L(2), zoom: 0.04, note: 'Half-Sided Liquid Glass Login + Typing + Click',
      draw(lt, d, t) {
        drawBackdrop(t, 'emerald');
        drawBrandBar(95, '03 · SIGN IN');

        // Top Showcase Header (matching our Login left panel)
        const p0 = eo(seg(lt, 0.05, 0.55));
        ctx.save();
        ctx.globalAlpha = p0;
        // Concentric rings
        ctx.strokeStyle = 'rgba(255,255,255,0.08)';
        ctx.lineWidth = 2;
        ctx.beginPath(); ctx.arc(540, 340, 130, 0, TAU); ctx.stroke();
        ctx.beginPath(); ctx.arc(540, 340, 195, 0, TAU); ctx.stroke();
        // Orbiting dot
        const ang = t * 1.4;
        circle(540 + Math.cos(ang) * 195, 340 + Math.sin(ang) * 195, 7, P.win);

        ctx.fillStyle = '#ffffff';
        ctx.font = '700 64px Inter';
        ctx.textAlign = 'center';
        ctx.fillText('Review your trades', 540, 345);
        ctx.restore();

        // Main Clean Liquid Glass Sign-In Panel
        const pCard = eob(seg(lt, 0.2, 0.75));
        ctx.save();
        ctx.translate(540, 960);
        ctx.scale(lerp(0.92, 1, clamp(pCard, 0, 1)), lerp(0.92, 1, clamp(pCard, 0, 1)));
        ctx.translate(-540, -960);

        glassCard(96, 560, 888, 790, 48, { rimEnd: P.win });

        ctx.fillStyle = '#ffffff';
        ctx.font = '700 56px Inter';
        ctx.textAlign = 'left';
        ctx.fillText('Sign In', 166, 675);

        // Email Pill Input (live typing!)
        const fullEmail = 'trader@nevermc.app';
        const typedEmail = fullEmail.slice(0, Math.floor(seg(lt, 0.7, 1.85) * fullEmail.length));
        const emailFocus = lt >= 0.65 && lt < 1.95;
        glassPill(166, 755, 748, 96, typedEmail || 'Email', {
          align: 'left', size: 28,
          color: typedEmail ? '#ffffff' : 'rgba(255,255,255,0.35)',
          tint: emailFocus ? 'rgba(61,99,255,0.22)' : 'rgba(255,255,255,0.04)',
          border: emailFocus ? 'rgba(170,196,255,0.75)' : 'rgba(255,255,255,0.16)',
        });

        // Password Pill Input (live dots!)
        const dots = '••••••••••'.slice(0, Math.floor(seg(lt, 1.95, 2.65) * 10));
        const pwdFocus = lt >= 1.9 && lt < 2.75;
        glassPill(166, 885, 748, 96, dots || 'Password', {
          align: 'left', size: 30,
          color: dots ? '#ffffff' : 'rgba(255,255,255,0.35)',
          tint: pwdFocus ? 'rgba(61,99,255,0.22)' : 'rgba(255,255,255,0.04)',
          border: pwdFocus ? 'rgba(170,196,255,0.75)' : 'rgba(255,255,255,0.16)',
        });

        // Sign In Gradient Pill CTA
        const clickP = seg(lt, 3.05, 3.45);
        ctx.save();
        ctx.translate(540, 1110);
        const press = 1 - Math.sin(clickP * Math.PI) * 0.05;
        ctx.scale(press, press);
        const btnG = ctx.createLinearGradient(-374, 0, 374, 0);
        btnG.addColorStop(0, P.cobalt);
        btnG.addColorStop(1, P.violet);
        glassPill(-374, -48, 748, 96, '→  Sign In', { fill: btnG, color: '#ffffff', size: 30, weight: 700 });
        ctx.restore();

        // Remember me subtle text
        ctx.fillStyle = 'rgba(255,255,255,0.45)';
        ctx.font = '500 22px Inter';
        ctx.fillText('✓  Remember me', 180, 1028);
        ctx.restore();

        // Cursor moving to Sign In button
        if (lt > 2.45) {
          const cp = eio(seg(lt, 2.45, 3.05));
          drawCursor(lerp(780, 560, cp), lerp(940, 1115, cp), clickP);
        }
      },
    },

    // ── SHOT 4: ENTERING THE LIQUID GLASS DASHBOARD ─────────────────────────
    {
      id: 'S4', at: L(3), zoom: 0.05, note: 'Live Dashboard KPIs + Equity Curve + Instruments',
      draw(lt, d, t) {
        drawBackdrop(t);
        drawBrandBar(95, '04 · DASHBOARD');

        // Animated counting KPIs
        const cP = eo(seg(lt, 0.15, 1.55));
        const kpis = [
          { x: 68,  y: 220, label: 'NET P&L', val: `+$${(2480 * cP).toFixed(0)}`, sub: 'after $42 fees', color: P.win },
          { x: 556, y: 220, label: 'WIN RATE', val: `${(64.2 * cP).toFixed(1)}%`, sub: '18W / 10L', color: '#ffffff' },
          { x: 68,  y: 448, label: 'PROFIT FACTOR', val: `${(2.14 * cP).toFixed(2)}`, sub: 'avg win $245', color: '#ffffff' },
          { x: 556, y: 448, label: 'MAX DRAWDOWN', val: `-$${(185 * cP).toFixed(0)}`, sub: 'worst -$142', color: P.loss },
        ];
        kpis.forEach((k, idx) => {
          const sp = eob(seg(lt, idx * 0.08, idx * 0.08 + 0.45));
          ctx.save();
          ctx.globalAlpha = clamp(sp, 0, 1);
          glassCard(k.x, k.y, 456, 202, 34);
          ctx.fillStyle = P.muted;
          ctx.font = '600 20px Inter';
          ctx.textAlign = 'left';
          ctx.fillText(k.label, k.x + 32, k.y + 52);
          ctx.fillStyle = k.color;
          ctx.font = '900 54px Inter';
          ctx.fillText(k.val, k.x + 32, k.y + 118);
          ctx.fillStyle = 'rgba(255,255,255,0.36)';
          ctx.font = '500 20px Inter';
          ctx.fillText(k.sub, k.x + 32, k.y + 168);
          ctx.restore();
        });

        // Equity Curve Liquid Glass Card
        glassCard(68, 682, 944, 410, 40, { rimEnd: P.win });
        ctx.fillStyle = '#ffffff';
        ctx.font = '700 28px Inter';
        ctx.textAlign = 'left';
        ctx.fillText('Equity Curve', 108, 742);
        ctx.fillStyle = P.win;
        ctx.font = '700 26px Inter';
        ctx.textAlign = 'right';
        ctx.fillText('+24.8%', 972, 742);

        const eqPts = [
          [112, 1020], [240, 995], [340, 920], [450, 945],
          [580, 840], [700, 865], [835, 795], [965, 765],
        ];
        const drawP = eo(seg(lt, 0.55, 2.2));
        const totalSegs = eqPts.length - 1;
        const active = drawP * totalSegs;
        const pts = [eqPts[0]];
        for (let i = 0; i < totalSegs; i++) {
          if (active >= i + 1) pts.push(eqPts[i + 1]);
          else if (active > i) {
            const f = active - i;
            pts.push([lerp(eqPts[i][0], eqPts[i + 1][0], f), lerp(eqPts[i][1], eqPts[i + 1][1], f)]);
          }
        }
        if (pts.length > 1) {
          // Fill under curve
          ctx.beginPath();
          ctx.moveTo(pts[0][0], pts[0][1]);
          for (let i = 1; i < pts.length; i++) ctx.lineTo(pts[i][0], pts[i][1]);
          ctx.lineTo(pts[pts.length - 1][0], 1045);
          ctx.lineTo(pts[0][0], 1045);
          ctx.closePath();
          const eg = ctx.createLinearGradient(0, 760, 0, 1045);
          eg.addColorStop(0, 'rgba(52,211,153,0.35)');
          eg.addColorStop(1, 'rgba(52,211,153,0)');
          ctx.fillStyle = eg;
          ctx.fill();

          line(pts, P.win, 7);
          const last = pts[pts.length - 1];
          circle(last[0], last[1], 12, P.win);
        }

        // By Instrument Card
        glassCard(68, 1122, 944, 285, 38);
        ctx.fillStyle = '#ffffff';
        ctx.font = '700 26px Inter';
        ctx.textAlign = 'left';
        ctx.fillText('By Instrument', 108, 1178);
        const insts = [
          { name: 'NQ', pct: 0.84, val: '+$1,640', col: P.win },
          { name: 'XAU', pct: 0.58, val: '+$980', col: P.win },
          { name: 'EUR', pct: 0.24, val: '-$140', col: P.loss },
        ];
        const bP = eo(seg(lt, 1.1, 2.3));
        insts.forEach((ins, idx) => {
          const y = 1235 + idx * 54;
          ctx.fillStyle = 'rgba(255,255,255,0.75)';
          ctx.font = '700 22px Inter';
          ctx.textAlign = 'left';
          ctx.fillText(ins.name, 108, y + 10);
          rr(190, y, 610, 18, 9);
          ctx.fillStyle = 'rgba(255,255,255,0.08)';
          ctx.fill();
          rr(190, y, Math.max(18, 610 * ins.pct * bP), 18, 9);
          ctx.fillStyle = ins.col;
          ctx.fill();
          ctx.fillStyle = ins.col;
          ctx.textAlign = 'right';
          ctx.fillText(ins.val, 972, y + 10);
        });
      },
    },

    // ── SHOT 5: USAGE EXAMPLE 1 — LOGGING A TRADE WITH PROOF (/trades) ──────
    {
      id: 'S5', at: L(4), zoom: 0.04, note: 'Usage: Add Trade + Before/After Chart Proof',
      draw(lt, d, t) {
        drawBackdrop(t);
        drawBrandBar(95, 'HOW TO · 01');

        glassCard(68, 220, 944, 780, 44, { rimEnd: P.cobalt });
        ctx.fillStyle = '#ffffff';
        ctx.font = '700 40px Inter';
        ctx.textAlign = 'left';
        ctx.fillText('+ New Trade Entry', 114, 292);

        // Instrument + Direction Pills
        glassPill(114, 340, 405, 78, 'Instrument:  NQ', { align: 'left', size: 24, tint: 'rgba(255,255,255,0.06)' });
        glassPill(545, 340, 420, 78, 'Direction:  LONG ▲', { align: 'left', size: 24, color: P.win, tint: 'rgba(52,211,153,0.16)' });

        // Entry & Exit Prices
        glassPill(114, 444, 405, 78, 'Entry:  21,420.00', { align: 'left', size: 24 });
        glassPill(545, 444, 420, 78, 'Exit:  21,540.00', { align: 'left', size: 24 });

        // Before & After Screenshot Proof Cards
        const imgP = eob(seg(lt, 0.65, 1.25));
        ctx.save();
        ctx.globalAlpha = clamp(imgP, 0, 1);
        // Before box
        rr(114, 560, 405, 220, 26);
        ctx.fillStyle = 'rgba(255,255,255,0.05)';
        ctx.fill();
        ctx.strokeStyle = 'rgba(170,196,255,0.28)';
        ctx.lineWidth = 2;
        ctx.stroke();
        line([[148, 710], [215, 680], [275, 695], [350, 645], [475, 625]], P.primary, 5);
        glassPill(134, 580, 160, 40, 'BEFORE ✓', { size: 16, color: P.primary });

        // After box
        rr(545, 560, 420, 220, 26);
        ctx.fillStyle = 'rgba(52,211,153,0.09)';
        ctx.fill();
        ctx.strokeStyle = 'rgba(52,211,153,0.45)';
        ctx.lineWidth = 2;
        ctx.stroke();
        line([[580, 725], [645, 705], [720, 665], [810, 620], [925, 588]], P.win, 6);
        glassPill(565, 580, 150, 40, 'AFTER ✓', { size: 16, color: P.win, tint: 'rgba(52,211,153,0.18)' });
        ctx.restore();

        // Save Trade Button + Click
        const clickP = seg(lt, 1.9, 2.3);
        ctx.save();
        ctx.translate(540, 895);
        const sc = 1 - Math.sin(clickP * Math.PI) * 0.06;
        ctx.scale(sc, sc);
        const bg = ctx.createLinearGradient(-425, 0, 425, 0);
        bg.addColorStop(0, P.cobalt);
        bg.addColorStop(1, P.violet);
        glassPill(-425, -46, 850, 92, 'Save Trade with Proof  →', { fill: bg, size: 28, weight: 700 });
        ctx.restore();

        // Newly Logged Trade Card Popping In Below
        if (lt > 2.15) {
          const pop = eob(seg(lt, 2.15, 2.75));
          ctx.save();
          ctx.globalAlpha = clamp(pop, 0, 1);
          ctx.translate(0, lerp(50, 0, clamp(pop, 0, 1)));
          glassCard(68, 1055, 944, 210, 36, { rimEnd: P.win });
          glassPill(110, 1110, 120, 46, 'LONG', { size: 18, color: P.win, tint: 'rgba(52,211,153,0.18)' });
          ctx.fillStyle = '#ffffff';
          ctx.font = '700 38px Inter';
          ctx.textAlign = 'left';
          ctx.fillText('NQ · Trade Logged ✓', 252, 1134);
          ctx.fillStyle = P.muted;
          ctx.font = '500 22px Inter';
          ctx.fillText('21,420 → 21,540  ·  2 Screenshots Attached', 110, 1206);
          ctx.fillStyle = P.win;
          ctx.font = '900 44px Inter';
          ctx.textAlign = 'right';
          ctx.fillText('+$420.00', 964, 1164);
          ctx.restore();
        }

        if (lt > 1.3 && lt < 2.6) {
          const cp = eio(seg(lt, 1.3, 1.9));
          drawCursor(lerp(820, 560, cp), lerp(740, 895, cp), clickP);
        }
      },
    },

    // ── SHOT 6: USAGE EXAMPLE 2 — CALENDAR HEATMAP & JOURNAL (/journal) ─────
    {
      id: 'S6', at: L(5), zoom: 0.04, note: 'Usage: Monthly Calendar Heatmap + Psychology Journal',
      draw(lt, d, t) {
        drawBackdrop(t);
        drawBrandBar(95, 'HOW TO · 02');

        // Calendar Card
        glassCard(68, 220, 944, 595, 42, { rimEnd: P.win });
        ctx.fillStyle = '#ffffff';
        ctx.font = '700 34px Inter';
        ctx.textAlign = 'left';
        ctx.fillText('Trade Calendar · Dec 2026', 114, 285);
        ctx.fillStyle = P.win;
        ctx.textAlign = 'right';
        ctx.fillText('+$2,480', 966, 285);

        const dayStates = [
          0, 1, 1, -1, 1, 0, 0,
          1, 1, 0, 1, -1, 0, 0,
          1, -1, 1, 1, 1, 0, 0,
          0, 1, 1, 1, 0, 0, 0,
        ];
        for (let i = 0; i < 28; i++) {
          const col = i % 7, row = Math.floor(i / 7);
          const cx = 114 + col * 124, cy = 340 + row * 112;
          const st = dayStates[i];
          const ap = eo(seg(lt, 0.1 + i * 0.035, 0.45 + i * 0.035));
          rr(cx, cy, 110, 96, 20);
          if (st === 1) {
            ctx.fillStyle = `rgba(52,211,153,${0.22 * ap})`;
            ctx.strokeStyle = `rgba(52,211,153,${0.48 * ap})`;
          } else if (st === -1) {
            ctx.fillStyle = `rgba(248,113,113,${0.22 * ap})`;
            ctx.strokeStyle = `rgba(248,113,113,${0.48 * ap})`;
          } else {
            ctx.fillStyle = 'rgba(255,255,255,0.04)';
            ctx.strokeStyle = 'rgba(255,255,255,0.08)';
          }
          ctx.fill();
          ctx.lineWidth = 2;
          ctx.stroke();

          ctx.fillStyle = 'rgba(255,255,255,0.55)';
          ctx.font = '600 18px Inter';
          ctx.textAlign = 'left';
          ctx.fillText(String(i + 1), cx + 14, cy + 28);
          if (st !== 0 && ap > 0.4) {
            ctx.fillStyle = st === 1 ? P.win : P.loss;
            ctx.font = '700 20px Inter';
            ctx.fillText(st === 1 ? '+$240' : '-$70', cx + 14, cy + 68);
          }
        }

        // Journal Mindset Sheet Sliding Up Below
        const jp = eob(seg(lt, 1.2, 1.85));
        ctx.save();
        ctx.globalAlpha = clamp(jp, 0, 1);
        ctx.translate(0, lerp(90, 0, clamp(jp, 0, 1)));
        glassCard(68, 855, 944, 520, 44, { rimEnd: P.primary });
        ctx.fillStyle = '#ffffff';
        ctx.font = '700 34px Inter';
        ctx.textAlign = 'left';
        ctx.fillText('Mindset Journal', 114, 922);

        glassPill(114, 968, 220, 56, '●  Disciplined', { size: 22, color: P.win, tint: 'rgba(52,211,153,0.18)' });
        glassPill(354, 968, 175, 56, 'Calm', { size: 22, color: P.primary, tint: 'rgba(170,196,255,0.16)' });
        glassPill(549, 968, 215, 56, 'No FOMO', { size: 22, color: '#ffffff' });

        ctx.textAlign = 'left';
        ctx.fillStyle = P.primary;
        ctx.font = '700 20px Inter';
        ctx.fillText('KEY LESSON LEARNED', 114, 1084);
        ctx.fillStyle = 'rgba(255,255,255,0.88)';
        ctx.font = '500 28px Inter';
        ctx.fillText('“Waited for the NY open liquidity sweep', 114, 1142);
        ctx.fillText('before entering. Zero revenge trades.”', 114, 1188);

        glassPill(114, 1255, 290, 68, '✓  Entry Saved', { size: 24, color: P.win, tint: 'rgba(52,211,153,0.16)' });
        ctx.restore();
      },
    },

    // ── SHOT 7: USAGE EXAMPLE 3 — MULTI-ACCOUNT & CSV (/accounts) ───────────
    {
      id: 'S7', at: L(6), zoom: 0.05, note: 'Usage: Multi-Account Tracking + CSV Import',
      draw(lt, d, t) {
        drawBackdrop(t);
        drawBrandBar(95, 'HOW TO · 03');

        // Summary Row
        glassCard(68, 225, 456, 200, 36);
        ctx.fillStyle = P.muted; ctx.font = '600 20px Inter'; ctx.textAlign = 'left';
        ctx.fillText('TOTAL BALANCE', 104, 280);
        ctx.fillStyle = '#ffffff'; ctx.font = '900 48px Inter';
        ctx.fillText('$164,880', 104, 354);

        glassCard(556, 225, 456, 200, 36, { rimEnd: P.win });
        ctx.fillStyle = P.muted; ctx.font = '600 20px Inter';
        ctx.fillText('FUNDED ACCOUNTS', 592, 280);
        ctx.fillStyle = P.win; ctx.font = '900 48px Inter';
        ctx.fillText('2 Active', 592, 354);

        // 3 Account Cards Staggered
        const accs = [
          { name: 'FTMO Funded 100K', type: 'Funded', bal: '$102,480.00', pnl: '+$2,480', col: P.win },
          { name: 'Apex Evaluation 50K', type: 'Challenge', bal: '$50,840.00', pnl: '+$840', col: P.primary },
          { name: 'Personal Futures', type: 'Personal', bal: '$11,560.00', pnl: '+$560', col: P.violet },
        ];
        accs.forEach((a, idx) => {
          const p = eob(seg(lt, 0.25 + idx * 0.22, 0.8 + idx * 0.22));
          const y = 470 + idx * 245;
          ctx.save();
          ctx.globalAlpha = clamp(p, 0, 1);
          ctx.translate(0, lerp(44, 0, clamp(p, 0, 1)));
          glassCard(68, y, 944, 212, 38, { rimEnd: a.col });
          ctx.fillStyle = '#ffffff'; ctx.font = '700 34px Inter'; ctx.textAlign = 'left';
          ctx.fillText(a.name, 114, y + 72);
          glassPill(114, y + 106, 175, 46, a.type, { size: 20, color: a.col });
          ctx.fillStyle = '#ffffff'; ctx.font = '700 32px Inter'; ctx.textAlign = 'right';
          ctx.fillText(a.bal, 964, y + 76);
          ctx.fillStyle = P.win; ctx.font = '700 28px Inter';
          ctx.fillText(a.pnl, 964, y + 132);
          ctx.restore();
        });

        // CSV Import Pill
        const csvP = eo(seg(lt, 1.3, 1.9));
        ctx.save();
        ctx.globalAlpha = csvP;
        glassPill(240, 1255, 600, 86, '↑  1-Click Broker CSV Import Ready', { size: 26, color: '#ffffff', tint: 'rgba(61,99,255,0.26)' });
        ctx.restore();
      },
    },

    // ── SHOT 8: CLOSING OCEAN WAVE COBALT CTA ───────────────────────────────
    {
      id: 'S8', at: L(7), zoom: 0.04, note: 'Closing Ocean Wave Cobalt CTA',
      draw(lt, d, t) {
        drawBackdrop(t);
        drawWaves(420, t);

        // Cobalt band below waves
        const g = ctx.createLinearGradient(0, 440, W, H);
        g.addColorStop(0, '#3D63FF');
        g.addColorStop(0.55, '#2c4ee0');
        g.addColorStop(1, '#4e46e5');
        ctx.fillStyle = g;
        ctx.fillRect(0, 445, W, H - 440);

        const p = eob(seg(lt, 0.15, 0.85));
        ctx.save();
        ctx.globalAlpha = clamp(p, 0, 1);
        ctx.translate(540, 860);
        ctx.scale(lerp(0.88, 1, clamp(p, 0, 1)), lerp(0.88, 1, clamp(p, 0, 1)));
        ctx.fillStyle = '#ffffff';
        ctx.font = '900 124px Inter';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.letterSpacing = '-5px';
        ctx.fillText('Ready when', 0, -70);
        ctx.fillText('you are!', 0, 68);
        ctx.letterSpacing = '0px';
        ctx.restore();

        // CTA Pill
        const bp = eob(seg(lt, 0.65, 1.25));
        ctx.save();
        ctx.translate(540, 1140);
        ctx.scale(bp, bp);
        glassPill(-230, -50, 460, 100, 'Get started free', { fill: '#ffffff', color: P.canvas, size: 32, weight: 700, align: 'left' });
        circle(180, 0, 36, P.win);
        ctx.fillStyle = P.canvas;
        ctx.font = '900 32px Inter';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('→', 180, 2);
        ctx.restore();

        // Brand footer
        ctx.fillStyle = 'rgba(255,255,255,0.85)';
        ctx.font = '700 34px Inter';
        ctx.textAlign = 'center';
        ctx.fillText('NeverMC · Trade Journal', 540, 1340);
      },
    },
  ];

  // Add subtle audio cues synced to each cut & interaction
  shots.forEach((s, i) => {
    if (i > 0) cue(s.at, 'whoosh');
  });
  cue(L(0) + 2.3, 'pop');
  cue(L(2) + 3.05, 'pop');
  cue(L(3) + 1.4, 'sparkle');
  cue(L(4) + 1.95, 'pop');
  cue(L(4) + 2.2, 'sparkle');
  cue(L(5) + 1.35, 'pop');
  cue(L(7) + 0.5, 'sparkle');

  return { shots, cues };
}
