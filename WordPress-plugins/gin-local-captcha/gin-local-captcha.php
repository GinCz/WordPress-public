<?php
/**
 * Plugin Name: AntiCapture — Zero-External AntiSpam Shield (VladiMIR+AI✅)
 * Plugin URI:  https://github.com/GinCz/WordPress-public/tree/main/WordPress-plugins/gin-local-captcha
 * Description: Universal zero-external-request Cloudflare-grade anti-spam & bot protection (HMAC-SHA256 one-time math challenge, honeypot, time-trap, JS browser integrity, IP rate limiting, XML-RPC/REST hardening) for WordPress, WooCommerce, WPForms, CF7, Elementor, Fluent Forms, Gravity Forms, and Ninja Forms.
 * Version:     2026-12__1.11
 * Author:      VladiMIR (GinCz) + AI
 * Author URI:  https://github.com/GinCz
 * License:     GPL-2.0-or-later
 * Update URI:  https://vladimir-ai.updates/gin-local-captcha
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: gin-local-captcha
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( file_exists( __DIR__ . '/vladimir-ai-updater.php' ) ) {
	require_once __DIR__ . '/vladimir-ai-updater.php';
}

if ( file_exists( __DIR__ . '/vladimir-ai-i18n.php' ) ) {
	require_once __DIR__ . '/vladimir-ai-i18n.php';
}

define( 'GIN_LC_VERSION', '2026-12__1.11' );
define( 'GIN_LC_OPTION', 'gin_lc_settings' );
define( 'GIN_LC_STATS_OPTION', 'gin_lc_stats' );

/**
 * Return catalog of all supported form & plugin integrations.
 */
function gin_lc_get_integrations_catalog() {
	return array(
		'wp_login' => array(
			'label'   => 'WordPress Login (wp-login.php)',
			'group'   => 'WordPress Core',
			'active'  => true,
		),
		'wp_register' => array(
			'label'   => 'WordPress Registration',
			'group'   => 'WordPress Core',
			'active'  => true,
		),
		'wp_lostpassword' => array(
			'label'   => 'WordPress Lost Password',
			'group'   => 'WordPress Core',
			'active'  => true,
		),
		'wp_comments' => array(
			'label'   => 'WordPress Comments (Guests)',
			'group'   => 'WordPress Core',
			'active'  => true,
		),
		'wc_login' => array(
			'label'   => 'WooCommerce Login',
			'group'   => 'WooCommerce',
			'active'  => class_exists( 'WooCommerce' ),
		),
		'wc_register' => array(
			'label'   => 'WooCommerce Registration',
			'group'   => 'WooCommerce',
			'active'  => class_exists( 'WooCommerce' ),
		),
		'wc_checkout' => array(
			'label'   => 'WooCommerce Checkout',
			'group'   => 'WooCommerce',
			'active'  => class_exists( 'WooCommerce' ),
		),
		'wc_lostpassword' => array(
			'label'   => 'WooCommerce Lost Password',
			'group'   => 'WooCommerce',
			'active'  => class_exists( 'WooCommerce' ),
		),
		'wpforms' => array(
			'label'   => 'WPForms',
			'group'   => 'Form Plugins',
			'active'  => function_exists( 'wpforms' ) || defined( 'WPFORMS_VERSION' ),
		),
		'cf7' => array(
			'label'   => 'Contact Form 7',
			'group'   => 'Form Plugins',
			'active'  => defined( 'WPCF7_VERSION' ) || class_exists( 'WPCF7' ),
		),
		'elementor' => array(
			'label'   => 'Elementor Pro Forms',
			'group'   => 'Form Plugins',
			'active'  => defined( 'ELEMENTOR_PRO_VERSION' ),
		),
		'fluentform' => array(
			'label'   => 'Fluent Forms',
			'group'   => 'Form Plugins',
			'active'  => defined( 'FLUENTFORM' ),
		),
		'gravityforms' => array(
			'label'   => 'Gravity Forms',
			'group'   => 'Form Plugins',
			'active'  => class_exists( 'GFForms' ),
		),
		'ninjaforms' => array(
			'label'   => 'Ninja Forms',
			'group'   => 'Form Plugins',
			'active'  => class_exists( 'Ninja_Forms' ),
		),
	);
}

/**
 * Get plugin settings with safe defaults.
 */
