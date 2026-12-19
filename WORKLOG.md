# 📋 WordPress Infrastructure & Plugin Engineering Worklog

> Repository: [GinCz/WordPress-public](https://github.com/GinCz/WordPress-public)  
> Host: `DE-222` (`[DE-MASTER-NODE]`)  
> Target Network: 11 International Classified & Business Directory Portals  
> Author: Vladimir Bulantsev (@GinCz) & AI  
> Date: 2026-11-23

---

### [2026-12-18 01:33] GIN-Gallery-Micro (`gin-gallery-micro`) v2026-12__1.01 — Uniform Thumbnail Row Height
- **Fix:** Image `744` (`1600x1110`) had a taller aspect ratio (`1.44:1`) than `742/743/745` (`1.60–1.76:1`), causing uneven card height in the grid. Updated `.gin-gm-card` to `aspect-ratio: 16 / 10` with `object-fit: cover` so all thumbnails in a row align identically while the fullscreen lightbox continues to display full uncropped images.
- **Release & Deploy:** Bumped `gin-gallery-micro` to `2026-12__1.01`, rebuilt `zips/gin-gallery-micro.zip`, updated `updates.json` and `CHANGELOG.md`, and deployed to `tstwist.cz` (`DE-222`).

### [2026-12-18 00:46] GIN-Gallery-Micro (`gin-gallery-micro`) v2026-12__1.00 — Created & Deployed to tstwist.cz
- **New Plugin (`gin-gallery-micro` v`2026-12__1.00`):**
  - Created ultra-lightweight gallery plugin in `WordPress-plugins/gin-gallery-micro/` with `vladimir-ai-updater.php`, `vladimir-ai-i18n.php`, `updates.json`, `CHANGELOG.md`, `README.md`, and `zips/gin-gallery-micro.zip`.
  - Features `GIN Galleries` admin CPT with Media Library multi-select, reordering, and optional per-photo captions (empty by default).
  - Frontend renders proportional uncropped thumbnail grids (`[gin_gallery id="..." columns="4"]` / `[gin_gallery ids="..."]`), hover caption overlays only when non-empty, and a native vanilla JS fullscreen lightbox with bottom caption, keyboard navigation, and touch swipe.
- **Deployment (`tstwist.cz` on `DE-222`):**
  - Installed and activated `gin-gallery-micro` v`2026-12__1.00` (`tstwist:tstwist`).
  - Created gallery ID `747` ("Finalisty mistrovství světa") with attachments `742,743,744,745` and updated post `237` to `[gin_gallery id="747" columns="4"]`. Verified `CARDS=4`, `EMPTY_HOVER_CAPTIONS=0`.

### [2026-12-18 00:43] tstwist.cz — Removed NextGEN Gallery & Migrated Post 237 to Native Gallery
- **Root Cause & Audit:** NextGEN Gallery v4.8.0 (`nextgen-gallery`) triggered Nginx `.htaccess` warnings for `/wp-content/uploads/ngg-originals/` and `*_backup` files while being used on only 1 published post (ID `237`) with 1 gallery (4 images).
- **Backup:** Exported `wp_ngg_gallery`, `wp_ngg_pictures`, `wp_ngg_album`, `wp_posts` and copied `/wp-content/gallery/` + `/wp-content/uploads/ngg-originals/` to `/root/backups/tstwist_ngg_20261218/` on `DE-222`.
- **Migration & Cleanup:** Imported the 4 images (`MCCS_Slama_Vanisova1.jpg`, `Formace_Girls1.jpg`, `Parova_formace1.jpg`, `Formace_Madonna1.jpg`) into WP Media Library (IDs `742,743,744,745`, ownership `tstwist:tstwist`), replaced `[ngg ...]` in post `237` with `[gallery ids="742,743,744,745" link="file" columns="4" size="medium"]`, deactivated and deleted `nextgen-gallery`, removed `/wp-content/gallery` and `/wp-content/uploads/ngg-originals`, and dropped `wp_ngg_*` tables.

### [2026-12-18 00:28] AntiCapture (`gin-local-captcha`) v2026-12__1.10 — Universal English AntiSpam & Deployment to tstwist.cz
- **Plugin Upgrade (`gin-local-captcha` 1.0.3 -> `2026-12__1.10`):**
  - Migrated `gin-local-captcha` into `WordPress-plugins/gin-local-captcha/` with `vladimir-ai-updater.php`, `vladimir-ai-i18n.php`, `updates.json`, `CHANGELOG.md`, `README.md`, and `zips/gin-local-captcha.zip`.
  - Replaced all Russian UI/error strings with universal English `AntiSpam:` challenge label + math expression (`0` Cyrillic characters verified).
  - Implemented Cloudflare-grade multi-layer defense: HMAC-SHA256 one-time JTI replay protection (`gin_lc_used_<jti>`), stealth honeypot, behavioral time-trap, inline JS browser integrity & `navigator.webdriver` headless bot check, `CF-Connecting-IP`-aware IP rate limiting (WAF-Lite), XML-RPC disablement, anonymous REST `/wp/v2/users` enumeration block, and guest comment link-flood guard.
  - Added Admin Settings (`Settings -> AntiSpam Shield`) with live telemetry counters, appearance customizer, and toggleable checkboxes + live `Active` / `Not installed` status badges for WordPress Core (Login, Register, Lost Password, Comments), WooCommerce (Login, Register, Checkout, Lost Password), WPForms, Contact Form 7, Elementor Pro Forms, Fluent Forms, Gravity Forms, and Ninja Forms.
- **Deployment (`tstwist.cz` on `DE-222`):**
  - Installed and activated `gin-local-captcha` v`2026-12__1.10` on `/var/www/tstwist/data/www/tstwist.cz` with `tstwist:tstwist` ownership.
  - Verified via WP-CLI `eval` that `gin_lc_render_fields(true)` renders `AntiSpam:` and detected active integrations (`wp_login`, `wp_register`, `wp_lostpassword`, `wp_comments`, `wpforms`).

### [2026-12-15] study-italy.eu — GeoIP links in Telegram contact notifications
- Updated the production Flatsome template `wp-content/themes/flatsome/page-contact-solodilin.php` on `RU-109`. Only WP Telegram notifications from the contact form receive emoji, labeled fields, and a separate `Открыть в GeoIP` link to IPinfo for public IPv4/IPv6 addresses. Link previews are disabled. The original email is preserved.
- Backed up the original template to `/root/backups/study-italy-contact-20261215/page-contact-solodilin.v001.php` and deployed the validated `v002` template atomically. To roll back, restore the original template with its existing ownership and mode.
- Verified PHP syntax and the WordPress/WP Telegram path for EN and RU submissions, public IPv4 and IPv6, private and invalid addresses, and long text. Telegram returned HTTP 200 and a `text_link` entity for a labeled test notification. IPinfo returned a browser HTML page with the test IP's city and country. Public contact-page HTTP probes from the available hosts were reset or timed out; the notification was verified through the deployed PHP template.

### [2026-12-04] TSTwist — расширение сетки видео
- **Задача:** Увеличить видимый размер видео на странице `https://tstwist.cz/video/`, сохранив две колонки на десктопе и одну на мобильных устройствах.
- **Изменение:** В production MU-плагине `tstwist-video-grid.php` для breakpoint от 768 px добавлены `width: calc(100% + 30px)` и `margin-left: -15px` для использования полной ширины строки Flatsome; `gap` изменён с `30px` на `50px`; колонки используют `repeat(2, minmax(0, 1fr))`. После сообщения владельца выявлено, что шорткод оборачивает iframe в `<p>` с shrink-to-fit шириной: добавлены `width: 100%` для `.video-grid p` и `.video-grid strong`, чтобы iframe занимал ширину колонки.
- **Бэкап/откат:** Перед исправлением ограничения iframe создан `/var/www/tstwist/data/www/tstwist.cz/wp-content/mu-plugins/tstwist-video-grid.php.bak_20261204_200403`. Откат — восстановить этот файл поверх текущего.
- **Проверка:** В браузере ширина каждого iframe и его колонки совпала — 467.5 px при двух колонках и `gap: 50px`; HTTPS отдаёт обновлённый CSS. Мобильное правило оставлено без изменения.

### [2026-11-27 21:50] Full WordPress Ecosystem Audit (58 Sites): Cloudflare Turnstile & Legacy Plugins
- **Task Context:** Comprehensive audit of all WordPress sites on servers DE-222 (40 sites) and RU-109 (18 sites) to verify Cloudflare Turnstile CAPTCHA status and identify outdated, inactive, or potentially insecure plugins.
- **Cloudflare Turnstile Audit Results (58 sites total):**
  - **Cloudflare Turnstile Active:** 50 sites (33 on DE-222, 17 on RU-109).
  - **Turnstile Missing (7 sites):**
    - DE-222: `car-bus-autoservice.cz`, `megan-consult.cz`, `kadernik-olga.eu`, `eurasia-translog.cz`, `car-chip.eu`, `stopservis-vestec.cz`.
    - RU-109: `novorr-art.ru`.
  - **Installed but Inactive (1 site):** `lybawa.com` (DE-222) — `simple-cloudflare-turnstile` v1.44.7 [INACTIVE].
  - **Third-Party CAPTCHA Instead of Turnstile:** `car-chip.eu` — used `hCaptcha for WP` v5.5.0 instead of unified Cloudflare Turnstile.
- **Legacy & Risky Plugins Audit:**
  - **Vulnerabilities / Backup Tools on Production Sites:**
    - `lybawa.com`: active `duplicator` v5.2.0.
    - `alejandrofashion.cz`: active `duplicator-pro` v4.5.19.1.
  - **Outdated Plugin Versions:**
    - `kadernik-olga.eu`: legacy `wpforms` v1.5.9.3 (other sites standardized on `wpforms-lite` v2.0.5.2).
    - `novorr-art.ru`: legacy visual editor `wpueditors` v1.3.46 and `nextgen-gallery` v4.6.1.
  - **Sites with Inactive Plugin Bloat:**
    - `car-bus-autoservice.cz` (18 inactive plugins).
    - `ekaterinburg-sro.eu` (10 inactive plugins).
    - `detailing-alex.eu` (2 inactive: `wp-reviews-plugin-for-google`, `wptelegram`).
    - `timan-kuchyne.cz` (3 inactive).
    - `4ton-96.ru` (1 inactive: `instagram-feed`).
- **3-Tier Solution Plan:**
  - *Tier 1 (Tactical Patch):* Activate Turnstile on `lybawa.com`, remove Duplicator on `lybawa.com` and `alejandrofashion.cz`.
  - *Tier 2 (Full Standardization — Recommended):* Install and activate `simple-cloudflare-turnstile` on remaining 7 sites, replace `hCaptcha` on `car-chip.eu`, remove `duplicator` and clean inactive bloat.
  - *Tier 3 (Automated Monitoring):* Periodic cron integrity check for security plugins on DE-222 and RU-109.

---

### [2026-11-27 22:04] 100% Cloudflare Turnstile Deployment & Deep Cleanup of ekaterinburg-sro.eu
- **Task Context:** Achieved 100% coverage of all sites with official Cloudflare Turnstile (`simple-cloudflare-turnstile` v1.44.7) with autonomous Cloudflare key binding, removal of legacy/third-party CAPTCHAs and risky migration plugins, and full replacement of heavy legacy plugins on `ekaterinburg-sro.eu` with the `(VladiMIR+AI✅)` micro-plugin stack.
- **Completed Work:**
  1. **car-bus-autoservice.cz:**
     - Verified all 18 core plugins active.
     - Installed, activated, and configured `simple-cloudflare-turnstile` v1.44.7 with auto-service cluster keys (`0x4AAAAAABctSBTWHvacBrvg`).
  2. **Cloudflare Turnstile Unification Across Remaining Sites:**
     - `car-chip.eu`: removed legacy `hcaptcha-for-forms-and-more`, installed and configured `simple-cloudflare-turnstile` v1.44.7.
     - `kadernik-olga.eu`: deployed, activated, and configured `simple-cloudflare-turnstile` v1.44.7 (`0x4AAAAAABdIZ-flr4OcAjkU`).
     - `megan-consult.cz`: deployed, activated, and configured `simple-cloudflare-turnstile` v1.44.7 (`0x4AAAAAABdS6C6NtVMmb6tC`).
     - `eurasia-translog.cz`: deployed, activated, and configured `simple-cloudflare-turnstile` v1.44.7 (`0x4AAAAAABdS6C6NtVMmb6tC`).
     - `stopservis-vestec.cz`: deployed, activated, and configured `simple-cloudflare-turnstile` v1.44.7 (`0x4AAAAAABdq0Ftpl2Ud-P2p`).
     - `lybawa.com`: removed `duplicator`, activated and configured `simple-cloudflare-turnstile` v1.44.7.
     - `alejandrofashion.cz`: removed `duplicator-pro` (closed potential DB export exposure).
     - `novorr-art.ru` (RU-109): deployed, activated, and configured `simple-cloudflare-turnstile` v1.44.7 (`0x4AAAAAABY6bSX_kaw6b-K-`).
     - **Result:** 100% of sites (58 of 58) are now protected by Cloudflare Turnstile with unified rules (login, register, comments, reset, wpforms).
  3. **Deep Modernization of ekaterinburg-sro.eu:**
     - Deactivated and physically removed 8 heavy third-party plugins: `404-to-301`, `classic-editor`, `tinymce-advanced`, `cyr2lat`, `head-meta-data`, `imsanity`, `manage-notification-emails`, `wp-seopress`.
     - Deployed and activated 10 lightweight `(VladiMIR+AI✅)` micro-plugins:
       - `404-410-301` (v2026-10__1.33)
       - `wp-allow-html-cats` (v2026-09__1.31)
       - `classic-editor-tinymce` (v2026-09__1.31)
       - `clean-head-meta` (v2026-09__1.31)
       - `translit-cyr-lat` (v2026-09__1.31)
       - `disable-update-emails` (v2026-09__1.31)
       - `image-resizer` (v2026-10__1.41)
       - `wp-online-counter` (v2026-09__1.31)
       - `wp-seo-micro` (v2026-11__1.33)
       - `wp-simple-post-order` (v2026-09__1.38)
     - Inactive plugin count reduced to 0. Database and CPU load minimized.

---

### [2026-11-27 22:06] Total Micro-Plugin Standardization & Heavy Plugin Purge (58 Sites)
- **Task Context:** Verification pass across the entire WordPress ecosystem (DE-222 and RU-109) to guarantee that all proprietary `(VladiMIR+AI✅)` micro-plugins are installed and active on every site, and all heavy third-party equivalents are deactivated and physically deleted from `wp-content/plugins`.
- **Completed Work:**
  1. **DE-222 (NetCup Master):**
     - `eco-seo.cz`: deactivated and physically deleted heavy `cyr-and-lat` (replaced by active `translit-cyr-lat`).
     - `svetaform.eu`: deployed and activated `classic-editor-tinymce`.
     - Control audit result across 40 DE-222 sites: **0 sites with missing plugins, 0 sites with heavy equivalents**.
  2. **RU-109 (FirstVDS RU):**
     - `novorr-art.ru`: deactivated and physically deleted legacy `wpueditors` (replaced by `classic-editor-tinymce`).
     - `andrey-maiorov.ru`, `mtek-expert.ru`, `natal-karta.ru`: installed and activated `wp-online-counter`.
     - `tatra-ural.ru`, `stuba-dom.ru`: installed and activated `classic-editor-tinymce`.
     - `prodvig-saita.ru`: removed residual `clean-head-meta.php`.
     - Control audit result across 18 RU-109 sites: **0 sites with missing plugins, 0 sites with heavy equivalents**.
  3. **Final Ecosystem State:**
     - 100% of sites (all 58) fully standardized.
     - Active proprietary `(VladiMIR+AI✅)` stack on every site:
       `404-410-301`, `classic-editor-tinymce`, `clean-head-meta`, `disable-update-emails`, `image-resizer`, `translit-cyr-lat`, `wp-allow-html-cats`, `wp-online-counter`, `wp-seo-micro`, `wp-simple-post-order`, `wp-login-branding`, `wp-media-cleaner`, `wp-site-stats` + official `simple-cloudflare-turnstile`.
     - All heavy third-party plugins physically removed.

---

## 🌐 Network of 11 Portals
1. `doska-de.ru` (Germany - Primary pilot node)
2. `doska-cz.ru` (Czech Republic)
3. `doska-esp.ru` (Spain)
4. `doska-fr.ru` (France)
5. `doska-gr.ru` (Greece)
6. `doska-hun.ru` (Hungary)
7. `doska-isl.ru` (Iceland)
8. `doska-it.ru` (Italy)
9. `doska-mld.ru` (Moldova)
10. `doska-pl.ru` (Poland)
11. `doska-ua.ru` (Ukraine)

---

## 🛠️ Summary of Implementations & Upgrades

### 0. `wp-media-cleaner` (v1.04) — Universal Media Cleaner & Auto-Purge Engine
- **v1.04 Flatsome UX Builder & Multi-Node Rollout**:
  - Enhanced inline content scanner with deep shortcode support (`bg="..."`, `img="..."`, `image="..."`, `id="..."`, `[ux_image]`, `[ux_banner]`, `[section]`).
  - Strict SQL parenthesis precedence and full coverage of non-standard post types (Flatsome `blocks`, `ux_template`, Gutenberg `wp_block`).
  - Synchronized `VB_MEDIA_CLEANER_VERSION` runtime constant.
  - Successfully deployed, verified, and activated on `detailing-alex.eu` (Flatsome 3.18.1).
  - Multi-node propagation completed across all 12 existing sites on `DE-222` (`ru-tv.eu` and 11 `doska-*` portals).
  - Audited orphan images via WP-CLI scan: detected 2 legacy orphan images (0.25 MB) on `detailing-alex.eu` with zero impact on live content.

### 1. `wp-login-branding` (v1.01 & v1.02) — Authentication & Login Visual Architecture
- **v1.02 Dual-Line Header Branding & Auto-Update Engine**:
  - Added two clean, non-wrapping single lines directly under the national flag/logo:
    - Line 1: Site Title (`get_bloginfo('name')`) in bold white 15px with drop shadow.
    - Line 2: Administration Subtitle ("Site Administration Login") in soft violet 12.5px.
  - Kept total vertical footprint under 35px so login card remains fully within the viewport without vertical scroll.
  - Integrated `auto_update_plugin` filter into `VB_Login_Branding` and `vladimir-ai-updater.php` to enable seamless WordPress background auto-updates.
- **v1.01 Compact Viewport Polish**:
  - Reduced container, card, and input vertical margins/paddings so the entire authentication form (inputs, social buttons, Turnstile, submit button, single-line navigation, and copyright footer) fits cleanly within standard screen heights without vertical scrolling.
  - Eliminated header logo cropping on 768px/800px displays.
- **Removed Subtitle Badge**:
  - Eliminated redundant button under national logo containing country indicators. Focus is kept purely on site brand identity.
- **Suppressed Bulky Logout Alert**:
  - Hidden `#login-message` / `.login .message` for seamless card presentation.
- **Single-Line Glass Navigation**:
  - Replaced stacked WordPress links with a sleek single horizontal row: `Register • Lost your password? • ← Back to site`.
- **Turnkey Multi-Node Deployment**:
  - Activated and configured on all 11 portals.

### 2. `wp-board-directory` (v1.31 & v1.32) — Core Directory & Listing Architecture
- **Hardened Media Deletion Purge Engine (`VB_Media_Cleaner`)**:
  - Hooked into `before_delete_post` for `vb_listing`, `acadp_listings`, and `at_biz_dir`.
  - Scans all image meta keys (`_vb_images`, `images`, `_gallery_images`, `_listing_images`, `_company_logo`, `logo`, `_thumbnail_id`) supporting arrays, comma-delimited strings, and JSON strings.
  - Recursively purges all child attachments (`post_parent = $post_id`).
  - Calls `wp_delete_attachment($id, true)`: unlinks original upload, all intermediate scaled crops (`-150x150`, `-300x200`, `-1024x768`), and WebP counterparts from disk.
  - Verified with automated test: 0 orphaned image files left behind upon ad or company deletion.
- **Automated Company Submission Flow**:
  - User cabinet "My Companies" tab: "+ Add Company" and "+ Register Company" buttons point to `/add-listing/?type=company`.
  - In `templates/submit-form.php`: automatically pre-selects and activates the Company / Business Directory publication type card whenever `type=company` parameter is present.
  - Dynamically updates page header and title input placeholder to business naming format.
- **Localized Listing Page Title**:
  - Filtered `the_title` and updated database `post_title` on page `add-listing` (ID 354) across all 11 portals.
- **Location Dropdown Typographic Sanitation (v1.32)**:
  - Eliminated broken Unicode regional indicator flag codes (`DE`, `EU`, `RU`, `UA`) from `<optgroup>` labels in `VB_CPT::render_location_options()`. Windows font `Segoe UI Emoji` does not render flag glyphs in native HTML dropdowns, falling back to dangling Latin letters.
  - Optgroups now render with clean typography: Germany, Europe, Russia, Ukraine.
- **Interactive Quick-Select Location Buttons**:
  - Added dedicated quick-select pills (`.vb-quick-locations`) directly beneath the location dropdown in `templates/submit-form.php`: `[Capital]`, `[Whole Country]`, `[OnLine]`, `[Europe]`, `[Russia]`, `[Ukraine]`.
  - Implemented real-time two-way synchronization: clicking any quick pill instantly selects the corresponding option in the native `<select>`, and choosing any item in the dropdown highlights the matching pill.

### 3. VKontakte Social Login Deactivation
- Deactivated VKontakte OAuth across all 11 portals due to upstream VK OAuth security/redirect restrictions (`Security Error`).
- Cleaned `mo_openid_apps_list` to retain strictly Google OAuth (`Login with Google`).
- Set `mo_openid_vkontakte_enable` and `mo_openid_enable_custom_app_vkontakte` to `0`.
- Purged all stale/orphan VK linkages from `wp_mo_openid_linked_user`.

### 4. `wp-board-directory` (v1.37) — Multi-Phone Contact Buttons, Author Archive & Clickable Category Links
- **Multi-Phone Parsing & Dynamic Contact Actions**:
  - Implemented regex parser (`preg_split('/[,;\/|\n]+/', ...)`): safely parses multiple phone numbers from `_vb_phone` (and user profile meta fallbacks), sanitizing each number into valid E.164-compatible dial string.
  - Generates dedicated individual click-to-call buttons (`tel:<digits>`) for each phone number.
  - Generates dedicated WhatsApp click-to-chat buttons (`https://wa.me/<digits>`) for each valid phone number when dedicated `_vb_whatsapp` field is empty.
- **Author All Ads Button & Profile Links**:
  - Added "View All Listings (N)" button inside `.vb-contact-actions` linking directly to the author's public profile/ad archive.
  - Made author avatar and author display name clickable links pointing to the author archive.
- **Dedicated Author Archive Template (`templates/author.php`)**:
  - Routed `is_author()` via `route_templates` in `includes/class-shortcodes.php` to `templates/author.php`.
  - Renders a clean author profile card with large avatar (80px), author display name, pill badges (total published ads count, registration date, city), and bio description.
  - Renders a responsive grid of published `vb_listing` cards with pagination (`paginate_links`).
  - Added empty state handler when author has no published listings.
- **Clickable Taxonomy Links in Sidebar**:
  - Converted static category text in `.vb-sidebar-info-row` to a clickable link pointing to `get_term_link($primary_cat)`.
  - Converted static location text to a clickable link pointing to `get_term_link($primary_loc)`.
- **Author Filtering in Shortcodes & Search**:
  - Added `author` parameter support to `render_listings` (`[vb_listings]`) and `render_search` (`[vb_search]`), enabling filtered query by `author` parameter.
- **Packaging, Manifest & Multi-Node Rollout**:
  - Rebuilt package `WordPress-plugins/zips/WP_Board-Directory_(VladiMIR+AI)_1.37.zip` and `WordPress-plugins/zips/wp-board-directory.zip`.
  - Updated manifest in `GinCz/WordPress-public` `updates.json` to version `2026-11__1.37`.
  - Manually deployed and verified live on `doska-cz.ru`.
  - Propagated to all 10 remaining portals on `DE-222` (`doska-de.ru`, `doska-esp.ru`, `doska-fr.ru`, `doska-gr.ru`, `doska-hun.ru`, `doska-isl.ru`, `doska-it.ru`, `doska-mld.ru`, `doska-pl.ru`, `doska-ua.ru`) with zero hanging tasks and cache flushed.

### 5. `wp-board-directory` (v1.38) — Differentiated Author vs Administrator Role Badges
- **Context Separation for Ownership vs Moderation Privileges**:
  - Identified logic defect where `current_user_can('edit_post')` triggered the "Your Listing" badge when an administrator viewed another client's listing.
  - Implemented explicit role segregation: `$is_real_author = ($author_id === $current_uid)` vs `$is_admin_mode = (!$is_real_author && current_user_can('edit_post'))`.
  - Top management bar: real author sees "Your Listing", while administrator/moderator sees "Manage (Administrator)" in indigo `.vb-admin-badge`.
  - Sidebar block: real author sees "Manage Listing", while administrator sees "Administrator Mode".
  - Retained turnkey full edit/delete privileges for administrators without falsely claiming authorship of third-party ads.
- **Packaging, Manifest & Multi-Node Rollout**:
  - Rebuilt package `WordPress-plugins/zips/WP_Board-Directory_(VladiMIR+AI)_1.38.zip` and `WordPress-plugins/zips/wp-board-directory.zip`.
  - Updated manifest in `GinCz/WordPress-public` `updates.json` to version `2026-11__1.38`.
  - Deployed to `doska-cz.ru` and propagated to all 10 remaining portals on `DE-222`.

---

## 📦 Deployment Packages
- `WordPress-plugins/zips/WP_Board-Directory_(VladiMIR+AI)_1.38.zip`
- `WordPress-plugins/zips/WP_Board-Directory_(VladiMIR+AI)_1.37.zip`
- `WordPress-plugins/zips/wp-board-directory.zip`
- `WordPress-plugins/zips/WP_Login-Branding_(VladiMIR+AI)_1.04.zip`
- `WordPress-plugins/zips/WP_Login-Branding_(VladiMIR+AI)_1.03.zip`
- `WordPress-plugins/zips/wp-login-branding.zip`

### [2026-11-27 20:56] WordPress & Analytics: Deep Audit of Burst Statistics & Custom wp-site-stats Plugin
- **Task Context:** Detailed audit of original Burst Statistics (v3.7.5) revealed critical overhead (24 MB, 1,181 files, 24 DB tables, 3.4 MB MaxMind GeoIP database in uploads, persistent "Upgrade to Pro" banners, 3-goal limit in Free tier, heavy React SPA). Burst Statistics was completely uninstalled and all 24 tables dropped.
- **Custom `wp-site-stats` Plugin (v2026-11__1.00):**
  1. **Lightweight Architecture:** Created `wp-site-stats` in `WordPress-plugins/` weighing only 34 KB (700x lighter than the original).
  2. **Database:** Single compact indexed table `wp_site_stats` with automated daily 90-day retention cleanup (`vladimir_ss_daily_cleanup_cron`).
  3. **Privacy-First Tracking:** Asynchronous Beacon API tracking (`admin-ajax.php?action=vladimir_ss_track`), frontend script under 400 bytes. Full cookieless GDPR mode (monthly rotated anonymized hash, excludes administrators and search bots).
  4. **Zero-Disk Geolocation:** Instant country detection via Cloudflare headers (`HTTP_CF_IPCOUNTRY`), zero disk or CPU overhead.
  5. **Admin Dashboard:** Native modern dashboard (`WP-Admin -> Statistics`, `admin.php?page=site-stats`) with responsive KPI cards, lightweight SVG trend chart, and reports for pages, referrers, countries, devices, and browsers. Restricted to administrators (`manage_options`), zero ads or upsells.
- **Deployment & Verification:**
  - Deployed on DE-222 (`car-bus-autoservice.cz`).
  - Verified beacon dispatch and DB recording (HTTP 200 OK, `status: tracked`).
  - Cleared test records and enabled production tracking.

### [2026-11-27 21:05] SMM & Open Source: Google Maps Schedule & Open-Source Release of wp-site-stats
- **Task Context:**
  1. Scheduled 5 commercial Google Business Profile (Google Maps) posts for `car-bus-autoservice.cz`.
  2. Prepared full English documentation (`README.md`) and release package for `wp-site-stats` in public Open Source GitHub repositories.
- **Completed Work:**
  1. **Google Maps (GBP) — Publication Schedule:**
     - `2026-11-27 (Published):` Engine oil change (`Výměna motorového oleje s péčí o váš vůz`, `/vymena-motoroveho-oleje/`).
     - `2026-12-04 (Scheduled):` Pre-sale car detailing (`Příprava osobního vozu před prodejem – detailing`, `/detailing/`).
     - `2026-12-11 (Scheduled):` Wheel refurbishment and repair (`Komplexní renovace a oprava kol`, `/pneuservis/`).
     - `2026-12-18 (Scheduled):` Ceramic coating (`Keramický povlak (tekuté sklo) pro osobní vozidla`, `/detailing/`).
     - `2026-12-25 (Scheduled):` Tire mounting and balancing (`Montáž a vyvážení pneumatik s důrazem na kvalitu`, `/pneuservis/`).
  2. **Open Source Release of `wp-site-stats`:**
     - Created comprehensive English `README.md` covering architecture, DB schema, advantages over Burst Statistics/MonsterInsights, GDPR compliance, and installation instructions.
     - Synchronized plugin across public repositories (`WordPress-public/WordPress-plugins/`).
     - Built release archive `wp-site-stats.zip` and updated `updates.json`.
     - License: GPL-2.0-or-later, 100% free open-source tool with zero ads or telemetry.

## [2026-12-02 16:36] study-italy.eu: Full TZ Implementation (`RU-109`) & OpenCode Audit
- **Live Site (`https://study-italy.eu/`, `RU-109` `/var/www/anatoly_solodilin/data/www/study-italy.eu`):**
  - **Backup:** `/root/backups/study-italy_20261202/study_italy_bak.sql` (1.1 MB) + `flatsome_custom.tar.gz` (49 KB).
  - **MU-Plugin (`wp-content/mu-plugins/study-italy-cms.php`):** Registered CPTs `si_case`, `si_review`, `si_video` (`editor` access for `antoniosolodilin450@gmail.com`), automatic GD diagonal watermark (`Агентство Анатолия Солодилина` -> `wp-content/uploads/si_cases_wm/`), `si_submit_review` AJAX handler (draft creation + Telegram forwarding to `@study_italy_eu_ADMIN` via `study_ital_bot`), and `301` redirects (`/uslugi/`, `/ceny/`, `/programmy-i-ceny/`, `/services/` -> `/uslugi-i-ceny/`; `/en/services/`, `/en/prices/` -> `/en/services-and-prices/`).
  - **Templates Updated (RU & EN):** `page-home-solodilin.php`, `page-ceny-solodilin.php`, `page-contact-solodilin.php`, `page-otzyvy-solodilin.php`, `page-otzyv-forma-solodilin.php` (`/ostavit-otzyv/` #232, `/en/leave-review/` #233).
  - **Media & Seed Data:** Masked student names (`Dear ...`) on `letter_bocconi_bsc.jpg` and `letter_bocconi_msc.jpg` (`.bak` preserved); seeded 4 real reviews (`#234–#237`) and 4 watermarked cases (`#239`, `#241`, `#243`, `#245`).
- **OpenCode Audit (`C:\Users\USER\.local\share\opencode`, `D:\AI\OpenCode`):**
  - OpenCode failed to read `TZ_study-italy.pdf` (no PDF model support), mistakenly touched only the local reference mockup `study-italy-home-v7.html` (falsely claiming CSS consolidation while leaving 6 `<style>` tags), and never accessed `RU-109` or WordPress.
  - **Zero damage** to `D:\AI\OpenCode\`, `D:\AI\GitHub\`, or `RU-109`.

## [2026-12-06] Ru-TV CRM (`ru-tv-subscribers` v1.2.1) — UI Grid Fix & EDEM OTT Fields
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `assets/css/admin.css`: Fixed `.rutv-grid-2` / `.rutv-grid-3` horizontal overflow caused by WordPress `.regular-text` (`25em`) inside modal grids (`min-width: 0`, `width: 100%; max-width: 100%; box-sizing: border-box`).
  - `templates/subscriber-modal.php`: Added single-line `OTT ключ EDEM` (`ott_edem_key`) and right-hand `E-mail OTT кабинета EDEM` (`ott_edem_email`) in the `IPTV & OTT` tab.
  - `includes/class-db.php`, `includes/class-subscribers.php`, `includes/class-export.php`, `ru-tv-subscribers.php`: Added `ott_edem_key` and `ott_edem_email` DB columns, `admin_init` auto-migration (`rutv_maybe_upgrade_db`), AJAX save handling, search filtering, CSV export, and bumped version to `1.2.1`.
- **Verification:** `php -l` passed on all modified PHP files; `wp db query "SHOW COLUMNS FROM wp_rutv_subscribers LIKE 'ott_edem%';"` confirmed both columns exist.

## [2026-12-06] Ru-TV CRM (`ru-tv-subscribers` v1.2.2) — OTT EDEM Key Column & Table Widths
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `templates/dashboard.php`: Added dedicated `Ключ OTT EDEM` column (`.col-ott-key`) between `Телефон / Контакты` and `Устройства & OTT` displaying `ott_edem_key` and `ott_keys` as monospace badges; updated empty-state `colspan` from `7` to `8`.
  - `templates/dashboard.php`: Adjusted column widths — widened `Абонент / Город` (`230px` -> `260px`) and narrowed `Оплачено до` (`170px` -> `130px`).
  - `assets/css/admin.css`: Added `.rutv-ott-key-list`, `.rutv-ott-key-badge`, and mobile `.rutv-row .col-ott-key` styles.
  - `ru-tv-subscribers.php`, `CHANGELOG.md`: Bumped plugin version to `1.2.2`.
- **Verification:** `php -l` passed on `ru-tv-subscribers.php` and `templates/dashboard.php`; file ownership verified (`gincz:gincz`).

## [2026-12-06] Ru-TV CRM (`ru-tv-subscribers` v1.2.3) — Default Active Filter & "Все" Card
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `templates/dashboard.php`: Changed default `status_filter` from `all` to `active` (`Оплачены / Активны`), moved `Оплачены / Активны` to 1st position in stat cards and filter pills, moved `status_filter=all` to 2nd position and renamed from `На обслуживании` to `Все`.
  - `ru-tv-subscribers.php`, `CHANGELOG.md`: Bumped plugin version to `1.2.3`.
- **Verification:** `php -l` passed on `templates/dashboard.php` and `ru-tv-subscribers.php`.

## [2026-12-06] Ru-TV CRM (`ru-tv-subscribers` v1.2.4) — GIN-TV Official Client Email (45 Days) & Admin-Only OTT Email
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `templates/subscriber-modal.php`, `includes/class-subscribers.php`: Added `ott_edem_key` and admin-only `ott_edem_email` in `IPTV & OTT` tab with save/search support; clarified Tab 1 `email` as subscriber's personal email for GIN-TV billing reminders.
  - `includes/class-notifications.php`, `templates/settings.php`: Added `45` days (1.5 months) notification interval (`[45, 30, 21, 14, 7, 0]`); updated default client email template to official `GIN-TV` branding (`From: GIN-TV <info@ru-tv.eu>`) with zero mention of EDEM.
  - `ru-tv-subscribers.php`, `CHANGELOG.md`: Bumped plugin version to `1.2.4`.
- **Verification:** `php -l` passed on all 5 modified PHP files; ownership set to `gincz:gincz`.

## [2026-12-06] Ru-TV CRM (`ru-tv-subscribers` v1.2.5) — Single-Row Tariffs & Additional Info (3-Row)
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `templates/subscriber-modal.php`, `assets/css/admin.css`: Arranged `За 12 мес`, `За 6 мес`, `Валюта`, and `Обычно оплачивает` into a single 4-column row (`.rutv-grid-4`); added 3-row scrollable/unlimited-line `Дополнительная информация` (`additional_info`) textarea on Tab 1.
  - `includes/class-db.php`, `includes/class-subscribers.php`: Added `additional_info` (`TEXT NULL`) column to schema, DB table (`ALTER TABLE`), `save_subscriber()`, and search filter.
  - `ru-tv-subscribers.php`, `CHANGELOG.md`: Bumped plugin version to `1.2.5`.
- **Verification:** `SHOW COLUMNS` confirmed `additional_info` exists; `php -l` passed on all modified PHP files.

## [2026-12-06] Ru-TV CRM (`ru-tv-subscribers` v1.2.6) — Expiring 2-Month Filter & Tab 2 Cleanup
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `includes/class-subscribers.php`, `templates/dashboard.php`: Expanded `expiring` ("Скоро") filter and stat card window from `+30 days` to `+2 months` (`strtotime('+2 months', ...)`), and updated stat card label to `Заканчиваются (до 2 мес.)`.
  - `templates/subscriber-modal.php`: Removed `Stalker Portal Key / MAC` (`portal_key`) and `Логины и пароли к сервисам` (`ott_logins`) fields from Tab 2 (`IPTV & OTT`).
  - `ru-tv-subscribers.php`, `includes/class-subscribers.php`: Preserved legacy `ott_logins` and `portal_key` DB values when omitted from POST on update; added missing `ott_edem_key`, `ott_edem_email`, and `additional_info` pass-through in `rutv_ajax_save_subscriber()`; bumped plugin version to `1.2.6`.
- **Verification:** `php -l` passed on all 4 modified PHP files; `wp eval` confirmed `expiring_stat=1 expiring_rows=1` (`id=12`, `paid_until=2027-01-26`).

## [2026-12-06] Ru-TV CRM (`ru-tv-subscribers` v1.2.7) — Remove `ott_balance` & Reorganize Tab 1/Tab 2
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `templates/subscriber-modal.php`: Placed `email`, `paid_until`, and `status` into `.rutv-grid-3`; placed `city` and `address` into `.rutv-grid-2`; removed `ott_balance` and `ott_keys` from Tab 2 (keeping `ott_edem_key` left and `ott_edem_email` right).
  - `includes/class-db.php`, `includes/class-subscribers.php`, `includes/class-export.php`, `includes/class-notifications.php`, `includes/class-migrator.php`, `templates/dashboard.php`, `templates/settings.php`, `ru-tv-subscribers.php`: Completely removed `ott_balance` from code and dropped `ott_balance` column from `wp_rutv_subscribers`; preserved legacy `ott_keys` on save; bumped plugin version to `1.2.7`.
- **Verification:** `php -l` passed on all 13 PHP files; `SHOW COLUMNS` confirmed `has_ott_balance=NO`.

## [2026-12-06] Ru-TV CRM (`ru-tv-subscribers` v1.2.8) — Payments Table Width & Modal Vertical Scroll Fix
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `assets/css/admin.css`, `templates/subscriber-modal.php`, `assets/js/admin.js`: Widened `.rutv-modal-lg` to `980px`; wrapped `#rutv-payments-table` in `.rutv-table-scroll` with `table-layout: fixed` and `width: 100%; min-width: 0;` inputs/selects; narrowed `Метод` column to `85px`; fixed modal vertical scroll by adding flex column layout + `min-height: 0` on `#edit-modal-content`, `.rutv-modal-dialog form`, and `.rutv-modal-body`.
  - `ru-tv-subscribers.php`, `CHANGELOG.md`: Bumped `RUTV_VERSION` to `1.2.8` for asset cache-busting.
- **Verification:** `php -l` and `node -c` passed with zero errors.

## [2026-12-09] Ru-TV CRM (`ru-tv-subscribers` v1.2.9) — Sortable Subscriber Columns & Default Name Sort
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `includes/class-subscribers.php`: Added `phone` to `$allowed_orders`, changed default `RuTV_Subscribers::get_all()` sorting from `paid_until ASC` to `full_name ASC`, and added `full_name ASC` secondary tie-breaker when sorting by other columns.
  - `templates/dashboard.php`: Made `Абонент / Город` (`full_name`), `Телефон / Контакты` (`phone`), and `Оплачено до` (`paid_until`) table headers clickable with ASC/DESC toggle and active dashicon indicators; preserved `orderby`, `order`, and `s` across status filter cards and pills.
  - `assets/css/admin.css`: Added `.rutv-sort-link` and `.rutv-sort-icon` styles for sortable table headers.
  - `ru-tv-subscribers.php`, `CHANGELOG.md`: Bumped `RUTV_VERSION` to `1.2.9`.
- **Verification:** `php -l` passed on `ru-tv-subscribers.php`, `includes/class-subscribers.php`, and `templates/dashboard.php`; `wp eval` verified sorting for default (`full_name ASC`), `phone DESC`, and `paid_until ASC` (24 active rows); ownership set to `gincz:gincz`.

## [2026-12-09] Ru-TV CRM (`ru-tv-subscribers` v1.2.10) — Unified "Все" Filter & Archive Button Removal
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `includes/class-subscribers.php`: Updated `RuTV_Subscribers::get_all()` so `all` (and empty filter) returns all subscribers including `stopped` records.
  - `templates/dashboard.php`: Removed `📁 Архив / Стоп` stat card and `📁 Архив` / `Все в базе` filter pills; updated `Все` stat card and pill to display `$stats['total']` (`89`); kept `active` as default filter.
  - `ru-tv-subscribers.php`, `CHANGELOG.md`: Bumped `RUTV_VERSION` to `1.2.10`.
  - Also updated DB records: moved all 4 expired subscribers (`#4`, `#26`, `#36`, `#38`) to `stopped`, added payment `#445` (`3000.00 CZK`) and missing device/email/tariff fields for `#35` (Svetlana Tukhkanen).
- **Verification:** `php -l` passed; `wp eval` confirmed `active=25` and `all=89`; ownership set to `gincz:gincz`.

## [2026-12-09] Ru-TV CRM (`ru-tv-subscribers` v1.2.11) — Status Emoji in First ID Column
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `templates/dashboard.php`: Replaced `#` prefix in `.col-id` with status emoji (`✅` active, `🛑` stopped, `⚠️` expired), added tooltip `title` and `white-space: nowrap`, and widened `ID` header to `62px`.
  - `ru-tv-subscribers.php`, `CHANGELOG.md`: Bumped `RUTV_VERSION` to `1.2.11`.
- **Verification:** `php -l` passed on `ru-tv-subscribers.php` and `templates/dashboard.php`; ownership set to `gincz:gincz`.

## [2026-12-09] Ru-TV CRM (`ru-tv-subscribers` v1.2.12) — Phone Number Whitespace Normalization
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - Stripped whitespace from existing `wp_rutv_subscribers.phone` rows (`#20` `+420775190860`, `#35` `+420776888778`).
  - `includes/class-subscribers.php`: Normalized `phone` with `preg_replace('/\s+/u', '', ...)` in `RuTV_Subscribers::save_subscriber()`.
  - `ru-tv-subscribers.php`, `CHANGELOG.md`: Bumped `RUTV_VERSION` to `1.2.12`.
- **Verification:** `php -l` passed on `ru-tv-subscribers.php` and `includes/class-subscribers.php`; ownership set to `gincz:gincz`.

## [2026-12-09] Ru-TV CRM (`ru-tv-subscribers` v1.2.13) — EDEM Email Under OTT Key Column
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `templates/dashboard.php`: Rendered `ott_edem_email` directly below the OTT key badges in `.col-ott-key` (also shown if key is empty).
  - `assets/css/admin.css`: Added `.rutv-ott-edem-email` styling.
  - `ru-tv-subscribers.php`, `CHANGELOG.md`: Bumped `RUTV_VERSION` to `1.2.13`.
- **Verification:** `php -l` passed on `ru-tv-subscribers.php` and `templates/dashboard.php`; ownership set to `gincz:gincz`.

## [2026-12-09] Ru-TV CRM (`ru-tv-subscribers` v1.2.14) — Silent Modal Save Without Alert
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `assets/js/admin.js`: Removed `alert('✅ Карточка успешно сохранена!')` on `#rutv-subscriber-form` submit success; calls `self.closeModal()` and `window.location.reload()` directly.
  - `ru-tv-subscribers.php`, `CHANGELOG.md`: Bumped `RUTV_VERSION` to `1.2.14`.
- **Verification:** `node -c` and `php -l` passed; ownership set to `gincz:gincz`.

## [2026-12-09] Ru-TV CRM (`ru-tv-subscribers` v1.2.15) — Fix `closeModals()` Typo on Save
- **Site:** `https://ru-tv.eu/` (`/var/www/gincz/data/www/ru-tv.eu/wp-content/plugins/ru-tv-subscribers`)
- **Changes:**
  - `assets/js/admin.js`: Fixed `self.closeModal()` -> `self.closeModals()` on `#rutv-subscriber-form` submit success and added `.fail()` fallback to re-enable the submit button.
  - `ru-tv-subscribers.php`, `CHANGELOG.md`: Bumped `RUTV_VERSION` to `1.2.15`.
- **Verification:** `node -c` and `php -l` passed; ownership set to `gincz:gincz`.

## [2026-12-18] AntiCapture (`gin-local-captcha` v2026-12__1.11) — Cache-Proof REST/AJAX Challenge, JS PoW & Larger Typography
- **Repos:** `WordPress` & `WordPress-public` (`WordPress-plugins/gin-local-captcha`)
- **Changes:**
  - `gin-local-captcha.php`: Added `GET /wp-json/gin-lc/v1/challenge` REST route and `admin-ajax.php?action=gin_lc_challenge` fallback with `no-store` headers so cached pages and AJAX forms always get a fresh `jti` and math challenge.
  - `gin-local-captcha.php`: Added `gin_lc_fnv1a32()` and upgraded `gin_lc_js` to `v2:<jti>:<nonce>:<webdriver>:<mask>:<ms>` requiring a 10-bit `FNV-1a` Proof-of-Work bound directly to the one-time `jti`.
  - `gin-local-captcha.php`: Increased widget font sizes (`19px` label, `21px` equation/input, `44px` input height) with `max-width:100%` and `box-sizing:border-box` for clean fit without overflow.
  - `CHANGELOG.md`, `README.md`, `updates.json`, `zips/gin-local-captcha.zip`: Bumped version to `2026-12__1.11` and rebuilt release ZIP for automatic WordPress suite updates.
- **Verification:** `php -l` passed with zero syntax errors; PHP `gin_lc_fnv1a32()` and JS `fnv()` parity verified (`nonce=406`, `hash=996537344`).

## 2026-12-18 16:28 — `wp-site-stats` v2026-12__1.02: Optional GA4 Phone & Google Maps Click Tracking

- **Feature (`wp-site-stats.php`):** Added an optional toggle (`vladimir_ss_ga4_clicks_enabled`, **disabled by default**) in the Site Stats admin dashboard (`Google Ads / GA4 Conversion Clicks`).
- **Behavior when enabled:** Inside `#vladimir-ss-tracker`, listens for clicks on `tel:` links (`phone_click` with `phone_number`, `link_url`, `page_path`) and Google Maps links (`maps_click` with `link_url`, `page_path`), forwarding them to `window.gtag` / `window.dataLayer`.
- **Packaging:** Updated `WordPress-plugins/updates.json` to `2026-12__1.02` and rebuilt `WordPress-plugins/zips/wp-site-stats.zip`.
- **Live Deployment (`autoservis-praha.eu` on `DE-222`):** Deployed `wp-site-stats` v2026-12__1.02, enabled `vladimir_ss_ga4_clicks_enabled = 1`, removed temporary `mu-plugins/gin-ads-conversions.php`, flushed cache, and verified live HTML.

## 2026-12-18 16:34 — `wp-site-stats` v2026-12__1.03: 9-Language GA4 ↔ Google Ads Linking Guide

- **UI Enhancement (`wp-site-stats.php`):** Added a 3-step GA4 ↔ Google Ads linking & conversion import guide (`phone_click`, `maps_click`) inside the Site Stats settings box in all **9 languages** (`en`, `ru`, `uk`, `cs`, `de`, `fr`, `es`, `it`, `pl`) with direct buttons to `analytics.google.com`, `ads.google.com/aw/datamanager`, and `ads.google.com/aw/conversions/all`.
- **Packaging & Deployment:** Updated `updates.json` to `2026-12__1.03`, rebuilt `zips/wp-site-stats.zip`, and deployed via binary `scp` (UTF-8 without BOM) to `autoservis-praha.eu` on `DE-222`.

### 2026-12-18 16:45 — `wp-site-stats` v2026-12__1.04: 4-Column Dashboard Grid & New Widgets
- **Target:** `WordPress-plugins/wp-site-stats/wp-site-stats.php`, `WordPress-plugins/zips/wp-site-stats.zip`, `README.md`, live deploy to `https://autoservis-praha.eu/` (`DE-222`).
- **Changes:**
  1. Upgraded `.vladimir-ss-grid` to a responsive 4-column CSS Grid (`repeat(4, minmax(0, 1fr))`, `max-width: 1440px`, `align-items: stretch`).
  2. **Row 1 (4 equal-height squares):** `Devices & Browsers` (leftmost), `Top Referrers`, `Geography`, and new `Operating Systems (OS)` widget.
  3. **Row 2:** `Top Pages` (`span 2` width with single-line title/slug ellipsis), `Activity by Hour` (24h bar chart + 4 time-of-day buckets + peak hour), and `Recent Visits` (latest 8 hits).
  4. Added 9-language i18n strings and rebuilt `zips/wp-site-stats.zip`.
- **Verification:** `php -l` passed locally and on `DE-222`.

## 2026-12-18 16:52 — `wp-site-stats` v2026-12__1.05: Optional `AW-` Tag ID Field & Direct Google Tag Link

- **Enhancement (`wp-site-stats.php`):** Added optional `vladimir_ss_ads_aw_id` input (`AW-XXXXXXXXXX`) inside the Site Stats settings box (localized in all 9 languages) plus a direct button `🏷️ Google Tag (Find AW-ID)` (`https://ads.google.com/aw/tag`). When enabled + `AW-...` set, emits `gtag('config', 'AW-...')` automatically without requiring manual Site Kit Ads setup.
- **Packaging & Deployment:** Updated `updates.json` to `2026-12__1.05`, rebuilt `zips/wp-site-stats.zip` (preserving `1.04` 4-column grid + `1.05` Ads `AW-ID`), deployed via binary `scp` (UTF-8) to `autoservis-praha.eu` on `DE-222`, and verified `php -l` + `charset=utf-8`.

## 2026-12-18 17:10 — `wp-site-stats` v2026-12__1.06: Added `whatsapp_click` & `contact_page_view` (All 3 Languages)

- **Added Events:**
  - `whatsapp_click`: tracks clicks on `whatsapp://`, `wa.me/`, `api.whatsapp.com`, `chat.whatsapp.com`, `web.whatsapp.com`.
  - `contact_page_view`: fires automatically on `/kontakt/`, `/kontakty/`, `/contact/`, `/contacts/` (Czech, English, Russian).
- **Updated:** 9-language labels & step-2 guide in `wp-site-stats.php`, bumped `updates.json` to `2026-12__1.06`, rebuilt `zips/wp-site-stats.zip`, deployed via binary `scp` to `autoservis-praha.eu` (`DE-222`), and verified live HTML.

## 2026-12-18 17:31 — `wp-site-stats` v2026-12__1.07: Smart Referrer Domain Masking & Aggregation

- **Problem:** Long tracking/hash sub-sub-subdomains (e.g. `a90ff51a855d6a43db0428f375798f52.safeframe.googlesyndication.com`) overflowed the Traffic Sources card in the 4-column dashboard grid.
- **Changes (`wp-site-stats.php`):**
  - Added `vladimir_ss_format_referrer_domain()`: preserves root domains (including 2-level public suffixes like `.co.uk`, `.com.au`, `.com.ua`, etc.), keeps at most 1 compact subdomain (`<= 16` chars, total `<= 30` chars), and masks deep sub-sub-subdomains or long hash prefixes with `*.` (e.g. `*.googlesyndication.com`, `*.news.bbc.co.uk`).
  - Added `vladimir_ss_aggregate_referrers()`: fetches top 50 raw referrers, groups & sums views by formatted display domain, preserves original domains in the `title` hover tooltip, and slices top 10.
  - Updated both the **Traffic Sources (Referrers)** table and **Top Source** KPI card to use formatted domains + `title` tooltip + `table-layout: fixed` / `text-overflow: ellipsis` CSS guard (`.vladimir-ss-referrers-table`, `.vladimir-ss-ref-cell`).
- **Packaging & Deployment:** Bumped `updates.json` and plugin header to `2026-12__1.07`, rebuilt `zips/wp-site-stats.zip`, deployed via `scp` to `autoservis-praha.eu` (`DE-222`), and verified `php -l` + CLI domain test cases.

## 2026-12-18 17:38 — `wp-site-stats` v2026-12__1.08: Simplified 4-Step Guide & Working AW-ID / Site Kit Links

- **UX Simplification (`wp-site-stats.php`):** Replaced the 404 `/aw/tag` button with working direct links (`Google Site Kit` inside WP Admin, `ads.google.com/aw/datamanager` with `(AW-ID)` hint, `analytics.google.com`, `ads.google.com/aw/conversions/all`) and rewrote the 9-language guide into 4 crystal-clear numbered steps showing exactly where to copy `AW-XXXXXXXXXX`.
- **Packaging & Deployment:** Bumped `updates.json` to `2026-12__1.08`, rebuilt `zips/wp-site-stats.zip` (preserving `1.07` referrer domain masking), deployed via binary `scp` (UTF-8) to `autoservis-praha.eu` (`DE-222`), and verified `php -l` + `charset=utf-8`.

## 2026-12-19 15:46 — `wp-site-stats` v2026-12__1.09: Paid `ADS` Channel Breakdown in Traffic Sources

- **Feature (`wp-site-stats.php`):** Added `vladimir_ss_classify_traffic_source()` and `vladimir_ss_aggregate_traffic_sources()` to separate paid ad traffic from organic/direct inside the **Traffic Sources** box with a green **`ADS`** badge and `views (unique visitors)` count:
  - **Google ADS:** `gclid`, `gad_source`, `wbraid`, `gbraid`, `gclsrc`, `googlesyndication.com`, `doubleclick.net`, `googleadservices.com`, `utm_source=google` + paid `utm_medium`.
  - **Seznam ADS:** `sznclid`, `sklik.cz`, `utm_source=seznam|sklik` + paid `utm_medium`.
  - **Yandex ADS:** `yclid`, `yabs.yandex`, `utm_source=yandex` + paid `utm_medium`.
  - **Instagram ADS / Facebook ADS:** `fbclid` / paid `utm_medium` matched with `instagram.com` / `facebook.com` / `utm_source`.
- **Packaging & Deployment:** Bumped `updates.json` to `2026-12__1.09`, rebuilt `zips/wp-site-stats.zip`, deployed via binary `scp` (UTF-8) to `autoservis-praha.eu` (`DE-222`), and verified `php -l` + live query output.
