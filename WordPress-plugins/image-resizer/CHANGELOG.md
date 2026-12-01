# CHANGELOG - Smart Image Resizer on Upload

Versioning format: YYYY-MM__<generation>.<build> (see [../README.md](../README.md)).
Monotonically increasing version: each update must strictly increment the build number.

---

## 2026-10__1.41 — 2026-10-21

- **Clean Core & Cloudflare Removal**: Completely removed Cloudflare CDN routing, custom CDN subdomains, and URL rewrite filters from the plugin. The plugin returns to its single core purpose: ultra-fast, reliable automatic resizing and optimization of image uploads on local disk. This eliminates any risks of broken image URLs (404/NXDOMAIN), CORS font blocking, or Cloudflare accessibility issues in Russia.
- **Maintained Instant Update Check**: Preserved direct in-admin button (`🔄 Check for Plugin Updates Now`) to flush transients on demand.

---

## 2026-10__1.40 — 2026-10-21

- **Zero-Config Cloudflare Mode**: Enabling Cloudflare CDN now operates 100% automatically without requiring any manual subdomain or URL input. Sends 1-year Cloudflare Edge caching headers (`Cache-Control: public, max-age=31536000`, `CDN-Cache-Control: max-age=31536000`). Custom subdomain input moved to an optional advanced toggle.
- **Instant Update Check & Transient Bypass**: Added a direct in-admin button (`🔄 Check for Plugin Updates Now`) to immediately flush WordPress transient caches and trigger core plugin update checks. `vladimir-ai-updater` now forces fresh manifest fetches whenever WordPress checks for updates.

---

## 2026-10__1.39 — 2026-10-21

- **Branding & Clarity**: Renamed plugin to **Image Resizer on Upload & Cloudflare CDN (VladiMIR+AI✅)** to explicitly reflect Cloudflare Edge CDN caching capabilities.
- **Interactive Cloudflare Setup Guide**: Added 1-click domain auto-suggestion button (`🪄 Fill: https://cdn.domain.com`) and a clear 3-step in-admin DNS setup walkthrough.
- **Fail-Safe Preserved**: Retains strict local execution by default for Russian servers and `.RU` domains.

---

## 2026-10__1.38 — 2026-10-20

- **Cloudflare Edge Delivery & Optimization Integration**: Added optional Cloudflare Edge delivery toggle (`enable_cloudflare`) and custom CDN/Worker domain input (`cloudflare_domain`).
- **Fail-Safe for Russian Domains (.RU / .RF)**: Disabled strictly by default (`default: 0`). When disabled, operates 100% locally via GD/Imagick with zero external network requests.
- **Dynamic URL Rewriting Without Database Modification**: Image URLs are dynamically filtered on-the-fly (`wp_get_attachment_url`, `the_content`, `wp_calculate_image_srcset`), guaranteeing zero DB pollution. Turning off the checkbox immediately restores local URLs.

---

## 2026-09__1.37 — 2026-09-21

- **Codebase maintenance & independence**: Removed standalone updater dependency, streamlined standalone micro-plugin architecture, synchronized suite versioning.

---

## 2026-09__1.24 — 2026-09-20

- **Final HTTP 500 Crash Resolution.** Shared modules (`vladimir-ai-updater.php`, `vladimir-ai-i18n.php`) are no longer duplicated across every plugin — they are bundled in `404-410-301`, while other plugins load them when present and operate cleanly without them.
- Root cause: side-by-side copies from different releases triggered function redeclaration errors and crashed sites, compounded by stale PHP-FPM OPcache bytecode. Keeping a single canonical copy eliminates the issue at its root.
- Deployment script `WordPress/deploy/wp_deploy_vladimir_plugins.sh` now automatically removes leftover duplicate copies from older installations.

---

## 2026-09__1.23 — 2026-09-20

- **Fixed fatal HTTP 500 error.** Shared modules (`vladimir-ai-updater.php`, `vladimir-ai-i18n.php`) previously existed as copies in each plugin folder. When mismatched release copies coexisted on a site, constant guards alone were insufficient — PHP threw `Cannot redeclare vladimir_ai_update_manifest()`.
- Both modules now guard not only by constant, but also via `function_exists()` checks, preventing collisions even across mixed versions or stale PHP OPcache.

---

## 2026-09__1.22 — 2026-09-20

- Suite release synchronization: shared update client and i18n translation module updated to this version.
- Removed `wc-admin-default-sort-date` from the suite — merged into `wp-simple-post-order`, where admin list sorting is configurable and leaves WooCommerce products untouched by default.

---

## 2026-09__1.21 — 2026-09-20

- **Canonical Plugin Repository Location.** All plugin URIs, documentation links, and settings footers were standardized to the public GitHub repository. Legacy intermediate paths are no longer used.
- **Tokenless Auto-Updates.** Because the repository is public, the update client fetches the manifest via standard HTTPS from `raw.githubusercontent.com` and downloads ZIP releases without requiring tokens in `wp-config.php`.
- **Auto-Update Security.** Package URLs in the manifest are strictly validated against an HTTPS allow-list so a tampered manifest cannot redirect updates to untrusted origins.
- Added `index.php` ("Silence is golden") to the plugin directory to prevent directory listing.

---


## 2026-09__1.19 - 2026-09-19

- Added 8-language localization for plugin descriptions: EN, RU, CS, DE, IT, ES, FR, PL.
- Unified localization in ladimir-ai-i18n.php using the ll_plugins hook and fallback to English.
- Integrated branding tag (VladiMIR+AI✅) across all language descriptions.

---

## 2026-09__1.18 - 2026-09-19

### Suite Standardization Release

- Adopted standard versioning schema YYYY-MM__<generation>.<build> across all suite modules.
- Standardized branding tag (VladiMIR+AI✅) in Plugin Name.
- Unified update mechanism with GitHub API updater: Update URI: https://vladimir-ai.updates/image-resizer + ladimir-ai-updater.php.
- Standardized metadata requirements: Requires at least: 6.0 and Requires PHP: 7.4.
- Reorganized codebase into clean modular architecture.
