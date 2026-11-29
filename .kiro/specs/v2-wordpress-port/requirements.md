# Requirements Document

## Introduction

Port the approved v2 design (`/prototype-v5/`) into the `walid-child` WordPress theme as version 1.0.0, so it can
go live on poliklinikdrwalid.com. v1 (theme 0.5.0) is archived: git tag `v1-final`, `dist/walid-child-0.5.0.zip`,
and `dist/walid-child-v1-archive.zip` (installs as a separate inactive theme "Walid Child v1 (archive)" for
one-click rollback).

Decisions from Akmal (29 Nov 2026, "ok go" to the recommendations):
- **Two-step port.** Step 1 (this spec): v2 header and footer on every page; homepage, International, About and
  Contact rebuilt in v2. Services, branches, doctors and procedure pages keep their v1 layout inside the v2 header
  and footer; they are restyled in step 2 (a later spec).
- **Promotions** are managed in wp-admin: a Promotion post type with poster, title, subtitle, WhatsApp line,
  prefilled message and end date; expired promotions hide themselves.
- **"18 trained doctors" and "20+ registered panels"** stay off the site until the owner confirms them.
- Same theme folder (`walid-child`), so menus, pages and settings carry over. The owner or OMP uploads the zip;
  the agent has no IONOS access.

## Requirements

### Requirement 1: v2 pages
1. THE homepage, the International patients page (template page-international.php), the About page
   (page-governance.php) and the Contact page (page-contact.php) SHALL render the v2 design with the v2 stylesheet
   and script, matching the prototype at the 12 verification viewports.
2. WHILE a v2 page renders, THE theme SHALL NOT load the Astra stylesheet or the v1 theme stylesheets and scripts,
   so the v2 CSS behaves as in the prototype.
3. THE v2 pages SHALL take data from WordPress where it exists: proof figures and Google rating from
   `walid_stats()` (1,130 reviews on live), social links from `walid_social_links()`, WhatsApp numbers from the
   theme constants, branches from the Branch post type, reviews from permitted Review posts, promotions from the
   Promotion post type, countries from `walid_international_countries()`, and the branch count from
   `walid_branch_count()`.
4. Links SHALL point to real WordPress URLs: services archive, doctors archive and profiles, branch pages, About,
   International and Contact pages.
5. THE v2 pages SHALL keep `wp_head()` and `wp_footer()`, so SEO schema, WhatsApp click tracking and plugins work.
6. THE homepage SHALL NOT show the doctor or panel counts (pending owner confirmation).

### Requirement 2: v2 header and footer site-wide
1. THE v2 header (logo, primary menu, WhatsApp button, mobile menu) and v2 footer (contact band, brand, Explore,
   Branches, head office, compliance bar) SHALL appear on every front-end page, replacing Astra's header and
   footer and the v1 brand footer.
2. THE header menu SHALL come from the menu assigned to Astra's `primary` location (editable in wp-admin), with a
   built-in fallback list when no menu is assigned. A menu item pointing to the homepage is not shown (the logo
   links home).
3. ON non-v2 pages THE header and footer styles SHALL be scoped so they do not change the v1 page content.
4. THE floating WhatsApp button SHALL be the v2 button on every page, routed to the minor surgery line on minor
   surgery service and branch pages (current v1 behaviour).

### Requirement 3: Promotions
1. THE walid-cpts plugin SHALL register a `promotion` post type (not public as single pages, shown in wp-admin).
2. Fields: poster image, subtitle, WhatsApp line (general or minor surgery), prefilled message, end date.
3. THE homepage carousel SHALL list published promotions whose end date is today or later (or empty), ordered by
   menu order then end date; IF there are none, THEN the section is omitted.
4. THE content importer SHALL add the 5 current posters as promotions (images bundled in the theme), creating
   missing posts only.

### Requirement 4: Safety and delivery
1. Copy rules (no em-dashes, no placeholder flags, English) and WhatsApp-only CTAs hold on every changed page.
2. Theme version 1.0.0; plugin version bumped; deploy manifest lists files, the plugin upload, Settings >
   Permalinks save, the import step, the archive-theme upload and rollback.
3. Verification: PHP lint; WP_DEBUG smoke test; Playwright Chrome and WebKit at the 12 viewports on the 4 v2 pages
   and on /services/, /doctors/, a doctor profile and a branch page; no overflow, errors or broken images.
