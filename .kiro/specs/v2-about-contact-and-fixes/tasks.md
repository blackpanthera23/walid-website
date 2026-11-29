# Implementation Plan

- [x] 1. v1 helpers and video strip position
  - [x] 1.1 Add `position` arg to `walid_render_video_strip()` and the `.vid-strip--top` class; call it under `.archive-head` in archive-service.php and remove the bottom call; add `.vid-strip--top` CSS to brand.css
    - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.6, 1.9_
  - [x] 1.2 Add `walid_doctor_photo()`, `walid_pillar_accent_class()`, `walid_doctor_pillar()`, `walid_branch_count()`, `walid_number_word()`, `walid_initials()`, `walid_avatar_colour_index()`, `walid_avatar_html()` to inc/helpers.php
    - _Requirements: 2.1, 2.2, 2.5, 2.12, 3.1, 6.2, 6.3, 6.4_

- [x] 2. v1 doctor photos
  - [x] 2.1 Rebuild archive-doctor.php cards as full-width photo cards (area label, name, role, View profile) on a pillar-tinted panel, centred grid; CSS in archive.css
    - _Requirements: 2.3, 2.4, 2.5, 2.6, 2.7, 2.8, 2.9, 2.10, 2.12_
  - [x] 2.2 Use `walid_doctor_photo()` in the single-doctor.php hero with the `is-cutout` 4:5 frame for bundled photos; CSS in single.css
    - _Requirements: 2.11, 2.12_
  - [x] 2.3 Confirm the Specialist_Band still reads only `doctor_photo`
    - _Requirements: 2.13_

- [x] 3. Branch count
  - [x] 3.1 front-page.php: count from `walid_branch_count()`, hide the stat at 0, number-word sentences
    - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5, 3.6_
  - [x] 3.2 v2 index.html facts 10 → 6, remove "Plus four more clinics" line; prototype-v4 and concepts/hero-motion text; reel scene 4 → 6 and re-render the MP4 (free)
    - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5_
  - [x] 3.3 Project_Docs to 6; docs/06 marked superseded; docs/08 records the decision and the pending doctor/panel figures; leave .bak and the ledger alone
    - _Requirements: 4.6, 4.7, 4.8, 4.9, 4.11, 5.1, 5.2_
  - [x] 3.4 Search the local database for branch-count text and record results for the Deploy_Manifest; run the Branch_Count_Search to zero
    - _Requirements: 4.10, 5.3, 5.4, 5.5_

- [x] 4. Google review feed and branch display (v1)
  - [x] 4.1 Split out `walid_parse_google_place()` with https-only URIs and translated flag; add the `walid_google_place_fixture` filter; keep field mask and cache times
    - _Requirements: 7.1, 7.2, 7.3, 7.4, 7.5, 7.6, 7.7, 7.8_
  - [x] 4.2 Add template-parts/review-card.php and use it in single-branch.php for Google and curated reviews; Google Maps attribution, ordering notice, policy sentence, separated block; CSS in single.css
    - _Requirements: 8.1 to 8.15_
  - [x] 4.3 Update docs/GOOGLE-REVIEWS.md (fields, attribution rules, Q3, pricing checked on the day)
    - _Requirements: 7.9_

- [x] 5. v2 initials avatars
  - [x] 5.1 Compute initials and colour indexes for Malek A., Faezah M., Noor A., Kyrie A., Ellen Marie H. with the PHP helper; add `.av` styles and markup to the homepage reviews, the International band quote and the International page quote
    - _Requirements: 6.1 to 6.9, 6.11_

- [x] 6. Company profile fact sheet
  - [x] 6.1 Render all 33 pages to /tmp, read them, write docs/15-company-profile-facts.md with page numbers, Malay originals and statuses
    - _Requirements: 9.1 to 9.8_

- [x] 7. v2 About and Contact pages
  - [x] 7.1 Prepare web images (WebP, metadata stripped, ≤ 200 KB) for any new owner photos used (none needed: the new pages reuse existing v2 assets)
    - _Requirements: 13.1 to 13.9_
  - [x] 7.2 Build prototype-v5/about.html (hero with plate slot, story, philosophy and motto, leadership, Walid standard, network, proof, community, governance)
    - _Requirements: 10.1 to 10.17, 13.10, 17.1 to 17.10_
  - [x] 7.3 Build prototype-v5/contact.html (two lines, branch directory, head office, social; no forms, hours or numbers)
    - _Requirements: 11.1 to 11.17, 17.1 to 17.10_
  - [x] 7.4 Add page CSS to styles.css and `initSlots()` to app.js (video slot with poster, pause control, reduced-motion safe, CSS fallback)
    - _Requirements: 12.1, 12.9, 12.10, 16.7, 16.8, 16.9, 16.10_
  - [x] 7.5 Update nav and footer on all 4 v2 pages; homepage "About & governance" → about.html
    - _Requirements: 12.2 to 12.8_

- [x] 8. Verification
  - [x] 8.1 php -l on changed PHP; WP_DEBUG smoke on the 7 v1 URLs
    - _Requirements: 18.5, 18.6_
  - [x] 8.2 Review fixture test on a branch page
    - _Requirements: 18.7_
  - [x] 8.3 Playwright Chrome + WebKit, 12 viewports: v2 (4 pages) and v1 (/services, /doctors, 2 profiles), plus reduced-motion and touch target passes
    - _Requirements: 1.5, 1.7, 1.8, 18.1, 18.2, 18.3, 18.4, 18.8_
  - [x] 8.4 Text and image checks (em-dash, placeholder flags, branch count search, image sizes and metadata)
    - _Requirements: 4.10, 13.6, 13.7, 17.1, 17.9_

- [ ] 9. Delivery (9.2 waits on Akmal: commits, Q12)
  - [x] 9.1 Bump theme Version to 0.5.0; write docs/DEPLOY-BATCH-0.5.0.md (files since 0.4.7, summary, checks, rollback, wp-admin edit list, doctor slugs, no plugin/ACF change)
    - _Requirements: 5.4, 5.5, 19.1, 19.2, 19.3, 19.4_
  - [ ] 9.2 Update steering "Where we are" and README status; report foreign changes; ask about commits (Q12) before staging anything
    - _Requirements: 19.5 to 19.11, 18.9_

- [x] 10. Higgsfield assets (gated, needs Akmal's "ok go" per batch)
  - [x] 10.1 Free read-only checks (account status, model list, prices) and two SVG directions per slot
    - _Requirements: 14.1, 14.12, 14.14_
  - [x] 10.2 Send the Approval_Request in simple BM and wait
    - _Requirements: 14.2 to 14.8, 14.13_
  - [x] 10.3 After "ok go": generate within the cap, inspect, convert, place in slots, log in the Credit_Ledger
    - _Requirements: 14.9 to 14.11, 14.15, 15.1 to 15.11, 16.1 to 16.6_
