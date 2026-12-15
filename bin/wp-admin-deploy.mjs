// Live deploy of walid-child 1.0.0 + walid-cpts 0.3.0 through wp-admin, in the Chrome window Akmal logged in to.
// Usage: node deploy.mjs preflight | archive | plugin | theme | permalinks | import
// Each step checks its own result and stops on anything unexpected. Screenshots go to ~/walid-gen-originals/deploy/.
import { createRequire } from 'module';
import fs from 'fs';
const require = createRequire('/Users/akmal/.npm/_npx/705bc6b22212b352/node_modules/');
const { chromium } = require('playwright');

const SITE = 'https://poliklinikdrwalid.com';
const DIST = '/Users/akmal/walid-website/dist/';
const SHOTS = '/Users/akmal/walid-gen-originals/deploy/';
fs.mkdirSync(SHOTS, { recursive: true });
const step = process.argv[2];

const browser = await chromium.connectOverCDP('http://127.0.0.1:9333');
const ctx = browser.contexts()[0];
const page = await ctx.newPage();
const shot = async (n) => page.screenshot({ path: `${SHOTS}${Date.now()}-${n}.png`, fullPage: true });
const text = async () => (await page.locator('#wpbody-content').innerText().catch(() => '')).replace(/\s+/g, ' ');
const fail = async (msg) => { await shot('FAIL-' + step); console.log('FAIL: ' + msg); await page.close(); process.exit(1); };

async function admin(path) {
  await page.goto(SITE + '/wp-admin/' + path, { waitUntil: 'domcontentloaded', timeout: 60000 });
  if (/wp-login\.php/.test(page.url())) await fail('not logged in to wp-admin');
}

async function uploadZip(kind, file, expectReplace) {
  await admin(kind === 'theme' ? 'theme-install.php?upload' : 'plugin-install.php?tab=upload');
  if (kind === 'theme') {
    const toggle = page.locator('.upload-view-toggle').first();
    if (await toggle.isVisible().catch(() => false) && !(await page.locator('#install-theme-submit').isVisible())) await toggle.click();
  } else {
    const toggle = page.locator('.upload-view-toggle').first();
    if (await toggle.isVisible().catch(() => false) && !(await page.locator('#install-plugin-submit').isVisible())) await toggle.click();
  }
  const input = page.locator(kind === 'theme' ? '#themezip' : '#pluginzip');
  await input.setInputFiles(DIST + file);
  await Promise.all([page.waitForLoadState('domcontentloaded', { timeout: 180000 }), page.locator(kind === 'theme' ? '#install-theme-submit' : '#install-plugin-submit').click()]);
  await page.waitForTimeout(1500);
  let t = await text();
  const replace = page.locator('a.update-from-upload-overwrite');
  if (await replace.count()) {
    if (!expectReplace) await fail(`${file}: WordPress offers to replace an existing ${kind}, which was not expected`);
    const summary = t.slice(0, 600);
    console.log('compare table: ' + summary);
    const href = await replace.first().getAttribute('href');
    await page.goto(new URL(href, page.url()).href, { waitUntil: 'domcontentloaded', timeout: 240000 });
    await page.locator('#wpbody-content').getByText(/updated successfully|installed successfully|could not|error/i).first().waitFor({ timeout: 240000 }).catch(() => {});
    await page.waitForTimeout(1500);
    t = await text();
  } else if (expectReplace) {
    await fail(`${file}: no "Replace" option; the ${kind} folder name may not match the installed one. Text: ${t.slice(0, 400)}`);
  }
  await shot(step);
  if (!/(installed successfully|updated successfully)/i.test(t)) await fail(`${file}: no success message. Text: ${t.slice(-700)}`);
  console.log(`OK ${file}: ${t.match(/[^.]*successfully[^.]*\./i)?.[0] || 'success'}`);
}

if (step === 'preflight') {
  await admin('themes.php');
  const themes = await page.evaluate(() => [...document.querySelectorAll('.theme')].map(t => (t.classList.contains('active') ? 'ACTIVE ' : '') + (t.querySelector('.theme-name')?.innerText || '').replace(/\s+/g, ' ').trim()));
  console.log('themes:', themes.join(' | '));
  await admin('plugins.php');
  const plugins = await page.evaluate(() => [...document.querySelectorAll('#the-list tr[data-slug]')].map(r => `${r.classList.contains('active') ? 'ACTIVE' : 'inactive'} ${r.dataset.slug} ${(r.querySelector('.plugin-version-author-uri')?.innerText || '').split('|')[0].trim()}`));
  console.log('plugins:', plugins.join(' | '));
  await shot('preflight');
} else if (step === 'archive') {
  await uploadZip('theme', 'walid-child-v1-archive.zip', false);
} else if (step === 'plugin') {
  await uploadZip('plugin', 'walid-cpts-0.3.0.zip', true);
} else if (step === 'theme') {
  await uploadZip('theme', 'walid-child-1.0.0.zip', true);
} else if (step === 'theme-v1') {
  await uploadZip('theme', 'walid-child-0.5.0.zip', true);
} else if (step === 'theme-052') {
  await uploadZip('theme', 'walid-child-0.5.2.zip', true);
} else if (step === 'permalinks') {
  await admin('options-permalink.php');
  await Promise.all([page.waitForLoadState('domcontentloaded'), page.locator('#submit').click()]);
  const t = await text();
  await shot(step);
  if (!/updated|saved/i.test(t)) await fail('no confirmation after saving permalinks');
  console.log('OK permalinks saved');
} else if (step === 'import') {
  await admin('tools.php?page=walid-content');
  const before = await text();
  console.log('plan: ' + before.slice(0, 700));
  const btn = page.locator('form input[name="submit"][type="submit"]').first();
  if (await btn.isDisabled()) { console.log('OK nothing to import'); }
  else {
    await Promise.all([page.waitForLoadState('domcontentloaded', { timeout: 180000 }), btn.click()]);
    await page.waitForTimeout(1000);
    console.log('result: ' + (await text()).slice(0, 700));
  }
  await shot(step);
} else {
  console.log('unknown step');
}
await page.close();
process.exit(0);
