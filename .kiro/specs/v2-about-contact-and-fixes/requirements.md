# Requirements Document

## Introduction

This spec covers six asks from Akmal for the Poliklinik Walid website. The work spans two codebases.

- **v1** is the live WordPress child theme `wp-content/themes/walid-child` (Astra parent, ACF, CPTs in the `walid-cpts` plugin). Theme 0.4.9 runs locally at http://localhost:8080. The live site runs 0.4.7 and changes only through a theme-zip upload in wp-admin (no SSH). Live has 6 branches and 2 doctors (`dr-walid`, `dr-anis`) whose `doctor_photo` field is empty.
- **v2** is the static prototype in `/prototype-v5/` (`index.html`, `international.html`, `styles.css`, `app.js`, `assets/`), served with `python3 -m http.server 8090` from the repo root. The owner chose v2 as the new direction. Porting v2 to WordPress happens later, outside this spec.

The asks, in Akmal's order:

1. Move the "Watch / See it explained" video strip to the top of v1 /services.
2. Show the doctors' real photos on v1 /doctors and on each doctor's page.
3. Change the branch count from 10 to 6 everywhere.
4. Give the v2 homepage reviews ("What patients say / In their own words") a visual for each reviewer, and prepare the v1 Google review feed to show real reviewer photos once the Places API key is added.
5. Build better About and Contact pages from the owner's company profile and photo folder.
6. Use Higgsfield for image and video generation, after suggesting what would help.

Decisions Akmal has already made:

- **D1 (answer 1b):** About and Contact are new v2 static pages, `/prototype-v5/about.html` and `/prototype-v5/contact.html`, reviewed on :8090 and ported with the rest of v2 later. v1 `page-governance.php` and `page-contact.php` stay unchanged.
- **D2 (answer 2a):** v2 review cards get initials avatars in brand colours now, with no photos. The v1 Google Places feed keeps each reviewer's photo, profile link and the review's Google Maps link, and shows them as Google requires, so real photos appear once the API key and per-branch Place IDs exist. Nobody copies reviewer photos into the repo by hand. Patient photos need written consent, and none qualify today.
- **D3 (answer 3a):** v1 /doctors uses the owner-supplied scrub portraits already in the theme (`assets/img/team/dr-walid.webp` and `dr-anis.webp`, 720x900, transparent background) on larger photo cards and on each doctor's page.
- **D4:** "also go for image/video gen on higgsfield", under the approval gate in Requirement 14.

**Assumption A1 (confirm at review):** asks 1 and 2 change the current v1 WordPress pages, because Akmal named those pages and the "See it explained" strip exists only in v1.

**Sources checked for Requirements 7 and 8:** Google's [Places API (New) policies](https://developers.google.com/maps/documentation/places/web-service/policies) require author attribution (avatar, name, profile link) with each review, a link to each review on Google Maps, a "Google Maps" attribution with set styling, and a notice on how reviews are ordered and filtered. The same page recommends showing the relative publish date, flagging translated reviews, and telling visitors how Google handles fake reviews. The [Google Maps Platform Service Specific Terms](https://cloud.google.com/maps-platform/terms/maps-service-terms) (section 15.3, page last modified 24 Nov 2026) let a site cache only latitude and longitude from the Places API, for up to 30 days; place IDs are exempt. This bears on open question Q3. Content was rephrased for compliance with licensing restrictions.

**Out of scope:** porting v2 to WordPress; changing v1 About or Contact; new v2 services, doctors or branches pages; a homepage hero video; any AI imagery of people; forms or booking; Magnific generation (Akmal chose Higgsfield).

## Glossary

