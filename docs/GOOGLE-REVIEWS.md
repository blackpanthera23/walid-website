# Live Google reviews (per branch)

Branch pages can show live Google reviews + the branch's real rating, pulled from the Google
Places API and cached. It is **off by default** and degrades gracefully: with no key, branch
pages use curated CPT reviews, then a "Read reviews on Google" link.

## What it does / its limits
- Shows the branch's **overall rating + total count** and **up to 5 reviews** (Google's API hard
  limit, you cannot pull all of them via the API).
- Results are **cached for 12 hours** (transient) for speed and to stay within quota. Google's
  terms disallow long-term storage, so we do not persist them.
- Falls back automatically: live Google → curated CPT reviews → "Read reviews on Google" link.

## Setup (3 steps)

### 1. Get a Google API key
1. Go to the Google Cloud Console → create/select a project.
2. Enable the **Places API (New)**.
3. Create an **API key**. Restrict it: Application restriction = none or your server IP;
   API restriction = Places API (New). (Billing must be enabled; Google gives a monthly credit.)

### 2. Add the key to wp-config.php (never commit it)
Add above the "stop editing" line in `wp-config.php` on the host:
```php
define( 'WALID_GOOGLE_PLACES_KEY', 'your-api-key-here' );
```
Locally (Docker), add it to `wp-content` via the container, or temporarily:
```bash
docker compose run --rm wpcli wp config set WALID_GOOGLE_PLACES_KEY 'your-key' --type=constant
```

### 3. Add each branch's Place ID
1. Find it with the Place ID Finder:
   https://developers.google.com/maps/documentation/places/web-service/place-id
   (search the branch, copy the `ChIJ...` ID).
2. In wp-admin → Branches → edit a branch → **Google Place ID** field → paste → update.

That's it. The branch page shows live reviews within 12h (or immediately after a cache flush).

## Maintenance
- Flush the cache after changing keys/Place IDs:
  ```bash
  docker compose run --rm wpcli wp eval 'walid_flush_google_reviews();'
  ```
- If reviews stop showing, check: key valid + Places API (New) enabled + billing on + Place ID
  correct. On failure the code caches an empty result for 1h and falls back to CPT reviews.

## Cost note (checked 29 Nov 2026)
Asking for `reviews` puts each call on the **Places API Place Details Enterprise + Atmosphere** SKU:
1,000 free calls a month, then US$25 per 1,000 (Google Maps Platform pricing list,
https://developers.google.com/maps/billing-and-pricing/pricing). With the 12h cache, 6 branches use
at most about 12 calls a day (about 360 a month), inside the free allowance. The field mask
(`rating,userRatingCount,googleMapsUri,reviews`) is unchanged by theme 0.5.0, so the SKU is the same.
Reviewer photos load from Google's own `photoUri`, which is not a Place Photos call.

## What the feed keeps (theme 0.5.0)
Per review: reviewer name, profile link (`authorAttribution.uri`), photo (`authorAttribution.photoUri`),
rating, text, relative publish time, the review's own Google Maps link (`googleMapsUri`), and a
"translated" flag (set when `text.languageCode` differs from `originalText.languageCode`). Any link
that is not `https` is dropped. Reviewer photos are never downloaded or stored; the page points at
Google's URL. Parsing lives in `walid_parse_google_place()` in `inc/google-reviews.php`.

## Attribution and display rules (Places API policy)
Source: https://developers.google.com/maps/documentation/places/web-service/policies
- Each review card shows the reviewer photo, name linked to their Google profile, star rating and
  relative time (`template-parts/review-card.php`). No photo, or a photo that fails to load, shows
  an initials avatar instead.
- Each card links to the individual review on Google Maps ("Read on Google Maps").
- The block carries the text attribution **Google Maps** (one line, `translate="no"`, 14px, weight
  400, #5E5E5E on a light background) inside the same bordered container as the reviews.
- A notice says the reviews come from Google Maps in Google's order (most relevant first), are
  limited to Google's 5 and are not filtered by rating, plus one sentence on Google's fake-review
  policy linking to https://support.google.com/contributionpolicy/answer/7422880.
- Translated reviews show "Translated by Google". Texts over 45 words are cut with an ellipsis;
  the review link leads to the full text.
- Curated reviews (Review CPT, shown with permission) keep "Reviews shown with permission. Source:
  Google." and never carry the "Google Maps" label, which is reserved for API content.
- Places content must not sit on a non-Google map (Service Specific Terms 15.2). Keep live reviews
  away from the drawn branch map; the branch page's own map is a Google embed.

## Open question Q3: caching and Google's terms
Service Specific Terms section 15.3 (https://cloud.google.com/maps-platform/terms/maps-service-terms,
last modified 24 Nov 2026) allows caching only latitude and longitude from the Places API (place IDs
are exempt). The feed currently caches review text, names and photo links for 12 hours (1 hour after
a failure). Decide before the API key goes live: keep 12h, shorten it, or fetch on every view (more
billed calls, slower pages). Nothing is cached today because no key is set.
