<?php
/**
 * Plugin Name: GIN Reviews Pro
 * Plugin URI:  https://github.com/GinCz
 * Description: Next-gen WordPress reviews & comments studio with 6 design themes, multi-criteria star ratings, pros/cons, reactions, photo uploads, Schema.org JSON-LD, Telegram alerts, and Polylang support.
 * Version:     2026-12__1.15
 * Author:      VladiMIR+AI
 * Author URI:  https://github.com/GinCz
 * License:     GPLv2 or later
 * Update URI:  https://vladimir-ai.updates/gin-reviews-pro
 * Text Domain: gin-reviews-pro
 * Requires at least: 6.0
 * Requires PHP: 8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( file_exists( __DIR__ . '/vladimir-ai-updater.php' ) ) {
	require_once __DIR__ . '/vladimir-ai-updater.php';
}

define( 'GRP_VERSION', '2026-12__1.15' );
define( 'GRP_PLUGIN_FILE', __FILE__ );
define( 'GRP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'GRP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'GRP_OPTION_KEY', 'grp_settings' );

require_once GRP_PLUGIN_DIR . 'includes/class-grp-i18n.php';
require_once GRP_PLUGIN_DIR . 'includes/class-grp-settings.php';
require_once GRP_PLUGIN_DIR . 'includes/class-grp-render.php';
require_once GRP_PLUGIN_DIR . 'includes/class-grp-ajax.php';
require_once GRP_PLUGIN_DIR . 'includes/class-grp-schema.php';
require_once GRP_PLUGIN_DIR . 'includes/class-grp-admin.php';

/**
 * Main plugin bootstrapper.
 */
final class GIN_Reviews_Pro {

	private static ?self $instance = null;

	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'init', [ $this, 'init' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ] );
		add_filter( 'comments_template', [ $this, 'override_comments_template' ], 99 );

		add_shortcode( 'gin_reviews', [ $this, 'shortcode_reviews' ] );
		add_shortcode( 'gin_reviews_summary', [ $this, 'shortcode_summary' ] );

		GRP_Ajax::init();
		GRP_Schema::init();

		if ( is_admin() ) {
			GRP_Admin::init();
		}
	}

	public function init(): void {
		load_plugin_textdomain( 'gin-reviews-pro', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}

	/**
	 * Enqueue frontend CSS/JS only when comments are open, exist, or shortcode is present.
	 */
	public function enqueue_frontend_assets(): void {
		if ( is_admin() ) {
			return;
		}

		global $post;
		$should_load = false;

		if ( is_singular() && $post instanceof WP_Post ) {
			if ( comments_open( $post->ID ) || get_comments_number( $post->ID ) > 0 ) {
				$should_load = true;
			}
			if ( has_shortcode( $post->post_content, 'gin_reviews' ) || has_shortcode( $post->post_content, 'gin_reviews_summary' ) ) {
				$should_load = true;
			}
		}

		if ( ! apply_filters( 'grp_should_load_assets', $should_load ) ) {
			return;
		}

		wp_enqueue_style(
			'grp-frontend',
			GRP_PLUGIN_URL . 'assets/css/grp-frontend.css',
			[],
			GRP_VERSION
		);

		$settings = GRP_Settings::get_all();
		$custom_css = sprintf(
			':root{--grp-accent:%s;--grp-radius:%dpx;}',
			esc_attr( $settings['accent_color'] ),
			absint( $settings['border_radius'] )
		);
		wp_add_inline_style( 'grp-frontend', $custom_css );

		wp_enqueue_script(
			'grp-frontend',
			GRP_PLUGIN_URL . 'assets/js/grp-frontend.js',
			[],
			GRP_VERSION,
			true
		);

		wp_localize_script(
			'grp-frontend',
			'grpData',
			[
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'nonce'        => wp_create_nonce( 'grp_frontend_nonce' ),
				'postId'       => $post instanceof WP_Post ? $post->ID : 0,
				'perPage'      => absint( $settings['per_page'] ),
				'editMinutes'  => absint( $settings['edit_window_minutes'] ),
				'cfSiteKey'    => ! empty( $settings['enable_captcha'] ) ? (string) get_option( 'cfturnstile_key', '' ) : '',
				'i18n'         => GRP_I18n::get_js_strings(),
			]
		);
	}

	/**
	 * Replace WordPress default comments template with GIN Reviews Pro template.
	 */
	public function override_comments_template( string $template ): string {
		$settings = GRP_Settings::get_all();
		if ( empty( $settings['replace_wp_comments'] ) ) {
			return $template;
		}

		global $post;
		if ( ! $post instanceof WP_Post ) {
			return $template;
		}

		$allowed_types = (array) $settings['enabled_post_types'];
		if ( ! in_array( $post->post_type, $allowed_types, true ) ) {
			return $template;
		}

		$custom = GRP_PLUGIN_DIR . 'templates/comments.php';
		return file_exists( $custom ) ? $custom : $template;
	}

	/**
	 * Shortcode [gin_reviews id="123" theme="corporate"]
	 */
	public function shortcode_reviews( array $atts = [] ): string {
		$atts = shortcode_atts(
			[
				'id'    => get_the_ID(),
				'theme' => '',
			],
			$atts,
			'gin_reviews'
		);

		$post_id = absint( $atts['id'] );
		if ( ! $post_id ) {
			return '';
		}

		// Ensure assets are loaded even on archive/custom templates.
		wp_enqueue_style( 'grp-frontend', GRP_PLUGIN_URL . 'assets/css/grp-frontend.css', [], GRP_VERSION );
		wp_enqueue_script( 'grp-frontend', GRP_PLUGIN_URL . 'assets/js/grp-frontend.js', [], GRP_VERSION, true );

		return GRP_Render::render_full_module( $post_id, sanitize_key( (string) $atts['theme'] ) );
	}

	/**
	 * Shortcode [gin_reviews_summary id="123"]
	 */
	public function shortcode_summary( array $atts = [] ): string {
		$atts = shortcode_atts(
			[
				'id' => get_the_ID(),
			],
			$atts,
			'gin_reviews_summary'
		);

		$post_id = absint( $atts['id'] );
		if ( ! $post_id ) {
			return '';
		}

		wp_enqueue_style( 'grp-frontend', GRP_PLUGIN_URL . 'assets/css/grp-frontend.css', [], GRP_VERSION );

		return GRP_Render::render_summary_only( $post_id );
	}
}

register_activation_hook(
	__FILE__,
	function (): void {
		if ( false === get_option( GRP_OPTION_KEY ) ) {
			update_option( GRP_OPTION_KEY, GRP_Settings::defaults(), false );
		}
	}
);

GIN_Reviews_Pro::instance();
