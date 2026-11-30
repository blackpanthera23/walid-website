---
inclusion: always
---

# Poliklinik Walid Website — Project Context (steering)

> This steering file auto-loads every session in Kiro (IDE or Web). It is the shared brain for
> ALL agents (Kiro IDE, Kiro Web, OMP). Read it first. Full detail lives in `/docs` and
> `project-context.md`. If anything here conflicts with `docs/00-project-brief.md`, the brief wins.

## What we're building
A **corporate healthcare-group website** for **Poliklinik Walid** (Walid Healthcare Group Sdn.
Bhd., reg **1466692-A**): surgeon-led day-care **minor surgery** (hero), with rising pillars in
**aesthetics** and **antenatal/women's health** (specialist Dr Anis), plus general practice
across a 6-branch network. Replaces the placeholder at `poliklinikdrwalid.com`.

## Non-negotiable decisions
- **Tone:** corporate, premium-accessible, smart-value. Scale/proof first, not anxious-clinic.
- **Language:** English-only at launch; architected for multilingual (MS/AR) later. Do NOT add
  translation plugins now, but keep strings translatable + field-based content.
- **Conversion:** WhatsApp ONLY (general 014-252 1684 · minor-surgery 017-549 7593). No forms/booking.
- **Brand color:** deep royal **navy `#232B8F`** (from the real logo) + **gold `#C9A227`** accent
  + **green `#1E8E66`** for CTAs + WhatsApp green `#25D366`. Fonts: **Fraunces** (headings) + **Inter** (body).
- **Copy rules:** NO em-dashes. Avoid the "not a..., not a..." construction.
- **REMOVED (do not reintroduce):** care-path motif, emergency bar, 3-step process, pervasive
  medical disclaimers. Compliance lives in the footer + one "About/Governance" page only.
- **Build stack:** WordPress + **Astra** parent theme + **Gutenberg** blocks + a **child theme**
  (custom CPTs/CSS/templates) + **ACF**. NO page builder (Elementor/Divi).

## Content model (CPTs — see docs/05)
- **Branch** (×6): region = Central (Klang Valley) / North (Penang-Kedah) / Other (Perak);
  "provides minor surgery" toggle. Minor surgery hubs: Ampang (Central); Jalan Baru/Seberang
  Perai, Tasek Gelugor, Sungai Petani (North). Others = general practice.
- **Service**: pillar (Minor Surgery=hero / Aesthetics / Antenatal / Pillar-4-TBD / General) +
  pillar-weight + lead-specialist relationship.
- **Doctor**: lead-specialist-for relationship (Dr Anis → Antenatal). Display pattern =
  EXPERTISE FIRST, figure as proof.
- **Review**: curated Google reviews (stat + quotes). Needs permission before publishing.

## Proof assets (lead differentiator — owner-confirmed, verify counts before publishing)
TikTok 561K · Facebook 119K · Instagram 30.8K · Google 4.9 from 1,098 reviews.

## Where we are (update this as work progresses)
> **CURRENT LIVE STATE (30 Nov 2026): v1, theme walid-child 0.5.0. v2 was deployed and rolled back the same day at Akmal's request; it is saved on git branch `v2` / tag `v2-live-2026-11-30`. Do not redeploy v2 unless Akmal asks. Full story: `/Users/akmal/walid-website/HANDOFF.md` ("READ FIRST") and the last bullet of this list.**

- ✅ Strategy docs `docs/00`–`docs/12` + homepage wireframe (approved).
- ✅ Prototypes: `/prototype` (Concept A) + `/prototype-v2` (Concept B, calm/airy).
- ✅ WordPress build COMPLETE + verified locally via Docker (`docs/DEV.md`). `walid-child` theme +
  navy `theme.json`/Astra palette; CPT plugin `walid-cpts` (Branch/Service/Doctor/Review) +
  Region/Pillar taxonomies + ACF local-JSON; `front-page.php` (all homepage sections, CPT-driven
  with draft fallback) + `single-branch/service/doctor.php` + archives; About/Governance,
  International Patients, Contact pages; primary nav; context-routed WhatsApp + brand footer;
  premium services list; per-branch reviews; Google Places integration (awaits key); SEO/schema
  (MedicalClinic per branch, Org aggregateRating); a11y + perf pass; motion; placeholders; block
  patterns; sample seeder (`bin/`); deploy guide (`docs/DEPLOY.md`). Runs at `http://localhost:8080`.
