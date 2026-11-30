# Deploy batch: theme 0.5.0 (walid-child)

**Status: LIVE since 30 Nov 2026** (installed as the rollback from v2, using `dist/walid-child-0.5.0.zip`; plugin `walid-cpts` is 0.3.0 on live).

Live runs theme **0.4.7**. This batch takes it to **0.5.0** and includes the unreleased 0.4.8
(doctor cut-outs on the homepage "Talk to us" card) and 0.4.9 (real clinic interiors) work.
Deploy the same way as before: a theme zip made with `git archive` from the release commit,
uploaded in wp-admin (HANDOFF.md section 9). Do not zip the working tree.

**Plugin and fields:** the `walid-cpts` plugin and the ACF field groups (`acf-json/`) are unchanged.
No admin actions are needed after the upload, apart from the content check below.

## What changes for visitors

- **/services/**: the "Watch / See it explained" video strip now sits at the top, under the page
  heading. Nothing loads from YouTube until a video is tapped. The Minor Surgery page keeps its strip
  where it was.
- **/doctors/**: each doctor gets a large photo card (pillar-tinted panel, area of care, name, role,
  View profile). Dr Walid and Dr Anis show the portraits bundled with the theme
  (`assets/img/team/dr-walid.webp`, `dr-anis.webp`), matched by the post slugs **dr-walid** and
  **dr-anis**. A photo set in wp-admin (Doctors > edit > Photo) always wins.
- **Doctor profiles**: the same photo in the hero, with head and shoulders in full view.
- **/doctors/ header**: a soft off-white and pale-blue wave plate with gold lines behind the heading
  (generated on Higgsfield, abstract, no people or text). Without the file it falls back to plain off-white.
- **Homepage**: the branch figure is now the number of published branches (6 today), and the
  "Who we are" sentence and the General practice tile say "six". Unpublishing a branch updates all
  three. The antenatal Specialist band still appears only once Dr Anis has a photo set in wp-admin.
- **Branch pages, reviews**: review cards show an initials avatar and the reviewer's name. Once a
  Google Places key and Place IDs are added, live Google reviews show the reviewer's photo, profile
  link, time, a "Read on Google Maps" link, the "Google Maps" label and Google's ordering and
  fake-review notice (docs/GOOGLE-REVIEWS.md). With no key, nothing changes except the avatars.
- From 0.4.8 / 0.4.9: doctor cut-outs on the homepage "Talk to us" card; real clinic interiors on
  branch heroes and branch cards.

## Files (changed since 0.4.7, commit 2b2fecb)

```
wp-content/themes/walid-child/style.css                      # Version 0.5.0
wp-content/themes/walid-child/archive-service.php            # video strip at the top
wp-content/themes/walid-child/archive-doctor.php             # photo cards
wp-content/themes/walid-child/single-doctor.php              # hero photo, pillar accent
wp-content/themes/walid-child/single-branch.php              # review cards, Google attribution; 0.4.9 interiors
wp-content/themes/walid-child/archive-branch.php             # 0.4.9 interiors
wp-content/themes/walid-child/front-page.php                 # branch count; 0.4.8 Talk to us
wp-content/themes/walid-child/template-parts/review-card.php # NEW
wp-content/themes/walid-child/inc/helpers.php                # doctor photo, branch count, avatars, strip position
wp-content/themes/walid-child/inc/google-reviews.php         # keeps attribution fields, https-only links
wp-content/themes/walid-child/inc/content-data.php           # 0.4.8
wp-content/themes/walid-child/inc/content-import.php         # 0.4.8
wp-content/themes/walid-child/assets/css/brand.css           # strip spacing, avatar colours
wp-content/themes/walid-child/assets/css/archive.css         # doctor photo cards
wp-content/themes/walid-child/assets/css/single.css          # profile cut-out frame, review cards
wp-content/themes/walid-child/assets/css/home.css            # 0.4.8
wp-content/themes/walid-child/assets/img/team/dr-walid.webp  # 0.4.8
wp-content/themes/walid-child/assets/img/team/dr-anis.webp   # 0.4.8
wp-content/themes/walid-child/assets/img/clinic/interior-1..6.webp  # 0.4.9 (currently untracked: commit first)
wp-content/themes/walid-child/assets/img/gen/doctors-a1.webp  # NEW: /doctors header plate (Higgsfield, 2 credits)
wp-content/themes/walid-child/assets/img/gen/doctors-a2.webp  # NEW: alternative plate, not used
```

Not for live: `bin/check-branch-count.php` and `bin/test/walid-review-fixture.php` (local tests).

## Content check for the owner (wp-admin, live site)

The local database search found **no** text stating 10 branches or ten clinics (post titles,
content, excerpts, custom fields and options). Live content can differ, so please check on live:

- Pages > About, Contact, International patients: body text (if the page has its own content).
- Appearance > Menus and Appearance > Widgets: any "10 branches" wording.
- Settings > General: Tagline.
- Rank Math (or SEO plugin) > Titles & Meta: site description.

## Verify after upload

1. Appearance > Themes shows Walid Child **0.5.0**. Purge any cache.
2. `/services/`: "See it explained" is the first block under the heading; tap a video and it plays
   in place.
3. `/doctors/`: two photo cards, centred; Dr Walid first.
4. `/doctors/dr-walid/` and `/doctors/dr-anis/`: photo in the hero, head not cut off.
5. `/`: the branch stat says 6; "a network of six clinics"; "six-branch network".
6. Any branch page: reviews section loads, cards show initials.

## Rollback

Appearance > Themes > upload the 0.4.7 zip (made with `git archive` from commit 997416b) and
replace. Content is untouched by either version.
