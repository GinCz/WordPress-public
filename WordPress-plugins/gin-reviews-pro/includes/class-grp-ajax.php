<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Secure AJAX endpoints for review submission, filtering, voting, and reactions.
 * Enforces Cloudflare CF-Connecting-IP, Device ID cookie + fingerprint, and Turnstile verification.
 */
final class GRP_Ajax {

	public static function init(): void {
		$actions = [
			'grp_submit_review',
			'grp_load_reviews',
			'grp_vote_review',
			'grp_react_review',
		];
		foreach ( $actions as $act ) {
			add_action( 'wp_ajax_' . $act, [ __CLASS__, $act ] );
			add_action( 'wp_ajax_nopriv_' . $act, [ __CLASS__, $act ] );
		}
	}

	/**
	 * Resolve real client IP behind Cloudflare / reverse proxy.
	 */
	private static function get_client_ip(): string {
		$candidates = [
			$_SERVER['HTTP_CF_CONNECTING_IP'] ?? '',
			$_SERVER['HTTP_X_FORWARDED_FOR'] ?? '',
			$_SERVER['REMOTE_ADDR'] ?? '',
		];
		foreach ( $candidates as $raw ) {
			if ( '' === $raw ) {
				continue;
			}
			$parts = explode( ',', (string) $raw );
			$ip    = trim( $parts[0] );
			if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
				return $ip;
			}
		}
		return '0.0.0.0';
	}

	/**
	 * Get or issue a signed persistent device identifier (cookie + JS fingerprint).
	 */
	private static function get_device_id(): string {
		$cookie_name = 'grp_dev_id';
		$dev_id      = '';

		if ( ! empty( $_COOKIE[ $cookie_name ] ) ) {
			$raw   = sanitize_text_field( wp_unslash( (string) $_COOKIE[ $cookie_name ] ) );
			$parts = explode( '.', $raw );
			if ( 2 === count( $parts ) && hash_equals( wp_hash( $parts[0] ), $parts[1] ) ) {
				$dev_id = $parts[0];
			}
		}

		if ( '' === $dev_id ) {
			$dev_id = wp_generate_password( 20, false );
			$signed = $dev_id . '.' . wp_hash( $dev_id );
			if ( ! headers_sent() ) {
				setcookie( $cookie_name, $signed, time() + YEAR_IN_SECONDS, COOKIEPATH ?: '/', COOKIE_DOMAIN ?: '', is_ssl(), true );
			}
		}

		$js_fp = sanitize_key( (string) ( $_POST['device_fp'] ?? '' ) );
		return hash( 'sha256', $dev_id . '|' . $js_fp );
	}

	/**
	 * Verify Cloudflare Turnstile token against siteverify API.
	 */
	private static function verify_turnstile_token( string $token, string $client_ip ): bool {
		$cf_key    = (string) get_option( 'cfturnstile_key', '' );
		$cf_secret = (string) get_option( 'cfturnstile_secret', '' );
		if ( '' === $cf_key || '' === $cf_secret ) {
			return true;
		}
		if ( '' === $token ) {
			return false;
		}

		$verify = wp_remote_post(
			'https://challenges.cloudflare.com/turnstile/v0/siteverify',
			[
				'timeout' => 8,
				'body'    => [
					'secret'   => $cf_secret,
					'response' => $token,
					'remoteip' => $client_ip,
				],
			]
		);
		$body = json_decode( (string) wp_remote_retrieve_body( $verify ), true );
		return ! empty( $body['success'] );
	}

	public static function grp_submit_review(): void {
		check_ajax_referer( 'grp_frontend_nonce', 'nonce' );

		$settings  = GRP_Settings::get_all();
		$client_ip = self::get_client_ip();
		$ip_hash   = hash( 'sha256', $client_ip . '|' . wp_salt( 'auth' ) );
		$dev_hash  = self::get_device_id();

		// Honeypot check.
		if ( ! empty( $settings['enable_honeypot'] ) && ! empty( $_POST['grp_website_hp'] ) ) {
			wp_send_json_error( [ 'message' => GRP_I18n::t( 'error_generic' ) ], 400 );
		}

		// Captcha verification (Cloudflare Turnstile or built-in math).
		if ( ! empty( $settings['enable_captcha'] ) && ! current_user_can( 'moderate_comments' ) ) {
			$cf_key    = (string) get_option( 'cfturnstile_key', '' );
			$cf_secret = (string) get_option( 'cfturnstile_secret', '' );
			if ( '' !== $cf_key && '' !== $cf_secret ) {
				$cf_resp = sanitize_text_field( wp_unslash( (string) ( $_POST['cf-turnstile-response'] ?? '' ) ) );
				if ( ! self::verify_turnstile_token( $cf_resp, $client_ip ) ) {
					wp_send_json_error( [ 'message' => GRP_I18n::t( 'error_generic' ) ], 400 );
				}
			} else {
				$cap_token = sanitize_key( (string) ( $_POST['grp_cap_token'] ?? '' ) );
				$cap_ans   = absint( $_POST['grp_cap_answer'] ?? -1 );
				$expected  = get_transient( 'grp_cap_' . $cap_token );
				if ( false === $expected || (int) $expected !== $cap_ans ) {
					wp_send_json_error( [ 'message' => GRP_I18n::t( 'error_generic' ) ], 400 );
				}
				delete_transient( 'grp_cap_' . $cap_token );
			}
		}

		// Rate limiting by real IP hash.
		$rate_key = 'grp_rl_' . md5( $ip_hash );
		$cooldown = absint( $settings['rate_limit_seconds'] );
		if ( $cooldown > 0 && false !== get_transient( $rate_key ) && ! current_user_can( 'moderate_comments' ) ) {
			wp_send_json_error( [ 'message' => GRP_I18n::t( 'error_generic' ) ], 429 );
		}

		$post_id   = absint( $_POST['post_id'] ?? 0 );
		$parent_id = absint( $_POST['parent_id'] ?? 0 );
		$rating    = absint( $_POST['rating'] ?? 0 );
		$name      = sanitize_text_field( wp_unslash( (string) ( $_POST['author_name'] ?? '' ) ) );
		$email     = sanitize_email( wp_unslash( (string) ( $_POST['author_email'] ?? '' ) ) );
		$company   = sanitize_text_field( wp_unslash( (string) ( $_POST['company'] ?? '' ) ) );
		$headline  = sanitize_text_field( wp_unslash( (string) ( $_POST['headline'] ?? '' ) ) );
		$pros      = sanitize_text_field( wp_unslash( (string) ( $_POST['pros'] ?? '' ) ) );
		$cons      = sanitize_text_field( wp_unslash( (string) ( $_POST['cons'] ?? '' ) ) );
		$content   = sanitize_textarea_field( wp_unslash( (string) ( $_POST['content'] ?? '' ) ) );

		if ( ! $post_id || ! comments_open( $post_id ) || '' === $name || '' === $content ) {
			wp_send_json_error( [ 'message' => GRP_I18n::t( 'error_generic' ) ], 400 );
		}

		if ( $parent_id > 0 && empty( $settings['enable_replies'] ) && ! current_user_can( 'moderate_comments' ) ) {
			wp_send_json_error( [ 'message' => GRP_I18n::t( 'error_generic' ) ], 403 );
		}

		// Enforce 1 review per IP or Device per post.
		if ( 0 === $parent_id && ! empty( $settings['one_review_per_device'] ) && ! current_user_can( 'moderate_comments' ) ) {
			$rev_ips  = get_post_meta( $post_id, '_grp_reviewer_ips', true );
			$rev_devs = get_post_meta( $post_id, '_grp_reviewer_devs', true );
			$rev_ips  = is_array( $rev_ips ) ? $rev_ips : [];
			$rev_devs = is_array( $rev_devs ) ? $rev_devs : [];

			if ( in_array( $ip_hash, $rev_ips, true ) || in_array( $dev_hash, $rev_devs, true ) ) {
				wp_send_json_error( [ 'message' => GRP_I18n::t( 'already_reviewed' ) ], 429 );
			}
		}

		if ( ! empty( $settings['require_email'] ) && ! is_email( $email ) ) {
			wp_send_json_error( [ 'message' => GRP_I18n::t( 'error_generic' ) ], 400 );
		}

		if ( 0 === $parent_id && ! empty( $settings['enable_star_rating'] ) && ! empty( $settings['rating_required'] ) && ( $rating < 1 || $rating > 5 ) ) {
			wp_send_json_error( [ 'message' => GRP_I18n::t( 'error_rating' ) ], 400 );
		}

		$user_id  = get_current_user_id();
		$approved = ( ! empty( $settings['auto_approve'] ) || current_user_can( 'moderate_comments' ) ) ? 1 : 0;

		$comment_id = wp_insert_comment(
			[
				'comment_post_ID'      => $post_id,
				'comment_parent'       => $parent_id,
				'comment_author'       => $name,
				'comment_author_email' => $email,
				'comment_content'      => $content,
				'user_id'              => $user_id,
				'comment_approved'     => $approved,
				'comment_agent'        => substr( sanitize_text_field( (string) ( $_SERVER['HTTP_USER_AGENT'] ?? '' ) ), 0, 250 ),
				'comment_author_IP'    => $client_ip,
			]
		);

		if ( ! $comment_id ) {
			wp_send_json_error( [ 'message' => GRP_I18n::t( 'error_generic' ) ], 500 );
		}

		if ( 0 === $parent_id && ! empty( $settings['one_review_per_device'] ) && ! current_user_can( 'moderate_comments' ) ) {
			$rev_ips   = get_post_meta( $post_id, '_grp_reviewer_ips', true );
			$rev_devs  = get_post_meta( $post_id, '_grp_reviewer_devs', true );
			$rev_ips   = is_array( $rev_ips ) ? $rev_ips : [];
			$rev_devs  = is_array( $rev_devs ) ? $rev_devs : [];
			$rev_ips[] = $ip_hash;
			$rev_devs[] = $dev_hash;
			update_post_meta( $post_id, '_grp_reviewer_ips', array_slice( array_unique( $rev_ips ), -2000 ) );
			update_post_meta( $post_id, '_grp_reviewer_devs', array_slice( array_unique( $rev_devs ), -2000 ) );
		}

		if ( $rating >= 1 && $rating <= 5 ) {
			update_comment_meta( $comment_id, '_grp_rating', $rating );
		}
		if ( '' !== $company ) {
			update_comment_meta( $comment_id, '_grp_company', $company );
		}
		if ( '' !== $headline ) {
			update_comment_meta( $comment_id, '_grp_headline', $headline );
		}
		if ( '' !== $pros ) {
			update_comment_meta( $comment_id, '_grp_pros', $pros );
		}
		if ( '' !== $cons ) {
			update_comment_meta( $comment_id, '_grp_cons', $cons );
		}

		if ( isset( $_POST['criteria'] ) && is_array( $_POST['criteria'] ) ) {
			$clean_crit = [];
			foreach ( $_POST['criteria'] as $k => $v ) {
				$ck = sanitize_key( (string) $k );
				$cv = absint( $v );
				if ( $cv >= 1 && $cv <= 5 ) {
					$clean_crit[ $ck ] = $cv;
				}
			}
			if ( ! empty( $clean_crit ) ) {
				update_comment_meta( $comment_id, '_grp_criteria', $clean_crit );
			}
		}

		if ( ! empty( $settings['enable_photo_upload'] ) && ! empty( $_FILES['review_photo']['tmp_name'] ) ) {
			$file = $_FILES['review_photo'];
			if ( (int) $file['size'] <= 3 * 1024 * 1024 ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
				require_once ABSPATH . 'wp-admin/includes/image.php';
				require_once ABSPATH . 'wp-admin/includes/media.php';

				$allowed_mimes = [
					'jpg|jpeg' => 'image/jpeg',
					'png'      => 'image/png',
					'webp'     => 'image/webp',
				];
				$attach_id = media_handle_upload(
					'review_photo',
					$post_id,
					[],
					[
						'test_form' => false,
						'mimes'     => $allowed_mimes,
					]
				);
				if ( ! is_wp_error( $attach_id ) ) {
					update_comment_meta( $comment_id, '_grp_photo_id', (int) $attach_id );
				}
			}
		}

		if ( $cooldown > 0 ) {
			set_transient( $rate_key, 1, $cooldown );
		}

		self::send_email_notifications( $comment_id, $post_id, $name, $rating, $content, $approved );
		self::send_telegram_alert( $settings, $post_id, $name, $rating, $content, $approved );

		$html = '';
		if ( 1 === $approved ) {
			$comment_obj = get_comment( $comment_id );
			if ( $comment_obj instanceof WP_Comment ) {
				$html = GRP_Render::render_single_review( $comment_obj, $settings, $parent_id > 0 ? 1 : 0 );
			}
		}

		wp_send_json_success(
			[
				'approved' => $approved,
				'parentId' => $parent_id,
				'html'     => $html,
				'message'  => 1 === $approved ? GRP_I18n::t( 'success_published' ) : GRP_I18n::t( 'success_moderation' ),
			]
		);
	}

	public static function grp_load_reviews(): void {
		check_ajax_referer( 'grp_frontend_nonce', 'nonce' );

		$post_id  = absint( $_POST['post_id'] ?? 0 );
		$page     = max( 1, absint( $_POST['page'] ?? 1 ) );
		$sort     = sanitize_key( (string) ( $_POST['sort'] ?? 'newest' ) );
		$star     = absint( $_POST['star'] ?? 0 );
		$search   = sanitize_text_field( wp_unslash( (string) ( $_POST['search'] ?? '' ) ) );
		$settings = GRP_Settings::get_all();
		$per_page = absint( $settings['per_page'] );

		$data = GRP_Render::query_reviews( $post_id, $page, $per_page, $sort, $star, $search );

		$html = '';
		if ( empty( $data['items'] ) && 1 === $page ) {
			$html = '<div class="grp-empty">' . esc_html( GRP_I18n::t( 'no_reviews' ) ) . '</div>';
		} else {
			foreach ( $data['items'] as $comment ) {
				$html .= GRP_Render::render_single_review( $comment, $settings );
			}
		}

		wp_send_json_success(
			[
				'html'     => $html,
				'has_more' => $data['has_more'],
			]
		);
	}

	public static function grp_vote_review(): void {
		check_ajax_referer( 'grp_frontend_nonce', 'nonce' );

		$cid  = absint( $_POST['comment_id'] ?? 0 );
		$type = sanitize_key( (string) ( $_POST['type'] ?? 'like' ) );
		if ( ! $cid || ! in_array( $type, [ 'like', 'dislike' ], true ) ) {
			wp_send_json_error( [], 400 );
		}

		$client_ip = self::get_client_ip();
		$ip_hash   = hash( 'sha256', $client_ip . '|' . wp_salt( 'auth' ) );
		$dev_hash  = self::get_device_id();
		$settings  = GRP_Settings::get_all();

		// Optional Cloudflare Turnstile verification for voting (cached per IP/device for 1 hour).
		if ( ! empty( $settings['enable_captcha'] ) && ! current_user_can( 'moderate_comments' ) ) {
			$cf_key = (string) get_option( 'cfturnstile_key', '' );
			$cf_sec = (string) get_option( 'cfturnstile_secret', '' );
			$cf_ok_key = 'grp_cf_ok_' . md5( $ip_hash . $dev_hash );
			if ( '' !== $cf_key && '' !== $cf_sec && false === get_transient( $cf_ok_key ) ) {
				$cf_token = sanitize_text_field( wp_unslash( (string) ( $_POST['cf_token'] ?? '' ) ) );
				if ( '' !== $cf_token && self::verify_turnstile_token( $cf_token, $client_ip ) ) {
					set_transient( $cf_ok_key, 1, HOUR_IN_SECONDS );
				}
			}
		}

		$ip_map  = get_comment_meta( $cid, '_grp_vote_ip_map', true );
		$dev_map = get_comment_meta( $cid, '_grp_vote_dev_map', true );
		$ip_map  = is_array( $ip_map ) ? $ip_map : [];
		$dev_map = is_array( $dev_map ) ? $dev_map : [];

		$prev = $ip_map[ $ip_hash ] ?? $dev_map[ $dev_hash ] ?? '';
		$likes    = max( 0, (int) get_comment_meta( $cid, '_grp_likes', true ) );
		$dislikes = max( 0, (int) get_comment_meta( $cid, '_grp_dislikes', true ) );
		$active   = '';

		if ( $prev === $type ) {
			// Toggle off.
			if ( 'like' === $type ) {
				$likes = max( 0, $likes - 1 );
			} else {
				$dislikes = max( 0, $dislikes - 1 );
			}
			unset( $ip_map[ $ip_hash ], $dev_map[ $dev_hash ] );
		} else {
			// Remove previous opposite vote if switching.
			if ( 'like' === $prev ) {
				$likes = max( 0, $likes - 1 );
			} elseif ( 'dislike' === $prev ) {
				$dislikes = max( 0, $dislikes - 1 );
			}
			if ( 'like' === $type ) {
				$likes++;
			} else {
				$dislikes++;
			}
			$ip_map[ $ip_hash ]   = $type;
			$dev_map[ $dev_hash ] = $type;
			$active               = $type;
		}

		update_comment_meta( $cid, '_grp_likes', $likes );
		update_comment_meta( $cid, '_grp_dislikes', $dislikes );
		update_comment_meta( $cid, '_grp_vote_ip_map', array_slice( $ip_map, -2000, null, true ) );
		update_comment_meta( $cid, '_grp_vote_dev_map', array_slice( $dev_map, -2000, null, true ) );

		wp_send_json_success(
			[
				'like'    => $likes,
				'dislike' => $dislikes,
				'active'  => $active,
			]
		);
	}

	public static function grp_react_review(): void {
		check_ajax_referer( 'grp_frontend_nonce', 'nonce' );

		$cid   = absint( $_POST['comment_id'] ?? 0 );
		$react = sanitize_key( (string) ( $_POST['react'] ?? '' ) );
		if ( ! $cid || ! in_array( $react, [ 'heart', 'fire', 'star_eyes', 'hundred', 'thanks' ], true ) ) {
			wp_send_json_error( [], 400 );
		}

		$client_ip = self::get_client_ip();
		$ip_hash   = hash( 'sha256', $client_ip . '|' . wp_salt( 'auth' ) );
		$dev_hash  = self::get_device_id();

		$ip_map  = get_comment_meta( $cid, '_grp_react_ip_map', true );
		$dev_map = get_comment_meta( $cid, '_grp_react_dev_map', true );
		$ip_map  = is_array( $ip_map ) ? $ip_map : [];
		$dev_map = is_array( $dev_map ) ? $dev_map : [];

		$prev      = $ip_map[ $ip_hash ] ?? $dev_map[ $dev_hash ] ?? '';
		$reactions = get_comment_meta( $cid, '_grp_reactions', true );
		if ( ! is_array( $reactions ) ) {
			$reactions = [];
		}
		$active = '';

		if ( $prev === $react ) {
			// Toggle off.
			$reactions[ $react ] = max( 0, (int) ( $reactions[ $react ] ?? 0 ) - 1 );
			unset( $ip_map[ $ip_hash ], $dev_map[ $dev_hash ] );
		} else {
			// Switch from previous reaction.
			if ( '' !== $prev && isset( $reactions[ $prev ] ) ) {
				$reactions[ $prev ] = max( 0, (int) $reactions[ $prev ] - 1 );
			}
			$reactions[ $react ] = (int) ( $reactions[ $react ] ?? 0 ) + 1;
			$ip_map[ $ip_hash ]   = $react;
			$dev_map[ $dev_hash ] = $react;
			$active               = $react;
		}

		update_comment_meta( $cid, '_grp_reactions', $reactions );
		update_comment_meta( $cid, '_grp_react_ip_map', array_slice( $ip_map, -2000, null, true ) );
		update_comment_meta( $cid, '_grp_react_dev_map', array_slice( $dev_map, -2000, null, true ) );

		wp_send_json_success(
			[
				'reactions' => $reactions,
				'active'    => $active,
			]
		);
	}

	private static function send_email_notifications( int $comment_id, int $post_id, string $name, int $rating, string $content, int $approved ): void {
		if ( 0 === $approved && function_exists( 'wp_notify_moderator' ) ) {
			wp_notify_moderator( $comment_id );
		}
		if ( 1 === $approved && function_exists( 'wp_notify_postauthor' ) ) {
			wp_notify_postauthor( $comment_id );
		}

		// Ensure post author (e.g. Editor) always receives an email alert when a guest review is awaiting moderation.
		if ( 0 === $approved ) {
			$post = get_post( $post_id );
			if ( $post instanceof WP_Post ) {
				$author = get_userdata( (int) $post->post_author );
				$admin_email = (string) get_option( 'admin_email', '' );
				if ( $author && is_email( $author->user_email ) && strtolower( $author->user_email ) !== strtolower( $admin_email ) ) {
					$stars   = $rating > 0 ? str_repeat( '★', $rating ) : '—';
					$subject = sprintf( '[%s] Новый отзыв на модерацию: %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), get_the_title( $post_id ) );
					$body    = sprintf(
						"На сайте %s оставлен новый отзыв (ожидает одобрения).\n\nСтраница: %s\nАвтор: %s\nОценка: %s\n\nТекст:\n%s\n\nОдобрить или удалить:\n%s",
						home_url(),
						get_the_title( $post_id ),
						$name,
						$stars,
						$content,
						admin_url( 'edit-comments.php?comment_status=moderated' )
					);
					wp_mail( $author->user_email, $subject, $body );
				}
			}
		}
	}

	private static function send_telegram_alert( array $settings, int $post_id, string $name, int $rating, string $content, int $approved ): void {
		$token   = trim( (string) ( $settings['tg_bot_token'] ?? '' ) );
		$chat_id = trim( (string) ( $settings['tg_chat_id'] ?? '' ) );
		if ( '' === $token || '' === $chat_id ) {
			return;
		}

		$stars  = $rating > 0 ? str_repeat( '★', $rating ) : '—';
		$status = 1 === $approved ? 'Опубликован' : 'На модерации';
		$text   = sprintf(
			"📝 Новый отзыв (%s)\nСтраница: %s\nАвтор: %s\nОценка: %s\nСтатус: %s\n\n%s\n\nМодерация: %s",
			wp_parse_url( home_url(), PHP_URL_HOST ),
			get_the_title( $post_id ),
			$name,
			$stars,
			$status,
			mb_substr( $content, 0, 400 ),
			admin_url( 'edit-comments.php' )
		);

		wp_remote_post(
			'https://api.telegram.org/bot' . rawurlencode( $token ) . '/sendMessage',
			[
				'timeout'  => 5,
				'blocking' => false,
				'body'     => [
					'chat_id' => $chat_id,
					'text'    => $text,
				],
			]
		);
	}
}
