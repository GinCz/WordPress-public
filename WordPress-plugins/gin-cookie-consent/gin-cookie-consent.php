<?php
/**
 * Plugin Name: GIN Universal Cookie Consent (RF + EU)
 * Description: Ultra-compact multilingual bottom-right Cookie Consent badge compliant with RF 152-FZ and EU GDPR.
 * Version:     2026-12__1.21
 * Author:      VladiMIR+AI
 * Update URI:  https://vladimir-ai.updates/gin-cookie-consent
 * Text Domain: gin-cookie-consent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( file_exists( __DIR__ . '/vladimir-ai-updater.php' ) ) {
	require_once __DIR__ . '/vladimir-ai-updater.php';
}

define( 'GIN_CC_VERSION', '2026-12__1.21' );

add_action( 'wp_footer', function () {
	if ( is_admin() ) {
		return;
	}

	$translations = array(
		'ru' => array( 'text' => 'Мы используем cookie', 'more' => 'подробнее', 'ok' => 'ОК' ),
		'cs' => array( 'text' => 'Používáme soubory cookie', 'more' => 'více', 'ok' => 'OK' ),
		'en' => array( 'text' => 'We use cookies', 'more' => 'details', 'ok' => 'OK' ),
		'de' => array( 'text' => 'Wir verwenden Cookies', 'more' => 'Details', 'ok' => 'OK' ),
		'uk' => array( 'text' => 'Ми використовуємо cookie', 'more' => 'детальніше', 'ok' => 'ОК' ),
		'es' => array( 'text' => 'Usamos cookies', 'more' => 'detalles', 'ok' => 'OK' ),
		'fr' => array( 'text' => 'Nous utilisons des cookies', 'more' => 'détails', 'ok' => 'OK' ),
		'it' => array( 'text' => 'Utilizziamo i cookie', 'more' => 'dettagli', 'ok' => 'OK' ),
		'pl' => array( 'text' => 'Używamy plików cookie', 'more' => 'szczegóły', 'ok' => 'OK' ),
		'el' => array( 'text' => 'Χρησιμοποιούμε cookies', 'more' => 'λεπτομέρειες', 'ok' => 'OK' ),
		'hu' => array( 'text' => 'Cookie-kat használunk', 'more' => 'részletek', 'ok' => 'OK' ),
		'is' => array( 'text' => 'Við notum vafrakökur', 'more' => 'nánar', 'ok' => 'OK' ),
		'ro' => array( 'text' => 'Folosim cookie-uri', 'more' => 'detalii', 'ok' => 'OK' ),
	);

	$lang = '';
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = (string) pll_current_language( 'slug' );
	}
	if ( '' === $lang ) {
		$lang = substr( (string) get_locale(), 0, 2 );
	}
	$lang = strtolower( $lang );
	if ( ! isset( $translations[ $lang ] ) ) {
		$lang = 'en';
	}
	$t = $translations[ $lang ];

	$privacy_url = function_exists( 'get_privacy_policy_url' ) ? get_privacy_policy_url() : '';
	if ( empty( $privacy_url ) ) {
		$privacy_url = home_url( ( 'ru' === $lang || 'uk' === $lang ) ? '/politika-konfidenczialnosti/' : '/privacy-policy/' );
	}
	?>
	<div id="gin-cookie-banner" style="display:none;position:fixed;right:16px;bottom:16px;max-width:calc(100vw - 32px);z-index:99999;background:rgba(27,30,36,0.95);color:#f3f4f6;padding:8px 12px;border-radius:8px;box-shadow:0 4px 16px rgba(0,0,0,.28);font-size:13px;line-height:1.35;align-items:center;gap:10px;flex-wrap:nowrap;">
		<span><?php echo esc_html( $t['text'] ); ?> (<a href="<?php echo esc_url( $privacy_url ); ?>" style="color:#60a5fa;text-decoration:underline;" target="_blank"><?php echo esc_html( $t['more'] ); ?></a>)</span>
		<button type="button" id="gin-cookie-accept" style="background:#2563eb;color:#fff;border:none;padding:4px 10px;border-radius:5px;cursor:pointer;font-weight:600;font-size:12px;line-height:1.2;margin:0;flex-shrink:0;"><?php echo esc_html( $t['ok'] ); ?></button>
	</div>
	<script>
	(function(){
		try {
			if (localStorage.getItem('gin_cookie_consent') || document.cookie.indexOf('gin_cookie_consent=') !== -1) return;
			var b = document.getElementById('gin-cookie-banner');
			if (!b) return;
			b.style.display = 'inline-flex';
			document.getElementById('gin-cookie-accept').addEventListener('click', function(){
				localStorage.setItem('gin_cookie_consent', 'all');
				document.cookie = 'gin_cookie_consent=all; path=/; max-age=31536000; SameSite=Lax';
				b.style.display = 'none';
			});
		} catch(e) {}
	})();
	</script>
	<?php
}, 99 );
