// Playwright check: Chrome + WebKit x 12 viewports. Usage: node verify.mjs v2|v1
import { createRequire } from 'module';
const require = createRequire('/Users/akmal/.npm/_npx/705bc6b22212b352/node_modules/');
const { chromium, webkit } = require('playwright');

const mode = process.argv[2] || 'v2';
const VIEWS = [[320,568],[360,780],[375,667],[390,844],[430,932],[844,390],[768,1024],[820,1180],[1024,768],[1280,800],[1440,900],[1920,1080]];
const PAGES = mode === 'wp'
  ? ['/','/about/','/contact/','/international-patients/','/services/','/doctors/','/doctors/dr-walid/','/branches/ampang/'].map(p => 'http://localhost:8080' + p)
  : mode === 'v2'
  ? ['index.html','international.html','about.html','contact.html'].map(p => 'http://localhost:8090/prototype-v5/' + p)
  : ['/services/','/doctors/','/doctors/dr-walid/','/doctors/dr-anis/'].map(p => 'http://localhost:8080' + p);
const YT = /youtube\.com|youtube-nocookie\.com|ytimg\.com|googlevideo\.com/;
let fails = 0, runs = 0;
const notes = [];

for (const [bname, btype] of [['chrome', chromium], ['webkit', webkit]]) {
  const browser = await btype.launch();
  for (const url of PAGES) {
    for (const [w, h] of VIEWS) {
      const touch = w < 1024;
      const ctx = await browser.newContext({ viewport: { width: w, height: h }, hasTouch: touch, isMobile: touch && bname === 'chrome' });
      const page = await ctx.newPage();
      const errs = []; const yt = [];
      page.on('pageerror', e => errs.push('pageerror: ' + e.message));
      page.on('console', m => { if (m.type() === 'error') errs.push('console: ' + m.text()); });
      page.on('request', r => { if (YT.test(r.url())) yt.push(r.url()); });
      runs++;
      try {
        await page.goto(url, { waitUntil: 'load', timeout: 30000 });
        await page.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 60)); } window.scrollTo(0, document.body.scrollHeight); });
        await page.waitForTimeout(1700);
        const r = await page.evaluate((isV1) => {
          const de = document.documentElement;
          const broken = [...document.images].filter(i => i.loading !== 'lazy' || i.complete).filter(i => i.complete && i.naturalWidth === 0 && i.currentSrc).map(i => i.currentSrc);
          const hidden = [...document.querySelectorAll('[data-reveal],[data-group] > *')].filter(el => getComputedStyle(el).opacity === '0').length;
          const smallTaps = [...document.querySelectorAll('a, button')].filter(el => {
            if (el instanceof SVGElement) return false; // map pins: the branch list next to the map is the equivalent control
            if (el.closest('p, li p, blockquote') && el.closest('p') && el.closest('p').textContent.trim().length > el.textContent.trim().length + 20) return false; // running text
            const b = el.getBoundingClientRect(); const cs = getComputedStyle(el);
            if (cs.display === 'none' || cs.visibility === 'hidden' || b.width === 0) return false;
            if (el.classList.contains('skip') || el.classList.contains('screen-reader-text')) return false;
            return b.width < 24 || b.height < 24;
          }).map(el => (el.className || el.tagName) + ':' + (el.textContent || '').trim().slice(0, 20));
          let vidTop = null;
          if (isV1) { const v = document.querySelector('.vid-strip h2'); if (v) { window.scrollTo(0, 0); vidTop = v.getBoundingClientRect().top + window.scrollY; } }
          return { over: de.scrollWidth - de.clientWidth, broken, hidden, smallTaps: [...new Set(smallTaps)].slice(0, 6), vidTop };
        }, mode !== 'v2');
        const bad = [];
        if (r.over > 0) bad.push('overflow ' + r.over + 'px');
        if (errs.length) bad.push(errs.slice(0, 3).join(' | '));
        if (r.broken.length) bad.push('broken ' + r.broken.join(','));
        if (r.hidden) bad.push('hidden-after-scroll ' + r.hidden);
        if (touch && r.smallTaps.length) bad.push('small taps ' + r.smallTaps.join('; '));
        if ((mode === 'v1' || mode === 'wp') && yt.length) bad.push('youtube requests ' + yt.length);
        if ((mode === 'v1' || mode === 'wp') && url.endsWith('/services/') && h >= 768 && r.vidTop !== null && r.vidTop > h) bad.push('video heading below first viewport at ' + Math.round(r.vidTop));
        if (bad.length) { fails++; notes.push(`${bname} ${w}x${h} ${url.replace(/^https?:\/\/[^/]+/, '')}: ${bad.join(' || ')}`); }
      } catch (e) { fails++; notes.push(`${bname} ${w}x${h} ${url}: ${e.message.split('\n')[0]}`); }
      await ctx.close();
    }
  }
  await browser.close();
}
// Reduced motion pass (Chrome, 390 and 1280).
{
  const browser = await chromium.launch();
  for (const url of PAGES) for (const [w, h] of [[390, 844], [1280, 800]]) {
    const ctx = await browser.newContext({ viewport: { width: w, height: h }, reducedMotion: 'reduce' });
    const page = await ctx.newPage(); runs++;
    await page.goto(url, { waitUntil: 'load' });
    const hidden = await page.evaluate(() => [...document.querySelectorAll('[data-reveal],[data-group] > *,[data-rise]')].filter(el => getComputedStyle(el).opacity === '0').length);
    const vids = await page.evaluate(() => [...document.querySelectorAll('video')].filter(v => v.currentSrc).length);
    if (hidden || vids) { fails++; notes.push(`reduced-motion ${w}x${h} ${url}: hidden ${hidden}, videos loading ${vids}`); }
    await ctx.close();
  }
  await browser.close();
}
console.log(`${mode}: ${runs} runs, ${fails} with problems`);
for (const n of notes) console.log(' - ' + n);
