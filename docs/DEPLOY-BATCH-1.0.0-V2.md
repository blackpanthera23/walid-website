# Deploy: v2 design (walid-child 1.0.0 + walid-cpts 0.3.0)

**Status: deployed on 30 Nov 2026, then ROLLED BACK to v1 (theme 0.5.0) the same day at Akmal's request. v2 is kept on git branch `v2` / tag `v2-live-2026-11-30`.** Original note: deployed to poliklinikdrwalid.com on 30 Nov 2026 (by Kiro in wp-admin, Akmal logged in). Steps 2 to 7
were run; instead of step 1 (IONOS backup, not confirmed) a full content export was saved to
`~/walid-gen-originals/deploy/live-content-before-1.0.0.xml`. Take an IONOS backup now so there is a restore point.
Live browser check (Chrome + WebKit, 8 pages x 7 sizes, 128 runs): no sideways scrolling, no broken images, no
YouTube loading before a tap, no PHP messages. Only third-party findings: the SureCookie banner's small "Powered
by SureCookie" link, and a WebKit cross-frame message from the Google Maps embed on branch pages.

Takes poliklinikdrwalid.com from theme 0.4.7 (v1) to the v2 design. Spec: `.kiro/specs/v2-wordpress-port/`.
The agent has no IONOS access: OMP or the owner runs these steps in wp-admin.

## What visitors get
- **v2 on every page:** new header (logo, menu, WhatsApp button, mobile menu), new navy footer with the two
  WhatsApp lines, branches and head office, and the round floating WhatsApp button.
- **New pages in full v2:** homepage, About (`/about/`), Contact (`/contact/`), International patients.
- **Same layout as before, inside the new header and footer:** services, branches, doctors, procedures
  (restyled in step 2). Also everything from 0.5.0: video strip at the top of /services/, doctor photo cards,
  branch count from published branches, Google review attribution.
- **Promotions** on the homepage come from wp-admin > Promotions. Each one hides itself after its end date.
- Taken off the site until the owner confirms them: "18 trained doctors" and "20+ registered panels".

## Files
- Theme zip: `dist/walid-child-1.0.0.zip` (built with `git archive` from the release commit).
- Plugin zip: `dist/walid-cpts-0.3.0.zip` (adds the Promotion post type; nothing else changed).
- Archive of v1: `dist/walid-child-v1-archive.zip` (installs as a separate theme, "Walid Child v1 (archive)").
- No ACF changes beyond the new "Promotion details" group, which loads by itself from the theme.

## Steps (in this order)
1. **Back up**: IONOS panel > the WordPress site > Backup (files and database). Note the backup time.
2. **Install the v1 archive** (do not activate): Appearance > Themes > Add New Theme > Upload Theme >
   `walid-child-v1-archive.zip` > Install. It appears as "Walid Child v1 (archive)". Leave it inactive.
3. **Update the plugin**: Plugins > Add New Plugin > Upload Plugin > `walid-cpts-0.3.0.zip` >
   **Replace current with uploaded**.
4. **Update the theme**: Appearance > Themes > Add New Theme > Upload Theme > `walid-child-1.0.0.zip` >
   **Replace installed with uploaded**.
5. **Settings > Permalinks > Save Changes** (once, no edits).
6. **Tools > Walid content > Import**: creates the 5 current promotions with their posters (and anything else
   missing). Existing posts are not touched.
7. Purge any cache.

## Check after deploy
- `/`: v2 homepage; proof bar shows 4.9 from 1,130; branches list shows 6; promotions carousel shows 5 posters.
- `/about/`, `/contact/`, `/international-patients/`: v2 pages; Contact lists all 6 branches with addresses.
- `/services/`, `/doctors/`, a doctor page, a branch page: old layout inside the new header and footer; no old
  footer underneath; one floating WhatsApp button.
- Phone: the menu button opens the menu; WhatsApp buttons open WhatsApp.
- Tools > WhatsApp clicks keeps counting (header, footer, floating button are tagged).

## For the owner to confirm (before or soon after launch)
- Promotions: end dates for the free 2D scan and the free nebuliser posters were set to 31 Dec 2026 as a
  placeholder. Edit them in Promotions if different.
- Consent for the February 2025 event photos (homepage community block, About page).
- Simpang Ampat: the company profile lists 7 branches; the site uses 6.
- Leadership naming: the profile names CEO Dr Mohd Fareez Hairi and "Dr Ruwaida Anis" (O&G).
- Doctor and panel counts, if they should come back.

## Rollback
- **Fast:** Appearance > Themes > activate "Walid Child v1 (archive)", then Appearance > Menus > assign the
  main menu to the Primary location (menu locations are stored per theme). The pages keep working because the
  archive has the same page templates.
- **Or:** upload `dist/walid-child-0.5.0.zip` with Replace installed. The plugin update can stay (the
  Promotion post type is unused by v1).
- **Last resort:** restore the IONOS backup from step 1.

## Known gaps (step 2)
- Static text in the four v2 templates is not yet wrapped for translation (the site is English-only).
- Services, branches, doctors and procedure pages still use the v1 layout.
- `assets/css/home.css`, `assets/js/home.js` and `template-parts/home-map.php` (the v1 homepage) are unused.
