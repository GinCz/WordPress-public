<?php
/**
 * Plugin Name: GIN-Gallery-Micro (VladiMIR+AI✅)
 * Plugin URI:  https://github.com/GinCz/WordPress-public/tree/main/WordPress-plugins/gin-gallery-micro
 * Description: Ultra-lightweight, zero-bloat WordPress photo gallery with proportional thumbnails, optional hover captions, and a native fullscreen lightbox with bottom captions.
 * Version:     2026-12__1.01
 * Author:      VladiMIR (GinCz) + AI
 * Author URI:  https://github.com/GinCz
 * License:     GPL-2.0-or-later
 * Update URI:  https://vladimir-ai.updates/gin-gallery-micro
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: gin-gallery-micro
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

define( 'GIN_GM_VERSION', '2026-12__1.01' );
define( 'GIN_GM_CPT', 'gin_gallery' );
define( 'GIN_GM_META', '_gin_gm_items' );

final class GIN_Gallery_Micro {

	private static $assets_enqueued = false;

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_cpt' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
		add_action( 'save_post_' . GIN_GM_CPT, array( __CLASS__, 'save_meta' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
		add_filter( 'manage_' . GIN_GM_CPT . '_posts_columns', array( __CLASS__, 'add_shortcode_column' ) );
		add_action( 'manage_' . GIN_GM_CPT . '_posts_custom_column', array( __CLASS__, 'render_shortcode_column' ), 10, 2 );
		add_shortcode( 'gin_gallery', array( __CLASS__, 'render_shortcode' ) );
	}

	/**
	 * Register private CPT for managing galleries with per-image captions.
	 */
	public static function register_cpt() {
		register_post_type(
			GIN_GM_CPT,
			array(
				'labels'              => array(
					'name'               => 'GIN Galleries',
					'singular_name'      => 'GIN Gallery',
					'add_new'            => 'Add New Gallery',
					'add_new_item'       => 'Add New Gallery',
					'edit_item'          => 'Edit Gallery',
					'new_item'           => 'New Gallery',
					'view_item'          => 'View Gallery',
					'search_items'       => 'Search Galleries',
					'not_found'          => 'No galleries found.',
					'menu_name'          => 'GIN Galleries',
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'menu_position'       => 12,
				'menu_icon'           => 'dashicons-format-gallery',
				'supports'            => array( 'title' ),
				'capability_type'     => 'post',
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
			)
		);
	}

	public static function add_shortcode_column( $columns ) {
		$new = array();
		foreach ( $columns as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'title' === $k ) {
				$new['gin_gm_shortcode'] = 'Shortcode';
				$new['gin_gm_count']     = 'Photos';
			}
		}
		return $new;
	}

	public static function render_shortcode_column( $column, $post_id ) {
		if ( 'gin_gm_shortcode' === $column ) {
			echo '<code>[gin_gallery id="' . esc_attr( $post_id ) . '"]</code>';
		} elseif ( 'gin_gm_count' === $column ) {
			$items = get_post_meta( $post_id, GIN_GM_META, true );
			echo is_array( $items ) ? count( $items ) : 0;
		}
	}

	public static function enqueue_admin_assets( $hook ) {
		global $post_type;
		if ( GIN_GM_CPT !== $post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		wp_enqueue_media();
	}

	public static function add_meta_boxes() {
		add_meta_box(
			'gin_gm_photos_box',
			'Gallery Photos & Optional Captions',
			array( __CLASS__, 'render_photos_metabox' ),
			GIN_GM_CPT,
			'normal',
			'high'
		);
		add_meta_box(
			'gin_gm_shortcode_box',
			'Shortcode',
			array( __CLASS__, 'render_shortcode_metabox' ),
			GIN_GM_CPT,
			'side',
			'high'
		);
	}

	public static function render_shortcode_metabox( $post ) {
		?>
		<p>Paste this shortcode into any post or page:</p>
		<input type="text" readonly value='[gin_gallery id="<?php echo esc_attr( $post->ID ); ?>"]' style="width:100%;font-family:monospace;" onclick="this.select();" />
		<p class="description" style="margin-top:8px;">Optional attributes: <code>columns="4"</code> (1–6).</p>
		<?php
	}

	public static function render_photos_metabox( $post ) {
		wp_nonce_field( 'gin_gm_save_meta', 'gin_gm_nonce' );
		$items = get_post_meta( $post->ID, GIN_GM_META, true );
		if ( ! is_array( $items ) ) {
			$items = array();
		}
		?>
		<style>
			#gin-gm-list { display:grid; grid-template-columns:repeat(auto-fill,minmax(210px,1fr)); gap:14px; margin-top:14px; }
			.gin-gm-item { border:1px solid #d1d5db; border-radius:6px; background:#f9fafb; padding:10px; display:flex; flex-direction:column; gap:8px; }
			.gin-gm-thumb-wrap { height:140px; display:flex; align-items:center; justify-content:center; background:#ffffff; border:1px solid #e5e7eb; border-radius:4px; overflow:hidden; }
			.gin-gm-thumb-wrap img { max-width:100%; max-height:100%; width:auto; height:auto; display:block; }
			.gin-gm-item input[type="text"] { width:100%; box-sizing:border-box; }
			.gin-gm-actions { display:flex; justify-content:space-between; gap:6px; }
		</style>
		<p>
			<button type="button" class="button button-primary" id="gin-gm-add-btn">Add Photos</button>
			<span class="description" style="margin-left:8px;">Captions are empty by default. If filled, they appear on thumbnail hover and at the bottom in fullscreen view.</span>
		</p>
		<div id="gin-gm-list">
			<?php foreach ( $items as $item ) :
				$att_id  = (int) ( $item['id'] ?? 0 );
				$caption = (string) ( $item['caption'] ?? '' );
				$thumb   = $att_id ? wp_get_attachment_image_url( $att_id, 'medium' ) : '';
				if ( ! $thumb ) {
					continue;
				}
				?>
				<div class="gin-gm-item">
					<div class="gin-gm-thumb-wrap"><img src="<?php echo esc_url( $thumb ); ?>" alt="" /></div>
					<input type="hidden" name="gin_gm_ids[]" value="<?php echo esc_attr( $att_id ); ?>" />
					<input type="text" name="gin_gm_captions[]" value="<?php echo esc_attr( $caption ); ?>" placeholder="Optional title / caption..." />
					<div class="gin-gm-actions">
						<button type="button" class="button button-small gin-gm-up" title="Move left">&larr;</button>
						<button type="button" class="button button-small gin-gm-down" title="Move right">&rarr;</button>
						<button type="button" class="button button-small gin-gm-remove" style="color:#b91c1c;">Remove</button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<script>
		jQuery(function($){
			var frame;
			$('#gin-gm-add-btn').on('click', function(e){
				e.preventDefault();
				if (frame) { frame.open(); return; }
				frame = wp.media({
					title: 'Select Gallery Photos',
					button: { text: 'Add to Gallery' },
					multiple: true,
					library: { type: 'image' }
				});
				frame.on('select', function(){
					var selection = frame.state().get('selection');
					selection.each(function(att){
						var data = att.toJSON();
						var url = (data.sizes && data.sizes.medium) ? data.sizes.medium.url : data.url;
						var html = '<div class="gin-gm-item">' +
							'<div class="gin-gm-thumb-wrap"><img src="' + url + '" alt="" /></div>' +
							'<input type="hidden" name="gin_gm_ids[]" value="' + data.id + '" />' +
							'<input type="text" name="gin_gm_captions[]" value="" placeholder="Optional title / caption..." />' +
							'<div class="gin-gm-actions">' +
								'<button type="button" class="button button-small gin-gm-up" title="Move left">&larr;</button>' +
								'<button type="button" class="button button-small gin-gm-down" title="Move right">&rarr;</button>' +
								'<button type="button" class="button button-small gin-gm-remove" style="color:#b91c1c;">Remove</button>' +
							'</div></div>';
						$('#gin-gm-list').append(html);
					});
				});
				frame.open();
			});
			$('#gin-gm-list').on('click', '.gin-gm-remove', function(){
				$(this).closest('.gin-gm-item').remove();
			});
			$('#gin-gm-list').on('click', '.gin-gm-up', function(){
				var el = $(this).closest('.gin-gm-item');
				el.prev('.gin-gm-item').before(el);
			});
			$('#gin-gm-list').on('click', '.gin-gm-down', function(){
				var el = $(this).closest('.gin-gm-item');
				el.next('.gin-gm-item').after(el);
			});
		});
		</script>
		<?php
	}

	public static function save_meta( $post_id ) {
		if ( ! isset( $_POST['gin_gm_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gin_gm_nonce'] ) ), 'gin_gm_save_meta' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$ids      = isset( $_POST['gin_gm_ids'] ) && is_array( $_POST['gin_gm_ids'] ) ? array_map( 'absint', $_POST['gin_gm_ids'] ) : array();
		$captions = isset( $_POST['gin_gm_captions'] ) && is_array( $_POST['gin_gm_captions'] ) ? $_POST['gin_gm_captions'] : array();
		$items    = array();

		foreach ( $ids as $idx => $att_id ) {
			if ( $att_id <= 0 ) {
				continue;
			}
			$cap = isset( $captions[ $idx ] ) ? sanitize_text_field( wp_unslash( $captions[ $idx ] ) ) : '';
			$items[] = array(
				'id'      => $att_id,
				'caption' => $cap,
			);
		}

		update_post_meta( $post_id, GIN_GM_META, $items );
	}

	/**
	 * Render [gin_gallery id="123" columns="4"] or [gin_gallery ids="1,2,3" columns="4"].
	 */
	public static function render_shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'id'      => 0,
				'ids'     => '',
				'columns' => 4,
			),
			$atts,
			'gin_gallery'
		);

		$columns = max( 1, min( 6, (int) $atts['columns'] ) );
		$items   = array();

		if ( ! empty( $atts['id'] ) ) {
			$raw = get_post_meta( (int) $atts['id'], GIN_GM_META, true );
			if ( is_array( $raw ) ) {
				$items = $raw;
			}
		} elseif ( ! empty( $atts['ids'] ) ) {
			$id_list = array_filter( array_map( 'absint', explode( ',', $atts['ids'] ) ) );
			foreach ( $id_list as $att_id ) {
				$items[] = array(
					'id'      => $att_id,
					'caption' => trim( (string) wp_get_attachment_caption( $att_id ) ),
				);
			}
		}

		if ( empty( $items ) ) {
			return '';
		}

		self::enqueue_frontend_assets();

		$gallery_uid = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'gin-gm-' ) : 'gin-gm-' . wp_rand( 100, 9999 );

		ob_start();
		?>
		<div class="gin-gm-grid" id="<?php echo esc_attr( $gallery_uid ); ?>" style="--gin-gm-cols:<?php echo esc_attr( $columns ); ?>;">
			<?php foreach ( $items as $item ) :
				$att_id  = (int) ( $item['id'] ?? 0 );
				$caption = trim( (string) ( $item['caption'] ?? '' ) );
				$thumb   = wp_get_attachment_image_url( $att_id, 'medium_large' ) ?: wp_get_attachment_image_url( $att_id, 'medium' );
				$full    = wp_get_attachment_image_url( $att_id, 'full' );
				if ( ! $thumb || ! $full ) {
					continue;
				}
				$alt = trim( (string) get_post_meta( $att_id, '_wp_attachment_image_alt', true ) );
				?>
				<a href="<?php echo esc_url( $full ); ?>" class="gin-gm-card" data-gin-gm="<?php echo esc_attr( $gallery_uid ); ?>" data-caption="<?php echo esc_attr( $caption ); ?>">
					<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" />
					<?php if ( $caption !== '' ) : ?>
						<span class="gin-gm-hover-caption"><?php echo esc_html( $caption ); ?></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Output lightweight CSS + vanilla JS lightbox strictly once per page when a gallery is present.
	 */
	private static function enqueue_frontend_assets() {
		if ( self::$assets_enqueued ) {
			return;
		}
		self::$assets_enqueued = true;
		add_action( 'wp_footer', array( __CLASS__, 'render_footer_assets' ), 30 );
	}

	public static function render_footer_assets() {
		?>
		<style>
			.gin-gm-grid {
				display: grid;
				grid-template-columns: repeat(var(--gin-gm-cols, 4), minmax(0, 1fr));
				gap: 14px;
				margin: 18px 0;
				align-items: center;
			}
			@media (max-width: 900px) {
				.gin-gm-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
			}
			@media (max-width: 480px) {
				.gin-gm-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
			}
			.gin-gm-card {
				position: relative;
				display: block;
				aspect-ratio: 16 / 10;
				overflow: hidden;
				border-radius: 6px;
				background: #f3f4f6;
				box-shadow: 0 1px 4px rgba(0,0,0,0.08);
				text-decoration: none;
				line-height: 0;
			}
			.gin-gm-card img {
				width: 100%;
				height: 100%;
				object-fit: cover;
				object-position: center;
				display: block;
				transition: transform 0.25s ease;
			}
			.gin-gm-card:hover img {
				transform: scale(1.03);
			}
			.gin-gm-hover-caption {
				position: absolute;
				left: 0;
				right: 0;
				bottom: 0;
				padding: 8px 10px;
				background: rgba(17, 24, 39, 0.78);
				color: #ffffff;
				font-size: 13px;
				line-height: 1.35;
				text-align: center;
				opacity: 0;
				transform: translateY(6px);
				transition: opacity 0.2s ease, transform 0.2s ease;
				pointer-events: none;
			}
			.gin-gm-card:hover .gin-gm-hover-caption,
			.gin-gm-card:focus-visible .gin-gm-hover-caption {
				opacity: 1;
				transform: translateY(0);
			}
			#gin-gm-lightbox {
				position: fixed;
				inset: 0;
				z-index: 999999;
				background: rgba(0, 0, 0, 0.92);
				display: none;
				flex-direction: column;
				align-items: center;
				justify-content: center;
				padding: 20px;
				box-sizing: border-box;
				user-select: none;
			}
			#gin-gm-lightbox.is-open { display: flex; }
			#gin-gm-lb-counter {
				position: absolute;
				top: 16px;
				left: 20px;
				color: rgba(255,255,255,0.85);
				font-size: 14px;
				font-weight: 600;
			}
			#gin-gm-lb-close {
				position: absolute;
				top: 12px;
				right: 18px;
				background: transparent;
				border: none;
				color: #ffffff;
				font-size: 34px;
				line-height: 1;
				cursor: pointer;
				padding: 4px 10px;
			}
			.gin-gm-lb-nav {
				position: absolute;
				top: 50%;
				transform: translateY(-50%);
				background: rgba(255,255,255,0.14);
				border: none;
				color: #ffffff;
				font-size: 28px;
				width: 44px;
				height: 54px;
				border-radius: 6px;
				cursor: pointer;
				display: flex;
				align-items: center;
				justify-content: center;
				transition: background 0.15s ease;
			}
			.gin-gm-lb-nav:hover { background: rgba(255,255,255,0.28); }
			#gin-gm-lb-prev { left: 16px; }
			#gin-gm-lb-next { right: 16px; }
			#gin-gm-lb-img {
				max-width: 90vw;
				max-height: 80vh;
				width: auto;
				height: auto;
				border-radius: 4px;
				box-shadow: 0 10px 35px rgba(0,0,0,0.5);
				object-fit: contain;
			}
			#gin-gm-lb-caption {
				margin-top: 12px;
				color: #f9fafb;
				font-size: 15px;
				line-height: 1.4;
				text-align: center;
				max-width: 85vw;
				min-height: 1px;
			}
		</style>
		<div id="gin-gm-lightbox" role="dialog" aria-modal="true" aria-hidden="true">
			<span id="gin-gm-lb-counter"></span>
			<button type="button" id="gin-gm-lb-close" aria-label="Close">&times;</button>
			<button type="button" class="gin-gm-lb-nav" id="gin-gm-lb-prev" aria-label="Previous">&#10094;</button>
			<img id="gin-gm-lb-img" src="" alt="" />
			<div id="gin-gm-lb-caption"></div>
			<button type="button" class="gin-gm-lb-nav" id="gin-gm-lb-next" aria-label="Next">&#10095;</button>
		</div>
		<script>
		(function(){
			var lb = document.getElementById('gin-gm-lightbox');
			if (!lb) return;
			var imgEl = document.getElementById('gin-gm-lb-img');
			var capEl = document.getElementById('gin-gm-lb-caption');
			var cntEl = document.getElementById('gin-gm-lb-counter');
			var prevBtn = document.getElementById('gin-gm-lb-prev');
			var nextBtn = document.getElementById('gin-gm-lb-next');
			var closeBtn = document.getElementById('gin-gm-lb-close');
			var items = [], idx = 0, touchX = 0;

			function show(i) {
				if (!items.length) return;
				idx = (i + items.length) % items.length;
				var cur = items[idx];
				imgEl.src = cur.href;
				var cap = cur.getAttribute('data-caption') || '';
				capEl.textContent = cap;
				capEl.style.display = cap ? 'block' : 'none';
				cntEl.textContent = (idx + 1) + ' / ' + items.length;
				prevBtn.style.display = items.length > 1 ? 'flex' : 'none';
				nextBtn.style.display = items.length > 1 ? 'flex' : 'none';
			}
			function open(group, el) {
				items = Array.prototype.slice.call(document.querySelectorAll('.gin-gm-card[data-gin-gm="' + group + '"]'));
				show(Math.max(0, items.indexOf(el)));
				lb.classList.add('is-open');
				lb.setAttribute('aria-hidden', 'false');
				document.body.style.overflow = 'hidden';
			}
			function close() {
				lb.classList.remove('is-open');
				lb.setAttribute('aria-hidden', 'true');
				imgEl.src = '';
				document.body.style.overflow = '';
			}
			document.addEventListener('click', function(e){
				var card = e.target.closest ? e.target.closest('.gin-gm-card') : null;
				if (!card) return;
				e.preventDefault();
				open(card.getAttribute('data-gin-gm'), card);
			});
			closeBtn.addEventListener('click', close);
			prevBtn.addEventListener('click', function(){ show(idx - 1); });
			nextBtn.addEventListener('click', function(){ show(idx + 1); });
			lb.addEventListener('click', function(e){ if (e.target === lb) close(); });
			document.addEventListener('keydown', function(e){
				if (!lb.classList.contains('is-open')) return;
				if (e.key === 'Escape') close();
				else if (e.key === 'ArrowLeft') show(idx - 1);
				else if (e.key === 'ArrowRight') show(idx + 1);
			});
			lb.addEventListener('touchstart', function(e){ touchX = e.changedTouches[0].screenX; }, {passive:true});
			lb.addEventListener('touchend', function(e){
				var dx = e.changedTouches[0].screenX - touchX;
				if (Math.abs(dx) > 40) show(dx > 0 ? idx - 1 : idx + 1);
			}, {passive:true});
		})();
		</script>
		<?php
	}
}

GIN_Gallery_Micro::init();
