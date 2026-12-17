# Poliklinik Walid website: full handoff

> ## READ FIRST: what happened on 28 to 30 Nov 2026 (state as of 30 Nov 2026)
> **Live site = v1, theme `walid-child` 0.5.0, plugin `walid-cpts` 0.3.0.** A v2 redesign was built, deployed and then
> **rolled back the same day at Akmal's request (reason not stated).** Do NOT redeploy v2 unless Akmal asks.
>
> **Timeline**
> | Date | What | Where it is saved |
> |---|---|---|
> | 28 to 29 Nov | v2 prototype (`/prototype-v5/`: homepage, International, About, Contact) built and approved by Akmal | `/Users/akmal/walid-website/prototype-v5/` (on `main`) |
> | 29 Nov | Theme 0.5.0 (v1 fixes): video strip at the top of /services, doctor photo cards, branch count 6 (published branches), Google review attribution, initials avatars, /doctors header plate, 0.4.8 and 0.4.9 work. Spec `.kiro/specs/v2-about-contact-and-fixes/` | tag `v1-final`; zip `/Users/akmal/walid-website/dist/walid-child-0.5.0.zip` |
> | 29 Nov | Company profile (33 pages) read with macOS Vision OCR into a fact sheet; Higgsfield spent 12 credits (234 left) on 6 abstract plates | `/Users/akmal/walid-website/docs/15-company-profile-facts.md`, `/Users/akmal/walid-website/docs/CREDIT-LEDGER.csv` |
> | 29 to 30 Nov | v2 ported into WordPress as theme 1.0.0 + plugin 0.3.0 (spec `.kiro/specs/v2-wordpress-port/`), tested on a clean install, **deployed live 30 Nov** through wp-admin | branch `v2`, tag `v2-live-2026-11-30`, zip `/Users/akmal/walid-website/dist/walid-child-1.0.0.zip` |
> | 30 Nov | **Akmal: "revert to v1, save v2 in GitHub".** Live theme replaced with 0.5.0 (Replace installed, same folder, so menus and pages unchanged). `main` theme files reverted by commit `1171440`; prototype, docs and specs stay on `main` | this file, `.kiro/steering/project-context.md` |
>
> **Live state now (verified 30 Nov):** 9 pages return 200, no PHP messages, no v2 assets loaded. The inactive theme
> "Walid Child v1 (archive)" is still installed (can be deleted). The plugin stays at 0.3.0; its Promotion post type is
> unused by v1 and 5 imported promotions sit hidden in the database. Local content backup taken before the v2 deploy:
> `/Users/akmal/walid-gen-originals/deploy/live-content-before-1.0.0.xml` (186 items). **An IONOS panel backup was never
> confirmed by Akmal: ask for one.**
>
> **Bring v2 back (only if Akmal asks):** `git checkout v2`; `git archive --format=zip --prefix=walid-child/ -o dist/walid-child-1.0.0.zip HEAD:wp-content/themes/walid-child`;
> upload with Replace installed; Settings > Permalinks > Save; Tools > Walid content > Import. Full steps:
> `/Users/akmal/walid-website/docs/DEPLOY-BATCH-1.0.0-V2.md`.
>
> **Rules for any agent:** stage only your own files by path (never `git add -A`); `.kiro/settings/mcp.json` and
> `wp-content/themes/walid-child/assets/proc/` stay untracked; every paid generation needs Akmal's explicit "ok go"
> with a credit cap; no AI people or clinic scenes; copy rules above; the agent has no IONOS login: deploys are done
> in a Chrome window Akmal logs in to (`/Users/akmal/walid-website/bin/wp-admin-deploy.mjs`, steps `preflight`,
> `archive`, `plugin`, `theme`, `theme-v1`, `permalinks`, `import`; delete the Chrome profile folder afterwards).
> Browser checks: `/Users/akmal/walid-website/bin/browser-matrix.mjs` (Playwright path inside is specific to this Mac).
>
> **Open items:** Docker Desktop stopped responding on 30 Nov (restart it before using http://localhost:8080); the
> clean-install test of the v1 zip did not run; `dist/` zips are not in git (copy to the client Google Drive); owner
> confirmations: Simpang Ampat (company profile says 7 branches, site says 6), leadership names (profile names CEO
> Dr Mohd Fareez Hairi and "Dr Ruwaida Anis"), "18 doctors" and "20+ panels", event-photo consent, promotion end dates.


**Older status (17 Nov 2026, superseded by the block above):** **Live:** https://poliklinikdrwalid.com runs theme **walid-child 0.4.7** (commit `f3e4fce`)
on **Astra 4.14.3**, deployed 16 Nov 2026 and verified, with content imported. **Repo `main` is at 0.4.8** (doctor portraits in the homepage "Talk to us" card), built as `dist/walid-child-0.4.8.zip` but **not yet uploaded to live**. **Repo:** `github.com/blackpanthera23/walid-website`, branch `main`.

This is the single entry point for anyone (person or agent) taking over the site. It replaces `HANDOFF-OMP.md`
and the `docs/DEPLOY-BATCH-*.md` manifests, which describe older states. Deeper detail lives in the files
listed in section 14.

---

## 1. What the site is

A corporate website for **Poliklinik Walid** (Walid Healthcare Group Sdn. Bhd., reg. **1466692-A**), a Malaysian
group of 6 clinics. Surgeon-led day-care **minor surgery** is the lead service, with **aesthetics** and
**antenatal / women's health** (led by Dr Anis) as growing pillars, plus general practice across the network.

Non-negotiables (full list in `.kiro/steering/project-context.md` and `docs/00-project-brief.md`):

| Rule | Detail |
|---|---|
| Conversion | **WhatsApp only.** General 014-252 1684, minor surgery 017-549 7593. No forms, no online booking. |
| Language | English only at launch; strings are translatable for MS/AR later. No translation plugin. |
| Brand | Navy `#232B8F`, gold `#C9A227` (accent), green `#1E8E66` (CTAs), WhatsApp green `#25D366`. Fonts Fraunces (headings) + Inter (body). |
| Copy | No em-dashes. Avoid the "not a..., not a..." construction. Corporate, premium-accessible tone. |
| Removed, do not bring back | Care-path motif, emergency bar, numbered 3-step process, medical disclaimers on every page (compliance lives in the footer and the About page). |
| Imagery | No AI-generated people, doctors, patients or clinic scenes. No graphic surgery. Abstract brand art is fine. Doctor photos must be real. |
| Proof | Stats are owner-confirmed: TikTok 561K, Facebook 119K, Instagram 30.8K, Google 4.9 from 1,098 reviews. Named review quotes need the patient's permission. |

## 2. State on 16 Nov 2026 (OLD: live is now theme 0.5.0, see the READ FIRST block)

| Area | State |
|---|---|
| Theme code | ⏳ Live = 0.4.7. Repo `main` = **0.4.8**, pending upload (section 9). The only change is the doctor portraits (section 6). |
| Live content | ✅ Imported 16 Nov via Tools > Walid content: 6 branches (address, phone, hours, Google rating from each Google Maps listing), 16 published services + Radiology as a draft, 2 doctors, the Xanthelasma procedure page, 10 real Google reviews. Branches 7 to 10 and doctor photos are still missing. |
| Live config | ✅ Static front page, post-name permalinks, Primary menu in Astra `primary` + `mobile_menu`, logo and "WhatsApp The Clinic" button in the header. |
| Local site | ✅ http://localhost:8080 on Astra, with sample content (local only). |
| Launch | ⏳ Blocked on real content and owner confirmations (section 11). |

What visitors see today: every page is filled. The homepage reviews row shows 10 Google reviews; `/services/` has
the pillar panels with the 6 Minor Surgery category cards; `/branches/` lists 6 branches by region with their
Google rating and hours; `/doctors/` lists Dr Walid and Dr Anis (placeholder avatars until real photos).

## 3. Architecture

```
WordPress (IONOS Managed WP)          Local: Docker (docker-compose.yml)
├── Parent theme: Astra 4.14.3        same
├── Child theme: walid-child          bind-mounted from the repo
│   └── all design, templates, logic
├── Plugin: walid-cpts                bind-mounted from the repo
│   └── post types + taxonomies
└── Plugin: Advanced Custom Fields    field groups load from walid-child/acf-json (no manual setup)
```

- **Parent = Astra on both live and local** (decided 16 Nov; local used Kadence before). The child owns the look.
  `inc/parent-compat.php` stops Astra's saved settings from changing it: it forces the brand palette, turns the
  transparent header off, and gives our views Astra's full-width layout with no sidebar. Without it, live showed
  a green palette and the menu overlapped the homepage headline.
- **No page builder.** Templates are PHP files in the child theme; content comes from custom post types + ACF.
- **ACF is required.** `functions.php` has a shim so the site degrades instead of crashing if ACF is off.
- **Other plugins on live:** Spectra blocks, Starter Templates (astra-sites), **SureCookie** (cookie banner),
  **LatePoint** (a booking plugin; see section 12).

### Template map

| URL | Template |
|---|---|
| `/` | `front-page.php` (+ `template-parts/home-map.php`), styles `assets/css/home.css`, script `assets/js/home.js` |
| `/services/` | `archive-service.php` (pillar panels, 6 Minor Surgery category cards, video strip) |
| `/services/<slug>/` | `single-service.php` (photo hero, procedures, where we perform, day-care stats, videos, testimonials, promise, FAQ) |
| `/branches/`, `/branches/<slug>/` | `archive-branch.php`, `single-branch.php` |
| `/doctors/`, `/doctors/<slug>/` | `archive-doctor.php`, `single-doctor.php` |
| `/procedures/<slug>/` | `single-procedure.php` + `procedure.css` |
| `/about/` | page with template `page-governance.php` |
| `/international-patients/` | page with template `page-international.php` |
| `/contact/` | page with template `page-contact.php` |

### Code map (`wp-content/themes/walid-child/`)

| File | What it does |
|---|---|
| `style.css` | Theme header. **`Version:` busts every CSS/JS cache**; bump it on every release. |
| `functions.php` | Enqueues, WhatsApp numbers (`WALID_WA_GENERAL`, `WALID_WA_MINOR_SURGERY`), brand footer, floating WhatsApp button, self-hosted font loading, ACF shim, motion flag. |
| `inc/helpers.php` | Shared helpers: stats, WhatsApp links, socials, reviews, countries + flags, photos, video strip, parent footer removal, sample-content switch. |
| `inc/parent-compat.php` | Astra overrides (palette, header, layout). |
| `inc/seo.php` | MedicalClinic schema per branch, Organization schema with rating, skip link. |
| `inc/google-reviews.php` | Live Google reviews per branch (needs an API key, section 11). |
| `inc/wa-tracking.php` + `assets/js/wa-track.js` | First-party WhatsApp click counter, no cookies or personal data. Report: wp-admin > Tools > WhatsApp clicks. |
| `inc/content-import.php` + `inc/content-data.php` | Content importer (wp-admin > Tools > Walid content): creates the bundled branches, services, doctors, procedure and reviews if missing, never changes existing posts, and can undo what it created. Also `wp walid import` / `wp walid undo` locally. |
| `inc/patterns.php` | Block patterns for the editor. |
| `acf-json/` | The 5 field groups (branch, doctor, procedure, review, service). |
| `assets/css/` | `brand.css` (tokens, footer, contrast, Astra fixes, video strip), `home.css`, `single.css`, `archive.css`, `procedure.css`, `enhance.css`, `motion.css` (inner-page motion). `homepage.css` is the old homepage and is no longer loaded. |
| `assets/js/` | `home.js` (homepage motion, counters, marquees), `motion.js` (inner pages), `reveal.js`, `services.js` (show-more toggles), `wa-track.js`. |
| `assets/fonts/` | Fraunces + Inter, self-hosted variable woff2 (SIL OFL). |
| `assets/img/` | See section 6. |

## 4. Content model (walid-cpts plugin + ACF)

| Type | URL base | Key fields |
|---|---|---|
| **Branch** | `/branches/` | full name, flagship, provides minor surgery, address, hours (repeater), phone, branch WhatsApp, map embed, Google Place ID, photos, services, doctors. Taxonomy **Region**: `Central (Klang Valley)`, `North (Penang / Kedah)`, `Other`. |
| **Service** | `/services/` | pillar weight, WhatsApp routing (general / minor surgery), short description, image, procedures (one per line, `Name \| one-line explainer`), lead doctor, branches. Taxonomy **Pillar**: `Minor Surgery`, `Aesthetics`, `Antenatal & Women's Health`, `General Medicine`. |
| **Doctor** | `/doctors/` | role, leadership flag, qualifications, photo, bio, branches, lead-specialist-for (services). |
| **Procedure** | `/procedures/` | summary, image, parent service, WhatsApp routing, what it is, note, methods (repeater), what to expect (repeater), questions, branches. |
| **Review** | not public | quote, author, rating, source, source URL, **permission** (must be on to show), branch. Extra meta (not in the form): `review_pillar` (pillar name, for pillar-tailored testimonials), `review_international` (1 = shown first on International Patients). |

Names matter in two places: the pillar and region **term names** above are matched by text, and the Minor
Surgery service must have the slug `minor-surgery` for the homepage tile and hero photo to link to it.
Field-by-field entry guide: `docs/CONTENT-CHECKLIST.md`. Procedure page spec: `docs/14-procedure-pages.md`.

## 5. Automatic and conditional behaviour

| Behaviour | Rule |
|---|---|
| Sample content | Sample review quotes, the illustrative day-care figures (92% / 70%) and placeholder doctor copy render **only when `WP_DEBUG` is on** (`walid_show_samples()`). Live has it off, so it never publishes invented reviews or numbers. |
| Reviews | Shown only for Review posts with **permission** on, ordered by the Order field. Branch pages show only that branch's reviews. Branch rating badges use a Google Maps snapshot stored on each branch (`branch_google_rating`, `_count`, `_name` post meta, 16 Nov 2026); with a Google key + Place ID, live Google data replaces it. |
| Day-care donuts | Hidden on live until real figures are set in `walid_daycare_stats()` (`inc/helpers.php`). |
| Specialist band (home) | Appears only when the antenatal service's lead doctor has a **real photo** and role. |
| Service hero image | Minor Surgery pillar: the surgeon photo. Others: the service's own image, else the pillar's navy/gold texture. Never the placeholder label. |
| Branch hero image | First branch photo, else the neutral clinic still. |
| WhatsApp routing | Minor-surgery services and branches route to 017-549 7593; everything else to 014-252 1684. |
| Video strip | 4 Shorts from Dr Walid's YouTube (`walid_video_items()`), on `/services/` and Minor Surgery. Thumbnails are self-hosted; the YouTube player (privacy-enhanced) loads only when tapped. |
| Motion | All motion respects reduced-motion settings; content shows anyway if JavaScript fails. |
| Parent footer | Astra's "Powered by Astra" bar is removed; the brand footer carries the legal line. |

## 6. Design system and assets

- Tokens live in `assets/css/brand.css` (`:root`) and `theme.json`. Pillar accents: Minor Surgery soft blue,
  Aesthetics mauve, Antenatal rose, General Medicine teal (`.walid-minor`, `.walid-aesthetic`, `.walid-antenatal`, `.walid-general`).
- Contrast: inner-page headings are navy; small gold text uses `--gold-700 #8A6A0F`. The brand gold `#C9A227` is
  only 2.4:1 on white, so keep it for rules, icons and large accents, not small text.
- Fonts are self-hosted on purpose: the SureCookie banner blocks Google Fonts until consent, which made first-time
  visitors see Georgia and Arial.

| Asset folder | Contents | Source / rules |
|---|---|---|
| `img/cards/` (8) | Navy/gold abstract textures for service cards | Generated on Magnific (715 credits, logged in `docs/CREDIT-LEDGER.csv`) |
| `img/photos/` (4) | `surgeon-bright` (home hero), `consult` ("Talk to us"), `surgeon-dark` (International), `surgeon-loupe` (Minor Surgery hero) | Owner-supplied stock, all captioned "illustrative image". **Check licences** (section 11). |
| `img/flags/` (32) | Country flags | Public domain (flagcdn), self-hosted because emoji flags show as letters on Windows |
| `img/videos/` (4) | YouTube thumbnails | Cropped from Dr Walid's channel |
| `img/team/` (2) | `dr-walid.webp`, `dr-anis.webp`: background-removed portraits (720x900, transparent) for the homepage "Talk to us" card | Cut from the owner's photos (`dr walid scrub.jpg`, `dr anis scrub.jpg`) with `bin/make-doctor-cutouts.sh` (Apple Vision, macOS only). Dr Anis's source is a poster, cropped to her and with a poster-tile fragment masked out by hand; **re-running the script regenerates the uncleaned version**, so keep the committed webp or redo the mask. If either file is missing, the card falls back to the consultation photo. A sharper original of Dr Anis would be better. |
| `img/home/clinic.webp` | Neutral waiting-room still | Branch hero fallback |
| `img/placeholder-*.svg` | Placeholders | Still used for doctor photos and procedure images until real ones exist |
| `assets/logo.jpg` | Real logo | The live header logo is set separately in Astra's Customizer |

The country list for the flag strip and the International page is `walid_international_countries()` in `inc/helpers.php`.

## 7. Developer reference

**Filters:** `walid_stats`, `walid_home_hero_image`, `walid_service_hero_image`, `walid_branch_count` (default 10),
`walid_international_countries`, `walid_video_items`, `walid_proof_videos`, `walid_daycare_stats`, `walid_show_sample_content`.

**Conventions** (also in `.kiro/steering/build-conventions.md`): PHP 8.2+, WordPress coding standards, prefix
`walid_`, escape on output, i18n-wrap strings with the `walid` text domain, no em-dashes in copy, every social
icon needs a real link, bump `Version:` in `style.css` on every release.

## 8. Run it locally

```bash
docker compose up -d                                   # WordPress at http://localhost:8080
docker compose run --rm wpcli wp <command>             # WP-CLI
python3 -m http.server 8090                            # from the repo root: prototypes + docs-viewer.html on :8090
```

- Local runs with `WP_DEBUG` on, so sample reviews and figures appear there and nowhere else.
- Sample content: `docker compose run --rm wpcli wp eval-file /scripts/seed-sample-content.php` (add `-- --purge`
  to remove). **Never run it on live.**
- Lint PHP inside the container (the Mac has no PHP): `docker compose exec -T wordpress php -l /var/www/html/wp-content/themes/walid-child/<file>`.
- Kadence is still installed locally but inactive. Nothing uses it.
- Full setup notes: `docs/DEV.md`.

## 9. Deploy

There is no SSH on IONOS, so WP-CLI cannot run on live. Deploy the theme as a zip; no SFTP needed.

1. Bump `Version:` in `style.css`, commit, push.
2. Build the zip from the commit (uploads only tracked files, so stray working-tree files never ship):
   `git archive --format=zip --prefix=walid-child/ -o dist/walid-child-<version>.zip HEAD:wp-content/themes/walid-child`
3. Test it on a clean Astra install if the change touches PHP (a throwaway Docker stack on port 8095 was used for 0.4.x).
4. wp-admin > Appearance > Themes > Add New Theme > Upload Theme > choose the zip > **Replace installed with uploaded**.
5. Purge any cache, then check the pages in section 10.

- **Rollback:** upload the previous version's zip the same way. `dist/walid-child-0.1.0-rollback.zip` is a
  byte-verified copy of the pre-16-Nov live theme; rebuild any version from git with step 2. `dist/` is not in git.
- Menus, pages, the logo and header settings live in the database and are not touched by a theme upload.
- The `walid-cpts` plugin and the ACF field groups have not changed since the first live deploy. If they change,
  deploy the plugin the same way (Plugins > Add New > Upload) and save Settings > Permalinks once.
- **Credentials** (SFTP, database, wp-admin) live only in the IONOS panel. Non-secret: SFTP host
  `access-5021078157.webspace-host.com`, port 22, user `su703680`; database `dbs15968559` (MariaDB 10.11).
  Never put a password in the repo or the docs.

## 10. Post-deploy check (what was verified on 16 Nov)

- All public pages return 200 with no PHP errors: `/`, `/services/`, `/branches/`, `/doctors/`, `/about/`,
  `/international-patients/`, `/contact/`, `/procedures/`.
- No `[confirm ...]` or `[permission pending]` text, no "Powered by Astra".
- Solid header, navy palette (`--ast-global-color-0: #232B8F`), Fraunces + Inter served from the theme.
- Header "WhatsApp The Clinic" button is WhatsApp green.
- Phone width: menu opens, nothing scrolls sideways.

## 11. Owner to-do (blocks launch)
- [ ] Approve the 0.4.8 deploy login (the agent needs the wp-admin password again; it is never stored).

**Content (wp-admin, no code):**
- [ ] Branches 7 to 10 (names unknown) and branch photos. The 6 existing branches got their address, phone and hours from Google Maps on 16 Nov; check them.
- [ ] **HQ question:** the site calls Ampang the flagship HQ, but Google Maps lists "Poliklinik Walid Jalan Baru (HQ)". Confirm which is right.
- [ ] Services under the right pillars; the Minor Surgery service with slug `minor-surgery`.
- [ ] Dr Walid and Dr Anis: exact credentials, **real photos** (Dr Anis's photo turns on the homepage specialist band). Roles are set to "Principal doctor, minor surgery" and "Antenatal & women's health" until confirmed.
- [ ] The 10 Google reviews were published on 16 Nov at the owner's request (first name + initial, linked to Google). They are all from the Ampang listing; add reviews from the other branches the same way (Reviews > Add New, tick permission).
- [ ] Procedure pages (Xanthelasma is the worked example; real clips exist in `assets/proc/`, not yet used).

**Confirmations:**
- [ ] Day-care figures (same-day %, local anaesthetic %) if they should be shown.
- [ ] Minor Surgery category grouping on `/services/` (set in `archive-service.php`).
- [ ] The 4th pillar (still undefined) and the aesthetics launch scope.
- [ ] WhatsApp numbers and the 1466692-A registration number (both already used site-wide).

**Accounts and licences:**
- [ ] **Change the wp-admin password.** It was shared in chat on 16 Nov to run the deploy.
- [ ] Stock photo licences: free Freepik licences require an attribution credit. The home hero file's metadata says
  "veterinarian surgery"; the Minor Surgery hero was a dental photo (patient cropped out). Swap either if needed.
- [ ] Google Places API key + Place ID per branch for live reviews (`docs/GOOGLE-REVIEWS.md`).
- [ ] A WordPress core update (7.1.4) is offered in wp-admin; take a backup first.

## 12. Known issues and decisions waiting

| Item | Note |
|---|---|
| **LatePoint booking plugin is active on live** | Conflicts with the WhatsApp-only rule. It is not linked anywhere by the theme. Owner to decide: deactivate, or keep for internal use. Not changed. |
| Cookie banner covers part of the hero on phones | SureCookie's position and layout are plugin settings (wp-admin > SureCookie). |
| Homepage tiles for Aesthetics, Antenatal, General link to `/services/` | They have no dedicated pages yet. |
| Branch count "10" is fixed text | Filter `walid_branch_count` once the real count is confirmed. Only 6 branches exist on the site. |
| Review count | The homepage says "4.9 from 1,130 Google reviews" (Ampang's listing). Across the 6 Google listings there are about 4,380 reviews averaging 4.8, an option if you want a group-wide figure. |
| Click tracking counts only `wa.me` links | The header button uses `wasap.my`, so its clicks are not counted. Change the button link to `https://wa.me/60142521684` in Astra's header settings, or extend `wa-track.js`. |
| Tested on Astra 4.14.3 only | After an Astra update, re-check the header, footer and full-width layout. |
| Old docs | `HANDOFF-OMP.md`, `docs/DEPLOY-BATCH-*.md`, `docs/DEPLOY-IONOS.md` and `docs/DEPLOY.md` describe the SFTP era; `*.bak.kadence-port` files are pre-Astra copies. Kept for history; this file wins where they disagree. |
| Leftovers | `bin/set-palette.php` writes a palette Astra reads off by one slot (harmless: `parent-compat.php` overrides it). Empty `side/` folder at the repo root. `assets/css/homepage.css` and the `walid_category_icon()` helper are unused. |
| One supplied photo not used | `group-surgeons-are-performing-surgery-hospital.jpg` is tagged AI-generated in its metadata. |

## 13. Working on this repo (people and agents)

- Several agents (Kiro, OMP) and the owner share one working tree. **Stage only the files you changed**
  (`git add <path>`, never `git add -A`), and run `git branch --show-current` before committing.
- The repo is for Dr Walid / Poliklinik Walid only. Unrelated side projects go elsewhere.
- Log every paid image or video generation in `docs/CREDIT-LEDGER.csv`, and get the owner's explicit go-ahead first.
- Never put patient data (for example Remedi exports) in prompts, the repo or the site.
- Keep decisions in `/docs` and the "Where we are" section of `.kiro/steering/project-context.md`, not only in chat.

## 14. Document index

| Need | Read |
|---|---|
| Why the site is built this way | `docs/00-project-brief.md`, `docs/09-value-proposition.md` |
| Brand rules and status, auto-loaded for agents | `.kiro/steering/project-context.md` |
| Sitemap, wireframe, content model | `docs/04-sitemap.md`, `docs/12-homepage-wireframe.md`, `docs/05-content-model.md` |
| Design tokens | `docs/07-design-system.md` (tokens now live in `brand.css`) |
| Owner decisions and open questions | `docs/08-owner-decisions.md` |
| Entering content | `docs/CONTENT-CHECKLIST.md`, `docs/UPDATING.md` |
| Procedure pages | `docs/14-procedure-pages.md` |
| Google reviews | `docs/GOOGLE-REVIEWS.md` |
| Image generation rules and prompts | `docs/HIGGSFIELD-OMP-GUIDE.md` |
| Last deploy (0.4.4 guide; 0.4.6 followed the same steps) | `docs/DEPLOY-0.4.4.md` |
| Rendered docs in a browser | http://localhost:8090/docs-viewer.html |

## 15. Version history

| Version | Date | What |
|---|---|---|
| 0.1.0 | 31 Oct | First live deploy, Concept AB design, ported Kadence to Astra. Live until 16 Nov. |
| 0.2.x | 1 to 2 Nov | Pillar colours, services rework, category cards, generated card art, flag grid, FAQ. |
| 0.3.x | 6 to 15 Nov | Stats count-up, video strip, footer credit removal, responsive fixes. |
| 0.4.0 to 0.4.4 | 6 to 16 Nov | Concept 4 homepage, motion layer, WhatsApp click tracking, International section, photos, contrast, Astra compatibility. |
| 0.4.5 | 16 Nov | Sample content only in development. **Deployed.** |
| 0.4.6 | 16 Nov | Self-hosted fonts, header WhatsApp button colour. Deployed. |
| 0.4.7 | 16 Nov | Content importer, branch ratings and hours, 10 Google reviews, review count 1,130. **Deployed + content imported, current live.** |
| 0.4.8 | 17 Nov | Dr Walid and Dr Anis cut-out portraits with name pills in the homepage "Talk to us" card (phone numbers move under the WhatsApp button). In `main`, **awaiting deploy**. |
| 0.5.0 | 29 Nov | v1 fixes: video strip, doctor photo cards, branch count 6, Google review attribution, initials avatars, /doctors header plate. **Restored live 30 Nov after v2 rollback.** |
| 0.5.1 | 16 Dec | Performance + front-page SEO + security headers (in `main`, **awaiting deploy**): dequeues LatePoint (~938 KB), Spectra (~400 KB inline CSS) and Astra Google Fonts on the front end; front-page title/description via SureRank filters (core `document_title_parts` fallback); `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS on HTTPS. Live pages still emit `noindex, nofollow` from SureRank: owner must confirm before launch. |
| 0.5.2 | 16 Dec | SEO/AEO/GEO pass in `inc/seo.php` (in `main`, **awaiting deploy**): JSON-LD @graph on the homepage (MedicalOrganization with sameAs incl. YouTube, aggregateRating 4.9/1,130, areaServed from branch addresses; every published Physician and MedicalClinic), branch (org + MedicalClinic with address/hours), doctor (Physician), service (Service + FAQPage) and procedure (MedicalProcedure) pages, linked by `@id` `#medicalorganization`; per-page titles + meta/OG/Twitter descriptions for front page, all CPT singulars/archives and the key pages via `surerank_final_title` / `surerank_set_meta`; admin notice when `blog_public` is off; `robots.txt` AI-crawler policy (allows search/citation bots, blocks training-only CCBot) + `Sitemap:` line; `/llms.txt` endpoint (Markdown index of pages, services, branches, doctors, procedures, contact). |
| 0.5.3 | 16 Dec | `inc/seo.php` no longer emits a `robots.txt` Sitemap line that 301s to the core sitemap (single `Sitemap: /sitemap_index.xml` line, SureRank's). **Deployed live 16 Dec via wp-admin upload/replace.** |
| 0.5.4 | 16 Dec | Unified Organization `@id` with SureRank's (`#organization`); organization logo from Customizer logo (fallback `assets/logo.jpg`); `slogan` from tagline; `Physician.sameAs` from new ACF field `doctor_mmc_url` (`acf-json/group_walid_doctor.json`); `/patient-reviews/` title + meta description in the page map; new procedure entries `lipoma-removal` and `wart-removal` in `inc/content-data.php`; service page procedure list links to matching procedure pages. **Deployed live 16 Dec (as part of 0.5.5).** |
| 0.5.5 | 16 Dec | 301 `/governance/` → `/about/` in `inc/seo.php` (orphan 404). **Deployed live 16 Dec via wp-admin upload/replace (owner approved in chat).** Live checks: homepage JSON-LD has one `#organization` @id (12 refs), logo `uploads/2026/09/cropped-Untitled-design.png`, slogan present; `/patient-reviews/` title + meta description; `/governance/` 301 → `/about/`. |
| 0.5.6 | 16 Dec | `google-site-verification` meta tag for the Google Search Console URL-prefix property `https://poliklinikdrwalid.com/` (`walid_gsc_verification_tag`, `wp_head` priority 1, in `inc/seo.php`). **Deployed live 16 Dec via wp-admin upload/replace.** Live check: homepage emits `<meta name="google-site-verification" content="h7F9HHBMtgplU7W_9VJepVqnRdMqMxJI2FZa2NwdLwk" />`. |

**Live SEO changes applied 16 Dec 2026 (owner-approved, in wp-admin via the Qoder in-app browser):**
- Theme **0.5.3** uploaded with Replace installed. `blog_public` unticked (root cause of site-wide `noindex, nofollow`); Settings > General title "Poliklinik Walid", tagline "Minor Surgery, Aesthetics & Women's Health".
- Live `robots.txt` is clean: `Sitemap: https://poliklinikdrwalid.com/sitemap_index.xml`, AI crawler group (GPTBot, OAI-SearchBot, ChatGPT-User, PerplexityBot, ClaudeBot, Claude-SearchBot, Claude-User, Google-Extended, Applebot-Extended allowed; CCBot disallowed). `/llms.txt` 200.
- SureRank > Advanced > Schema: homepage `#organization` MedicalOrganization cleaned (logo = `uploads/2026/09/cropped-Untitled-design.png`, telephone `+60142521684`, sameAs TikTok/Facebook/Instagram/YouTube, slogan literal "Minor Surgery, Aesthetics & Women's Health", no founder "admin"); WebSite/WebPage description literal and dangling `#person` author/contributor/copyrightHolder refs removed. **Do not save SureRank > General > Site Information**: that save overwrites the Organization schema and wipes sameAs (SureRank 1.11.3 `save_website_details`).
- SureRank > Advanced > Robot Instructions > No Index saved: Post Type "Forms" (`sureforms_form`) and Taxonomies "Categories", "Regions", "Pillars" (Media was already on). Posts that were set to noindex with the SureRank bulk action ("Set to noindex", meta `surerank_settings_post_no_index = yes`, reversible, nothing deleted): 11 duplicate/junk pages (Sample Page, 3x Customer Cabinet, Perkhidmatan, Hubungi, Pembedahan Kecil, Utama, Xanthelasma Removal page, Rawatan Xanthelasma, Minor Surgery page), `hello-world`, and all 10 `/reviews/google-*` entries.
- Sitemap result: `sitemap_index.xml` now lists only `archives` (branches/services/doctors/procedures archives), `branch`, `doctor`, `page` (7 pages: privacy-policy, home, services, contact, patient-reviews, about, international-patients), `procedure`, `service`; post, review, sureforms_form, category, pillar and region sitemaps are gone. All 36 sitemap URLs return 200 with `index, follow`. Note `/services/` appears in both the archives sitemap and the page sitemap (same URL, page wins).
- Live-verified titles/descriptions/canonical/OG/JSON-LD on home, Ampang branch, both doctors, a service, a procedure, contact, about, international-patients, patient-reviews. Known nit: `/patient-reviews/` meta description opens with the site-wide emergency disclaimer text.
- Not done (needs owner login/CAPTCHA): Google Search Console verification + sitemap submission, Rich Results Test, Brave submit-url. `validator.schema.org` POST returned `fetchError: NOT_FOUND` for the homepage even though Googlebot-UA fetch is 200.

**Second SEO pass, 16 Dec 2026 (theme 0.5.4/0.5.5 in `main`, awaiting owner-approved deploy):**
- Rich Results Test (google search.google.com, logged out): homepage 21 valid items (Local businesses 10, Organization 10, Review snippets 1; 2 non-critical issues on the Organization/logo nodes); `/services/minor-surgery/` 6 valid items (Breadcrumbs, Local businesses 2, Organization 2, Review snippets 1). FAQPage not shown because Google retired FAQ rich results.
- Image sitemap was already enabled in SureRank; `post-type-page` sitemap carries 18 `image:image` entries. No change made.
- `/governance/` 404 has no live inbound links; 0.5.5 adds a template_redirect 301 to `/about/` (free SureRank has no redirect manager).
- Dr Walid MMC registration profile: `https://merits.mmc.gov.my/viewDoctor/67253/search` (taken from the drwalid.com Physician schema; unverified independently). No public MMC profile found for Dr Anis, field left empty. The ACF field is only synced after the 0.5.5 deploy: then ACF > Field Groups > sync "Doctor details", edit Dr Walid (`doctors/dr-walid/`), set MMC profile URL, and run Tools > Walid content to create the two new procedure pages (`/procedures/lipoma-removal/`, `/procedures/wart-removal/`). The importer only creates missing posts; it does not update existing ones.
- Procedure videos/images exist untracked at `wp-content/themes/walid-child/assets/proc/` (xanthelasma, lipoma, ketuat); not wired into templates yet.
- Deployed 0.5.5 on 16 Dec after the owner approved in chat. Tools > Walid content ran: created 2, skipped 36. `/procedures/lipoma-removal/` and `/procedures/wart-removal/` live 200 with MedicalProcedure schema and in the procedure sitemap; `/services/minor-surgery/` links Lipoma, Wart and Xanthelasma to their procedure pages. ACF field `doctor_mmc_url` showed on the doctor editor without a manual sync; Dr Walid (`doctors/dr-walid/`) set to `https://merits.mmc.gov.my/viewDoctor/67253/search` (Physician `sameAs` verified live). Dr Anis still blank.
- Still owner-login: Google Search Console (add property + submit `sitemap_index.xml`), Bing Webmaster Tools (import/site + sitemap), Brave submit-url (CAPTCHA). Open tabs left for the owner: Bing Webmaster Tools about page, Rich Results Test result.

**GSC / Bing status, 16 Dec 2026 (after 0.5.6 deploy):**
- Google Search Console (Qoder in-app browser, signed in as akmal@kuisytihar.com): URL-prefix property `https://poliklinikdrwalid.com/` exists but is **unverified**. The HTML-tag meta tag is live (0.5.6). Verification dialog was opened once from the "Add a website" flow, then closed without completing verification; the property page (`.../search-console?resource_id=https%3A%2F%2Fpoliklinikdrwalid.com%2F`) redirects to `/search-console/not-verified` with a **VERIFY YOUR OWNERSHIP** button (`/search-console/welcome` shows "Already started? finish verification").
- Blocker: the in-app browser's pages report `document.visibilityState: hidden` (Browser panel not visible on this chat), and GSC ignores automation clicks/keys while hidden; `tab.activate()`/`select_page bringToFront` do not change it. At the panel's narrow viewport the left nav drawer overlaps the content, so the VERIFY button also needs the drawer's pointer overlay bypassed before a click can hit-test (a temporary style with `pointer-events:none` on the drawer was injected in the tab; a page reload clears it).
- No GA/GTM installed, so HTML tag is the verification method. DNS is at IONOS (no access) so no Domain property / DNS TXT yet.
- Next when the Browser panel is visible: open tab 4 → click **VERIFY YOUR OWNERSHIP** → expand HTML tag → **VERIFY**; then Sitemaps → submit `https://poliklinikdrwalid.com/sitemap_index.xml`.
- Bing Webmaster Tools: tab open at `https://www.bing.com/webmasters/about?from=home`, not signed in (needs Akmal's Microsoft account); after login import from GSC (once verified) or add the site + submit the sitemap.
- Brave submit-url still needs the owner's CAPTCHA.

**GSC verified 17 Dec 2026 (owner completed the click in the panel):**
- `https://poliklinikdrwalid.com/` (URL prefix) is now a verified property for `akmal@kuisytihar.com`. Overview loads with "Processing data, please check again in a day or so" (normal for a fresh property; Pages/Performance fill in 1-2 days).
- Sitemaps report (`/search-console/sitemaps?resource_id=...`) was opened and `sitemap_index.xml` typed into the "Enter sitemap URL" field; the SUBMIT button click is still pending because the panel went hidden again (clicks no-op while hidden; only the fill registered). `robots.txt` already carries `Sitemap: https://poliklinikdrwalid.com/sitemap_index.xml`, so Google will discover it anyway.
- Next while the panel is visible: tab 4 → SUBMIT (field already filled) → expect "Success" row for `sitemap_index.xml`; optionally URL Inspection → Request indexing for the homepage, `/services/minor-surgery/`, `/procedures/lipoma-removal/`, `/procedures/wart-removal/`, `/doctors/dr-walid/`. Then Bing Webmaster Tools (tab 2) login → import from GSC or add site + submit sitemap.
- Why drwalid.com still outranks poliklinikdrwalid.com on Google (evidence 17 Dec): drwalid.com is an aged domain (Wayback captures since 20 Aug 2009); poliklinikdrwalid.com has zero Wayback captures and was `noindex, nofollow` site-wide until 16 Dec 2026, so it has no index/traffic history yet — indexing takes days to weeks after verification. drwalid.com's sitemap has 42 URLs, all Malay keyword slugs (`/minor-surgery/lipoma/`, `/minor-surgery/ketuat/`, `/cawangan/ampang/`, 7 branches incl. Simpang Ampat, `/en/minor-surgery-kuala-lumpur/`), title "Dr Walid · Pembedahan Kecil di Ampang, KL & Selangor" matching BM queries. Ours has 38 URLs across 6 child sitemaps, title "Poliklinik Walid | Minor Surgery, Aesthetics and Women's Health" (English). Two domains for one entity also split authority — decide one primary (poliklinikdrwalid.com is the build of record); at minimum cross-link/sameAs, ideally 301 the other or keep it as the BM landing with canonical pointing one way.

**SEO/AEO/GEO audit (16 Dec 2026) + owner actions before the site can rank or be cited:**
- **Root cause of the live `noindex, nofollow` on every page:** WordPress option `blog_public` = 0 (Settings > Reading > "Discourage search engines from indexing this site" is ticked). SureRank's `inc/frontend/robots.php` forces `noindex, nofollow` when it is off, and `robots.txt` prints no Sitemap line either. Owner fix: untick it (one click); the theme only adds an admin warning, it does not override the setting. Verify afterwards with `curl -s https://poliklinikdrwalid.com/ | grep -i robots` and Google Search Console.
- **WordPress site title is "DrWalid"** (used for `og:site_name` and SureRank's Organization schema). Change Settings > General > Site Title to "Poliklinik Walid" and tagline to "Minor Surgery, Aesthetics & Women's Health". Also fill SureRank > Organization (name, logo, WhatsApp 014-252 1684, sameAs socials); SureRank currently prints a founder named "admin".
- **Sitemap junk (SureRank sitemap_index):** `sample-page`, `hello-world`, `customer-cabinet`, `customer-cabinet-2`, SureForms form pages and the 10 reviews sitemap are all listed. Delete the sample pages, set the SureForms pages + customer-cabinet pages to `noindex` (SureRank per-page setting) or delete them, and exclude the `review` CPT from the sitemap (`review` is not public, so its sitemap should not be there).
- **/governance/ returns 404** but is linked from the About page; the About page template is `page-governance.php`. Point the link at `/about/` or publish the governance page.
- **drwalid.com** (Malay static site on Vercel) is the same clinic group on a second domain: same phone 014-252 1684, 7 branches (incl. Simpang Ampat, which the WP site does not publish), a `@graph` with MedicalOrganization + Physician (with MMC link) + MedicalClinic per branch, keyword-led titles, sitemap + robots, no llms.txt. Good structure to adapt (done in 0.5.2); do not copy its Malay copy. Two domains for one entity risks Google picking the wrong canonical and splitting authority: pick one primary domain (poliklinikdrwalid.com is the WordPress build of record) and 301 the other, or at minimum cross-link with `sameAs`; decide with the owner. The `~/drwalid-website` repo is only an older prototype (it blocks indexing) and is not the source of drwalid.com.
- **After deploy:** submit `https://poliklinikdrwalid.com/` to Google Search Console and `https://search.brave.com/submit-url`; validate JSON-LD with the Rich Results Test; check `https://poliklinikdrwalid.com/llms.txt`, `/robots.txt` and a few page titles/descriptions live. Deploy needs Akmal's logged-in Chrome (CDP port 9333), which was not reachable on 16 Dec; build `walid-child-0.5.2.zip` with `git archive --format=zip --prefix=walid-child/ -o dist/walid-child-0.5.2.zip HEAD:wp-content/themes/walid-child` and upload with Replace installed.

**Note (16 Dec 2026, live audit):** the live site runs WordPress 7.2 with SureRank SEO and the plugins latepoint, spectra-blocks, surecookie and jetpack running; Rank Math is only installed locally. The 0.5.1 changes were smoke-tested on the local Docker install only. To ship: zip `wp-content/themes/walid-child` as `walid-child-0.5.1.zip`, upload with Replace installed via `bin/wp-admin-deploy.mjs` (needs Akmal's logged-in Chrome on CDP port 9333), then re-check the live home page for the new title/description and headers, and check the residual `react`/`wp-element` scripts after the LatePoint dequeue.

**Theme 0.5.7 fixes (17 Dec 2026, local-tested, NOT yet deployed):**
- Homepage branch line now counts GP-only branches from ACF (`branch_provides_minor_surgery` false) instead of hardcoded "six more": live would say "Plus two more general practice clinics across the network." (`front-page.php`).
- `single-service.php`: the Minor Surgery-only content ("Why day-care surgery" stats, day-care promise line, day-care FAQ, "Where we perform %s" heading) is now pillar-aware. Non-surgical pillars (Antenatal, Aesthetics, General Medicine) get their own promise line, FAQ set (with FAQPage schema) and the heading "Where this service is available". The "Detailed information for this service is being prepared." line stays until owner supplies copy for the 13 empty service pages.
- New `archive-procedure.php` replaces the default blog-style `/procedures/` listing ("admin / Read More »") with the archived card grid (parent service eyebrow, summary, View procedure); `archive.css` now enqueues on `is_post_type_archive('procedure')`.
- Bumped theme to 0.5.7; zip `dist/walid-child-0.5.7.zip` (136 files, excludes `assets/proc` and `video.bak`). Tested on local Docker WP (`/`, `/procedures/`, `/services/ent/`, `/services/antenatal/`, `/services/minor-surgery/` all 200 with expected copy).
- Mobile menu contrast fix (17 Dec, user screenshot showed dark navy bars with invisible labels): root cause is Astra painting `.ast-builder-menu-mobile` with slot 6 (Alternate background = dark `#1A1D2E`) while link text uses slot 3 (also dark), plus the mobile trigger icon using slot 1 on slot 0. `assets/css/brand.css` now pins the dropdown to white with `--brand-900` bold labels, `--brand-700` on `--brand-050` for hover/current, `--rule` dividers, white icon on `--brand-700`/`--brand-900` for the `-fill` trigger, and makes the panel scrollable (`max-height: calc(100dvh - 90px)`, `overflow-y:auto`) for short landscape screens. Selectors out-rank Astra's inline CSS (verified by injecting live Astra rules after ours in Playwright: panel white, link contrast 10.2:1, active 8.6:1, trigger white on navy).
- Responsive check (`bin/browser-matrix.mjs`-style sweep via system Chrome, 10 pages x 12 viewports 320-1920 plus intermediate widths 280/480/600/900/920/922/1024/1280/1920): 0 overflow, 0 broken images, 0 console errors, menu opens without clipping/scrolling sideways, tap targets >=24px. Fixed the 280px `/services/` 5px overflow (long word "Neurofibromatosis" now `overflow-wrap:anywhere` in `.vid-item figcaption`), and gave the homepage doctor-name links (`.wh-doc figcaption a`) and branch tel link (`.walid-single .kv dd a[href^="tel:"]`) 24px+ tap areas.
- Still needs live wp-admin (no CDP browser at build time): (1) upload 0.5.7 with Replace installed; (2) edit `/contact/` page content to drop the old "10 branches / Simpang Ampat / still being verified / clinical review" copy and the old map; (3) edit `/privacy-policy/` (still says 10 branches, appointment form, Google Fonts); (4) `/patient-reviews/` rating text says 1,098 reviews vs 1,130 elsewhere (owner to confirm latest count, then align all pages to `walid_stats()`).
