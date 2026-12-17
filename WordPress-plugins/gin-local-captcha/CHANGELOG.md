# Changelog — AntiCapture (gin-local-captcha)

## 2026-12__1.10
- **Universal English UI:** Replaced all Russian strings with universal `AntiSpam:` label + math challenge and English admin/error messages.
- **Cloudflare-Grade Multi-Layer Defense:**
  - Added one-time JTI replay protection (`gin_lc_used_<jti>` transient) to HMAC-SHA256 tokens.
  - Added JavaScript Browser Integrity & `navigator.webdriver` headless bot detection.
  - Added Cloudflare `CF-Connecting-IP` aware IP Rate Limiting (WAF-Lite auto-ban on repeated failures).
  - Added XML-RPC disablement & anonymous REST `/wp/v2/users` enumeration protection.
  - Added guest comment link-flood guard.
- **All-Plugin Integration Matrix:** Added Settings checkboxes with live `Active` / `Not installed` status badges for WordPress Core (Login, Register, Lost Password, Comments), WooCommerce (Login, Register, Checkout, Lost Password), WPForms, Contact Form 7, Elementor Pro Forms, Fluent Forms, Gravity Forms, and Ninja Forms.
- **Telemetry & Auto-Updater:** Added live bot/human counters, reset button, and `vladimir-ai-updater.php` integration.

## 1.0.3
- Initial local honeypot + time-trap + HMAC math challenge for WooCommerce Registration, WP Registration, WP Comments, and WPForms.
