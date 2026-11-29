# Implementation Plan

- [x] 1. Assets: copy v2 CSS/JS/images into `assets/v2/`, fix image URLs; generate `chrome.css`
  - _Requirements: 1.1, 2.3_
- [x] 2. `inc/v2.php`: page detection, asset swap, document open/close, header, footer, fab, icons, chrome hooks
  - _Requirements: 1.2, 1.5, 2.1, 2.2, 2.3, 2.4_
- [x] 3. Data helpers: nav items, branch list, reviews, promotions
  - _Requirements: 1.3, 1.4, 3.3_
- [x] 4. Promotion post type (plugin) + ACF group + importer records and posters
  - _Requirements: 3.1, 3.2, 3.4_
- [x] 5. Templates: front-page, International, About, Contact
  - _Requirements: 1.1, 1.3, 1.4, 1.6_
- [x] 6. Verify: lint, WP_DEBUG smoke, Playwright matrix, copy checks
  - _Requirements: 4.1, 4.3_
- [x] 7. Deliver: versions, deploy manifest, steering/README, commit
  - _Requirements: 4.2_
