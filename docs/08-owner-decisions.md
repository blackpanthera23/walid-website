# Poliklinik Walid — Owner Decisions & Confirmations

> Complete this before building production WordPress content. Mark each
> `[CONFIRMED]`, `[NOT USED]`, or leave `[PENDING]`. Salvaged/adapted from prior work.

## Access & environment
- Production URL: `poliklinikdrwalid.com` `[CONFIRMED]`
- Staging URL: `[PENDING]`
- Hosting / control panel: `[PENDING]` (shared/dedicated — consultant has access)
- WordPress admin owner: `[PENDING]`
- Backup method + last restore test: `[PENDING]`
- WordPress / PHP versions: `[PENDING]`

## Build approach (decided)
- Theme: **Astra** (free parent) `[CONFIRMED]`
- Editor: **Gutenberg** + Spectra blocks (where core is insufficient) `[CONFIRMED]`
- **Child theme:** yes — for CPT registration + custom CSS/templates `[CONFIRMED]`
- Page builder (Elementor/Divi): **NOT USED** `[CONFIRMED]`
- Custom fields: **ACF** `[CONFIRMED]`

## Brand assets
- Official public name: Poliklinik Walid `[CONFIRM]`
- Legal entity: Walid Healthcare Group Sdn. Bhd. `[CONFIRM]`
- Registration number: **1466692-A** `[CONFIRMED]`
- Official logo files supplied: `[PENDING]`
- Official exact colours / typeface: `[PENDING]` (design system is an elevated estimate until supplied)
- Real clinic photography (with permission): `[PENDING]`
- Real doctor/staff photography (with permission): `[PENDING]`

## Branches (need one authoritative dataset)
- **Branch count: 6** `[CONFIRMED by Akmal, 28 Nov 2026]`, replacing the old site's 10:
  Ampang (HQ, Klang Valley, minor surgery) · Jalan Baru (Perai, Penang, minor surgery and
  physiotherapy) · Tasek Gelugor (Penang, minor surgery) · Sungai Petani (Kedah, minor surgery) ·
  Parit Buntar (Perak, general practice) · Kuala Kangsar (Perak, general practice).
  The v1 homepage now counts published Branch posts (`walid_branch_count()`), so it follows wp-admin.
- "18 trained doctors" and "20+ registered panels": `[PENDING owner confirmation]`. Both came from
  the same old-site source as the outdated 10-branch figure, so they may also be out of date.

Provide a single CSV/table with all 6: official name · full address · state/region · telephone ·
WhatsApp · verified opening hours · map URL · services available · last-verified date · data owner.
- Complete branch dataset status: `[PENDING]`
- Which branches provide minor surgery: Ampang, Tasek Gelugor, Jalan Baru confirmed; rest `[PENDING]`
- Which branches provide pregnancy scan: `[PENDING]`

## Services & medical wording
- Approved minor-surgery scope wording: `[PENDING]`
- Approved circumcision wording / age criteria: `[PENDING]`
- Medical reviewer name + credentials: `[PENDING]`
- Review/update cadence: `[PENDING]`

## Contact
- General WhatsApp 014-252 1684 official: `[CONFIRM]`
- Minor-surgery WhatsApp 017-549 7593 official: `[CONFIRM]`
- General telephone (public): `[PENDING]`
- Official monitored email (public): `[PENDING]`
- Emergency capability NOT claimed unless confirmed: `[PENDING]`

## Reviews & proof
- Social follower counts for display (TikTok 561K · Facebook 119K · Instagram 30.8K):
  `[CONFIRMED by owner]` — verify periodically; edit in one place via `walid_stats()` in
  `inc/helpers.php` (filterable). These are group-level marketing stats, not patient claims.
- Permission to display Google rating/count (4.9 · 1,098): `[CONFIRMED by owner]` — same source.
- Permission to reuse **named** Google reviews (quotes + reviewer names): `[PENDING]` — curated
  Review CPT entries stay gated behind the permission toggle until consent + source URLs.
- Exact source URLs for approved named reviews: `[PENDING]`
- Approved doctor profiles + MMC verification: `[PENDING]`
- Approved panel list/logos: `[PENDING]`

## Positioning (decided — see brief §7)
- Hero lean: **network/reach + specialist minor-surgery hub** `[CONFIRMED]`
- Reviews: **stat + curated quotes** `[CONFIRMED]`
- Corporate story: **qualified doctors · efficiency · strong reviews** `[CONFIRMED]`
- Language: **English-only at launch**, architected for multilingual later `[CONFIRMED]`

## Still-open (from brief §9)
- "Our team" depth — full roster vs leadership only: `[PENDING]`
- WhatsApp routing — auto-switch by page vs always general: `[PENDING]`