- ✅ Concept AB "Prototype 3" built at `/prototype-v3/` (per `docs/13`): Concept B's calm/airy look
  + Concept A's substance; premium footer (CTA band, social buttons with counts, two-column bottom).
- ✅ **DECISION (owner): Concept AB is the chosen direction for the WHOLE website.** Not just the
  homepage — align all pages (archives, singles, About/Contact/International) to the AB aesthetic:
  airy whitespace, organic rounded panels + floating accent dots, smooth rounded cards, calmer
  motion, navy+gold. Reuse `/prototype-v3` as the visual reference.
- ✅ AB PORTED LIVE: `homepage.css` rewritten to the AB/Prototype 3 look (organic hero panel +
  floating dots, airy whitespace, smooth cards); `front-page.php` hero wrapped in the panel.
  Archive cards adopted the premium card craft (light + a dark navy FEATURED variant for the
  hero service), inspired by the "Deep Blue Nights" card MINUS e-commerce (no cart/price/scarcity).
  Service single has a styled procedures grid + animated donut stat charts.
- ✅ Inner single/page templates aligned to AB (airy spacing, organic photo panels).
- ✅ Per-treatment **Procedure** pages (CPT + single-procedure.php, AB look); Xanthelasma seeded.
  Service `/services/` list shows `Name | explainer` one-liners. Service single has procedures
  grid + donut stat charts.
- ✅ DEPLOYED LIVE on **poliklinikdrwalid.com** (IONOS Managed WP). Parent theme switched
  **Kadence → Astra** (host has Astra; we use zero Kadence APIs, so the look is unchanged; all
  design lives in the child theme). walid-child + walid-cpts active; ACF + 5 field groups synced.
- ✅ CONCEPT 4 PORTED TO WORDPRESS (2 Nov, theme 0.4.0, local only, NOT deployed): `front-page.php` now renders the
  Concept 4 homepage using `assets/css/home.css` (all classes `wh-` prefixed) + `assets/js/home.js` +
  `template-parts/home-map.php`. Data-driven: `walid_stats()`, branches by region, permitted reviews (sample quotes
  only under WP_DEBUG), WhatsApp routing; specialist band renders only with a real doctor photo. Old `homepage.css`
  and the site-wide `motion.css/js` are NOT loaded on the front page. Deploy list: `docs/DEPLOY-BATCH-HOME-V4.md`.
- Earlier prototype note: Concept 4 "editorial" prototype at `/prototype-v4/` (served on :8090, homepage only). Different layout language from AB: arch hero frame, light Fraunces headlines, "who we are" + counters,
  "The Walid standard" (4 commitments, deliberately NOT numbered steps), icon tile services grid (pillar accents,
  WhatsApp stays green), CTA banner, reviews marquee, real-geometry branch map (Natural Earth 50m, public domain),
  dark footer. Full motion set, reduced-motion safe. Uses sample review quotes (flagged "Sample") and the neutral
  waiting-room still; hero VIDEO stays off per the settled decision. Awaiting owner pick before any port to WP.
- ✅ MOTION SYSTEM (2 Nov): `assets/css/motion.css` + `assets/js/motion.js` (+ `walid_motion_flag()` head
  script in functions.php). CSS/JS only, no libraries, no AI media. Word-by-word hero headline and
  sequenced hero text (home, service, procedure), scroll reveals for headings/CTAs, true card stagger,
  procedure step connectors that draw, scroll progress bar, header depth, button sweep, FAQ smooth open,
  WhatsApp FAB entrance, subtle scroll-driven parallax, page crossfade (progressive). Fully gated by
  `prefers-reduced-motion`; auto-falls back to visible content if JS fails. Verified in headless Chrome
  (home, service, procedure, reduced-motion, scroll-to-bottom). Not yet checked on real touch devices or Safari.
- ✅ Robustness: ACF safety shim (no white screen if ACF off); proof stats centralized in
  `walid_stats()` (helpers.php) and marked owner-confirmed in docs/08.
