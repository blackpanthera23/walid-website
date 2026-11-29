# Design Document

## Overview

This design covers the v1 WordPress fixes (video strip position, doctor photos, branch count, Google review attribution) and the v2 static work (initials avatars, About and Contact pages, shared navigation), plus a gated Higgsfield asset pipeline. Defaults from the requirements' open questions apply: A1/Q1 = v1 pages, Q2 = Specialist_Band stays hidden, Q3 = keep 12h/1h cache, Q4 = 1,098 on v2 (matches the V2_Homepage until Akmal picks 1,130), Q11 = suit cut-outs on the About_Page, Q14 = keep the 2-column grid, Q16 = "All branches" unchanged.

Guiding choices:

- **Small, additive v1 changes.** New helpers in `inc/helpers.php`, one template part for review cards, CSS additions in existing stylesheets. No ACF, CPT or plugin changes, so a theme-zip upload alone deploys everything.
- **Pure functions where testable.** Parsing of the Places_API body and the initials/colour logic are pure PHP functions, so the fixture test runs them without an API key.
- **v2 stays static.** The two new pages are hand-written HTML that reuse `styles.css` and `app.js`. New CSS goes at the end of `styles.css` in a clearly marked block.
- **Every generated asset is optional.** Each Asset_Slot renders a CSS fallback first; a generated file only enhances it.

## Architecture

```mermaid
flowchart LR
  subgraph v1[WordPress walid-child]
    H[inc/helpers.php\nwalid_doctor_photo\nwalid_branch_count\nwalid_number_word\nwalid_initials / walid_avatar_colour\nwalid_render_video_strip args]
    G[inc/google-reviews.php\nwalid_parse_google_place\nwalid_google_reviews + pre filter]
    T[template-parts/review-card.php]
    AS[archive-service.php] --> H
    AD[archive-doctor.php] --> H
    SD[single-doctor.php] --> H
    FP[front-page.php] --> H
    SB[single-branch.php] --> G --> T --> H
  end
  subgraph v2[prototype-v5 static]
    IDX[index.html] --- CSS[styles.css]
    INT[international.html] --- CSS
    AB[about.html] --- CSS
    CO[contact.html] --- CSS
    CSS --- JS[app.js]
  end
  PDF[COMPANY PROFILE .pdf] -->|render to /tmp, read| FS[docs/15-company-profile-facts.md] --> AB
  HF[Higgsfield CLI, gated] -->|approved outputs| SLOTS[Asset_Slots with CSS fallback]
```

## Components and Interfaces

### 1. Video strip at the top of /services (Req 1)

- `walid_render_video_strip( array $args = array() )` gains one arg, `'position' => 'bottom'|'top'` (default `bottom`, so `single-service.php` is unchanged, Req 1.6).
- `archive-service.php` calls `walid_render_video_strip( array( 'position' => 'top' ) )` right after `.archive-head`, and the bottom call is removed (Req 1.1, 1.2).
- With `top`, the section gets the extra class `vid-strip--top`. CSS in `brand.css`:
  `.vid-strip--top { margin-top: 0; padding-top: 0; border-top: 0; margin-bottom: 44px; }`
  The `.archive-head` bottom border stays the single divider (Req 1.3). 44px equals `.walid-archive .group { margin-bottom: 44px }`, the gap between pillar sections (Req 1.4).
- Click-to-play script and wording are untouched (Req 1.7 to 1.9). The 2-column phone grid stays (Q14 default).

### 2. Doctor photos (Req 2)

New helper:

```php
/**
 * @return array{type:'acf'|'bundled'|'placeholder', html:string}
 */
function walid_doctor_photo( $doctor, $size = 'large', $attr = array() );
```

Order: `doctor_photo` attachment (via `wp_get_attachment_image`, which emits width/height) → `assets/img/team/<post_name>.webp` if the file exists (emits `<img src width="720" height="900" alt="Name">` from `getimagesize`) → `walid_placeholder( 'doctor' )` with width/height 600 (Req 2.1, 2.2, 2.12). `post_name` is passed through `sanitize_file_name` before the file check.