function gin_lc_get_settings() {
	$catalog = gin_lc_get_integrations_catalog();
	$default_integrations = array();
	foreach ( $catalog as $key => $meta ) {
		$default_integrations[ $key ] = 1;
	}

	$defaults = array(
		'bg_color'            => '#f9fafb',
		'border_color'        => '#d1d5db',
		'text_color'          => '#111827',
		'min_seconds'         => 2,
		'js_check'            => 1,
		'rate_limit'          => 1,
		'rate_max_attempts'   => 5,
		'rate_window_minutes' => 10,
		'block_xmlrpc_rest'   => 1,
		'comment_link_guard'  => 1,
		'integrations'        => $default_integrations,
	);

	$saved = get_option( GIN_LC_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$integrations = $default_integrations;
	if ( isset( $saved['integrations'] ) && is_array( $saved['integrations'] ) ) {
		foreach ( $catalog as $key => $meta ) {
			$integrations[ $key ] = ! empty( $saved['integrations'][ $key ] ) ? 1 : 0;
		}
	}

	return array(
		'bg_color'            => sanitize_hex_color( $saved['bg_color'] ?? '' ) ?: $defaults['bg_color'],
		'border_color'        => sanitize_hex_color( $saved['border_color'] ?? '' ) ?: $defaults['border_color'],
		'text_color'          => sanitize_hex_color( $saved['text_color'] ?? '' ) ?: $defaults['text_color'],
		'min_seconds'         => max( 1, min( 30, (int) ( $saved['min_seconds'] ?? $defaults['min_seconds'] ) ) ),
		'js_check'            => array_key_exists( 'js_check', $saved ) ? ( ! empty( $saved['js_check'] ) ? 1 : 0 ) : $defaults['js_check'],
		'rate_limit'          => array_key_exists( 'rate_limit', $saved ) ? ( ! empty( $saved['rate_limit'] ) ? 1 : 0 ) : $defaults['rate_limit'],
		'rate_max_attempts'   => max( 2, min( 50, (int) ( $saved['rate_max_attempts'] ?? $defaults['rate_max_attempts'] ) ) ),
		'rate_window_minutes' => max( 1, min( 120, (int) ( $saved['rate_window_minutes'] ?? $defaults['rate_window_minutes'] ) ) ),
		'block_xmlrpc_rest'   => array_key_exists( 'block_xmlrpc_rest', $saved ) ? ( ! empty( $saved['block_xmlrpc_rest'] ) ? 1 : 0 ) : $defaults['block_xmlrpc_rest'],
		'comment_link_guard'  => array_key_exists( 'comment_link_guard', $saved ) ? ( ! empty( $saved['comment_link_guard'] ) ? 1 : 0 ) : $defaults['comment_link_guard'],
		'integrations'        => $integrations,
	);
}

/**
 * Helper to check if an integration is enabled.
 */
function gin_lc_is_enabled( $key ) {
	$s = gin_lc_get_settings();
	return ! empty( $s['integrations'][ $key ] );
}

/**
 * Get privacy-preserving client IP hash (Cloudflare CF-Connecting-IP aware).
 */
function gin_lc_get_ip_hash() {
	$ip = '';
	if ( ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) {
		$cf_ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) );
		if ( filter_var( $cf_ip, FILTER_VALIDATE_IP ) ) {
			$ip = $cf_ip;
		}
	}
	if ( $ip === '' && ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
		$remote = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		if ( filter_var( $remote, FILTER_VALIDATE_IP ) ) {
			$ip = $remote;
		}
	}
	return hash_hmac( 'sha256', $ip !== '' ? $ip : 'unknown', wp_salt( 'nonce' ) );
}

/**
 * Increment lightweight anti-spam telemetry counter.
 */
function gin_lc_bump_stat( $key ) {
	$stats = get_option( GIN_LC_STATS_OPTION, array() );
	if ( ! is_array( $stats ) ) {
		$stats = array();
	}
	$stats[ $key ] = isset( $stats[ $key ] ) ? ( (int) $stats[ $key ] + 1 ) : 1;
	if ( $key !== 'passed_humans' ) {
		$stats['blocked_total'] = isset( $stats['blocked_total'] ) ? ( (int) $stats['blocked_total'] + 1 ) : 1;
	}
	update_option( GIN_LC_STATS_OPTION, $stats, false );
}

/**
 * Record a failed attempt for IP rate limiting.
 */
function gin_lc_record_failure( $ip_hash, $s ) {
	if ( empty( $s['rate_limit'] ) ) {
		return;
	}
	$key   = 'gin_lc_rl_' . substr( $ip_hash, 0, 24 );
	$count = (int) get_transient( $key );
	set_transient( $key, $count + 1, $s['rate_window_minutes'] * MINUTE_IN_SECONDS );
}

/**
 * Compute unsigned 32-bit FNV-1a hash (matches client-side JS PoW).
 */
function gin_lc_fnv1a32( $str ) {
	$h   = 0x811c9dc5;
	$len = strlen( $str );
	for ( $i = 0; $i < $len; $i++ ) {
		$h ^= ord( $str[ $i ] );
		$h  = ( $h * 0x01000193 ) & 0xffffffff;
	}
	return $h;
}

/**
 * Generate a signed math challenge + unique one-time JTI token.
 */
function gin_lc_generate_challenge() {
	$a   = wp_rand( 10, 25 );
	$b   = wp_rand( 10, 25 );
	$sum = $a + $b;
	$ts  = time();
	$jti = wp_generate_password( 12, false, false );
	$sig = hash_hmac( 'sha256', $sum . '|' . $ts . '|' . $jti, wp_salt( 'nonce' ) );
	return array(
		'expr'  => sprintf( '%d + %d =', $a, $b ),
		'token' => base64_encode( $ts . '|' . $jti . '|' . $sig ),
		'jti'   => $jti,
	);
}

/**
 * REST API & AJAX endpoints for cache-proof fresh challenge delivery.
 */
add_action( 'rest_api_init', function () {
	register_rest_route( 'gin-lc/v1', '/challenge', array(
		'methods'             => 'GET',
		'callback'            => function () {
			$res = new WP_REST_Response( gin_lc_generate_challenge(), 200 );
			$res->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
			return $res;
		},
		'permission_callback' => '__return_true',
	) );
} );

