# Changelog — AntiCapture (gin-local-captcha)

## 2026-12__1.11
- **Cache-Proof REST & AJAX Challenge Delivery:** Added `GET /wp-json/gin-lc/v1/challenge` (with `admin-ajax.php?action=gin_lc_challenge` fallback and `no-store` headers) so pages cached by WP Rocket, LiteSpeed, or Nginx FastCGI automatically fetch a fresh `jti` and math challenge on load and after AJAX form submissions.
- **Cryptographic JS Proof-of-Work (`v2`):** Replaced static JS flag with a client-side 10-bit `FNV-1a` Proof-of-Work bound directly to the one-time `jti`, combined with Phantom/Nightmare/WebDriver detection and interaction telemetry.
- **Larger, Overflow-Safe Widget Typography:** Increased `AntiSpam:` (`19px`) and math equation/input (`21px`, `44px` height, `82px` width) sizing with `max-width:100%` and `box-sizing:border-box` so text fits cleanly on mobile and narrow sidebars.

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