- ✅ LIVE CONFIG DONE (31 Oct, OMP via wp-admin UI since no SSH): About + International Patients
  pages created with templates, Contact template set, Primary 7-item menu assigned (Astra uses
  `primary`/`mobile_menu`, NOT `menu-1`), rewrites flushed. `/about/` + `/international-patients/`
  verified 200. Extendify plugin deactivated (it auto-opened a modal that blocked the page editor).
  Note: `wp eval-file finish-setup.php` is NOT runnable on this host (no SSH) — use wp-admin UI;
  the script now uses correct Astra menu keys for any future host.
- ⬜ THEN: real content via `docs/CONTENT-CHECKLIST.md` + official logo + Google key + launch.
  Still live but UNVERIFIED-flagged: 561K/119K/4.9-1,098 stats (owner-confirmed per docs/08) and
  `[confirm ...]` placeholder lines on About/International (owner to replace with real copy).
  Rollback: Astra is intact (Appearance → Themes → Astra). Updating guide: `docs/UPDATING.md`.

- ✅ WHATSAPP CLICK TRACKING (10 Nov, local only, NOT deployed): `inc/wa-tracking.php` + `assets/js/wa-track.js`.
  First-party counters (line, placement, page path), no cookies/PII; report at wp-admin Tools > WhatsApp clicks;
  also fires `walid_wa_click` to dataLayer/gtag if present. Deploy: add those 2 files + functions.php require.
- ✅ CREDIT LEDGER: log every paid-gen spend (Higgsfield/Magnific) in `docs/CREDIT-LEDGER.csv`. Never put patient
  data (Remedi exports) in prompts, mem0, the repo or the site; only aggregate stats are public.

- ✅ THEME 0.4.7 LIVE + CONTENT IMPORTED (16 Nov, verified). Full handoff: `HANDOFF.md`. Deploy = theme-zip upload in
  wp-admin (HANDOFF.md section 9). Live has 6 branches, 16 services, 2 doctors, 1 procedure, 10 Google reviews
  (Tools > Walid content imports missing posts only; Undo trashes what it created). Local 8080 now runs on ASTRA like live (Kadence inactive); `inc/parent-compat.php`
  forces the brand palette, a solid header and Astra's full-width layout over parent DB settings. Includes everything above plus
  International section on the homepage (32-country flag strip, self-hosted flags in `assets/img/flags/`), owner-supplied
  stock photos in `assets/img/photos/` (home hero, "Talk to us" banner, International section + page, Minor Surgery hero;
  all labelled "illustrative image"), service/branch heroes no longer show the placeholder SVG label, inner-page h1-h3
  navy and small gold text darkened for WCAG contrast, parent footer credit removed, "See it explained" YouTube strip.
  One supplied photo was NOT used: it is tagged AI-generated (IPTC trainedAlgorithmicMedia), which breaks the
  no-fake-clinic-imagery rule.
- ✅ REAL CLINIC INTERIORS (28 Nov, theme 0.4.9, local only, NOT committed/deployed): 6 owner photos from the Drive
  "WEBSITE" folder in `assets/img/clinic/interior-1..6.webp`; `walid_clinic_interior()` (helpers.php) is the fallback
  for branch heroes + branch archive cards (one per branch by post ID, empty alt, not tied to a real branch). Not used
  from that folder: the 2 suit "portraits" (look AI-rendered, unconfirmed), procedure/specimen + patient/child photos
  (graphic / no consent), Malay promo flyers, event photos. Shopfronts wait on the owner naming each branch.
- ✅ CONCEPT 5 = "v2" PROTOTYPE (28 Nov, static, `/prototype-v5/` on :8090; v1 = the current WP theme, untouched).
  Layout after chenangclinic.com: full-bleed hero with navy wave + gold sliver, proof bar, About card, Promotions
  carousel, Our doctors cards, photo service grid with WhatsApp pills, 2-col branch cards, community photo strip,
  photo CTA band, 4-col footer + navy bar. Headings are Inter Bold (no Fraunces) to read differently from v1: owner to
  confirm. Uses the owner's Drive photos: suit portraits as Dr Walid / Dr Anis cut-outs (owner asked for them after I
  flagged they look AI-rendered), 5 Malay promo posters (dated Nov-Dec 2026, carry branch phone numbers and prices),
  5 community-event photos (Feb 2025, Taman Nirwana), real interiors for service cards. Shopfronts named from signage:
  Ampang = sign "017-224 8275", Jalan Baru = banner "Cawangan Jalan Baru Prai" + Walid physio centre above,
  Tasek Gelugor = sign "017-432 9173". Sungai Petani, Kuala Kangsar, Parit Buntar show generic interiors until named.
  Asset build script: /tmp only (sources live in ~/Downloads/WEBSITE , trailing space). Not committed, not ported.
  v2 round 2 (owner: "beautiful"): made less like the reference (Walid arch + gold line instead of the wave, left
  kicker headings, pillar colours, quieter card CTAs, navy footer with contact band) and added v1 features: The Walid
  standard, real permitted Google reviews (from inc/content-data.php), real-geometry branch map linked to the list,
  dark International band with 32-flag strip, plus `prototype-v5/international.html` (first v2 inner page).
  Responsive verified with Playwright Chrome + WebKit at 12 sizes (320 to 1920, phone landscape, iPads): no overflow,
  no JS errors. Playwright WebKit is cached at ~/Library/Caches/ms-playwright/webkit-2388 (playwright 1.65.1 in
  ~/.npm/_npx/705bc6b22212b352). Not yet in v2: "See it explained" video strip, service/branch/doctor pages.