function gin_lc_ajax_challenge() {
	nocache_headers();
	wp_send_json_success( gin_lc_generate_challenge() );
}
add_action( 'wp_ajax_nopriv_gin_lc_challenge', 'gin_lc_ajax_challenge' );
add_action( 'wp_ajax_gin_lc_challenge', 'gin_lc_ajax_challenge' );

/**
 * Verify submitted honeypot, rate-limit, JS browser integrity, timing, one-time token, and math answer.
 */
function gin_lc_verify_submission() {
	static $request_verified = null;
	if ( $request_verified !== null ) {
		return $request_verified;
	}

	$s       = gin_lc_get_settings();
	$ip_hash = gin_lc_get_ip_hash();

	// 1. IP Rate-Limit check
	if ( ! empty( $s['rate_limit'] ) ) {
		$rl_key   = 'gin_lc_rl_' . substr( $ip_hash, 0, 24 );
		$failures = (int) get_transient( $rl_key );
		if ( $failures >= $s['rate_max_attempts'] ) {
			gin_lc_bump_stat( 'blocked_ratelimit' );
			$request_verified = new WP_Error( 'gin_lc_ratelimit', 'Too many failed AntiSpam attempts. Please wait a few minutes and try again.' );
			return $request_verified;
		}
	}

	// 2. Honeypot check
	if ( ! empty( $_POST['gin_lc_hp'] ) ) {
		gin_lc_record_failure( $ip_hash, $s );
		gin_lc_bump_stat( 'blocked_honeypot' );
		$request_verified = new WP_Error( 'gin_lc_bot', 'AntiSpam verification failed: automated submission detected.' );
		return $request_verified;
	}

	// 3. JS Browser Integrity, Proof-of-Work & Headless WebDriver check
	$js_jti_verified = '';
	if ( ! empty( $s['js_check'] ) ) {
		$js_val = isset( $_POST['gin_lc_js'] ) ? sanitize_text_field( wp_unslash( $_POST['gin_lc_js'] ) ) : '';
		$js_ok  = false;
		if ( strpos( $js_val, 'v2:' ) === 0 ) {
			$parts = explode( ':', $js_val );
			if ( count( $parts ) >= 5 ) {
				$js_jti   = preg_replace( '/[^a-zA-Z0-9]/', '', $parts[1] );
				$js_nonce = (int) $parts[2];
				$js_wd    = $parts[3];
				if ( $js_jti !== '' && $js_nonce >= 0 && $js_wd === '0' ) {
					$pow_hash = gin_lc_fnv1a32( $js_jti . '|' . $js_nonce );
					if ( ( $pow_hash & 0x3FF ) === 0 ) {
						$js_ok           = true;
						$js_jti_verified = $js_jti;
					}
				}
			}
		}
		if ( ! $js_ok ) {
			gin_lc_record_failure( $ip_hash, $s );
			gin_lc_bump_stat( 'blocked_js' );
			$request_verified = new WP_Error( 'gin_lc_js', 'AntiSpam browser check failed. Please enable JavaScript and try again.' );
			return $request_verified;
		}
	}

	// 4. Token & Math Answer validation
	$token  = isset( $_POST['gin_lc_token'] ) ? sanitize_text_field( wp_unslash( $_POST['gin_lc_token'] ) ) : '';
	$answer = isset( $_POST['gin_lc_answer'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['gin_lc_answer'] ) ) ) : '';

	if ( $token === '' || $answer === '' || ! is_numeric( $answer ) ) {
		gin_lc_record_failure( $ip_hash, $s );
		gin_lc_bump_stat( 'blocked_math' );
		$request_verified = new WP_Error( 'gin_lc_missing', 'Please complete the AntiSpam verification.' );
		return $request_verified;
	}

	$decoded = base64_decode( $token, true );
	if ( ! $decoded || substr_count( $decoded, '|' ) !== 2 ) {
		gin_lc_record_failure( $ip_hash, $s );
		gin_lc_bump_stat( 'blocked_math' );
		$request_verified = new WP_Error( 'gin_lc_invalid', 'Invalid AntiSpam token. Please refresh the page.' );
		return $request_verified;
	}

	list( $ts, $jti, $sig ) = explode( '|', $decoded, 3 );
	$ts  = (int) $ts;
	$jti = preg_replace( '/[^a-zA-Z0-9]/', '', $jti );

	if ( ! empty( $s['js_check'] ) && ( $js_jti_verified === '' || ! hash_equals( $jti, $js_jti_verified ) ) ) {
		gin_lc_record_failure( $ip_hash, $s );
		gin_lc_bump_stat( 'blocked_js' );
		$request_verified = new WP_Error( 'gin_lc_js', 'AntiSpam browser check mismatch. Please refresh the page and try again.' );
		return $request_verified;
	}

	// 5. Behavioral Time-Trap
	$elapsed = time() - $ts;
	if ( $elapsed < $s['min_seconds'] || $elapsed > 14400 ) {
		gin_lc_record_failure( $ip_hash, $s );
		gin_lc_bump_stat( 'blocked_timing' );
		$request_verified = new WP_Error( 'gin_lc_timeout', 'Submission was too fast or expired. Please try again.' );
		return $request_verified;
	}

	// 6. One-Time Replay Protection
	$jti_key = 'gin_lc_used_' . $jti;
	if ( $jti === '' || get_transient( $jti_key ) ) {
		gin_lc_record_failure( $ip_hash, $s );
		gin_lc_bump_stat( 'blocked_replay' );
		$request_verified = new WP_Error( 'gin_lc_replay', 'AntiSpam token already used. Please refresh the page.' );
		return $request_verified;
	}

	// 7. Cryptographic HMAC-SHA256 verification
	$expected = hash_hmac( 'sha256', intval( $answer ) . '|' . $ts . '|' . $jti, wp_salt( 'nonce' ) );
	if ( ! hash_equals( $expected, $sig ) ) {
		gin_lc_record_failure( $ip_hash, $s );
		gin_lc_bump_stat( 'blocked_math' );
		$request_verified = new WP_Error( 'gin_lc_wrong', 'Incorrect AntiSpam answer. Please try again.' );
		return $request_verified;
	}

	// Mark token as consumed & reset failure counter for this IP
	set_transient( $jti_key, 1, 14400 );
	delete_transient( 'gin_lc_rl_' . substr( $ip_hash, 0, 24 ) );
	gin_lc_bump_stat( 'passed_humans' );

	$request_verified = true;
	return $request_verified;
}

