<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Frontend HTML renderer for GIN Reviews Pro.
 */
final class GRP_Render {

	/**
	 * Compute aggregated rating statistics for a post.
	 */
	public static function get_stats( int $post_id ): array {
		$comments = get_comments(
			[
				'post_id' => $post_id,
				'status'  => 'approve',
				'parent'  => 0,
				'fields'  => 'ids',
			]
		);

		$total        = count( $comments );
		$distribution = [ 5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0 ];
		$sum          = 0;
		$rated_count  = 0;
		$recommend    = 0;
		$criteria_sum = [];
		$criteria_cnt = [];

		foreach ( $comments as $cid ) {
			$rating = (int) get_comment_meta( $cid, '_grp_rating', true );
			if ( $rating >= 1 && $rating <= 5 ) {
				$distribution[ $rating ]++;
				$sum += $rating;
				$rated_count++;
				if ( $rating >= 4 ) {
					$recommend++;
				}
			}

			$crit = get_comment_meta( $cid, '_grp_criteria', true );
			if ( is_array( $crit ) ) {
				foreach ( $crit as $k => $val ) {
					$v = (int) $val;
					if ( $v >= 1 && $v <= 5 ) {
						$criteria_sum[ $k ] = ( $criteria_sum[ $k ] ?? 0 ) + $v;
						$criteria_cnt[ $k ] = ( $criteria_cnt[ $k ] ?? 0 ) + 1;
					}
				}
			}
		}

		$avg = $rated_count > 0 ? round( $sum / $rated_count, 1 ) : 0.0;
		$rec_pct = $rated_count > 0 ? (int) round( ( $recommend / $rated_count ) * 100 ) : 0;

		$criteria_avg = [];
		foreach ( $criteria_sum as $k => $s ) {
			$criteria_avg[ $k ] = round( $s / max( 1, $criteria_cnt[ $k ] ), 1 );
		}

		return [
			'total'        => $total,
			'rated_count'  => $rated_count,
			'average'      => $avg,
			'recommend'    => $rec_pct,
			'distribution' => $distribution,
			'criteria_avg' => $criteria_avg,
		];
	}

