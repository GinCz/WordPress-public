# 📋 Development Roadmap & Third-Party Plugin Replacement Candidates

> **Project:** [VladiMIR+AI WordPress Plugin Suite](https://github.com/GinCz/WordPress-public/tree/main/WordPress-plugins)  
> **Repository:** [GinCz/WordPress-public](https://github.com/GinCz/WordPress-public/tree/main/WordPress-plugins)  
> **Author:** `VladiMIR (GinCz) + AI`  
> **Current Status:** Production auto-update standardization + micro-plugin development queue `(VladiMIR+AI✅)`.

---

## 🚨 PRIORITY #1: Standardization & Reinstallation of Proprietary Plugins for Native Auto-Updates

### 1. Problem & Objective
Some production servers may still have early builds of proprietary `(VladiMIR+AI✅)` plugins installed prior to the integration of the native auto-update client (`vladimir-ai-updater.php`) or with legacy archive directory structures.
**Objective:** Cleanly reinstall plugins from official ZIP releases in [GinCz/WordPress-public](https://github.com/GinCz/WordPress-public/tree/main/WordPress-plugins), ensuring seamless native WordPress updates via `updates.json`.

---

### 2. Standardization Policy for Suite Plugins

Because all plugins in the suite use optimal reference defaults (including `wp-seo-micro`, `404-410-301`, `image-resizer`, and `wp-simple-post-order`), all suite plugins are standardized for direct upgrades and clean file-structure replacement while preserving database settings:
1. `404-410-301` — SEO 404/410 + redirects.
2. `classic-editor-tinymce` — Classic editor and extended toolbar.
3. `clean-head-meta` — `<head>` cleanup and anti-fingerprinting.
4. `disable-update-emails` — Update notification email silencer.
5. `image-resizer` — Automatic upload scaling.
6. `translit-cyr-lat` — Cyrillic/European to Latin URL slug transliteration.
7. `wp-allow-html-cats` — Sanitized HTML in category descriptions.
8. `wp-auto-sku` — 5-digit SKU generation for WooCommerce.
9. `wp-bulk-delete-clean` — Batch cleanup utility.
10. `wp-online-counter` — Live online visitor counter in admin bar.
11. `wp-seo-micro` — Ultra-light SEO module.
12. `wp-simple-post-order` — Drag & drop post and taxonomy sorting.
13. `wp-test-email-micro` — Diagnostic test email dispatch.

---

### 3. Strict System Permissions Policy (Non-Root Rule)
> [!CAUTION]
> **Strictly prohibited to install or unpack plugins as `root`!**
> If files or directories in `wp-content/plugins/` are owned by `root:root`, the native WordPress updater will fail with permission errors when overwriting files during updates.

* All operations must run **strictly as the site owner** (`chown -R <web_user>:<web_user>` and `chmod -R u=rwX,go=rX`).

---

### 4. Deployment Status & Results

| Server / Environment | Scope | Sites | Updated Modules | Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **`DE-222`** (`[DE-MASTER-NODE]`) | All WordPress sites on server | **40 sites** | **481 modules** | ✅ 100% upgraded to fresh builds with `vladimir-ai-updater.php` and `vladimir-ai-i18n.php`, permissions set per FastPanel user (`user:group`). | 🟢 **100% DONE** |
| **Pilot `detailing-alex.eu`** | Pilot validation | 1 site (`alex_detailing`) | 11 modules | ✅ Verified: all plugins active, HTTP 200 OK. | 🟢 **Success** |

---

## 🎯 Third-Party Plugin Candidates for Micro-Replacements

Below is a list of heavy third-party plugins targeted for analysis on live sites to eliminate ad spam, telemetry, redundant scripts, and bloated DB tables by building lightweight standalone micro-plugins.

---

### 1. 💬 wpDiscuz
- **Original Plugin:** `wpdiscuz` (gVectors Team)
- **Original Issues:** Heavy commenting system loading massive JS/CSS libraries (Font Awesome, rating/voting/poll scripts), creating dozens of extra MySQL tables, and slowing page loads.
- **Micro-Version Goals (`wp-comments-micro`):**
  - Fast, modern comment form with AJAX submission without page reloads.
  - Nested replies with a clean modern design.
  - Basic like/upvote system in pure Vanilla JS without external icon fonts.
  - Anti-spam protection via honeypot fields and Cloudflare Turnstile integration.
  - 100% compatibility with native WordPress comments without custom tables.

---

### 2. 🧩 WPCode Lite (Insert Headers and Footers)
- **Original Plugin:** `insert-headers-and-footers` (WPCode / WPBeginner)
- **Original Issues:** Aggressive marketing, persistent Pro upsells, cloud snippet library making remote requests, telemetry, and admin overhead.
- **Micro-Version Goals (`wp-code-micro` / `wp-seo-micro` extension):**
  - Header/body/footer code injection is already built into `wp-seo-micro`.
  - For arbitrary PHP/JS/CSS snippets: ultra-simple WordPress hook-based snippet manager with zero cloud connections, telemetry, or ads.
  - Conditional tag support (homepage only, products only, logged-in users only).

---

### 3. 🧾 PDF Invoices & Packing Slips for WooCommerce
- **Original Plugin:** `woocommerce-pdf-invoices-packing-slips` (WP Overnight)
- **Original Issues:** Heavy PDF rendering libraries, bloated settings, persistent paid template/extension upsells.
- **Micro-Version Goals (`woo-pdf-invoices-micro`):**
  - Lightweight 1-click PDF Invoice and Packing Slip generation from WooCommerce admin and customer emails.
  - Full support for Czech and European business identifiers (IČO, DIČ, order number as variable symbol).
  - Czech banking QR code (`QR platba`) generation directly on invoices.
  - Clean HTML/CSS template without inflating server memory.

---

### 4. 🔐 LoginPress
- **Original Plugin:** `loginpress` (WPBrigade)
- **Original Issues:** Dozens of unnecessary customizer scripts, add-on upsell banners (Social Login, 2FA Pro, reCAPTCHA Pro), heavy styles.
- **Status:** Replaced by [`wp-login-branding`](./wp-login-branding/)!
  - `wp-login.php` branding: custom logo, background (color / image), form and button styling.
  - Logo URL pointing to site home (`login_headerurl`) and title (`login_headertext`).
  - Clean glassmorphic UI under 150 lines of pure PHP with zero dependencies.

---

### 5. 🍪 EU Cookie Law
- **Original Plugin:** `eu-cookie-law`
- **Original Issues:** Outdated jQuery scripts, render-blocking behavior, limited styling flexibility, caching conflicts (WP Rocket, Nginx FastCGI).
- **Micro-Version Goals (`wp-cookie-consent-micro`):**
  - Pure Vanilla JS cookie consent micro-banner (< 3 KB, zero jQuery).
  - Consent stored in `localStorage` / cookies without extra server AJAX requests.
  - Zero layout shift (CLS = 0) and full mobile responsiveness.
  - GDPR / Czech compliance with "Accept All", "Reject", and Privacy Policy link.

---

### 6. 🎥 Embed Plus for YouTube Gallery, Livestream and Lazy Loading with Facades
- **Original Plugin:** `youtube-embed-plus`
- **Original Issues:** Bloated plugin with hundreds of options, Pro subscription banners, heavy YouTube API calls, and JS players hurting PageSpeed scores.
- **Micro-Version Goals (`wp-youtube-facade-micro`):**
  - Smart lazy-load video facade: renders only a lightweight thumbnail image with an SVG Play button.
  - Actual heavy YouTube `<iframe>` loads **only on user click**.
  - Bandwidth savings: speeds up initial page load by 1–2 MB and significantly improves Google PageSpeed Insights scores.
  - Responsive 16:9 aspect ratio and playlist shortcode/URL support.

---

## 📅 Status & Priorities

| # | Area / Plugin | Target Micro-Plugin | Complexity | Priority |
|---|---|---|---|---|
| **0** | **Auto-update standardization for zero-config plugins** | *All 17 suite plugins* | Medium | 🔥 **TOP-1 (Done / Verified)** |
| 1 | **EU Cookie Law** | `wp-cookie-consent-micro` | Low | 🔥 High |
| 2 | **Embed Plus for YouTube** | `wp-youtube-facade-micro` | Medium | 🔥 High |
| 3 | **LoginPress** | `wp-login-branding` | Low | ✅ **Completed** |
| 4 | **WPCode Lite** | `wp-code-micro` / `wp-seo-micro` | Medium | ⚡ Medium |
| 5 | **PDF Invoices & Packing Slips** | `woo-pdf-invoices-micro` | High | ⏳ Planned |
| 6 | **wpDiscuz** | `wp-comments-micro` | High | ⏳ Planned |

---
*Document maintained as part of the [VladiMIR+AI WordPress Suite](https://github.com/GinCz/WordPress-public/tree/main/WordPress-plugins).*