/**
 * Render universal English AntiSpam challenge HTML.
 */
function gin_lc_render_fields( $return = false ) {
	$ch       = gin_lc_generate_challenge();
	$s        = gin_lc_get_settings();
	$input_id = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'gin_lc_answer_' ) : 'gin_lc_answer_' . wp_rand( 100, 9999 );
	$rest_url = function_exists( 'rest_url' ) ? rest_url( 'gin-lc/v1/challenge' ) : '';
	$ajax_url = function_exists( 'admin_url' ) ? admin_url( 'admin-ajax.php?action=gin_lc_challenge' ) : '';

	ob_start();
	?>
	<div class="gin-lc-box" data-jti="<?php echo esc_attr( $ch['jti'] ); ?>" data-rest-url="<?php echo esc_url( $rest_url ); ?>" data-ajax-url="<?php echo esc_url( $ajax_url ); ?>" style="width:100%;max-width:100%;margin:14px 0 18px;padding:14px 16px;border:1px solid <?php echo esc_attr( $s['border_color'] ); ?>;border-radius:8px;background:<?php echo esc_attr( $s['bg_color'] ); ?>;color:<?php echo esc_attr( $s['text_color'] ); ?>;display:flex;align-items:center;justify-content:center;gap:10px 14px;flex-wrap:wrap;box-sizing:border-box;">
		<div style="position:absolute;left:-9999px;top:-9999px;height:0;overflow:hidden;" aria-hidden="true">
			<label>Website URL (leave blank): <input type="text" name="gin_lc_hp" value="" tabindex="-1" autocomplete="off" /></label>
		</div>
		<span style="font-size:19px;font-weight:700;line-height:1.25;color:<?php echo esc_attr( $s['text_color'] ); ?>;display:inline-flex;align-items:center;gap:7px;white-space:nowrap;">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
			AntiSpam:
		</span>
		<label for="<?php echo esc_attr( $input_id ); ?>" style="margin:0;font-size:21px;font-weight:800;line-height:1.25;color:<?php echo esc_attr( $s['text_color'] ); ?>;white-space:nowrap;display:inline-flex;align-items:center;gap:10px;max-width:100%;flex-wrap:nowrap;">
			<span class="gin-lc-expr" style="letter-spacing:0.5px;white-space:nowrap;"><?php echo esc_html( $ch['expr'] ); ?></span>
			<input type="number" name="gin_lc_answer" id="<?php echo esc_attr( $input_id ); ?>" required min="20" max="50" autocomplete="off" style="width:82px;min-width:74px;max-width:100%;height:44px;padding:4px 10px;margin:0;border:1.5px solid #9ca3af;border-radius:6px;background:#ffffff;font-size:21px;font-weight:800;text-align:center;color:#111827;box-sizing:border-box;" placeholder="?" />
		</label>
		<input type="hidden" name="gin_lc_token" class="gin-lc-token" value="<?php echo esc_attr( $ch['token'] ); ?>" />
		<input type="hidden" name="gin_lc_js" class="gin-lc-js" value="" />
	</div>
	<script>(function(){var s=document.currentScript;if(!s)return;var b=s.previousElementSibling;if(!b)return;var jsEl=b.querySelector('.gin-lc-js'),tokEl=b.querySelector('.gin-lc-token'),expEl=b.querySelector('.gin-lc-expr'),ansEl=b.querySelector('input[name="gin_lc_answer"]');var mask=0,t0=Date.now();function mark(bit){mask|=bit;updateJs();}if(ansEl){ansEl.addEventListener('focus',function(){mark(4);},{once:true});ansEl.addEventListener('input',function(){mark(2);},{once:true});}window.addEventListener('pointerdown',function(){mark(1);},{once:true,passive:true});window.addEventListener('keydown',function(){mark(2);},{once:true,passive:true});function fnv(str){var h=0x811c9dc5;for(var i=0;i<str.length;i++){h^=str.charCodeAt(i);h=Math.imul(h,0x01000193);}return h>>>0;}function solvePow(jti){var n=0;while((fnv(jti+'|'+n)&0x3ff)!==0){n++;if(n>200000)break;}return n;}var curJti=b.getAttribute('data-jti')||'',curNonce=0;function updateJs(){if(!jsEl||!curJti)return;var wd=(navigator.webdriver||window._phantom||window.__nightmare||window.callPhantom)?'1':'0';jsEl.value='v2:'+curJti+':'+curNonce+':'+wd+':'+mask+':'+(Date.now()-t0);}function applyChallenge(d){if(!d||!d.jti||!d.token||!d.expr)return;curJti=d.jti;curNonce=solvePow(curJti);b.setAttribute('data-jti',curJti);if(tokEl)tokEl.value=d.token;if(expEl&&(!ansEl||ansEl.value===''))expEl.textContent=d.expr;updateJs();}curNonce=solvePow(curJti);updateJs();function refresh(){if(typeof fetch!=='function')return;var rUrl=b.getAttribute('data-rest-url'),aUrl=b.getAttribute('data-ajax-url');var sep=rUrl&&rUrl.indexOf('?')!==-1?'&':'?';if(rUrl){fetch(rUrl+sep+'_='+Date.now(),{method:'GET',cache:'no-store',credentials:'same-origin'}).then(function(r){if(!r.ok)throw new Error('rest');return r.json();}).then(function(d){if(d&&d.jti)applyChallenge(d);}).catch(function(){if(!aUrl)return;var aSep=aUrl.indexOf('?')!==-1?'&':'?';fetch(aUrl+aSep+'_='+Date.now(),{method:'GET',cache:'no-store',credentials:'same-origin'}).then(function(r){return r.json();}).then(function(res){if(res&&res.success&&res.data)applyChallenge(res.data);}).catch(function(){});});}}if(document.documentElement&&!b.closest('#wpbody-content')){refresh();var frm=b.closest('form');if(frm){frm.addEventListener('submit',function(){setTimeout(function(){if(document.body.contains(b)){if(ansEl)ansEl.value='';refresh();}},1800);});}}})();</script>
	<?php
	$html = ob_get_clean();
	if ( $return ) {
		return $html;
	}
	echo $html;
}

