# 📜 WordPress Plugin Versioning & Release Standards
> **WordPress Ultra-Light Plugins Suite (VladiMIR+AI)**  
> *Repository:* [GinCz/WordPress-public](https://github.com/GinCz/WordPress-public/tree/main/WordPress-plugins)  
> *Author:* **VladiMIR (GinCz) + AI**  
> *Policy Version:* v2026-09-21

---

## 🚨 MANDATORY RULES

> [!CAUTION]
> ### 🛑 1. NO DIRECT WP-CONTENT EDITS ON LIVE SITES
> **Strictly prohibited** to make any changes, patch, or overwrite plugin files directly on live production sites (`/var/www/.../wp-content/plugins/...`).
> 
> **Unified Development Cycle:**
> 1. All changes are made **exclusively in the central repository** (`GinCz/WordPress-public/WordPress-plugins/`).
> 2. A **monotonically increasing version** of the plugin is created (e.g., `2026-10__1.33`).
> 3. `CHANGELOG.md`, `updates.json`, and the release ZIP archive in `zips/` are updated.
> 4. Changes are pushed to GitHub (`git push origin main`).
> 5. The plugin **automatically updates across all sites and servers** during the scheduled update cycle (`wp_update_all.sh` / WordPress auto-updates).

> [!IMPORTANT]
> ### 🔢 2. MANDATORY VERSION INCREMENT ON EVERY CHANGE
> Every plugin in the suite has its **own independent version**.
> When making **ANY** change to a plugin (code edit, bugfix, refactoring, adding/removing files, styling or markup changes):
> 1. **MANDATORY:** Increment the version number in the `Version: YYYY-MM__<G>.<BB>` header of the plugin's main PHP file (`WordPress-plugins/<slug>/<slug>.php`).
> 2. **MANDATORY:** Add a changelog entry in the corresponding plugin's `CHANGELOG.md` under the new version.

---

## 🔢 Versioning Format
Versions follow a unified pattern:
`YYYY-MM__<Generation>.<Build>`

* **`YYYY-MM`** — Current year and month (e.g., `2026-09`).
* **`__`** — Double underscore (separator between date and generation).
* **`<Generation>`** — Architectural generation of the plugin (currently `1`).
* **`.<Build>`** — Monotonically increasing build number (e.g., `.37`, `.38`, `.39`...).

**Example:** `2026-09__1.37`

---

## ⚙️ Automated CI/CD Release Pipeline
On every push to the `main` branch in the `WordPress-plugins/**` directory, the build validation process verifies versions against [updates.json](./updates.json):

1. **Version Comparison:** The script reads the version from the `<slug>.php` header and compares it with the version in [updates.json](./updates.json).
2. **Processing Conditions:**
   * **`File Version > updates.json Version`** ➡️ The plugin is included in the release plan, the ZIP archive in `zips/` is rebuilt, and [updates.json](./updates.json) is updated.
   * **`File Version == updates.json Version`** ➡️ The plugin is not re-released (no changes).
   * **`File Version < updates.json Version`** ➡️ **CRITICAL ERROR (`SystemExit`)**. Version downgrades are strictly prohibited.

---

## 📋 Plugins in Catalog (17 Modules)
1. [`404-410-301`](./404-410-301/) — `404-410-301.php`
2. [`classic-editor-tinymce`](./classic-editor-tinymce/) — `classic-editor-tinymce.php`
3. [`clean-head-meta`](./clean-head-meta/) — `clean-head-meta.php`
4. [`disable-update-emails`](./disable-update-emails/) — `disable-update-emails.php`
5. [`image-resizer`](./image-resizer/) — `image-resizer.php`
6. [`translit-cyr-lat`](./translit-cyr-lat/) — `translit-cyr-lat.php`
7. [`wp-allow-html-cats`](./wp-allow-html-cats/) — `wp-allow-html-cats.php`
8. [`wp-auto-sku`](./wp-auto-sku/) — `wp-auto-sku.php`
9. [`wp-bulk-delete-clean`](./wp-bulk-delete-clean/) — `wp-bulk-delete-clean.php`
10. [`wp-login-branding`](./wp-login-branding/) — `wp-login-branding.php`
11. [`wp-media-cleaner`](./wp-media-cleaner/) — `wp-media-cleaner.php`
12. [`wp-online-counter`](./wp-online-counter/) — `wp-online-counter.php`
13. [`wp-seo-micro`](./wp-seo-micro/) — `wp-seo-micro.php`
14. [`wp-simple-post-order`](./wp-simple-post-order/) — `wp-simple-post-order.php`
15. [`wp-site-stats`](./wp-site-stats/) — `wp-site-stats.php`
16. [`wp-test-email-micro`](./wp-test-email-micro/) — `wp-test-email-micro.php`
17. [`wp-weather-holidays`](./wp-weather-holidays/) — `wp-weather-holidays.php`
