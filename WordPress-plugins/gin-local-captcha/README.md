# AntiCapture — Zero-External AntiSpam Shield (`gin-local-captcha`)

Ultra-lightweight, zero-external-request WordPress anti-spam & bot shield with universal `AntiSpam:` UI.

## Security Layers
1. **HMAC-SHA256 Signed Challenge + One-Time JTI**: Prevents token forgery and replay attacks.
2. **Stealth Honeypot**: Catches automated form fillers.
3. **Behavioral Time-Trap**: Blocks instant bot submissions (< 2s).
4. **JS Browser Integrity & Proof-of-Work**: Blocks `curl`/scripted POSTs via a 10-bit `FNV-1a` PoW bound to the one-time `jti` and detects headless browsers (`navigator.webdriver`, Phantom, Nightmare).
5. **Cache-Proof Challenge Refresh**: Fetches a fresh challenge via WP REST API (`gin-lc/v1/challenge`) or `admin-ajax.php` fallback so full-page caches never cause `jti` collisions.
5. **IP Rate Limiting (WAF-Lite)**: Temporarily blocks IPs exceeding failed attempts (`CF-Connecting-IP` aware).
6. **Hardening**: Optional XML-RPC disablement, anonymous REST user enumeration block, and comment link-flood guard.

## Supported Integrations (Toggleable in Settings -> AntiSpam Shield)
- WordPress Core: Login, Registration, Lost Password, Comments
- WooCommerce: Login, Registration, Checkout, Lost Password
- Form Plugins: WPForms, Contact Form 7, Elementor Pro Forms, Fluent Forms, Gravity Forms, Ninja Forms