/**
 * ------------------------------------------------------------------------
 * INTEGRATIONS (Conditionally hooked based on Admin Checkboxes)
 * ------------------------------------------------------------------------
 */

// 1. WordPress Core: Login Form
if ( gin_lc_is_enabled( 'wp_login' ) ) {
	add_action( 'login_form', function () {
		gin_lc_render_fields();
	}, 20 );
	add_filter( 'authenticate', function ( $user, $username, $password ) {
		if ( $_SERVER['REQUEST_METHOD'] !== 'POST' ) {
			return $user;
		}
		if ( defined( 'XMLRPC_REQUEST' ) || defined( 'REST_REQUEST' ) ) {
			return $user;
		}
		// Only enforce on standard wp-login.php form submissions
		if ( ! isset( $_POST['wp-submit'] ) && ! isset( $_POST['log'] ) ) {
			return $user;
		}
		// Skip if WooCommerce login is handling it via its own hook
		if ( isset( $_POST['woocommerce-login-nonce'] ) ) {
			return $user;
		}
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) ) {
			return $res;
		}
		return $user;
	}, 15, 3 );
}

// 2. WordPress Core: Registration Form
if ( gin_lc_is_enabled( 'wp_register' ) ) {
	add_action( 'register_form', function () {
		gin_lc_render_fields();
	}, 20 );
	add_filter( 'registration_errors', function ( $errors ) {
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) ) {
			$errors->add( $res->get_error_code(), $res->get_error_message() );
		}
		return $errors;
	}, 10 );
}

// 3. WordPress Core: Lost Password Form
if ( gin_lc_is_enabled( 'wp_lostpassword' ) ) {
	add_action( 'lostpassword_form', function () {
		gin_lc_render_fields();
	}, 20 );
	add_action( 'lostpassword_post', function ( $errors ) {
		if ( isset( $_POST['woocommerce-lost-password-nonce'] ) ) {
			return;
		}
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) ) {
			$errors->add( $res->get_error_code(), $res->get_error_message() );
		}
	}, 10 );
}

// 4. WordPress Core: Comments (guests only) + Link-Flood Guard
if ( gin_lc_is_enabled( 'wp_comments' ) ) {
	add_action( 'comment_form_after_fields', function () {
		gin_lc_render_fields();
	} );
	add_filter( 'preprocess_comment', function ( $commentdata ) {
		if ( is_user_logged_in() || is_admin() ) {
			return $commentdata;
		}
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) ) {
			wp_die( esc_html( $res->get_error_message() ), 'AntiSpam', array( 'back_link' => true ) );
		}
		$s = gin_lc_get_settings();
		if ( ! empty( $s['comment_link_guard'] ) ) {
			$content = $commentdata['comment_content'] ?? '';
			$links   = preg_match_all( '/https?:\/\/|\[url=/i', $content );
			if ( $links > 2 ) {
				gin_lc_bump_stat( 'blocked_spam_links' );
				wp_die( 'Comment rejected: too many links detected.', 'AntiSpam', array( 'back_link' => true ) );
			}
		}
		return $commentdata;
	} );
}