	/**
	 * Render full reviews module (Summary + Form + Toolbar + List).
	 */
	public static function render_full_module( int $post_id, string $override_theme = '' ): string {
		$settings   = GRP_Settings::get_all();
		$theme      = '' !== $override_theme ? $override_theme : $settings['theme'];
		$color_mode = $settings['color_mode'];
		$stats      = self::get_stats( $post_id );

		$classes = [
			'grp-wrap',
			'grp-theme-' . sanitize_html_class( $theme ),
			'grp-mode-' . sanitize_html_class( $color_mode ),
		];

		ob_start();
		?>
		<div id="gin-reviews-pro" class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-post-id="<?php echo esc_attr( (string) $post_id ); ?>">
			<?php
			if ( ! empty( $settings['enable_summary'] ) ) {
				echo self::render_summary_html( $stats, $settings );
			}

			if ( comments_open( $post_id ) ) {
				echo self::render_form_html( $post_id, $settings );
			}

			echo self::render_toolbar_html( $settings, $stats );
			echo self::render_list_container_html( $post_id, $settings );
			?>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	public static function render_summary_only( int $post_id ): string {
		$settings = GRP_Settings::get_all();
		$stats    = self::get_stats( $post_id );
		$classes  = [
			'grp-wrap',
			'grp-theme-' . sanitize_html_class( $settings['theme'] ),
			'grp-mode-' . sanitize_html_class( $settings['color_mode'] ),
		];
		return '<div class="' . esc_attr( implode( ' ', $classes ) ) . '">' . self::render_summary_html( $stats, $settings ) . '</div>';
	}

	private static function render_summary_html( array $stats, array $settings ): string {
		$avg   = number_format( (float) $stats['average'], 1 );
		$total = (int) $stats['total'];
		$criteria_labels = GRP_Settings::get_criteria_array();

		ob_start();
		?>
		<div class="grp-summary">
			<div class="grp-summary-score">
				<div class="grp-big-num"><?php echo esc_html( $avg ); ?></div>
				<div class="grp-stars-static" aria-label="<?php echo esc_attr( $avg ); ?> / 5">
					<?php echo self::render_stars_svg( (float) $stats['average'] ); ?>
				</div>
				<div class="grp-summary-meta">
					<?php echo esc_html( GRP_I18n::t( 'based_on' ) . ' ' . $total . ' ' . self::plural_reviews( $total ) ); ?>
					<?php if ( $stats['rated_count'] > 0 ) : ?>
						<span class="grp-recommend-badge"><?php echo esc_html( $stats['recommend'] . '% ' . GRP_I18n::t( 'recommend_pct' ) ); ?></span>
					<?php endif; ?>
				</div>
			</div>

			<div class="grp-summary-bars">
				<?php for ( $s = 5; $s >= 1; $s-- ) :
					$cnt = (int) ( $stats['distribution'][ $s ] ?? 0 );
					$pct = $stats['rated_count'] > 0 ? round( ( $cnt / $stats['rated_count'] ) * 100 ) : 0;
				?>
					<button type="button" class="grp-bar-row" data-filter-star="<?php echo esc_attr( (string) $s ); ?>">
						<span class="grp-bar-label"><?php echo esc_html( $s . ' ★' ); ?></span>
						<span class="grp-bar-track"><span class="grp-bar-fill" style="width:<?php echo esc_attr( (string) $pct ); ?>%"></span></span>
						<span class="grp-bar-count"><?php echo esc_html( (string) $cnt ); ?></span>
					</button>
				<?php endfor; ?>
			</div>

			<?php if ( ! empty( $settings['enable_criteria'] ) && ! empty( $criteria_labels ) && ! empty( $stats['criteria_avg'] ) ) : ?>
				<div class="grp-summary-criteria">
					<?php foreach ( $criteria_labels as $idx => $label ) :
						$key = 'c_' . $idx;
						$val = $stats['criteria_avg'][ $key ] ?? null;
						if ( null === $val ) {
							continue;
						}
					?>
						<div class="grp-crit-stat">
							<span class="grp-crit-name"><?php echo esc_html( $label ); ?></span>
							<span class="grp-crit-val"><?php echo esc_html( number_format( (float) $val, 1 ) ); ?> / 5</span>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	private static function render_form_html( int $post_id, array $settings ): string {
		$user          = wp_get_current_user();
		$is_logged_in  = $user->exists();
		$criteria      = GRP_Settings::get_criteria_array();
		$collapsible   = ! empty( $settings['collapsible_form'] );

		ob_start();
		?>
		<div class="grp-form-box <?php echo $collapsible ? 'grp-is-collapsible' : ''; ?>">
			<?php if ( $collapsible ) : ?>
				<div class="grp-form-header">
					<h3 class="grp-form-title"><?php echo esc_html( GRP_I18n::t( 'write_review' ) ); ?></h3>
					<button type="button" class="grp-btn-toggle-form"><?php echo esc_html( GRP_I18n::t( 'write_review' ) ); ?></button>
				</div>
			<?php endif; ?>

			<form id="grp-review-form" class="grp-form" enctype="multipart/form-data" <?php echo $collapsible ? 'style="display:none;"' : ''; ?>>
				<input type="hidden" name="post_id" value="<?php echo esc_attr( (string) $post_id ); ?>">
				<input type="hidden" name="parent_id" id="grp-parent-id" value="0">
				<input type="hidden" name="rating" id="grp-rating-input" value="0">

				<?php if ( ! empty( $settings['enable_honeypot'] ) ) : ?>
					<div class="grp-hp" aria-hidden="true">
						<input type="text" name="grp_website_hp" tabindex="-1" autocomplete="off" value="">
					</div>
				<?php endif; ?>

				<div id="grp-reply-banner" class="grp-reply-banner" style="display:none;">
					<span id="grp-reply-text"></span>
					<button type="button" id="grp-cancel-reply" class="grp-link-btn"><?php echo esc_html( GRP_I18n::t( 'cancel' ) ); ?></button>
				</div>

				<div class="grp-form-top-line">
					<span class="grp-form-title"><?php echo esc_html( GRP_I18n::t( 'write_review' ) ); ?></span>
					<?php if ( ! empty( $settings['enable_star_rating'] ) ) : ?>
						<span class="grp-top-sep" aria-hidden="true">|</span>
						<span class="grp-inline-rating-label"><?php echo esc_html( GRP_I18n::t( 'your_rating' ) ); ?><?php echo ! empty( $settings['rating_required'] ) ? '<span class="grp-req">*</span>' : ''; ?>:</span>
						<div class="grp-star-picker" data-target="grp-rating-input">
							<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
								<button type="button" class="grp-star-btn" data-val="<?php echo esc_attr( (string) $i ); ?>" aria-label="<?php echo esc_attr( $i . ' ' . GRP_I18n::t( 'stars_label' ) ); ?>">★</button>
							<?php endfor; ?>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $settings['enable_criteria'] ) && ! empty( $criteria ) ) : ?>
					<div class="grp-criteria-grid">
						<?php foreach ( $criteria as $idx => $label ) : ?>
							<div class="grp-crit-picker-item">
								<span class="grp-crit-label"><?php echo esc_html( $label ); ?></span>
								<input type="hidden" name="criteria[c_<?php echo esc_attr( (string) $idx ); ?>]" id="grp-crit-<?php echo esc_attr( (string) $idx ); ?>" value="0">
								<div class="grp-star-picker grp-star-sm" data-target="grp-crit-<?php echo esc_attr( (string) $idx ); ?>">
									<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
										<button type="button" class="grp-star-btn" data-val="<?php echo esc_attr( (string) $i ); ?>">★</button>
									<?php endfor; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="<?php echo ! empty( $settings['enable_company_field'] ) ? 'grp-row-3' : 'grp-row-2'; ?>">
					<div class="grp-field">
						<input type="text" name="author_name" class="grp-input" required placeholder="<?php echo esc_attr( GRP_I18n::t( 'your_name' ) ); ?> *" value="<?php echo $is_logged_in ? esc_attr( $user->display_name ) : ''; ?>">
					</div>
					<div class="grp-field">
						<input type="email" name="author_email" class="grp-input" <?php echo ! empty( $settings['require_email'] ) ? 'required' : ''; ?> placeholder="<?php echo esc_attr( GRP_I18n::t( 'your_email' ) ); ?><?php echo ! empty( $settings['require_email'] ) ? ' *' : ''; ?>" value="<?php echo $is_logged_in ? esc_attr( $user->user_email ) : ''; ?>">
					</div>
					<?php if ( ! empty( $settings['enable_company_field'] ) ) : ?>
						<div class="grp-field">
							<input type="text" name="company" class="grp-input" placeholder="<?php echo esc_attr( GRP_I18n::t( 'your_company' ) ); ?>">
						</div>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $settings['enable_headline'] ) ) : ?>
					<div class="grp-field">
						<input type="text" name="headline" class="grp-input" placeholder="<?php echo esc_attr( GRP_I18n::t( 'review_title' ) ); ?>">
					</div>
				<?php endif; ?>

				<div class="grp-field">
					<textarea name="content" class="grp-textarea" rows="4" required placeholder="<?php echo esc_attr( GRP_I18n::t( 'your_review' ) ); ?> *"></textarea>
				</div>

				<?php if ( ! empty( $settings['enable_pros_cons'] ) ) : ?>
					<div class="grp-row-2">
						<div class="grp-field">
							<input type="text" name="pros" class="grp-input grp-input-pros" placeholder="+ <?php echo esc_attr( GRP_I18n::t( 'pros' ) ); ?>">
						</div>
						<div class="grp-field">
							<input type="text" name="cons" class="grp-input grp-input-cons" placeholder="− <?php echo esc_attr( GRP_I18n::t( 'cons' ) ); ?>">
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $settings['enable_photo_upload'] ) ) : ?>
					<div class="grp-field grp-upload-row">
						<label class="grp-upload-label">
							<span>📷 <?php echo esc_html( GRP_I18n::t( 'attach_photo' ) ); ?></span>
							<input type="file" name="review_photo" id="grp-photo-input" accept="image/jpeg,image/png,image/webp">
						</label>
						<span id="grp-photo-name" class="grp-photo-name"></span>
					</div>
				<?php endif; ?>

				<div class="grp-form-actions">
					<?php if ( ! empty( $settings['enable_captcha'] ) ) : ?>
						<div class="grp-captcha-wrap">
							<?php
							$cf_key    = (string) get_option( 'cfturnstile_key', '' );
							$cf_secret = (string) get_option( 'cfturnstile_secret', '' );
							if ( '' !== $cf_key && '' !== $cf_secret ) :
								wp_enqueue_script( 'grp-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', [], null, true );
								?>
								<div class="cf-turnstile" data-sitekey="<?php echo esc_attr( $cf_key ); ?>" data-theme="<?php echo 'dark' === $settings['color_mode'] ? 'dark' : 'auto'; ?>" data-size="normal"></div>
							<?php else :
								$a     = wp_rand( 2, 9 );
								$b     = wp_rand( 1, 9 );
								$token = wp_generate_password( 12, false );
								set_transient( 'grp_cap_' . $token, $a + $b, 1800 );
								?>
								<div class="grp-math-captcha">
									<span class="grp-math-q">🛡️ <?php echo esc_html( $a . ' + ' . $b . ' =' ); ?></span>
									<input type="hidden" name="grp_cap_token" value="<?php echo esc_attr( $token ); ?>">
									<input type="number" name="grp_cap_answer" class="grp-math-input" required min="0" max="99" placeholder="?">
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<button type="submit" class="grp-btn-submit" id="grp-submit-btn"><?php echo esc_html( GRP_I18n::t( 'submit_btn' ) ); ?></button>
				</div>
				<div id="grp-form-msg" class="grp-form-msg" role="status" aria-live="polite"></div>
			</form>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	private static function render_toolbar_html( array $settings, array $stats ): string {
		if ( empty( $settings['enable_search_filter'] ) ) {
			return '';
		}
		ob_start();
		?>
		<div class="grp-toolbar">
			<div class="grp-toolbar-left">
				<span class="grp-total-heading"><?php echo esc_html( GRP_I18n::t( 'reviews_title' ) ); ?> (<?php echo esc_html( (string) $stats['total'] ); ?>)</span>
				<select id="grp-sort-select" class="grp-select" aria-label="Sort">
					<option value="newest"><?php echo esc_html( GRP_I18n::t( 'sort_newest' ) ); ?></option>
					<option value="oldest"><?php echo esc_html( GRP_I18n::t( 'sort_oldest' ) ); ?></option>
					<option value="highest"><?php echo esc_html( GRP_I18n::t( 'sort_highest' ) ); ?></option>
					<option value="helpful"><?php echo esc_html( GRP_I18n::t( 'sort_helpful' ) ); ?></option>
				</select>
				<select id="grp-star-filter" class="grp-select" aria-label="Filter">
					<option value="0"><?php echo esc_html( GRP_I18n::t( 'filter_all' ) ); ?></option>
					<?php for ( $s = 5; $s >= 1; $s-- ) : ?>
						<option value="<?php echo esc_attr( (string) $s ); ?>"><?php echo esc_html( $s . ' ★' ); ?></option>
					<?php endfor; ?>
				</select>
			</div>
			<div class="grp-toolbar-right">
				<input type="search" id="grp-search-input" class="grp-search" placeholder="<?php echo esc_attr( GRP_I18n::t( 'search_placeholder' ) ); ?>">
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	private static function render_list_container_html( int $post_id, array $settings ): string {
		$per_page = absint( $settings['per_page'] );
		$data     = self::query_reviews( $post_id, 1, $per_page, 'newest', 0, '' );

		ob_start();
		?>
		<div id="grp-reviews-list" class="grp-list">
			<?php
			if ( empty( $data['items'] ) ) {
				echo '<div class="grp-empty">' . esc_html( GRP_I18n::t( 'no_reviews' ) ) . '</div>';
			} else {
				foreach ( $data['items'] as $comment ) {
					echo self::render_single_review( $comment, $settings );
				}
			}
			?>
		</div>
		<?php if ( $data['has_more'] ) : ?>
			<div class="grp-load-more-wrap">
				<button type="button" id="grp-load-more" class="grp-btn-load-more" data-page="1"><?php echo esc_html( GRP_I18n::t( 'load_more' ) ); ?></button>
			</div>
		<?php endif;
		return (string) ob_get_clean();
	}

	/**
	 * Query top-level reviews with pinned first, sorting, star filter, and search.
	 */
	public static function query_reviews( int $post_id, int $page, int $per_page, string $sort, int $star, string $search ): array {
		$args = [
			'post_id' => $post_id,
			'status'  => 'approve',
			'parent'  => 0,
			'number'  => $per_page + 1,
			'offset'  => ( $page - 1 ) * $per_page,
		];

		if ( '' !== $search ) {
			$args['search'] = $search;
		}

		$meta_query = [];
		if ( $star >= 1 && $star <= 5 ) {
			$meta_query[] = [
				'key'   => '_grp_rating',
				'value' => $star,
				'type'  => 'NUMERIC',
			];
		}

		switch ( $sort ) {
			case 'oldest':
				$args['order']   = 'ASC';
				$args['orderby'] = 'comment_date_gmt';
				break;
			case 'highest':
				$args['meta_key'] = '_grp_rating';
				$args['orderby']  = 'meta_value_num';
				$args['order']    = 'DESC';
				break;
			case 'helpful':
				$args['meta_key'] = '_grp_likes';
				$args['orderby']  = 'meta_value_num';
				$args['order']    = 'DESC';
				break;
			default:
				$args['order']   = 'DESC';
				$args['orderby'] = 'comment_date_gmt';
				break;
		}

		if ( ! empty( $meta_query ) ) {
			$args['meta_query'] = $meta_query;
		}

		$comments = get_comments( $args );
		$has_more = count( $comments ) > $per_page;
		if ( $has_more ) {
			array_pop( $comments );
		}

		// Bubble pinned reviews to the top on page 1.
		if ( 1 === $page && 'newest' === $sort && 0 === $star && '' === $search ) {
			usort(
				$comments,
				static function ( WP_Comment $a, WP_Comment $b ): int {
					$pa = (int) get_comment_meta( (int) $a->comment_ID, '_grp_pinned', true );
					$pb = (int) get_comment_meta( (int) $b->comment_ID, '_grp_pinned', true );
					return $pb <=> $pa;
				}
			);
		}

		return [
			'items'    => $comments,
			'has_more' => $has_more,
		];
	}

	/**
	 * Render a single review card and its nested replies.
	 */
	public static function render_single_review( WP_Comment $comment, array $settings, int $depth = 0 ): string {
		$cid       = (int) $comment->comment_ID;
		$rating    = (int) get_comment_meta( $cid, '_grp_rating', true );
		$company   = (string) get_comment_meta( $cid, '_grp_company', true );
		$headline  = (string) get_comment_meta( $cid, '_grp_headline', true );
		$pros      = (string) get_comment_meta( $cid, '_grp_pros', true );
		$cons      = (string) get_comment_meta( $cid, '_grp_cons', true );
		$verified  = (int) get_comment_meta( $cid, '_grp_verified', true );
		$pinned    = (int) get_comment_meta( $cid, '_grp_pinned', true );
		$likes     = (int) get_comment_meta( $cid, '_grp_likes', true );
		$dislikes  = (int) get_comment_meta( $cid, '_grp_dislikes', true );
		$photo_id  = (int) get_comment_meta( $cid, '_grp_photo_id', true );
		$reactions = get_comment_meta( $cid, '_grp_reactions', true );
		if ( ! is_array( $reactions ) ) {
			$reactions = [];
		}

		$is_admin_reply = (int) $comment->user_id > 0 && user_can( (int) $comment->user_id, 'moderate_comments' );
		$initials       = mb_strtoupper( mb_substr( trim( $comment->comment_author ), 0, 1 ) );
		$date_str       = mysql2date( get_option( 'date_format' ), $comment->comment_date );

		$children = get_comments(
			[
				'parent' => $cid,
				'status' => 'approve',
				'order'  => 'ASC',
			]
		);

		ob_start();
		?>
		<article class="grp-card <?php echo $pinned ? 'grp-is-pinned' : ''; ?> <?php echo $depth > 0 ? 'grp-is-reply' : ''; ?>" id="grp-comment-<?php echo esc_attr( (string) $cid ); ?>" data-comment-id="<?php echo esc_attr( (string) $cid ); ?>">
			<div class="grp-card-head">
				<div class="grp-author-block">
					<div class="grp-avatar"><?php echo esc_html( $initials ?: 'U' ); ?></div>
					<div>
						<div class="grp-author-line">
							<strong class="grp-author-name-txt"><?php echo esc_html( $comment->comment_author ); ?></strong>
							<?php if ( '' !== $company ) : ?>
								<span class="grp-author-sep" aria-hidden="true">|</span>
								<strong class="grp-author-company"><?php echo esc_html( $company ); ?></strong>
							<?php endif; ?>
							<span class="grp-author-dot" aria-hidden="true">·</span>
							<time class="grp-author-date" datetime="<?php echo esc_attr( $comment->comment_date_gmt ); ?>"><?php echo esc_html( $date_str ); ?></time>
							<?php if ( $verified ) : ?>
								<span class="grp-badge grp-badge-verified">✓ <?php echo esc_html( GRP_I18n::t( 'verified_client' ) ); ?></span>
							<?php endif; ?>
							<?php if ( $is_admin_reply && $depth > 0 ) : ?>
								<span class="grp-badge grp-badge-official"><?php echo esc_html( GRP_I18n::t( 'official_reply' ) ); ?></span>
							<?php endif; ?>
							<?php if ( $pinned ) : ?>
								<span class="grp-badge grp-badge-pinned">📌 <?php echo esc_html( GRP_I18n::t( 'pinned' ) ); ?></span>
							<?php endif; ?>
						</div>
					</div>
				</div>

				<?php if ( $rating >= 1 && $rating <= 5 && 0 === $depth ) : ?>
					<div class="grp-card-stars" aria-label="<?php echo esc_attr( (string) $rating ); ?> / 5">
						<?php echo self::render_stars_svg( (float) $rating ); ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( '' !== $headline ) : ?>
				<h4 class="grp-card-headline"><?php echo esc_html( $headline ); ?></h4>
			<?php endif; ?>

			<div class="grp-card-body">
				<?php echo wp_kses_post( wpautop( esc_html( $comment->comment_content ) ) ); ?>
			</div>

			<?php if ( '' !== $pros || '' !== $cons ) : ?>
				<div class="grp-pros-cons">
					<?php if ( '' !== $pros ) : ?>
						<div class="grp-pc-item grp-pc-pros"><strong>+ <?php echo esc_html( GRP_I18n::t( 'pros' ) ); ?>:</strong> <?php echo esc_html( $pros ); ?></div>
					<?php endif; ?>
					<?php if ( '' !== $cons ) : ?>
						<div class="grp-pc-item grp-pc-cons"><strong>− <?php echo esc_html( GRP_I18n::t( 'cons' ) ); ?>:</strong> <?php echo esc_html( $cons ); ?></div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $photo_id > 0 ) :
				$thumb = wp_get_attachment_image_url( $photo_id, 'medium' );
				$full  = wp_get_attachment_image_url( $photo_id, 'large' );
				if ( $thumb ) :
			?>
				<div class="grp-card-photo">
					<a href="<?php echo esc_url( $full ?: $thumb ); ?>" target="_blank" rel="noopener">
						<img src="<?php echo esc_url( $thumb ); ?>" alt="" loading="lazy">
					</a>
				</div>
			<?php endif; endif; ?>

			<div class="grp-card-foot">
				<div class="grp-actions-left">
					<?php if ( ! empty( $settings['enable_votes'] ) ) : ?>
						<button type="button" class="grp-vote-btn" data-type="like" data-id="<?php echo esc_attr( (string) $cid ); ?>">
							👍 <span class="grp-cnt"><?php echo esc_html( (string) $likes ); ?></span>
						</button>
						<button type="button" class="grp-vote-btn" data-type="dislike" data-id="<?php echo esc_attr( (string) $cid ); ?>">
							👎 <span class="grp-cnt"><?php echo esc_html( (string) $dislikes ); ?></span>
						</button>
					<?php endif; ?>

					<?php if ( ! empty( $settings['enable_reactions'] ) ) :
						$emojis = [
							'heart'     => '❤️',
							'fire'      => '🔥',
							'star_eyes' => '🤩',
							'hundred'   => '💯',
							'thanks'    => '🙏',
						];
						foreach ( $emojis as $ekey => $echar ) :
							$ecnt = (int) ( $reactions[ $ekey ] ?? 0 );
					?>
						<button type="button" class="grp-react-btn" data-react="<?php echo esc_attr( $ekey ); ?>" data-id="<?php echo esc_attr( (string) $cid ); ?>">
							<?php echo esc_html( $echar ); ?> <span class="grp-cnt"><?php echo esc_html( (string) $ecnt ); ?></span>
						</button>
					<?php endforeach; endif; ?>
				</div>

				<div class="grp-actions-right">
					<?php if ( 0 === $depth && ! empty( $settings['enable_replies'] ) && comments_open( (int) $comment->comment_post_ID ) ) : ?>
						<button type="button" class="grp-reply-btn" data-id="<?php echo esc_attr( (string) $cid ); ?>" data-author="<?php echo esc_attr( $comment->comment_author ); ?>">
							↩ <?php echo esc_html( GRP_I18n::t( 'reply' ) ); ?>
						</button>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( ! empty( $children ) ) : ?>
				<div class="grp-children">
					<?php
					foreach ( $children as $child ) {
						echo self::render_single_review( $child, $settings, $depth + 1 );
					}
					?>
				</div>
			<?php endif; ?>
		</article>
		<?php
		return (string) ob_get_clean();
	}

	private static function render_stars_svg( float $rating ): string {
		$out = '<span class="grp-stars-row">';
		for ( $i = 1; $i <= 5; $i++ ) {
			if ( $rating >= $i ) {
				$out .= '<span class="grp-s grp-s-full">★</span>';
			} elseif ( $rating >= ( $i - 0.5 ) ) {
				$out .= '<span class="grp-s grp-s-half">★</span>';
			} else {
				$out .= '<span class="grp-s grp-s-empty">★</span>';
			}
		}
		$out .= '</span>';
		return $out;
	}

	private static function plural_reviews( int $n ): string {
		$mod10  = $n % 10;
		$mod100 = $n % 100;
		if ( 1 === $mod10 && 11 !== $mod100 ) {
			return GRP_I18n::t( 'reviews_count_1' );
		}
		if ( $mod10 >= 2 && $mod10 <= 4 && ( $mod100 < 12 || $mod100 > 14 ) ) {
			return GRP_I18n::t( 'reviews_count_2' );
		}
		return GRP_I18n::t( 'reviews_count_5' );
	}
}
