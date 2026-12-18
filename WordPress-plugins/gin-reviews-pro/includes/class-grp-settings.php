<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Centralized settings, presets, and sanitization.
 */
final class GRP_Settings {

	public static function defaults(): array {
		return [
			// Design & Layout
			'theme'                 => 'glass', // glass, editorial, corporate, bubble, masonry, dark
			'color_mode'            => 'light', // light, dark, auto
			'accent_color'          => '#2563eb',
			'border_radius'         => 14,
			'replace_wp_comments'   => 1,
			'enabled_post_types'    => [ 'page', 'post' ],
			'per_page'              => 100,

			// Rating & Review Features
			'enable_summary'        => 0,
			'enable_star_rating'    => 1,
			'rating_required'       => 1,
			'enable_criteria'       => 0,
			'criteria_list'         => "Качество сервиса\nСкорость работы\nКоммуникация\nЦена / Качество",
			'enable_pros_cons'      => 0,
			'enable_headline'       => 0,
			'enable_company_field'  => 1,
			'enable_votes'          => 1,
			'enable_reactions'      => 1,
			'enable_replies'        => 0,
			'enable_photo_upload'   => 0,
			'enable_search_filter'  => 0,
			'edit_window_minutes'   => 15,

			// Form & Moderation
			'require_email'         => 1,
			'auto_approve'          => 0,
			'collapsible_form'      => 0,

			// Security & SEO & Notifications
			'enable_schema'         => 1,
			'enable_honeypot'       => 1,
			'enable_captcha'        => 1,
			'one_review_per_device' => 1,
			'rate_limit_seconds'    => 30,
			'tg_bot_token'          => '',
			'tg_chat_id'            => '',
		];
	}

	public static function get_all(): array {
		$saved = get_option( GRP_OPTION_KEY, [] );
		if ( ! is_array( $saved ) ) {
			$saved = [];
		}
		return wp_parse_args( $saved, self::defaults() );
	}

	public static function get( string $key, mixed $fallback = null ): mixed {
		$all = self::get_all();
		return $all[ $key ] ?? $fallback;
	}

	public static function get_themes(): array {
		return [
			'glass'     => [
				'name' => 'Glass Modern',
				'desc' => 'Мягкое стекло, тени, градиентная шапка рейтинга',
			],
			'editorial' => [
				'name' => 'Minimalist Editorial',
				'desc' => 'Чистая типографика и тонкие линии в стиле Stripe/Medium',
			],
			'corporate' => [
				'name' => 'Corporate Trust (B2B)',
				'desc' => 'Строгие карточки, акцент на бейджи и критерии оценки',
			],
			'bubble'    => [
				'name' => 'Bubble Chat',
				'desc' => 'Живой диалог с аватарами и плашками ответов',
			],
			'masonry'   => [
				'name' => 'Masonry Grid',
				'desc' => 'Сетка карточек отзывов в 2 колонки для витрины',
			],
			'dark'      => [
				'name' => 'Executive Dark',
				'desc' => 'Тёмная премиум-тема с контрастными звёздами',
			],
		];
	}

	public static function get_criteria_array(): array {
		$raw = (string) self::get( 'criteria_list', '' );
		$lines = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $raw ) ?: [] ) );
		return array_slice( array_values( $lines ), 0, 5 );
	}

	public static function sanitize( array $input ): array {
		$defaults = self::defaults();
		$themes   = array_keys( self::get_themes() );

		$out = [];
		$out['theme']               = in_array( $input['theme'] ?? '', $themes, true ) ? $input['theme'] : $defaults['theme'];
		$out['color_mode']          = in_array( $input['color_mode'] ?? '', [ 'light', 'dark', 'auto' ], true ) ? $input['color_mode'] : $defaults['color_mode'];
		$out['accent_color']        = sanitize_hex_color( $input['accent_color'] ?? '' ) ?: $defaults['accent_color'];
		$out['border_radius']       = min( 30, max( 0, absint( $input['border_radius'] ?? $defaults['border_radius'] ) ) );
		$out['per_page']            = min( 500, max( 3, absint( $input['per_page'] ?? $defaults['per_page'] ) ) );
		$out['edit_window_minutes'] = min( 1440, absint( $input['edit_window_minutes'] ?? $defaults['edit_window_minutes'] ) );
		$out['rate_limit_seconds']  = min( 3600, absint( $input['rate_limit_seconds'] ?? $defaults['rate_limit_seconds'] ) );

		$bool_keys = [
			'replace_wp_comments',
			'enable_summary',
			'enable_star_rating',
			'rating_required',
			'enable_criteria',
			'enable_pros_cons',
			'enable_headline',
			'enable_company_field',
			'enable_votes',
			'enable_reactions',
			'enable_replies',
			'enable_photo_upload',
			'enable_search_filter',
			'require_email',
			'auto_approve',
			'collapsible_form',
			'enable_schema',
			'enable_honeypot',
			'enable_captcha',
			'one_review_per_device',
		];
		foreach ( $bool_keys as $bk ) {
			$out[ $bk ] = ! empty( $input[ $bk ] ) ? 1 : 0;
		}

		$post_types = isset( $input['enabled_post_types'] ) && is_array( $input['enabled_post_types'] )
			? array_map( 'sanitize_key', $input['enabled_post_types'] )
			: [ 'page', 'post' ];
		$out['enabled_post_types'] = array_values( array_unique( $post_types ) );

		$out['criteria_list'] = sanitize_textarea_field( (string) ( $input['criteria_list'] ?? $defaults['criteria_list'] ) );
		$out['tg_bot_token']  = sanitize_text_field( (string) ( $input['tg_bot_token'] ?? '' ) );
		$out['tg_chat_id']    = sanitize_text_field( (string) ( $input['tg_chat_id'] ?? '' ) );

		return $out;
	}
}