- ✅ SPEC `v2-about-contact-and-fixes` (29 Nov, `.kiro/specs/v2-about-contact-and-fixes/`). **BRANCH COUNT IS 6**
  (Akmal, 28 Nov): Ampang (HQ), Jalan Baru, Tasek Gelugor, Sungai Petani (minor surgery), Parit Buntar, Kuala Kangsar
  (GP). The company profile still says 7 (incl. Simpang Ampat): owner to confirm. "18 doctors" / "20+ panels" pending.
  Theme **0.5.0** (local only, NOT committed/deployed; manifest `docs/DEPLOY-BATCH-0.5.0.md`): /services video strip at
  the top; /doctors photo cards + profile hero via `walid_doctor_photo()` (wp-admin photo > `assets/img/team/<slug>.webp`
  > placeholder); homepage branch figure = published branches (`walid_branch_count()`); branch review cards via
  `template-parts/review-card.php` with initials avatars, and the Places feed keeps reviewer photo/profile/review link
  per Google policy (`walid_parse_google_place()`, fixture filter `walid_google_place_fixture`, docs/GOOGLE-REVIEWS.md);
  floating WhatsApp button style restored in brand.css (it was unstyled on every page since homepage.css stopped loading).
  v2: new `about.html` + `contact.html` (all 6 branch addresses from the company profile), nav/footer link About and
  Contact on all 4 pages, initials avatars on reviews. Company profile facts: `docs/15-company-profile-facts.md`
  (OCR via macOS Vision; it names CEO Dr Mohd Fareez Hairi and "Dr Ruwaida Anis" (O&G), not Dr Walid: owner to confirm).
  Higgsfield (CLI, Starter): batch A approved ("a goo"), 6 abstract wave plates on nano_banana_pro 2k, 12 credits
  (246 -> 234), logged in docs/CREDIT-LEDGER.csv. Wired: about-a1 / contact-a1 (v2 hero slot-plate) and doctors-a1
  (v1 /doctors header); a2 files are alternatives. Originals in ~/walid-gen-originals/2026-11-29/. 5s loops cost 5 to
  7.5 cr; approval gate per batch still applies. GOTCHA: the image read/artifact tools only see a newly created image
  file after a short delay (a minute or two); retry instead of assuming the file is missing.
  Akmal (29 Nov): "v2 can push to poliklinikdrwalid.com" = port v2 into WordPress and deploy; v1 to be archived.
- ✅ V1 ARCHIVED (29 Nov): git tag `v1-final` (theme 0.5.0, pushed to GitHub), `dist/walid-child-0.5.0.zip`, and
  `dist/walid-child-v1-archive.zip` (folder walid-child-v1, "Walid Child v1 (archive)") to install INACTIVE on live
  for one-click rollback. dist/ is gitignored: copy the zips to the client Google Drive.