New helper `walid_doctor_pillar( $doctor_id )` returns `array{name:string, accent:string}|null` from the first `doctor_lead_for` service's first `pillar` term, mapped with `walid_pillar_accent_class( $pillar_name )` (the same mapping already inlined in archive-service.php: Antenatal → walid-antenatal, Aesthetic → walid-aesthetic, General → walid-general, else walid-minor).

`archive-doctor.php` card markup (Req 2.3 to 2.10):

```html
<article class="card doc-photo-card walid-antenatal">   <!-- accent class or none (navy) -->
  <a class="doc-photo-panel" href="profile" tabindex="-1" aria-hidden="true"><img ...></a>
  <div class="doc-photo-body">
    <p class="doc-area">Antenatal &amp; Women's Health</p>   <!-- omitted when no pillar -->
    <h3><a href="profile">Dr Anis</a></h3>
    <p class="role">Antenatal &amp; women's health</p>
    <a class="btn btn-ghost" href="profile">View profile</a>
  </div>
</article>
```

CSS (archive.css): the grid becomes `.doc-photo-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 300px)); justify-content:center; gap:24px; }` which centres a short row (Req 2.9). `.doc-photo-panel { aspect-ratio: 4/5; min-height: 240px; background: linear-gradient(160deg, var(--accent-050, #EEF1FD), color-mix(in srgb, var(--accent-500, #6B74D6) 28%, #fff)); }` with `img { object-fit: contain; object-position: bottom center; }` so the transparent cut-out sits on the tinted panel (Req 2.6 to 2.8). A `@supports not (color-mix…)` fallback uses `var(--accent-050)`.

`single-doctor.php`: hero uses `walid_doctor_photo()`. For a `bundled` photo the frame gets class `is-cutout`: `aspect-ratio: 4/5; object-fit: contain; object-position: bottom` on a tinted panel, so the whole head and shoulders stay in view (Req 2.11). Uploaded photos keep the current 1:1 cover frame.

`front-page.php` Specialist_Band keeps reading `get_field( 'doctor_photo' )` only (Req 2.13, Q2).

### 3. Branch count from published branches (Req 3)

```php
function walid_branch_count() {
	$count = wp_count_posts( 'branch' );
	return (int) apply_filters( 'walid_branch_count', isset( $count->publish ) ? (int) $count->publish : 0 );
}
function walid_number_word( $n ); // 1..12 → "one".."twelve" (translatable), else the numeral
```

`front-page.php` uses `walid_branch_count()`; the stat `<li>` renders only when the count is above 0 (Req 3.3). Both sentences become `sprintf()` strings with `%s` = `walid_number_word( $count )`, for example "a network of %s clinics" and "Everyday care across our %s-branch network." (Req 3.4 to 3.6). When the count is 0 the sentences fall back to wording with no number ("a network of clinics", "across our network"). `wp_count_posts` is cached by WordPress and cleared on status change (Req 3.2).

### 4. Six branches elsewhere (Req 4, 5)

Mechanical edits, listed in tasks. The reel counter changes from `Math.round(10 * …)` to `6`, then `node concepts/reel-proof/render.mjs` re-renders (free). `docs/06-source-facts.md` keeps "10" struck through with "superseded 2026-11-28: 6 branches (Akmal)". The database check runs `wp db query` with `LIKE` patterns across `wp_posts` (title, content, excerpt), `wp_postmeta`, `wp_options` and nav menu items, filtered by a small PHP regex in a `wp eval-file` script (`bin/check-branch-count.php`, local only, not deployed).

### 5. Initials avatars (Req 6, 8.3, 8.4, 8.13)

Shared algorithm, written once in PHP and mirrored by hand in v2:

