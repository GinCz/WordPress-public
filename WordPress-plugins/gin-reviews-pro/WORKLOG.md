# Worklog — GIN Reviews Pro

## 2026-12-10
- Designed and built `gin-reviews-pro` v1.0.0 as a lightweight, feature-rich replacement for `wpDiscuz`.
- Verified PHP 8.3 syntax (`php -l`) across all 8 PHP files with 0 errors.
- Deployed to `/var/www/sveta_tuk/data/www/balance-b2b.eu/wp-content/plugins/gin-reviews-pro` (`sveta_tuk:sveta_tuk`).
- Activated via WP-CLI and verified HTTP 200 live rendering on `https://balance-b2b.eu/otzyvy/`.

## 2026-12-10 (v1.0.1)
- Simplified default layout per Vladimir's feedback (`enable_summary=0`, `enable_criteria=0`, `enable_pros_cons=0`, `enable_photo_upload=0`, `enable_search_filter=0`).
- Combined Name, Email, and Company into a single 3-column row (`.grp-row-3`).
- Added Cloudflare Turnstile + fallback math captcha inside `.grp-form-actions`.
- Deployed to `balance-b2b.eu` and verified live on `https://balance-b2b.eu/otzyvy/`.

## 2026-12-10 (v1.0.2)
- Disabled `enable_headline` by default.
- Switched Cloudflare Turnstile to rectangular `data-size="normal"`.
- Added real IP (`CF-Connecting-IP`), signed device cookie (`grp_dev_id`), JS fingerprint, `localStorage` tracking, and Turnstile verification for 1-vote/1-review per IP/device enforcement.
- Deployed to `balance-b2b.eu` and verified live.

## 2026-12-10 (v1.0.3)
- Enforced manual moderation for all new top-level reviews when `auto_approve=0`, even if submitted by a logged-in admin.
- Deployed v1.0.3 to `balance-b2b.eu`.

## 2026-12-10 (v1.0.4)
- Enforced 1 emoji reaction per review (`_grp_react_ips` / `_grp_react_devs`, `grp_r_<cid>`).
- Enlarged emoji buttons and increased review text/header typography by ~20%.
- Deployed v1.0.4 to `balance-b2b.eu`.

## 2026-12-10 (v1.0.5)
- Restored instant auto-publish for Administrators and Editors (`moderate_comments`), verified `users_can_register=0` on `balance-b2b.eu`.
- Deployed v1.0.5 to `balance-b2b.eu`.

## 2026-12-10 (v1.0.6)
- Updated emoji reactions to 5 items (`❤️`, `🔥`, `🤩`, `💯`, `🙏`).
- Added instant client-side lock and `.grp-dimmed` visual state for already-voted groups.
- Deployed v1.0.6 to `balance-b2b.eu` and normalized duplicate heart count on comment #2.

## 2026-12-10 (v1.0.7)
- Made all vote & emoji buttons bright (`opacity: 1`).
- Disabled public replies (`enable_replies=0`) on frontend and backend.
- Deployed v1.0.7 to `balance-b2b.eu`.

## 2026-12-10 (v1.0.8)
- Merged form title, rating label, and star picker into one horizontal row (`.grp-form-top-line`).
- Enlarged stars in published review cards to `36px`.
- Deployed v1.0.8 to `balance-b2b.eu`.

## 2026-12-10 (v1.0.9)
- Fixed Flatsome `h3 { width: 100% }` wrapping in `.grp-form-top-line` by using `<span>` + `width: auto !important`.
- Enforced `36px !important` stars in review cards and bumped asset version to `1.0.9`.
- Synced v1.0.9 across all 58 sites on DE-222 & RU-109.

## 2026-12-10 (v1.1.0)
- Increased default `per_page` to `100` (max `500`).
- Synced v1.1.0 across all 58 sites on DE-222 & RU-109; updated `ru-tv.eu` and verified all reviews render on page 1 without Load More button.

## 2026-12-10 (v1.1.1)
- Single-line uniform `18px` author header (`Name (bold) | Company (bold) · Date (regular)`).
- Synced v1.1.1 across all 58 sites on DE-222 & RU-109 and set 5 stars on all 16 reviews at `ru-tv.eu/otzyvy/`.

## 2026-12-10 (v1.1.2)
- Added toggle/switch support for votes (`like`/`dislike`) and emoji reactions per IP/device.
- Synced v1.1.2 across all 58 sites on DE-222 & RU-109.

## 2026-12-10 (v1.1.3)
- Added guaranteed email alerts to `admin_email` and post author (Editor `svtu75@gmail.com`) on new guest reviews.
- Synced v1.1.3 across all 58 sites on DE-222 & RU-109 and set `@Balance_B2B_bot` token on `balance-b2b.eu`.

## 2026-12-10 (v1.1.4)
- Aligned submit button flush right (`margin-left: auto`) opposite Cloudflare Turnstile widget.
- Synced v1.1.4 across all 58 sites on DE-222 & RU-109.