- ⏪ (ROLLED BACK 30 Nov, see the last bullet; v2 lives on git branch `v2`) V2 PORTED TO WORDPRESS = theme **1.0.0** + walid-cpts **0.3.0** (spec `.kiro/specs/v2-wordpress-port/`, local,
  deploy steps `docs/DEPLOY-BATCH-1.0.0-V2.md`). `inc/v2.php`: homepage + International + About + Contact are full v2
  documents (`walid_v2_open()/close()`, assets/v2/v2.css + v2.js only; Astra, v1 CSS and theme.json global styles
  dequeued). Every other page keeps the v1 layout but gets the v2 header/footer/fab via astra_header/astra_footer,
  styled by `assets/v2/chrome.css` (generated by `bin/build-v2-chrome.py`, all rules under `.v2c`, display:contents
  wrapper so the header still sticks). Templates are GENERATED from prototype-v5 by `bin/build-v2-templates.py`
  (edit the prototype, re-run, re-check). New Promotion post type (wp-admin > Promotions: poster, subtitle, line,
  message, end date; hides after end date); importer adds the 5 current posters. Doctor/panel counts removed.
  Astra scroll-to-top disabled (it clashed with the fab and threw a JS error once its markup was emptied).
  Step 2 (later): restyle services/branches/doctors/procedures in v2; wrap v2 template copy for translation.
- ⏪ (WAS LIVE 30 Nov 2026 for one day, then rolled back) V2 deployed by Kiro through wp-admin in a Chrome window Akmal logged in to (CDP-driven
  Playwright, no passwords handled). Order: Tools > Export content backup (~/walid-gen-originals/deploy/
  live-content-before-1.0.0.xml, 186 items) -> v1 archive theme installed INACTIVE -> walid-cpts 0.3.0 -> walid-child
  1.0.0 (Replace installed) -> Permalinks saved -> Tools > Walid content import (5 promotions). Live checks: 9 pages
  200, no PHP messages; 6 branches, 5 promos, 4 reviews, 1,130 reviews. IONOS panel backup was NOT confirmed by
  Akmal before the deploy. Live plugins include LatePoint (booking), SureForms, SureCookie, SureRank, Jetpack:
  none are used by the v2 templates (WhatsApp-only). Release zips were first tested on a clean install
  (bin/clean-install-test.sh, port 8095). GOTCHA for wp-admin automation: the theme upload form is hidden until
  "Upload Theme" (.upload-view-toggle) is clicked, and "Replace installed with uploaded" must be followed by a wait
  for the "updated successfully" text (a plain load wait returns too early).

## Build workflow (Kiro IDE)
- Local WP runs via Docker (`docs/DEV.md`). Spec drives the build:
  `.kiro/specs/wordpress-build/` (requirements → design → tasks). ALL 10 tasks done + verified.
- `.kiro/steering/build-conventions.md` loads when editing code (PHP/CSS/JSON).
- To see it: `docker compose up -d` then open http://localhost:8080.

## Ground truth / gotchas
- The `/prototype` is the visual + build SPEC. CSS variables map 1:1 to the Astra Global Palette.
- Logo: `/prototype/assets/logo.svg` is a faithful recreation. Swap for the official file when supplied.
- A prior build left EMPTY social `href`s — every social icon MUST link. Don't repeat.
- Reg number confirmed **1466692-A** (ops repo wrongly had 1476692-A).
- Open confirmations (owner): Dr Anis exact credential · the 4th pillar · aesthetics launch scope ·
  named-review permissions · official logo file + exact hex · all 6 branch details.

## For any agent picking this up
1. Read `docs/00-project-brief.md`, then this file, then `project-context.md`.
2. Keep the repo as the source of truth — write decisions into `/docs`, not just chat.
3. Update the "Where we are" section above and `README.md` status table on meaningful progress.
4. Respect the copy rules and the removed-items list in every piece of content.

- ⏪ **LIVE ROLLED BACK TO V1 (30 Nov 2026, Akmal: "revert to v1, save v2 in github").** poliklinikdrwalid.com runs theme
  **0.5.0** (v1-final) again, installed with Replace installed (same folder, so menus and pages unchanged); plugin
  walid-cpts stays 0.3.0 (adds the unused Promotion type; 5 imported promotions remain hidden in the database); the
  inactive "Walid Child v1 (archive)" theme is still installed. v2 is SAVED: git branch `v2`, tag `v2-live-2026-11-30`
  (theme 1.0.0 + prototype-v5 + specs). `main` theme folder = v1-final (revert commit; prototype-v5, docs and specs
  stay). To bring v2 back: `git checkout v2`, build `git archive --format=zip --prefix=walid-child/ HEAD:wp-content/themes/walid-child`,
  upload with Replace installed, Settings > Permalinks > Save. Reason for the rollback was not stated.
