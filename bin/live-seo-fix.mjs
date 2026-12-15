// Owner-approved SEO settings in wp-admin, in the Chrome window Akmal logged in to (CDP 9333).
// Usage: node live-seo-fix.mjs reading | general | menus
import { createRequire } from 'module';
import fs from 'fs';
const require = createRequire('/Users/akmal/.npm/_npx/705bc6b22212b352/node_modules/');
const { chromium } = require('playwright');

const SITE = 'https://poliklinikdrwalid.com';
const SHOTS = '/Users/akmal/walid-gen-originals/deploy/';
fs.mkdirSync(SHOTS, { recursive: true });
const step = process.argv[2];

const browser = await chromium.connectOverCDP('http://127.0.0.1:9333');
const ctx = browser.contexts()[0];
const page = await ctx.newPage();
const shot = async (n) => page.screenshot({ path: `${SHOTS}${Date.now()}-${n}.png`, fullPage: true });
const text = async () => (await page.locator('#wpbody-content').innerText().catch(() => '')).replace(/\s+/g, ' ');
const fail = async (msg) => { await shot('FAIL-' + step); console.log('FAIL: ' + msg); await page.close(); process.exit(1); };

async function admin(p) {
  await page.goto(SITE + '/wp-admin/' + p, { waitUntil: 'domcontentloaded', timeout: 60000 });
  if (/wp-login\.php/.test(page.url())) await fail('not logged in to wp-admin');
}

if (step === 'reading') {
  await admin('options-reading.php');
  const box = page.locator('#blog_public');
  if (!(await box.count())) await fail('blog_public checkbox not found');
  if (await box.isChecked()) {
    await box.uncheck();
    await Promise.all([page.waitForLoadState('domcontentloaded'), page.locator('#submit').click()]);
  }
  await admin('options-reading.php');
  const still = await page.locator('#blog_public').isChecked();
  await shot(step);
  if (still) await fail('blog_public is still checked after save');
  console.log('OK blog_public is unchecked (search engines allowed)');
} else if (step === 'general') {
  await admin('options-general.php');
  const name = 'Poliklinik Walid';
  const tagline = 'Minor Surgery, Aesthetics & Women\'s Health';
  await page.locator('#blogname').fill(name);
  await page.locator('#blogdescription').fill(tagline);
  await Promise.all([page.waitForLoadState('domcontentloaded'), page.locator('#submit').click()]);
  await admin('options-general.php');
  const gotName = await page.locator('#blogname').inputValue();
  const gotTag = await page.locator('#blogdescription').inputValue();
  await shot(step);
  if (gotName !== name || gotTag !== tagline) await fail(`values after save: ${gotName} | ${gotTag}`);
  console.log(`OK site title "${gotName}", tagline "${gotTag}"`);
} else if (step === 'menus') {
  await admin('admin.php?page=surerank');
  const menus = await page.evaluate(() => [...document.querySelectorAll('#adminmenu a')].map(a => `${(a.innerText || '').replace(/\s+/g, ' ').trim()} -> ${a.getAttribute('href')}`).filter(s => /surerank|rank|seo/i.test(s)));
  console.log('menus:\n' + menus.join('\n'));
  await shot(step);
} else {
  console.log('unknown step');
}
await page.close();
process.exit(0);