- Initials: split the name on whitespace; strip trailing dots; first letter of the first word + first letter of the last word, uppercased; one letter for a one-word name.
- Colour: `crc32( strtolower( trim( $name ) ) ) % 6` into the palette [navy #232B8F, gold #C9A227, blue #3A43B0, rose #A23A59, mauve #5B3E8C, teal #166457]. Gold uses navy letters; all others use white letters. Contrast: white on navy 12.0, blue 8.1, rose 6.2, mauve 8.2, teal 6.6; navy on gold 5.3 (all ≥ 4.5, Req 6.6).
- Markup: `<span class="av av--N" aria-hidden="true">MA</span>` (Req 6.7, 6.8).

v2 applies the computed classes as static HTML. If two of the four homepage reviewers collide, the colour index for the later one steps to the next free index in the palette and the step is noted in an HTML comment, which keeps the result fixed across loads (Req 6.4, 6.5). The task computes and records the final indexes.

PHP: `walid_initials( $name )`, `walid_avatar_colour_index( $name )`, `walid_avatar_html( $name )`.

### 6. Google review feed and display (Req 7, 8)

`inc/google-reviews.php`:

- `walid_parse_google_place( array $body ): array` (pure). Per review it keeps `author`, `author_uri`, `photo`, `rating`, `text`, `time`, `url` (review googleMapsUri), `translated` (true when `text.languageCode` and `originalText.languageCode` are both set and differ). Every URI passes `walid_https_or_empty()` which returns `esc_url_raw()` of the value only when `wp_parse_url` scheme is `https`, else `''` (Req 7.1 to 7.3, 7.6).
- `walid_google_reviews()` keeps the key/Place ID guard, field mask and cache times (Req 7.4, 7.5), and gains `apply_filters( 'walid_google_place_fixture', null, $place_id )` checked before the key guard: a non-null array is parsed and returned without caching. Production never sets the filter; the fixture test sets it from a local mu-plugin copied into the container for the test only.
- Old cached transients (without the new keys) are tolerated with `?? ''` defaults in the template part.

`template-parts/review-card.php` (args: `source` = `google`|`curated`, plus the review fields):

```html
<article class="card review-card">
  <header class="rc-head">
    <span class="rc-avatar">
      <span class="av av--N" aria-hidden="true">MA</span>
      <img src="photoUri" alt="" width="40" height="40" loading="lazy" referrerpolicy="no-referrer" onerror="this.remove()">  <!-- google + photo only -->
    </span>
    <span class="rc-who"><a href="author_uri" target="_blank" rel="noopener">Name</a> <!-- or plain text --><span class="rc-time">2 months ago</span></span>
  </header>
  <div class="stars" aria-label="Rated 5 out of 5">★★★★★</div>
  <p>first 45 words…</p>
  <p class="rc-foot"><span class="rc-translated">Translated by Google</span> <a href="review url" target="_blank" rel="noopener">Read on Google Maps</a></p>
</article>
```

The image sits absolutely over the initials, so a failed load (removed by `onerror`) reveals the initials (Req 8.3, 8.4). `alt=""` because the name is next to it. Text uses `wp_trim_words( wp_strip_all_tags(), 45 )` (Req 8.11). Everything is escaped on output (Req 8.15).

`single-branch.php` review section, Google branch: wrap in `<div class="g-reviews">` (border + light background, Req 8.12), cards via the template part, then a footer with `<span class="gmaps-attr" translate="no">Google Maps</span>` (CSS: Roboto/system sans, 14px, weight 400, normal style and spacing, colour #5E5E5E on #FFFFFF, contrast 6.4, Req 8.6, 8.7), the ordering notice and the contribution-policy sentence (Req 8.8, 8.9). The old "Live from Google." line is removed. Curated branch: cards via the template part with `source = curated` (initials, no photo, no Google Maps label), keeping "Reviews shown with permission. Source: Google." (Req 8.13, 8.14).

### 7. Company profile fact sheet (Req 9)

Render pages with whichever tool exists: `pdftoppm` (install `poppler` with Homebrew if missing), else `magick` with Ghostscript, else a Swift PDFKit one-off. Output `/tmp/walid-profile/p-NN.png` at about 1000px wide, then 2x2 contact sheets for reading. Nothing from `/tmp` is committed (Req 9.2). The Fact_Sheet `docs/15-company-profile-facts.md` is a table: `# | Fact (English) | Original (Malay) | Page | Status | Used on`. Status values: Clear, Check, Owner-confirmed. Conflicts with site figures are listed with both values (Req 9.6). No patient data (Req 9.8).

### 8. v2 About page (Req 10, 12, 13, 17)

`prototype-v5/about.html`, sections in order:

1. Header (shared) with About marked `aria-current="page"`.
2. `.page-hero` (reuses the International page hero pattern): kicker "About us", h1 "A surgeon-led healthcare group, close to home", lead ≤ 40 words, WhatsApp pill to the General_Line, plus the `.slot-plate` Asset_Slot (CSS organic navy panel with gold dots; a generated plate replaces its background when approved).
3. Our story: approved page-governance.php copy plus Clear Fact_Sheet facts, with the reception photo.
4. Philosophy: values grid from the approved copy, ending with the motto band "Your Health Journey, Our Commitment".
5. Leadership: two `.doc-card` cards (suit cut-outs, Q11), name, role, area.
6. The Walid standard: the same 4 commitments markup as the homepage.
7. Network: three region columns with the 6 branches, the 4 minor surgery centres badged, link to `contact.html#branches`.
8. Proof: the 4 proof figures (homepage `.proof` component).
9. Community: the February 2025 bento (same photos as the homepage, public not identifiable), plus Clear community facts.
10. Governance: MMC and PDPA copy and "Walid Healthcare Group Sdn. Bhd. (1466692-A)".
11. Footer (shared).

### 9. v2 Contact page (Req 11, 12)

`prototype-v5/contact.html`:

1. `.page-hero`: kicker "Contact", h1 "Message us on WhatsApp", lead, the `.slot-plate` Asset_Slot.
2. Two `.line-card` cards: General_Line and Minor_Surgery_Line with purpose, number in text, WhatsApp pill with the exact prefilled messages (Req 11.2 to 11.4).
3. `#branches` Branch_Directory: three region groups, `.br` cards reusing the homepage markup with ids `br-<slug>` (Req 11.6 to 11.12).
4. Head office card with the address and Directions link (Req 11.13).
5. Social row with the footer URLs (Req 11.14).
6. Footer. No forms, emails, tel: links, hours or branch numbers (Req 11.5, 11.15).

### 10. Shared navigation (Req 12)

All four pages get the same nav: About → about.html, Services → index.html#services, Doctors → index.html#doctors, Branches → index.html#branches, International → international.html, Promotions → index.html#promotions, Contact → contact.html. On index.html the in-page items keep `#…` anchors. Footer "Explore" gets "About us" → about.html and "Contact" → contact.html. Homepage "About & governance" → about.html. The menu toggle already lists every `.nav a`, so no JS change (Req 12.8). Motion uses existing `data-reveal`/`data-group`; the head flag already removes `js-motion` after 3 s (Req 12.9, 12.10).

### 11. Higgsfield pipeline (Req 14 to 16)

Route: the `higgsfield` CLI at `~/.local/bin/higgsfield`, used only after Akmal confirms it (Q9). Free commands before approval: `higgsfield account status`, `higgsfield generate cost`, `higgsfield model get`.

Per slot:

1. Two free directions as SVG mocks in an artifact (Req 14.1).
2. Approval_Request in simple BM with model, outputs, live price, ceiling, retry budget 2, balance (Req 14.3, 14.4).
3. Generate only after "ok go"; download; originals to `~/walid-gen-originals/`; web copies to `prototype-v5/assets/gen/` or `walid-child/assets/img/gen/` (Req 16.1, 16.2).
4. `cwebp -q 80 -resize W 0` to ≤ 200 KB; video via `ffmpeg -an -c:v libx264 -pix_fmt yuv420p -movflags +faststart`, poster with `ffmpeg -frames:v 1` → WebP; `ffprobe` results recorded (Req 16.3 to 16.5).
5. Ledger row in `docs/CREDIT-LEDGER.csv` (Req 14.15).

Asset_Slot markup (v2):

```html
<div class="slot-plate" data-slot="about-hero">            <!-- CSS fallback panel -->
  <!-- optional, only once an asset is approved: -->
  <video class="slot-video" muted loop playsinline preload="none" poster="assets/gen/about-loop.webp" data-src="assets/gen/about-loop.mp4"></video>
  <button class="slot-pause" type="button" aria-pressed="false">Pause animation</button>
</div>
```

`app.js` gains `initSlots()`: on `load`, if reduced motion is off, set `video.src = data-src` and play; the pause button toggles playback. Under reduced motion only the poster shows and no video bytes load (Req 16.7 to 16.9). Without any asset the CSS panel shows (Req 16.10). Doctors_Archive plate (v1) is a background image on `.archive-head` behind a CSS gradient fallback.

## Data Models

- **Google review (parsed):** `{author, author_uri, photo, rating:int, text, time, url, translated:bool}`.
- **Place (parsed):** `{rating:float, total:int, url, reviews:Google review[]}`.
- **Doctor photo result:** `{type, html}`.
- **Fact_Sheet row:** `{n, fact_en, original_ms, page, status, used_on}`.
- **Credit_Ledger row:** existing CSV columns.

## Error Handling

- No Places key or Place ID → `null` → curated reviews → "Read reviews on Google" (Req 7.8).
- API error/non-JSON → cache empty for 1 h (unchanged).
- Old transient shape → missing keys default to `''`/`false`.
- Reviewer photo 404 → `onerror` removes the img, initials show.
- Missing bundled photo file → placeholder.
- Zero published branches → stat hidden, number-free wording.
- PDF render tool missing → try next tool; if all fail, stop that task and report.
- Higgsfield price unknown, route unconfirmed or no "ok go" → zero paid calls (Req 14.5, 14.8, 14.13).
- Generated asset missing or rejected → CSS fallback.

## Testing Strategy

- **PHP lint:** `docker exec walid-website-wordpress-1 php -l` on every changed PHP file (Req 18.5).
- **WP_DEBUG smoke:** curl the 7 v1 URLs, assert 200 and no "Warning"/"Notice"/"Deprecated" in the HTML (Req 18.6).
- **Review fixture test:** `bin/test-review-fixture.php` mu-plugin sets `walid_google_place_fixture` for one branch with 5 cases (photo, no photo, http URI, translated, 60 words). Assertions run on the fetched branch page HTML (Req 18.7). The mu-plugin is removed after the test.
- **Initials unit check:** `wp eval` prints initials and colour indexes for the 5 v2 names and checks the v2 HTML classes match.
- **Playwright:** one Node script (`/tmp/walid-verify.mjs`, using the cached Playwright 1.65.1) loops Chrome and WebKit × 12 viewports × pages; scrolls to the bottom; asserts `scrollWidth <= clientWidth`, no page/console errors, all `img.complete && naturalWidth > 0`, and (v1 /services) no requests to YouTube hosts. A reduced-motion pass checks visible content; a touch-emulated pass checks 24×24 tap targets (Req 18.1 to 18.4, 18.8).
- **Text checks:** grep Changed_Pages for U+2014, `[confirm`, `[TBD`, `[permission`, and the Branch_Count_Search (Req 4.10, 17.1, 17.9).
- **Image checks:** file size ≤ 200 KB and no EXIF (`magick identify -verbose | grep -i exif`) for new images (Req 13.6, 13.7).
