# Changelog — GIN Reviews Pro

## v1.0.0 (2026-12-10)
- Initial release of GIN Reviews Pro.
- Added 6 design themes (`glass`, `editorial`, `corporate`, `bubble`, `masonry`, `dark`) and Light/Dark/Auto modes.
- Added 5-star overall rating, up to 5 multi-criteria ratings, pros/cons, photo uploads, likes/dislikes, emoji reactions, verified/pinned badges.
- Added 4-tab Admin Studio (`wp-admin/admin.php?page=gin-reviews-pro`) + Comments table enhancements.
- Added built-in RU/EN/CS i18n with Polylang auto-detection, Schema.org JSON-LD, Honeypot, rate-limiting, and Telegram alerts.
- Deployed and activated on `balance-b2b.eu`.

## v1.0.1 (2026-12-10)
- Simplified default form layout: disabled summary dashboard, criteria grid, pros/cons, photo upload, and search toolbar by default (all remain configurable in Admin Studio).
- Put Name, Email, and Company/City into a single 3-column row (`.grp-row-3`).
- Added smart Captcha integration (`enable_captcha`) in `.grp-form-actions`: auto-uses Cloudflare Turnstile when configured, with compact math captcha fallback.
- Deployed v1.0.1 to `balance-b2b.eu`.

## v1.0.2 (2026-12-10)
- Disabled `enable_headline` by default for an even cleaner review form.
- Changed Cloudflare Turnstile widget from `compact` (square) to `normal` (rectangular horizontal) to align cleanly with the submit button.
- Added strict anti-abuse protection for both likes/reactions and reviews: real client IP resolution (`CF-Connecting-IP` / `X-Forwarded-For` / `REMOTE_ADDR`), signed persistent Device ID cookie (`grp_dev_id`) + JS device fingerprint (`device_fp`) + `localStorage` state, plus Turnstile token verification on voting.
- Deployed v1.0.2 to `balance-b2b.eu`.

## v1.0.3 (2026-12-10)
- Updated moderation logic: new top-level reviews always go to manual moderation when `auto_approve=0` (even when submitted by a logged-in administrator), while official admin replies (`parent_id > 0`) publish immediately.
- Deployed v1.0.3 to `balance-b2b.eu`.

## v1.0.4 (2026-12-10)
- Made emoji reactions mutually exclusive per review (1 emoji reaction + 1 like/dislike per IP/device per review).
- Enlarged emoji reaction & vote buttons (`17px` icon, `14px` counter, wider padding) for better readability.
- Increased review card typography by ~20% (author name `18px`, headline `18px`, body `17px`, meta `14px`, stars `21px`).
- Deployed v1.0.4 to `balance-b2b.eu`.

## v1.0.5 (2026-12-10)
- Auto-publish reviews and replies submitted by Administrators and Editors (`moderate_comments` capability), while keeping guest reviews in manual moderation queue (`auto_approve=0`).
- Deployed v1.0.5 to `balance-b2b.eu`.

## v1.0.6 (2026-12-10)
- Replaced clap (`👏`) with 5 emoji reactions: `❤️`, `🔥`, `🤩`, `💯`, `🙏`.
- Added instant client-side button lock (`dataset.busy` + `disabled` + `.grp-dimmed` on non-selected options in the group) alongside strict server-side IP + Device ID enforcement (1 like/dislike + 1 emoji reaction per review).
- Deployed v1.0.6 to `balance-b2b.eu`.

## v1.0.7 (2026-12-10)
- Removed opacity dimming on vote & emoji reaction buttons so all buttons remain bright and crisp.
- Added `enable_replies` setting (disabled by default) to hide the "Reply" button on frontend and block guest reply submissions on backend to prevent spam.
- Deployed v1.0.7 to `balance-b2b.eu`.

## v1.0.8 (2026-12-10)
- Combined form title ("Напишите ваш отзыв"), separator (`|`), rating label ("Ваша оценка*:"), and 5-star picker into a single compact horizontal row (`.grp-form-top-line`).
- Doubled the size of stars displayed in published review cards (`.grp-card-stars .grp-stars-row { font-size: 36px; }`).
- Deployed v1.0.8 to `balance-b2b.eu`.

## v1.0.9 (2026-12-10)
- Fixed Flatsome `h3 { width: 100%; }` override by switching `.grp-form-title` inside `.grp-form-top-line` to `<span>` with `width: auto !important;` so title, `|`, rating label, and 5 stars stay strictly on one line.
- Enforced `36px !important` star size on `.grp-wrap .grp-card-stars .grp-s` and bumped `GRP_VERSION` to `1.0.9` to bust Cloudflare/browser CSS cache.
- Synced v1.0.9 across all 58 sites on DE-222 & RU-109.

## v1.1.0 (2026-12-10)
- Increased default `per_page` from `10` to `100` (max `500` in Admin Studio & sanitizer).
- Synced v1.1.0 across all 58 sites on DE-222 & RU-109 and updated `per_page=100` on `ru-tv.eu` + `balance-b2b.eu`.

## v1.1.1 (2026-12-10)
- Unified review author header into a single horizontal line (`Name (bold) | Company (bold) · Date (regular)`), all at uniform `18px` font size.
- Synced v1.1.1 across all 58 sites on DE-222 & RU-109.
- Backfilled 5-star rating (`_grp_rating = 5`) on all 16 existing approved reviews on `ru-tv.eu/otzyvy/`.

## v1.1.2 (2026-12-10)
- Added toggle and switch support for Like/Dislike and Emoji Reactions: users can undo an accidental click or switch between Like/Dislike (and between emojis) while still strictly enforcing 1 active vote + 1 active reaction per IP/device.
- Synced v1.1.2 across all 58 sites on DE-222 & RU-109.

## v1.1.3 (2026-12-10)
- Added `send_email_notifications()` in `GRP_Ajax`: calls `wp_notify_moderator()` / `wp_notify_postauthor()` and explicitly sends a `wp_mail()` moderation alert to the page author (Editor) when a guest review is submitted.
- Enhanced `send_telegram_alert()` with direct moderation link (`edit-comments.php`).
- Synced v1.1.3 across all 58 sites on DE-222 & RU-109 and configured `@Balance_B2B_bot` token on `balance-b2b.eu`.

## v1.1.4 (2026-12-10)
- Moved `#grp-form-msg` below `.grp-form-actions` and added `margin-left: auto` + slightly taller padding (`14px 28px`) to `#grp-submit-btn` so the submit button aligns flush right opposite the Cloudflare Turnstile widget.
- Synced v1.1.4 across all 58 sites on DE-222 & RU-109.