// 5. WooCommerce: Login Form
if ( gin_lc_is_enabled( 'wc_login' ) ) {
	add_action( 'woocommerce_login_form', function () {
		gin_lc_render_fields();
	}, 20 );
	add_filter( 'woocommerce_process_login_errors', function ( $validation_error ) {
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) ) {
			$validation_error->add( $res->get_error_code(), $res->get_error_message() );
		}
		return $validation_error;
	}, 10 );
}

// 6. WooCommerce: Registration Form
if ( gin_lc_is_enabled( 'wc_register' ) ) {
	add_action( 'woocommerce_register_form', function () {
		gin_lc_render_fields();
	}, 20 );
	add_filter( 'woocommerce_registration_errors', function ( $errors ) {
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) ) {
			$errors->add( $res->get_error_code(), $res->get_error_message() );
		}
		return $errors;
	}, 10 );
}

// 7. WooCommerce: Checkout Form
if ( gin_lc_is_enabled( 'wc_checkout' ) ) {
	add_action( 'woocommerce_review_order_before_submit', function () {
		gin_lc_render_fields();
	}, 15 );
	add_action( 'woocommerce_checkout_process', function () {
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) && function_exists( 'wc_add_notice' ) ) {
			wc_add_notice( $res->get_error_message(), 'error' );
		}
	} );
}

// 8. WooCommerce: Lost Password Form
if ( gin_lc_is_enabled( 'wc_lostpassword' ) ) {
	add_action( 'woocommerce_lostpassword_form', function () {
		gin_lc_render_fields();
	}, 20 );
	add_action( 'lostpassword_post', function ( $errors ) {
		if ( ! isset( $_POST['woocommerce-lost-password-nonce'] ) ) {
			return;
		}
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) ) {
			$errors->add( $res->get_error_code(), $res->get_error_message() );
		}
	}, 10 );
}

// 9. WPForms
if ( gin_lc_is_enabled( 'wpforms' ) ) {
	add_action( 'wpforms_display_submit_before', function () {
		gin_lc_render_fields();
	} );
	add_action( 'wpforms_process_before', function ( $entry, $form_data ) {
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) && function_exists( 'wpforms' ) ) {
			wpforms()->get( 'process' )->errors[ $form_data['id'] ]['header'] = $res->get_error_message();
		}
	}, 10, 2 );
}

// 10. Contact Form 7 (CF7)
if ( gin_lc_is_enabled( 'cf7' ) ) {
	add_filter( 'wpcf7_form_elements', function ( $elements ) {
		$widget = gin_lc_render_fields( true );
		if ( preg_match( '/(<input[^>]*type=["\']submit["\'][^>]*>|<button[^>]*type=["\']submit["\'][^>]*>)/i', $elements ) ) {
			return preg_replace( '/(<input[^>]*type=["\']submit["\'][^>]*>|<button[^>]*type=["\']submit["\'][^>]*>)/i', $widget . '$1', $elements, 1 );
		}
		return $elements . $widget;
	}, 20 );
	add_filter( 'wpcf7_validate', function ( $result ) {
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) && method_exists( $result, 'invalidate' ) ) {
			$result->invalidate( '', $res->get_error_message() );
		}
		return $result;
	}, 20 );
}

// 11. Elementor Pro Forms
if ( gin_lc_is_enabled( 'elementor' ) ) {
	add_action( 'elementor-pro/forms/pre_render', function () {
		// Rendered before submit via form footer hook if available
	} );
	add_action( 'elementor_pro/forms/render_form_end', function () {
		gin_lc_render_fields();
	} );
	add_action( 'elementor_pro/forms/validation', function ( $record, $ajax_handler ) {
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) && method_exists( $ajax_handler, 'add_error_message' ) ) {
			$ajax_handler->add_error_message( $res->get_error_message() );
		}
	}, 10, 2 );
}

// 12. Fluent Forms
if ( gin_lc_is_enabled( 'fluentform' ) ) {
	add_action( 'fluentform/render_item_submit_button', function () {
		gin_lc_render_fields();
	}, 5 );
	add_filter( 'fluentform/validation_errors', function ( $errors ) {
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) ) {
			$errors['gin_lc'] = $res->get_error_message();
		}
		return $errors;
	}, 10 );
}

// 13. Gravity Forms
if ( gin_lc_is_enabled( 'gravityforms' ) ) {
	add_filter( 'gform_submit_button', function ( $button ) {
		return gin_lc_render_fields( true ) . $button;
	}, 10 );
	add_filter( 'gform_validation', function ( $validation_result ) {
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) ) {
			$validation_result['is_valid'] = false;
		}
		return $validation_result;
	}, 10 );
}

// 14. Ninja Forms
if ( gin_lc_is_enabled( 'ninjaforms' ) ) {
	add_action( 'ninja_forms_display_after_fields', function () {
		gin_lc_render_fields();
	} );
	add_filter( 'ninja_forms_submit_data', function ( $form_data ) {
		$res = gin_lc_verify_submission();
		if ( is_wp_error( $res ) ) {
			$form_data['errors']['form']['gin_lc'] = $res->get_error_message();
		}
		return $form_data;
	} );
}

// 15. XML-RPC & REST User Enumeration Hardening
$gin_lc_settings = gin_lc_get_settings();
if ( ! empty( $gin_lc_settings['block_xmlrpc_rest'] ) ) {
	add_filter( 'xmlrpc_enabled', '__return_false' );
	add_filter( 'rest_endpoints', function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'] );
			unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	} );
}

