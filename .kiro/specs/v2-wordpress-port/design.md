# Design Document

## Overview

- `assets/v2/v2.css` and `assets/v2/v2.js`: the prototype `styles.css` and `app.js`, with image URLs pointing at
  `assets/v2/img/`. Loaded only on v2 pages.
- `assets/v2/chrome.css`: header, footer, pill, brand, nav and floating-button rules from the prototype, generated
  by `bin/build-v2-chrome.py` with every selector prefixed by `.v2c` and the tokens set on `.v2c`. Loaded on
  non-v2 pages only.
- `inc/v2.php`:
  - `walid_is_v2_page()`: front page or one of the three page templates.
  - Asset swap on v2 pages (dequeue Astra and v1 handles, enqueue v2).
  - `walid_v2_open( $args )` / `walid_v2_close()`: document head and body for v2 templates (no Astra wrappers).
  - `walid_v2_header()` / `walid_v2_footer()` / `walid_v2_fab()` / `walid_v2_icons()`: shared markup.
  - On non-v2 pages: `remove_all_actions( 'astra_header' )` and `( 'astra_footer' )` at `wp`, then the v2 header
    and footer wrapped in `<div class="v2c">`; the v1 brand footer and v1 floating button return early.
  - `walid_v2_nav_items()`, `walid_v2_branch_list()` (CPT posts plus v2 photo, area line, region group and the
    company-profile address as fallback), `walid_v2_reviews( $n )` (permitted reviews without placeholder flags),
    `walid_v2_promotions()`.
- Templates rewritten: `front-page.php`, `page-international.php`, `page-governance.php`, `page-contact.php`
  (each calls `walid_v2_open()`/`walid_v2_close()` and renders the prototype sections from data).
- Plugin `walid-cpts`: `promotion` post type; ACF group `acf-json/group_walid_promotion.json`.
- Importer: 5 promotion records in `inc/content-data.php`, posters in `assets/v2/img/promo-*.webp`.

## Data mapping

| Prototype | WordPress |
|---|---|
| Proof bar, rating card, hero stats | `walid_stats()` |
| Social links | `walid_social_links()` |
| Branch list, map pins, footer branches, Contact directory | Branch posts by slug; region from the `region` term (Central = Klang Valley, North = Penang & Kedah, Other = Perak) |
| Reviews | `walid_v2_reviews()`; avatars via `walid_avatar_html()` |
| Promotions | `walid_v2_promotions()` |
| Flags | `walid_international_countries()` + `walid_flag_img()` |

## Error handling
- No branches: the branch list and map pins for missing branches are skipped; the count stat hides.
- No permitted reviews: only the rating card shows.
- No promotions: the section and its nav anchor are omitted.
- No menu assigned: built-in fallback menu.