- **Akmal**: The user who directs this work and approves every paid generation.
- **Owner**: The decision-maker at Walid Healthcare Group Sdn. Bhd. who confirms facts, consent and content.
- **Agent**: The AI agent (Kiro) carrying out this spec.
- **Live_Site**: poliklinikdrwalid.com on IONOS Managed WordPress, running theme 0.4.7.
- **Local_WordPress**: The Docker WordPress at http://localhost:8080, described in docs/DEV.md.
- **V1_Theme**: The walid-child child theme at wp-content/themes/walid-child.
- **V1_Homepage**: The v1 homepage rendered by front-page.php.
- **Services_Archive**: The v1 /services/ page rendered by archive-service.php.
- **Minor_Surgery_Service_Page**: The v1 Minor Surgery service page (single-service.php with the walid-minor accent), which also renders the Video_Strip.
- **Video_Strip**: The "Watch / See it explained" block rendered by walid_render_video_strip(): four self-hosted thumbnails that load a youtube-nocookie player only after a tap.
- **Doctors_Archive**: The v1 /doctors/ page rendered by archive-doctor.php.
- **Doctor_Card**: One doctor's card on the Doctors_Archive.
- **Doctor_Profile**: A v1 single doctor page rendered by single-doctor.php, for example /doctors/dr-walid/.
- **Doctor_Photo**: The image set in a doctor's doctor_photo ACF field in wp-admin.
- **Bundled_Photo**: A doctor portrait shipped in the V1_Theme at assets/img/team/<doctor-slug>.webp. Today the files are dr-walid.webp and dr-anis.webp: 720x900 owner-supplied scrub portraits with a transparent background.
- **Specialist_Band**: The V1_Homepage section that features the antenatal lead doctor. The section renders only when that doctor has a Doctor_Photo.
- **Branch_Page**: A v1 single branch page rendered by single-branch.php, which holds the review block.
- **Places_API**: Google Places API (New) Place Details, called with the WALID_GOOGLE_PLACES_KEY constant and a branch's branch_place_id field.
- **Review_Feed**: The v1 code in inc/google-reviews.php that fetches, caches and returns Google reviews for a branch.
- **Curated_Review**: A Review CPT post with review_permission switched on, copied from Google with the reviewer's permission.
- **Initials_Avatar**: A small decorative circle that shows a reviewer's initials on a brand colour, used in place of a photo.
- **V2_Prototype**: The static site in /prototype-v5/, served on port 8090.
- **V2_Homepage**: prototype-v5/index.html.
- **V2_International_Page**: prototype-v5/international.html.
- **About_Page**: The new prototype-v5/about.html.
- **Contact_Page**: The new prototype-v5/contact.html.
- **Branch_Directory**: The list of the 6 branches on the Contact_Page.
- **General_Line**: WhatsApp 014-252 1684 (https://wa.me/60142521684).
- **Minor_Surgery_Line**: WhatsApp 017-549 7593 (https://wa.me/60175497593).
- **Company_Profile**: The file ~/Downloads/COMPANY PROFILE .pdf, a 33-page Canva export of the group's company profile (about 60 MB). "COMPANY PROFILE - 4.5MB.pdf" is a compressed copy of the same 33 pages.
- **Fact_Sheet**: docs/15-company-profile-facts.md, the English list of facts drawn from the Company_Profile.
- **Owner_Photo_Folder**: The folder ~/Downloads/WEBSITE  (the name ends with a space), with the subfolders Event, "Gambar Dr & Patients", "Gambar cawangan" and "Promo terkini".
- **Owner_Decisions_Doc**: docs/08-owner-decisions.md.
- **Project_Docs**: README.md, HANDOFF.md, HANDOFF-OMP.md, project-context.md, .kiro/steering/project-context.md, .kiro/specs/wordpress-build/tasks.md, docs/00-project-brief.md, docs/01-references.md, docs/02-customer-journey.md, docs/03-patient-flow.md, docs/04-sitemap.md, docs/05-content-model.md, docs/07-design-system.md, docs/08-owner-decisions.md, docs/11-pillars-and-specialists.md, docs/CONTENT-CHECKLIST.md, docs/DEPLOY.md, docs/DEPLOY-IONOS.md, docs/DEPLOY-BATCH-HOME-V4.md and docs/GOOGLE-REVIEWS.md.
- **Reel_Concept**: concepts/reel-proof/index.html and its rendered MP4, a code-rendered proof reel kept locally (concepts/ is gitignored).
- **Branch_Count_Search**: A case-insensitive search of the repo's text files, excluding .git/, dist/, node_modules/, *.bak.kadence-port and docs/CREDIT-LEDGER.csv, for "10 branches", "ten branches", "10 clinics", "ten clinics", "10-branch", "ten-branch", "(×10)" next to "Branch" or "Branches", "four more clinics", and a 10 inside markup next to "branches" (for example `<b>10</b><span>branches`).
- **Generation_Batch**: One set of paid Higgsfield generations approved together under one credit ceiling.
- **Approval_Request**: The Agent's message to Akmal that describes a Generation_Batch and asks for an explicit "ok go".
- **Credit_Ledger**: docs/CREDIT-LEDGER.csv.
- **Generated_Graphic**: An image or video that Higgsfield creates from a prompt.
- **Photo_Upscale**: A higher-resolution copy of a real owner photo made with a Higgsfield upscale model.
- **Generated_Asset**: A Generated_Graphic or a Photo_Upscale.
- **Asset_Slot**: A place on a page that can show a Generated_Asset and has a working fallback without one.
- **Changed_Pages**: Every v1 template and v2 page that this spec creates or edits.
- **Removed_Items**: The care-path motif, the emergency bar, a numbered 3-step process and repeated medical disclaimers, all removed by earlier owner decisions.
- **Verification_Matrix**: The 12 viewports used for v2 before: 320x568, 360x780, 375x667, 390x844, 430x932, 844x390 (phone landscape), 768x1024, 820x1180, 1024x768, 1280x800, 1440x900 and 1920x1080.
- **Deploy_Manifest**: The deploy document for this batch in docs/, written for OMP and the Owner.

## Requirements

### Requirement 1: Video strip at the top of /services (v1)

**User Story:** As a visitor browsing services, I want Dr Walid's short explainer videos at the top of /services, so that I can watch an explanation before I pick a treatment.

#### Acceptance Criteria

1. THE Services_Archive SHALL render the Video_Strip directly after the heading block (eyebrow "What we do", heading "Our services" and lead paragraph) and before the Minor Surgery pillar section.
2. THE Services_Archive SHALL render the Video_Strip exactly once.
3. WHILE the Video_Strip sits under the heading block, THE Services_Archive SHALL show exactly one horizontal divider line between the lead paragraph and the Video_Strip heading.
4. WHILE the Video_Strip sits under the heading block, THE Services_Archive SHALL separate the bottom of the Video_Strip from the top of the Minor Surgery pillar section by the same vertical gap as two consecutive pillar sections, within 4 CSS pixels.
5. WHEN the Services_Archive loads in a Verification_Matrix viewport that is at least 768 CSS pixels tall, THE Services_Archive SHALL show the Video_Strip heading "See it explained" inside the first viewport without scrolling.
6. THE Minor_Surgery_Service_Page SHALL keep the Video_Strip in the current position with the current 48px top margin, 32px top padding and top border.
7. WHILE no video card has been activated, THE Services_Archive SHALL make zero network requests to YouTube hosts (youtube.com, youtube-nocookie.com, ytimg.com and googlevideo.com).
8. WHEN a visitor activates a video card, THE Video_Strip SHALL replace that card's thumbnail with the youtube-nocookie player for that video and start playback.
9. THE Video_Strip SHALL keep the current wording: eyebrow "Watch", heading "See it explained", the line "Short videos from Dr Walid's YouTube channel, in Bahasa Malaysia." and the "More on YouTube" link.

### Requirement 2: Real doctor photos on /doctors and doctor pages (v1)

**User Story:** As a visitor, I want to see each doctor's real photo on /doctors and on the doctor's own page, so that I know who will care for me.

#### Acceptance Criteria

1. THE V1_Theme SHALL choose each doctor's photo in this order: the Doctor_Photo set in wp-admin, then the Bundled_Photo whose file name matches the doctor's post slug, then the current doctor placeholder image.
2. WHILE a doctor with the slug dr-walid or dr-anis has no Doctor_Photo, THE Doctors_Archive and THE Doctor_Profile SHALL show that doctor's Bundled_Photo, so that a theme-zip upload alone is enough on the Live_Site.
3. THE Doctors_Archive SHALL show each doctor on a Doctor_Card whose photo spans the full card width and is at least 240 CSS pixels tall at every Verification_Matrix viewport.
4. THE Doctor_Card SHALL show, below the photo and in this order, the area-of-care label, the doctor's name, the doctor's role and a "View profile" link to the Doctor_Profile.
5. WHERE a doctor is the lead doctor for a service, THE Doctor_Card SHALL use that service's pillar name as the area-of-care label.
6. WHERE a doctor is the lead doctor for a service, THE Doctor_Card SHALL tint the photo panel with that pillar's accent colour.
7. IF a doctor leads no service, THEN THE Doctor_Card SHALL omit the area-of-care label and tint the photo panel navy.
8. THE Doctor_Card SHALL place the photo on the tinted panel, so that the transparent areas of a Bundled_Photo show the panel colour.
9. WHILE the Doctors_Archive lists fewer doctors than the card grid has columns, THE Doctors_Archive SHALL centre the row of Doctor_Cards in the content area, within 2 CSS pixels.
10. THE Doctors_Archive SHALL keep the current order: Dr Walid first, then the other doctors by name.
11. THE Doctor_Profile SHALL show the chosen photo in the page hero with the doctor's whole head and shoulders in view at every Verification_Matrix viewport.
12. THE Doctor_Card and THE Doctor_Profile SHALL give each doctor photo alt text equal to the doctor's name, plus explicit width and height attributes.
13. IF the antenatal lead doctor has no Doctor_Photo set in wp-admin, THEN THE V1_Homepage SHALL omit the Specialist_Band, including when a Bundled_Photo exists for that doctor (pending Q2).

### Requirement 3: Branch count taken from published branches (v1)

**User Story:** As the Owner, I want the v1 homepage to show the real number of branches, so that the figure stays right when branches open or close.

#### Acceptance Criteria

1. THE V1_Homepage SHALL show a branch-count figure equal to the number of published Branch posts, passed through the existing walid_branch_count filter.
2. WHEN a Branch post is published, unpublished or trashed, THE V1_Homepage SHALL show the new count on the next uncached page load.
3. IF zero Branch posts are published, THEN THE V1_Homepage SHALL omit the branch-count stat item.
4. THE V1_Homepage "Who we are" paragraph SHALL state the same number as the branch-count figure, as a numeral or an English word.
5. THE V1_Homepage general practice service tile SHALL state the same number as the branch-count figure, as a numeral or an English word.
6. WHILE the 6 imported branches are published in the Local_WordPress, THE V1_Homepage SHALL show 6 in the branch-count figure and in both text mentions.

### Requirement 4: Six branches in v2, concepts, older prototypes and documents

**User Story:** As the Owner, I want every page and project document to say 6 branches, so that visitors and every agent working on the repo see the correct network size.

#### Acceptance Criteria

1. THE V2_Homepage About facts SHALL show "6" branches.
2. THE V2_Homepage branch list SHALL end after the 6 branch entries, with the line "Plus four more clinics across the network." removed.
3. THE Reel_Concept scene 4 counter SHALL count up to 6.
4. WHEN the Reel_Concept source changes, THE Agent SHALL re-render concepts/reel-proof/out/walid-proof-reel-9x16.mp4 with the existing local render script (node concepts/reel-proof/render.mjs), using no paid tools.
5. THE hero-motion concept files (concepts/hero-motion/*.html) and prototype-v4/index.html SHALL state 6 wherever one of these files states the branch count.
6. THE Project_Docs SHALL state 6 wherever a Project_Docs file states the current branch count.
7. WHERE a document records what an earlier source said (docs/06-source-facts.md), THE Agent SHALL keep the earlier figure, mark the earlier figure as superseded, and add the figure 6 with the date of the change.
8. THE Agent SHALL leave every *.bak.kadence-port file and docs/CREDIT-LEDGER.csv unchanged.
9. THE Agent SHALL leave unchanged every "10" or "ten" that counts something other than branches, such as "ALL 10 tasks" or "10 Google reviews".
10. WHEN the branch-count edits are complete, THE Branch_Count_Search SHALL return zero matches that state 10 as the branch count.
11. THE Agent SHALL leave the figures "18 trained doctors" and "20+ registered panels" unchanged wherever the figures already appear (pending Q5).

### Requirement 5: Owner record and live content check for the branch count

**User Story:** As the Owner, I want the branch decision recorded and a list of any text I must fix in wp-admin, so that the Live_Site matches after the theme upload.

#### Acceptance Criteria

1. THE Owner_Decisions_Doc SHALL record the branch count of 6 as confirmed, with the date, the person who confirmed the count (Akmal) and the 6 branches: Ampang (HQ, Klang Valley, minor surgery), Jalan Baru (Perai, Penang, minor surgery and physiotherapy), Tasek Gelugor (Penang, minor surgery), Sungai Petani (Kedah, minor surgery), Parit Buntar (Perak, general practice) and Kuala Kangsar (Perak, general practice).
2. THE Owner_Decisions_Doc SHALL list "18 trained doctors" and "20+ registered panels" as pending Owner confirmation, with a note that both figures came from the same earlier source as the 10-branch figure.
3. THE Agent SHALL search the Local_WordPress database (post titles, post content, excerpts, post meta, options and menu items) for "10 branches", "ten branches", "10 clinics", "ten clinics", "10-branch", "ten-branch", and for "10" or "ten" in the same sentence as "branch" or "clinic".
4. THE Deploy_Manifest SHALL list each database match with the wp-admin screen and field where the Owner edits the text on the Live_Site, or state that the local database had no matches.
5. THE Deploy_Manifest SHALL ask the Owner to check the same wp-admin screens on the Live_Site, because live content can differ from the local database.

### Requirement 6: Initials avatars on v2 review cards

**User Story:** As a visitor reading reviews, I want each review to carry a small marker for its author, so that the reviews read as real people without using anyone's photo.

#### Acceptance Criteria

1. THE V2_Homepage SHALL show an Initials_Avatar on each of the 4 review cards in the "What patients say" section: Malek A., Faezah M., Noor A. and Kyrie A.
2. THE Initials_Avatar SHALL show the first letter of the reviewer's first name followed by the first letter of the last name or last initial, in capitals (MA, FM, NA, KA), or one letter when the name has one word.
3. THE Initials_Avatar SHALL take the background colour from this fixed set: navy #232B8F, gold #C9A227, minor surgery blue #3A43B0, women's health rose #A23A59, aesthetics mauve #5B3E8C and family teal #166457 (the CTA green and the WhatsApp greens stay reserved for actions).
4. THE Initials_Avatar SHALL give the same reviewer name the same colour on every page and every page load.
5. THE V2_Homepage SHALL give the 4 review cards 4 different avatar colours.
6. THE Initials_Avatar SHALL keep a contrast ratio of at least 4.5:1 between the letters and the background.
7. THE Initials_Avatar SHALL be hidden from assistive technology, so that a screen reader reads each reviewer's name once, from the caption.
8. THE Initials_Avatar SHALL render with zero image files and zero third-party requests.
9. WHERE a v2 page shows the featured Ellen Marie H. quote (the V2_Homepage International band and the V2_International_Page), THE V2_Prototype SHALL show an Initials_Avatar (EH) on that quote, meeting criteria 2 to 8.
10. WHERE the About_Page or the Contact_Page shows a review quote, THE V2_Prototype SHALL show an Initials_Avatar on that quote, meeting criteria 2 to 8.
11. THE V2_Prototype SHALL show a reviewer photo only for a reviewer whose written consent is on record (none today).

### Requirement 7: Google review feed keeps attribution data (v1)

**User Story:** As the Owner, I want the v1 review feed to keep each reviewer's photo, profile link and review link from Google, so that branch pages show real reviewer photos as soon as the API key and Place IDs are added.

#### Acceptance Criteria

1. WHEN the Places_API returns a review, THE Review_Feed SHALL keep the reviewer's display name, photo URI (authorAttribution.photoUri), profile URI (authorAttribution.uri), rating, text, relative publish time (relativePublishTimeDescription) and the review's Google Maps URI (googleMapsUri).
2. WHEN the Places_API returns a review whose text language differs from the language of the review's original text, THE Review_Feed SHALL mark that review as translated.
3. IF a URI returned for a review is not an https URL, THEN THE Review_Feed SHALL drop that URI and keep the rest of the review.
4. THE Review_Feed SHALL request the same field mask as today (rating, userRatingCount, googleMapsUri and reviews), so that the billed Places_API SKU per call stays the same.
5. THE Review_Feed SHALL keep the current cache durations: 12 hours after a successful response and 1 hour after a failed response (pending Q3).
6. THE Review_Feed SHALL reference reviewer photos only through the photo URI returned by the Places_API.
7. THE V1_Theme SHALL store zero reviewer photo files in the theme, the repo or the WordPress media library.
8. IF the API key or the branch's Place ID is missing, THEN THE Branch_Page SHALL use the current fallback order: Curated_Reviews first, then the "Read reviews on Google" link.
9. WHEN the Review_Feed changes, THE Agent SHALL update docs/GOOGLE-REVIEWS.md with the fields kept, the attribution rules followed, open question Q3 and the current Places_API pricing, checked against Google's pricing page on the day of the edit.

### Requirement 8: Google review display follows Google's rules (v1)

**User Story:** As the Owner, I want Google reviews shown the way the Places API policy requires, so that the site keeps its API access and visitors can trust the reviews.

#### Acceptance Criteria

1. WHEN the Branch_Page shows a Google review, THE Branch_Page SHALL show inside that review's card the reviewer's photo, the reviewer's name linked to the reviewer's Google profile, the star rating and the relative publish time.
2. WHEN the Branch_Page shows a Google review, THE Branch_Page SHALL show a link on that review's card that opens the individual review on Google Maps in a new tab with rel="noopener".
3. IF a Google review has no photo URI, THEN THE Branch_Page SHALL show an Initials_Avatar for that reviewer.
4. IF a reviewer photo fails to load, THEN THE Branch_Page SHALL show an Initials_Avatar in the photo's place.
5. IF a Google review has no profile URI, THEN THE Branch_Page SHALL show the reviewer's name as plain text.
6. WHEN the Branch_Page shows Google reviews, THE Branch_Page SHALL show the text attribution "Google Maps" at the top or bottom of the review block, inside the same container as the reviews.
7. THE Branch_Page SHALL style the "Google Maps" attribution as Google specifies: the exact words "Google Maps" on one line with translate="no", normal font style and letter spacing, font weight 400, colour #1F1F1F or #5E5E5E on a light background, a size of 12 to 16 CSS pixels, and a contrast ratio of at least 4.5:1.
8. WHEN the Branch_Page shows Google reviews, THE Branch_Page SHALL show a notice stating that the reviews come from Google Maps, appear in the order Google returns (most relevant first), are limited to the 5 reviews Google provides and are not filtered by rating.
9. WHEN the Branch_Page shows Google reviews, THE Branch_Page SHALL show one sentence stating that Google does not verify reviews but checks for and removes fake content, linked to Google's contribution policy (https://support.google.com/contributionpolicy/answer/7422880).
10. WHERE a Google review is marked as translated, THE Branch_Page SHALL show "Translated by Google" on that review's card.
11. WHEN a Google review's text is longer than 45 words, THE Branch_Page SHALL show the first 45 words followed by an ellipsis, with the review link from criterion 2 leading to the full text.
12. THE Branch_Page SHALL set the Google review block apart from other content with a visible border, a background colour, or at least 24 CSS pixels of whitespace.
13. WHEN the Branch_Page shows Curated_Reviews, THE Branch_Page SHALL show an Initials_Avatar beside each Curated_Review author name.
14. WHILE the Branch_Page shows Curated_Reviews, THE Branch_Page SHALL keep the notice "Reviews shown with permission. Source: Google." and omit the "Google Maps" attribution, which is reserved for content returned by the Places_API.
15. THE Branch_Page SHALL escape every reviewer name, review text and URI before output.

### Requirement 9: Company profile fact sheet

**User Story:** As the Owner, I want the facts in my company profile listed with their page numbers, so that I can confirm them before they appear on the website.

#### Acceptance Criteria

1. THE Agent SHALL render all 33 pages of the full-size Company_Profile to images and read every page, including pages that have no text layer.
2. THE Agent SHALL keep the page renders outside the repo (under /tmp) and commit zero page renders.
3. THE Fact_Sheet SHALL list each fact in English with the Company_Profile page number where the fact appears.
4. WHERE a fact was translated from Malay, THE Fact_Sheet SHALL quote the original Malay wording beside the English.
5. THE Fact_Sheet SHALL give each fact exactly one status: Clear (read without doubt and consistent with the repo's other sources), Check (hard to read, in conflict with another source, a figure that changes over time, or a medical, legal or credential claim) or Owner-confirmed.
6. WHERE a Company_Profile fact conflicts with a figure already used on the site (branches, doctors, panels, Google rating or review count, social follower counts), THE Fact_Sheet SHALL list both values with both sources and mark the fact Check.
7. THE Fact_Sheet SHALL record, for each fact used on a v2 page, the page and section where the fact appears.
8. THE Fact_Sheet SHALL contain zero patient names, patient photos, patient identifiers and individual patient records, while aggregate figures are allowed.

### Requirement 10: v2 About page

**User Story:** As a patient or partner, I want an About page that tells the group's story, values, leadership, network and governance, so that I can trust Poliklinik Walid before I message the clinic.

#### Acceptance Criteria

1. THE About_Page SHALL load at http://localhost:8090/prototype-v5/about.html.
2. THE About_Page SHALL open with a page hero that holds the page's only h1, a lead paragraph of 40 words or fewer, and a WhatsApp action to the General_Line with a prefilled message.
3. THE About_Page SHALL tell the corporate story using the approved copy in page-governance.php and Clear or Owner-confirmed Fact_Sheet facts.
4. THE About_Page SHALL present the group's philosophy, using the approved copy in page-governance.php and any Clear mission, vision or values from the Fact_Sheet, and end that section with the motto "Your Health Journey, Our Commitment".
5. THE About_Page SHALL present the leadership: Dr Walid Utagha (Principal doctor, minor surgery) and Dr Anis (Lead doctor, antenatal and women's health), each with a photo, name, role and area of care.
6. THE About_Page SHALL use the same doctor portraits as the V2_Homepage doctor cards (pending Q11).
7. THE About_Page SHALL summarise the 6-branch network by region (Klang Valley; Penang and Kedah; Perak), name the 4 minor surgery centres (Ampang, Jalan Baru, Tasek Gelugor and Sungai Petani), and link to the Branch_Directory on the Contact_Page.
8. THE About_Page SHALL show The Walid standard with the same 4 commitments as the V2_Homepage, without step numbers.
9. THE About_Page SHALL show the same proof figures as the V2_Homepage: TikTok 561K, Facebook 119K, Instagram 30.8K, and the Google rating and review count chosen in Q4.
10. THE About_Page SHALL show a community section that covers the February 2025 Taman Nirwana health screening already shown on the V2_Homepage, plus any Clear or Owner-confirmed community programmes in the Fact_Sheet.
11. WHERE the community section uses the February 2025 event photos, THE About_Page SHALL use only photos in which members of the public cannot be identified (pending Q7).
12. IF the Owner withholds consent for the event photos, THEN THE About_Page SHALL show the community section as text only, with zero empty image frames.
13. THE About_Page SHALL end the main content with a governance section that uses the approved governance copy from page-governance.php (MMC registration of the doctors and confidentiality of patient records under the PDPA 2010) and the line "Walid Healthcare Group Sdn. Bhd. (1466692-A)".
14. IF a fact is marked Check in the Fact_Sheet, THEN THE About_Page SHALL omit that fact.
15. IF the Owner has not confirmed the doctor count and the panel count (Q5), THEN THE About_Page SHALL omit both counts.
16. IF a doctor's qualification, credential or MMC number is not Owner-confirmed, THEN THE About_Page SHALL omit that item.
17. THE About_Page SHALL have a unique title element and a unique meta description.

### Requirement 11: v2 Contact page

**User Story:** As a visitor ready to get in touch, I want one page with both WhatsApp lines and every branch's location, so that I can message the right line or get directions in one tap.

#### Acceptance Criteria

1. THE Contact_Page SHALL load at http://localhost:8090/prototype-v5/contact.html.
2. THE Contact_Page SHALL show the General_Line (014-252 1684) and the Minor_Surgery_Line (017-549 7593), each with the line's purpose, number and WhatsApp action.
3. WHEN a visitor activates the General_Line action, THE Contact_Page SHALL open https://wa.me/60142521684 with the prefilled message "Hi Poliklinik Walid, I have a general enquiry."
4. WHEN a visitor activates the Minor_Surgery_Line action, THE Contact_Page SHALL open https://wa.me/60175497593 with the prefilled message "Hi, I would like to ask about minor surgery."
5. THE Contact_Page SHALL contain zero form elements (form, input, textarea and select), zero booking widgets, zero email addresses and zero tel: links.
6. THE Contact_Page SHALL show the Branch_Directory with the 6 branches grouped by region in this order: Klang Valley (Ampang); Penang and Kedah (Jalan Baru, Tasek Gelugor and Sungai Petani); Perak (Parit Buntar and Kuala Kangsar).
7. THE Branch_Directory SHALL show for each branch a photo, the branch name, the area line, the service badges, a WhatsApp link and a Directions link.
8. THE Branch_Directory SHALL show the "HQ" badge for Ampang, the "Minor surgery" badge for Ampang, Jalan Baru, Tasek Gelugor and Sungai Petani, the "Physiotherapy" badge for Jalan Baru, and the "General practice" badge for Parit Buntar and Kuala Kangsar.
9. THE Branch_Directory SHALL use the shopfront photo with alt text naming the branch for Ampang, Jalan Baru and Tasek Gelugor, and a clinic interior photo with empty alt text for Sungai Petani, Parit Buntar and Kuala Kangsar (pending Q8).
10. WHEN a visitor activates a branch's WhatsApp link, THE Contact_Page SHALL open the General_Line with a prefilled message naming that branch.
11. WHEN a visitor activates a branch's Directions link, THE Contact_Page SHALL open a Google Maps search for "Poliklinik Walid" followed by the branch name, in a new tab.
12. THE Branch_Directory SHALL give each branch entry a stable anchor id in the form br-<branch-slug>, matching the ids used on the V2_Homepage.
13. THE Contact_Page SHALL show the head office address "Poliklinik Walid Ampang, No 1, Block 2, City Garden Commercial Centre, Taman Nirwana, 68000 Ampang, Selangor" with a Directions link.
14. THE Contact_Page SHALL show the TikTok, Facebook and Instagram links with the same https URLs as the V2_Homepage footer.
15. THE Contact_Page SHALL show zero opening hours and zero branch phone numbers (pending Q6).
16. THE Contact_Page SHALL carry compliance text (MMC registration, PDPA 2010 and the company registration number) only in the footer.
17. THE Contact_Page SHALL have a unique title element and a unique meta description.

### Requirement 12: Shared v2 look and navigation for the new pages

**User Story:** As a visitor, I want the new pages to look and behave like the rest of v2 and to be reachable from every v2 page, so that the site feels like one site.

#### Acceptance Criteria

1. THE About_Page and THE Contact_Page SHALL reuse the V2_Prototype header, primary navigation, footer, icon set, styles.css, app.js and self-hosted fonts.
2. THE V2_Prototype primary navigation on index.html, international.html, about.html and contact.html SHALL link "About" to about.html and "Contact" to contact.html.
3. THE V2_Prototype footer "Explore" list on the same 4 pages SHALL link "About us" to about.html and "Contact" to contact.html.
4. THE V2_Homepage "About & governance" link SHALL point to about.html.
5. THE V2_Prototype primary navigation on about.html and contact.html SHALL link Services, Doctors, Branches and Promotions to the matching sections of index.html, and International to international.html.
6. THE V2_Prototype SHALL keep the current targets of the "See all services", "All doctors" and "All branches" links (pending Q16).
7. WHILE a visitor is on the About_Page or the Contact_Page, THE V2_Prototype primary navigation SHALL mark that page's item with aria-current="page".
8. WHEN a visitor opens the menu with the menu toggle, THE V2_Prototype SHALL show every navigation item in the open menu, including About and Contact.
9. WHILE the browser reports prefers-reduced-motion: reduce, THE About_Page and THE Contact_Page SHALL show all content with no entrance animation.
10. IF app.js fails to run, THEN THE About_Page and THE Contact_Page SHALL show all content within 3 seconds of page load.

### Requirement 13: Rules for owner photos

**User Story:** As the Owner, I want only safe, permitted photos on the site, so that no patient's privacy or dignity is put at risk.

#### Acceptance Criteria

1. IF a photo shows a patient, THEN THE Changed_Pages SHALL show that photo only when the patient's written consent is on record.
2. THE Changed_Pages SHALL use zero photos of surgery, specimens or removed tissue as page imagery.
3. THE Changed_Pages SHALL use zero photos in which a child appears.
4. THE Changed_Pages SHALL take images only from the Owner_Photo_Folder, existing repo assets and approved Generated_Assets, and use the Company_Profile as a source of facts and wording only.
5. THE About_Page and THE Contact_Page SHALL use zero promo posters from "Promo terkini" (the posters are in Malay, show prices and branch phone numbers, and expire).
6. WHEN an Owner_Photo_Folder image is added to a page, THE Agent SHALL convert the image to WebP, strip all metadata including GPS location, and size the image to at most twice the largest CSS width at which the image displays.
7. THE Agent SHALL keep each newly added image file at 200 KB or less.
8. THE Changed_Pages SHALL give each informative image alt text that describes the image content, and give each decorative image an empty alt attribute.
9. THE Changed_Pages SHALL use branch-specific alt text only for the 3 shopfronts identified from signage (Ampang, Jalan Baru and Tasek Gelugor) until the Owner names the other shopfronts (Q8).
10. THE Agent SHALL list in the delivery report every v2 page that uses the February 2025 event photos, pending Owner consent (Q7).

### Requirement 14: Higgsfield approval gate and spend control

**User Story:** As Akmal, I want to approve every paid generation batch with a clear credit ceiling, so that no credits are spent without my explicit go-ahead.

#### Acceptance Criteria

1. WHEN the Agent plans a Generation_Batch for an Asset_Slot, THE Agent SHALL first show at least two structurally different visual directions as free previews (a written description, a CSS mock or an SVG mock) and wait for Akmal to pick one.
2. WHEN Akmal picks a direction, THE Agent SHALL send an Approval_Request.
3. THE Approval_Request SHALL list the assets that already serve the slot, the generation route, the model, the number of outputs, the live price per output from `higgsfield generate cost`, the credit ceiling, the retry budget of at most 2 correction rounds, and the live balance from `higgsfield account status`.
4. THE Approval_Request SHALL explain the batch in simple Bahasa Melayu (plain everyday words, no technical jargon).
5. IF Akmal has not replied with an explicit "ok go" to the current Approval_Request, THEN THE Agent SHALL make zero paid generation calls.
6. WHEN Akmal replies "ok go" to an Approval_Request, THE Agent SHALL run only the generations listed in that Approval_Request.
7. IF an "ok go" does not name the direction or variant to generate, THEN THE Agent SHALL ask Akmal before any paid call.
8. IF the price of a planned generation is unknown, THEN THE Agent SHALL stop before any paid call and report the missing price.
9. WHILE a Generation_Batch runs, THE Agent SHALL report the running spend and stop at the credit ceiling, including when planned outputs remain.
10. WHEN an output has a specific problem, THE Agent SHALL name the problem before starting a correction round, within the limit of 2 correction rounds per batch.
11. WHERE an Asset_Slot needs video, THE Agent SHALL get Akmal's approval of the still plate before any spend on video for that slot.
12. THE Agent SHALL use only the free read-only commands (`higgsfield account status`, `higgsfield generate cost` and `higgsfield model get`) before an "ok go".
13. THE Agent SHALL generate only through the route Akmal confirms (Q9).
14. THE Agent SHALL re-check prices, model availability and balance live before each Approval_Request and treat remembered values as unknown (a saved note from 28 Nov 2026 says seedance1_5 is not a valid job type, although an earlier list showed the model).
15. WHEN a Generation_Batch or a correction round ends, THE Agent SHALL append one row to the Credit_Ledger with the date, tool and model, the credits actually charged, the purpose, the approver and the output paths.

### Requirement 15: Generated content rules and candidate slots

**User Story:** As the Owner, I want generated visuals limited to abstract brand graphics, so that the site never shows fake people, fake clinics or fake proof.

#### Acceptance Criteria

1. THE Generated_Graphic SHALL contain only abstract organic brand graphics (navy #232B8F, gold #C9A227, the pillar accents and off-white) or simple line illustrations.
2. IF a Generated_Graphic shows a doctor, patient, face, person or human figure, clinic scene, medical instrument, surgery, blood, or any text, letters, numbers or logo, THEN THE Agent SHALL reject the Generated_Graphic.
3. WHERE a Generated_Graphic moves, THE Generated_Graphic SHALL use slow organic movement in which no shape crosses more than 10 percent of the frame width per second, with zero flashes.
4. WHERE a Generated_Graphic moves, THE Generated_Graphic SHALL exclude dot-and-line particle networks, glowing blurred orbs and fast gradient meshes.
5. THE Agent SHALL propose Generated_Assets only for these Asset_Slots: header plates for the About_Page, the Contact_Page and the Doctors_Archive; one abstract loop of 10 seconds or less for the About_Page or Contact_Page hero; optional line illustrations for the 6 minor surgery category cards on the Services_Archive; and optional Photo_Upscales of compressed branch photos.
6. WHERE a line illustration is proposed for a minor surgery category card, THE Generated_Graphic SHALL show an abstract or anatomical motif with no instrument, needle, blood, wound or intimate anatomy (pending Q15).
7. WHERE a category line illustration is generated, THE Agent SHALL use the illustration only after Dr Walid approves the illustration's medical accuracy.
8. WHERE a Photo_Upscale is generated, THE Agent SHALL use the lowest creativity setting the upscale model offers.
9. IF a Photo_Upscale differs from the source photo in any signage text, object or person when compared side by side at 100 percent zoom, THEN THE Agent SHALL reject the Photo_Upscale.
10. IF Higgsfield offers no faithful upscale model on the account's plan, THEN THE Agent SHALL skip the Photo_Upscale slot and report the finding.
11. THE V1_Homepage and THE V2_Homepage SHALL keep the current heroes, with zero generated video.

### Requirement 16: Handling and fallbacks for generated assets

**User Story:** As the developer, I want every generated asset stored, optimised and optional, so that pages stay fast and keep working when an asset is rejected.

#### Acceptance Criteria

1. WHEN a generation finishes, THE Agent SHALL download the output before the result URL expires and save the web version in the repo (prototype-v5/assets/ for v2 slots, wp-content/themes/walid-child/assets/img/ for v1 slots).
2. THE Agent SHALL keep full-size originals larger than 1 MB outside the repo.
3. THE Agent SHALL convert each generated image to WebP at no more than twice the image's largest displayed CSS width, at 200 KB or less.
4. THE Agent SHALL convert each generated video to a silent H.264 MP4 with zero audio streams, plus a WebP poster still, at 2 MB or less.
5. WHEN a Generated_Asset is saved, THE Agent SHALL inspect the real file (dimensions, plus duration, frame rate and audio streams for video, using ffprobe) and record the results before use.
6. IF a generated loop shows a visible jump at the loop point, THEN THE Agent SHALL reject the loop.
7. WHILE the browser reports prefers-reduced-motion: reduce, THE Asset_Slot SHALL show the poster still of a generated loop and download zero video bytes.
8. WHERE a generated loop plays automatically for more than 5 seconds, THE Asset_Slot SHALL offer a visible pause control (WCAG 2.2.2).
9. THE Asset_Slot SHALL start downloading a generated video only after the page's text content has rendered.
10. IF a Generated_Asset is absent or rejected, THEN THE Asset_Slot SHALL show the slot's CSS or existing-plate fallback with the page layout and content complete.

### Requirement 17: Brand, copy and conversion rules on every changed page

**User Story:** As the Owner, I want every changed page to follow the agreed brand and copy rules, so that the site stays consistent and on-message.

#### Acceptance Criteria

1. THE Changed_Pages SHALL contain zero em-dash characters (U+2014) in visitor-facing text.
2. THE Changed_Pages SHALL contain zero uses of the "not a..., not a..." construction.
3. THE Changed_Pages SHALL show visitor-facing text in English, apart from proper names and the language name "Bahasa Malaysia".
4. THE Changed_Pages SHALL use WhatsApp links to the General_Line or the Minor_Surgery_Line as the only calls to action.
5. THE Changed_Pages SHALL contain zero Removed_Items.
6. THE Changed_Pages SHALL use navy #232B8F and gold #C9A227 as brand colours, green #1E8E66 for calls to action and WhatsApp green #25D366 for WhatsApp actions.
7. THE V1_Theme SHALL wrap every added or changed visitor-facing string in a WordPress translation function with the walid text domain.
8. THE Changed_Pages SHALL give every social link a non-empty https URL to the brand's own profile.
9. THE Changed_Pages SHALL contain zero placeholder flags such as [confirm], [TBD] or [permission pending] in visitor-facing text.
10. THE Changed_Pages SHALL keep body text at a contrast ratio of at least 4.5:1 against the text's background.

### Requirement 18: Verification

**User Story:** As Akmal, I want each change checked in real browser engines and in local WordPress, so that "done" means verified behaviour.

#### Acceptance Criteria

1. WHEN the v2 work is complete, THE Agent SHALL load index.html, international.html, about.html and contact.html in Playwright Chrome and Playwright WebKit at every Verification_Matrix viewport.
2. WHEN a v2 page has been scrolled to the bottom, THE V2_Prototype SHALL show zero horizontal overflow (document scrollWidth no greater than clientWidth), zero page errors, zero console errors and zero broken images.
3. WHEN the v2 pages load with prefers-reduced-motion: reduce, THE V2_Prototype SHALL show all content.
4. WHILE a v2 page is emulated on a touch device, THE V2_Prototype SHALL give every link and button outside running text a tap target of at least 24 by 24 CSS pixels.
5. WHEN the v1 work is complete, THE Agent SHALL lint every changed PHP file with php -l inside the Docker container, with zero errors.
6. WHILE WP_DEBUG is on, THE Local_WordPress SHALL return HTTP 200 with zero PHP warnings or notices for /, /services/, /doctors/, /doctors/dr-walid/, /doctors/dr-anis/, the Minor Surgery service page and one branch page.
7. WHEN the Review_Feed is tested with a fixture Places_API response that holds a review with a photo, a review without a photo, a review with a non-https URI, a translated review and a review longer than 45 words, THE Branch_Page SHALL render each case as Requirements 7 and 8 describe.
8. WHEN the v1 work is complete, THE Agent SHALL check /services/, /doctors/ and both Doctor_Profiles in Playwright Chrome and Playwright WebKit at every Verification_Matrix viewport for zero horizontal overflow, zero broken images and zero YouTube requests before a video card is tapped.
9. WHEN verification ends, THE Agent SHALL report which checks ran and passed, which checks did not run, and what stays unverified (for example the Live_Site, real touch devices and the live Places_API).

### Requirement 19: Delivery hygiene

**User Story:** As the team (Akmal, Kiro and OMP), I want the changes packaged cleanly, so that the live deploy and the shared working tree stay safe.

#### Acceptance Criteria

1. WHEN v1 files change, THE Agent SHALL raise the Version header in wp-content/themes/walid-child/style.css above 0.4.9.
2. THE Deploy_Manifest SHALL list the exact v1 files changed since the commit the Live_Site runs (theme 0.4.7), with a plain-English summary, verification steps, the rollback step, the Owner's wp-admin edit list from Requirement 5 and the doctor slugs the Bundled_Photo needs (dr-walid and dr-anis).
3. THE Deploy_Manifest SHALL state whether the walid-cpts plugin or the ACF field groups changed.
4. THE Deploy_Manifest SHALL follow the layout of docs/DEPLOY-BATCH-UI-POLISH.md and the zip method in HANDOFF.md section 9 (git archive from the commit).
5. THE Agent SHALL stage only files changed by this work, by explicit path, with zero use of `git add -A` or `git add .`.
6. IF git status shows changes the Agent did not make, THEN THE Agent SHALL leave those changes unstaged and list the changed paths in the delivery report.
7. IF uncommitted theme 0.4.9 changes sit in files this work edits, THEN THE Agent SHALL ask Akmal whether to commit the 0.4.9 changes first as a separate commit (Q12).
8. THE Agent SHALL commit zero secrets, zero copies of .kiro/settings/mcp.json, zero Company_Profile page renders and zero patient data.
9. THE Agent SHALL leave prototype-v5/ uncommitted unless Akmal asks for a commit (Q12).
10. THE Agent SHALL report that edits under concepts/ stay local, because concepts/ is gitignored.
11. WHEN the work is complete, THE Agent SHALL update the "Where we are" section of .kiro/steering/project-context.md and the README.md status table.

## Open Questions

Each question has a default that applies until Akmal or the Owner answers.

- **Q1. Assumption A1.** Are asks 1 (video strip) and 2 (doctor photos) changes to the v1 WordPress pages? Default: yes, v1.
- **Q2. Specialist band.** Should the bundled Dr Anis photo also switch on the homepage Specialist_Band? On the Live_Site this would publish the antenatal section ("Antenatal care, led by a dedicated specialist.", "Pregnancy scans from 7 weeks onward") with the next theme upload. Default: no; the section stays hidden until a Doctor_Photo is set in wp-admin.
- **Q3. Review cache and Google's terms.** Section 15.3 of the Service Specific Terms lets a site cache only latitude and longitude from the Places API (place IDs are exempt), and the 12-hour cache stores review text, names and photo links. Options: keep 12 hours (the feed's current setting), shorten the cache, or fetch on every page view (more billed calls and slower pages). Decide before the API key goes live. Default: keep 12 hours and 1 hour; nothing is cached today because no key is set.
- **Q4. Google review count.** v2 shows 1,098 (docs/08, the earlier owner-confirmed figure). The Live_Site shows 1,130 (walid_stats(), Ampang Google Maps listing on 16 Nov 2026). Which figure goes on v2? Default: match the V2_Homepage (1,098). Recommendation: use 1,130 on every page, since that figure is newer and already live.
- **Q5. Doctor and panel counts and credentials.** The Owner to confirm "18 trained doctors", "20+ registered panels" and Dr Anis's exact credential. Default: the figures stay where they already appear and stay off the new pages; doctors show roles only.
- **Q6. Branch phone numbers.** Signage and posters show branch numbers (Ampang sign 017-224 8275, Tasek Gelugor sign 017-432 9173, a Dr Anis Sungai Petani poster 012-6150619). Showing them conflicts with WhatsApp-only routing. Default: not shown.
- **Q7. Event photo consent.** Consent for the February 2025 Taman Nirwana event photos, which the V2_Homepage already uses. Default: the About_Page may reuse the same photos, flagged in the delivery report, with the text-only fallback ready.
- **Q8. Unnamed shopfronts.** The Owner to say which shopfront photos belong to Sungai Petani, Parit Buntar and Kuala Kangsar. Default: those branches show interiors with empty alt text.
- **Q9. Higgsfield route.** Use the @higgsfield/cli (verified working on 1 Nov), or follow the saved note that Magnific and Higgsfield run from "Chrome Profile 2 only"? Default: zero paid calls until Akmal names the route in the first Approval_Request.
- **Q10. Company profile facts before sign-off.** May Clear facts appear on the :8090 prototype before the Owner signs off the Fact_Sheet? Default: yes for Clear facts, since the Owner reviews them on the prototype; Check facts stay off.
- **Q11. About page portraits.** Use the suit cut-outs on the V2_Homepage, or the scrub portraits used on v1 /doctors? Default: the suit cut-outs, to match the V2_Homepage.
- **Q12. Commits.** (a) The theme 0.4.9 clinic-interior work is uncommitted in helpers.php, single-branch.php, archive-branch.php, style.css and assets/img/clinic/, and this work edits helpers.php, single-branch.php and style.css. Commit 0.4.9 first on its own? (b) prototype-v5/ is untracked, so v2 exists only on this disk. Commit v2 now? Default: ask before either commit. Recommendation: do both.
- **Q13. Initials on other v1 review spots.** Should the v1 homepage reviews, service pages and International page also get initials avatars? Default: branch pages only; the rest wait for the v2 port.
- **Q14. Video strip height on phones.** At the top of /services, the 2-column grid of four 9:16 thumbnails is roughly 800 to 900 CSS pixels tall on phones (an estimate from the current CSS). Keep the grid, or show one swipeable row on phones? Default: keep the current grid.
- **Q15. Two category illustrations.** "Therapeutic & Joint Injections" and "Minor Gynaecological & Urological Procedures" would need instruments or intimate anatomy to illustrate literally. Use an abstract symbol, or no illustration? Default: no illustration for those two.
- **Q16. "All branches" link.** Should the v2 "All branches" link point to the Contact_Page Branch_Directory instead of v1 /branches/? Default: unchanged.