/**
 * ------------------------------------------------------------------------
 * ADMIN SETTINGS PAGE (Settings -> AntiSpam Shield)
 * ------------------------------------------------------------------------
 */
add_action( 'admin_menu', function () {
	add_options_page(
		'AntiCapture — AntiSpam Shield',
		'AntiSpam Shield',
		'manage_options',
		'gin-local-captcha',
		'gin_lc_render_admin_page'
	);
} );

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function ( $links ) {
	$url = admin_url( 'options-general.php?page=gin-local-captcha' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">Settings</a>' );
	return $links;
} );

add_action( 'admin_init', function () {
	if ( isset( $_POST['gin_lc_reset_stats'] ) && current_user_can( 'manage_options' ) && check_admin_referer( 'gin_lc_reset_stats_action' ) ) {
		delete_option( GIN_LC_STATS_OPTION );
		wp_safe_redirect( admin_url( 'options-general.php?page=gin-local-captcha&stats_reset=1' ) );
		exit;
	}

	register_setting( 'gin_lc_group', GIN_LC_OPTION, function ( $input ) {
		$catalog      = gin_lc_get_integrations_catalog();
		$integrations = array();
		foreach ( $catalog as $key => $meta ) {
			$integrations[ $key ] = ! empty( $input['integrations'][ $key ] ) ? 1 : 0;
		}
		return array(
			'bg_color'            => sanitize_hex_color( $input['bg_color'] ?? '' ) ?: '#f9fafb',
			'border_color'        => sanitize_hex_color( $input['border_color'] ?? '' ) ?: '#d1d5db',
			'text_color'          => sanitize_hex_color( $input['text_color'] ?? '' ) ?: '#111827',
			'min_seconds'         => max( 1, min( 30, (int) ( $input['min_seconds'] ?? 2 ) ) ),
			'js_check'            => ! empty( $input['js_check'] ) ? 1 : 0,
			'rate_limit'          => ! empty( $input['rate_limit'] ) ? 1 : 0,
			'rate_max_attempts'   => max( 2, min( 50, (int) ( $input['rate_max_attempts'] ?? 5 ) ) ),
			'rate_window_minutes' => max( 1, min( 120, (int) ( $input['rate_window_minutes'] ?? 10 ) ) ),
			'block_xmlrpc_rest'   => ! empty( $input['block_xmlrpc_rest'] ) ? 1 : 0,
			'comment_link_guard'  => ! empty( $input['comment_link_guard'] ) ? 1 : 0,
			'integrations'        => $integrations,
		);
	} );
} );

function gin_lc_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s       = gin_lc_get_settings();
	$catalog = gin_lc_get_integrations_catalog();
	$stats   = get_option( GIN_LC_STATS_OPTION, array() );
	if ( ! is_array( $stats ) ) {
		$stats = array();
	}

	$grouped = array();
	foreach ( $catalog as $key => $meta ) {
		$grouped[ $meta['group'] ][ $key ] = $meta;
	}
	?>
	<div class="wrap">
		<h1>AntiCapture — AntiSpam Shield <small style="font-size:13px;color:#6b7280;">v<?php echo esc_html( GIN_LC_VERSION ); ?></small></h1>
		<p class="description">Zero-external-request, Cloudflare-grade multi-layer bot protection. Universal <code>AntiSpam:</code> interface across all languages.</p>

		<!-- Telemetry Bar -->
		<div style="display:flex;gap:12px;flex-wrap:wrap;margin:16px 0 20px;">
			<?php
			$cards = array(
				array( 'Humans Verified', (int) ( $stats['passed_humans'] ?? 0 ), '#059669', '#ecfdf5' ),
				array( 'Total Bots Blocked', (int) ( $stats['blocked_total'] ?? 0 ), '#dc2626', '#fef2f2' ),
				array( 'Honeypot Traps', (int) ( $stats['blocked_honeypot'] ?? 0 ), '#d97706', '#fffbeb' ),
				array( 'JS / Headless Blocked', (int) ( $stats['blocked_js'] ?? 0 ), '#7c3aed', '#f5f3ff' ),
				array( 'Rate-Limited IPs', (int) ( $stats['blocked_ratelimit'] ?? 0 ), '#2563eb', '#eff6ff' ),
			);
			foreach ( $cards as $c ) :
				?>
				<div style="background:<?php echo esc_attr( $c[3] ); ?>;border:1px solid <?php echo esc_attr( $c[2] ); ?>33;border-radius:8px;padding:12px 18px;min-width:140px;">
					<div style="font-size:22px;font-weight:700;color:<?php echo esc_attr( $c[2] ); ?>;"><?php echo esc_html( number_format_i18n( $c[1] ) ); ?></div>
					<div style="font-size:12px;color:#374151;font-weight:600;"><?php echo esc_html( $c[0] ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>

		<form method="post" action="options.php">
			<?php settings_fields( 'gin_lc_group' ); ?>

			<h2>1. Protected Plugins &amp; Forms</h2>
			<p class="description">Select which forms and plugins should be protected by AntiCapture. Installed &amp; active plugins are highlighted.</p>
			<table class="widefat striped" style="max-width:780px;margin-top:8px;">
				<thead>
					<tr>
						<th style="width:40px;">Enable</th>
						<th>Integration / Form</th>
						<th>Category</th>
						<th>Site Status</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $grouped as $group_name => $items ) : ?>
						<?php foreach ( $items as $key => $meta ) : ?>
							<tr>
								<td>
									<input type="checkbox" id="gin_lc_int_<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( GIN_LC_OPTION ); ?>[integrations][<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( ! empty( $s['integrations'][ $key ] ) ); ?> />
								</td>
								<td>
									<label for="gin_lc_int_<?php echo esc_attr( $key ); ?>" style="font-weight:600;"><?php echo esc_html( $meta['label'] ); ?></label>
								</td>
								<td><?php echo esc_html( $group_name ); ?></td>
								<td>
									<?php if ( ! empty( $meta['active'] ) ) : ?>
										<span style="display:inline-block;padding:2px 8px;border-radius:12px;background:#dcfce7;color:#166534;font-size:11px;font-weight:600;">Active</span>
									<?php else : ?>
										<span style="display:inline-block;padding:2px 8px;border-radius:12px;background:#f3f4f6;color:#6b7280;font-size:11px;">Not installed</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endforeach; ?>
				</tbody>
			</table>

			<h2 style="margin-top:24px;">2. Cloudflare-Grade Security Layers</h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">JS Browser Integrity &amp; WebDriver Check</th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( GIN_LC_OPTION ); ?>[js_check]" value="1" <?php checked( ! empty( $s['js_check'] ) ); ?> />
							Block automated curl/scripts without JavaScript and headless browsers (<code>navigator.webdriver</code>)
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row">IP Rate Limiting (WAF-Lite)</th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( GIN_LC_OPTION ); ?>[rate_limit]" value="1" <?php checked( ! empty( $s['rate_limit'] ) ); ?> />
							Temporarily block IPs after
						</label>
						<input type="number" min="2" max="50" style="width:60px;" name="<?php echo esc_attr( GIN_LC_OPTION ); ?>[rate_max_attempts]" value="<?php echo esc_attr( $s['rate_max_attempts'] ); ?>" />
						failed attempts within
						<input type="number" min="1" max="120" style="width:60px;" name="<?php echo esc_attr( GIN_LC_OPTION ); ?>[rate_window_minutes]" value="<?php echo esc_attr( $s['rate_window_minutes'] ); ?>" />
						minutes (CF-Connecting-IP aware).
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="gin_lc_min_seconds">Minimum Submit Time (Time-Trap)</label></th>
					<td>
						<input type="number" id="gin_lc_min_seconds" min="1" max="30" style="width:65px;" name="<?php echo esc_attr( GIN_LC_OPTION ); ?>[min_seconds]" value="<?php echo esc_attr( $s['min_seconds'] ); ?>" />
						seconds (rejects instant bot submissions).
					</td>
				</tr>
				<tr>
					<th scope="row">XML-RPC &amp; REST User Enumeration</th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( GIN_LC_OPTION ); ?>[block_xmlrpc_rest]" value="1" <?php checked( ! empty( $s['block_xmlrpc_rest'] ) ); ?> />
							Disable XML-RPC brute-force vector and hide <code>/wp-json/wp/v2/users</code> from anonymous visitors
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row">Comment Link-Flood Guard</th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( GIN_LC_OPTION ); ?>[comment_link_guard]" value="1" <?php checked( ! empty( $s['comment_link_guard'] ) ); ?> />
							Reject guest comments containing more than 2 URLs or BBCode links
						</label>
					</td>
				</tr>
			</table>

			<h2>3. Widget Appearance</h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="gin_lc_bg_color">Background Color</label></th>
					<td>
						<input type="color" id="gin_lc_bg_color" name="<?php echo esc_attr( GIN_LC_OPTION ); ?>[bg_color]" value="<?php echo esc_attr( $s['bg_color'] ); ?>" />
						<code><?php echo esc_html( $s['bg_color'] ); ?></code>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="gin_lc_border_color">Border Color</label></th>
					<td>
						<input type="color" id="gin_lc_border_color" name="<?php echo esc_attr( GIN_LC_OPTION ); ?>[border_color]" value="<?php echo esc_attr( $s['border_color'] ); ?>" />
						<code><?php echo esc_html( $s['border_color'] ); ?></code>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="gin_lc_text_color">Text &amp; Icon Color</label></th>
					<td>
						<input type="color" id="gin_lc_text_color" name="<?php echo esc_attr( GIN_LC_OPTION ); ?>[text_color]" value="<?php echo esc_attr( $s['text_color'] ); ?>" />
						<code><?php echo esc_html( $s['text_color'] ); ?></code>
					</td>
				</tr>
			</table>

			<?php submit_button( 'Save Settings' ); ?>
		</form>

		<form method="post" style="margin-top:-10px;margin-bottom:24px;">
			<?php wp_nonce_field( 'gin_lc_reset_stats_action' ); ?>
			<input type="submit" name="gin_lc_reset_stats" class="button button-secondary" value="Reset Counters" />
		</form>

		<h2>Live Widget Preview</h2>
		<div style="max-width:520px;"><?php gin_lc_render_fields(); ?></div>
	</div>
	<?php
}
