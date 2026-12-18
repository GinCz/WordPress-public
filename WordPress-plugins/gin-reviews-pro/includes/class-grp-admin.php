<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Clean tabbed Admin Studio & WordPress Comments table enhancements.
 */
final class GRP_Admin {

	public static function init(): void {
		add_action( 'admin_menu', [ __CLASS__, 'register_menu' ] );
		add_action( 'admin_init', [ __CLASS__, 'register_settings' ] );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_admin_assets' ] );

		// Comment moderation enhancements (Rating column + Pin/Verify row actions).
		add_filter( 'manage_edit-comments_columns', [ __CLASS__, 'add_comment_columns' ] );
		add_action( 'manage_comments_custom_column', [ __CLASS__, 'render_comment_column' ], 10, 2 );
		add_filter( 'comment_row_actions', [ __CLASS__, 'add_row_actions' ], 10, 2 );
		add_action( 'admin_post_grp_toggle_meta', [ __CLASS__, 'handle_toggle_meta' ] );
	}

	public static function register_menu(): void {
		add_menu_page(
			'GIN Reviews Pro',
			'Отзывы Pro',
			'manage_options',
			'gin-reviews-pro',
			[ __CLASS__, 'render_page' ],
			'dashicons-star-filled',
			26
		);
	}

	public static function register_settings(): void {
		register_setting(
			'grp_settings_group',
			GRP_OPTION_KEY,
			[
				'sanitize_callback' => [ 'GRP_Settings', 'sanitize' ],
			]
		);
	}

	public static function enqueue_admin_assets( string $hook ): void {
		if ( 'toplevel_page_gin-reviews-pro' !== $hook ) {
			return;
		}
		wp_enqueue_style( 'grp-admin', GRP_PLUGIN_URL . 'assets/css/grp-admin.css', [], GRP_VERSION );
		wp_enqueue_script( 'grp-admin', GRP_PLUGIN_URL . 'assets/js/grp-admin.js', [], GRP_VERSION, true );
	}

	public static function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$s      = GRP_Settings::get_all();
		$themes = GRP_Settings::get_themes();
		$types  = get_post_types( [ 'public' => true ], 'objects' );
		?>
		<div class="wrap grp-admin-wrap">
			<div class="grp-admin-header">
				<div>
					<h1>★ GIN Reviews Pro <span class="grp-ver">v<?php echo esc_html( GRP_VERSION ); ?></span></h1>
					<p class="grp-sub">Простая и мощная студия отзывов, рейтингов и комментариев. 6 дизайнов, критерии, реакции и Schema.org.</p>
				</div>
				<div class="grp-header-badges">
					<span class="grp-pill">Polylang Ready (RU/EN/CS)</span>
					<span class="grp-pill">Zero jQuery</span>
				</div>
			</div>

			<?php settings_errors(); ?>

			<nav class="grp-tabs" role="tablist">
				<button type="button" class="grp-tab active" data-tab="design">🎨 Дизайн и Темы</button>
				<button type="button" class="grp-tab" data-tab="features">⭐ Оценки и Отзывы</button>
				<button type="button" class="grp-tab" data-tab="integration">🔌 Интеграция и Шорткоды</button>
				<button type="button" class="grp-tab" data-tab="security">🛡️ SEO, Защита и Telegram</button>
			</nav>

			<form method="post" action="options.php" class="grp-admin-form">
				<?php settings_fields( 'grp_settings_group' ); ?>

				<!-- TAB 1: DESIGN -->
				<div class="grp-tab-panel active" id="grp-panel-design">
					<h2>Выберите дизайн (6 готовых тем)</h2>
					<div class="grp-theme-grid">
						<?php foreach ( $themes as $key => $info ) :
							$checked = ( $s['theme'] === $key );
						?>
							<label class="grp-theme-card <?php echo $checked ? 'selected' : ''; ?>">
								<input type="radio" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[theme]" value="<?php echo esc_attr( $key ); ?>" <?php checked( $checked ); ?>>
								<div class="grp-theme-preview grp-prev-<?php echo esc_attr( $key ); ?>">
									<div class="grp-prev-bar"></div>
									<div class="grp-prev-stars">★★★★★</div>
									<div class="grp-prev-lines"><span></span><span></span></div>
								</div>
								<div class="grp-theme-meta">
									<strong><?php echo esc_html( $info['name'] ); ?></strong>
									<span><?php echo esc_html( $info['desc'] ); ?></span>
								</div>
							</label>
						<?php endforeach; ?>
					</div>

					<div class="grp-grid-3">
						<div class="grp-box">
							<label class="grp-field-label">Цветовая схема</label>
							<select name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[color_mode]" class="grp-ctrl">
								<option value="light" <?php selected( $s['color_mode'], 'light' ); ?>>☀️ Светлая (Light)</option>
								<option value="dark" <?php selected( $s['color_mode'], 'dark' ); ?>>🌙 Тёмная (Dark)</option>
								<option value="auto" <?php selected( $s['color_mode'], 'auto' ); ?>>🔄 Авто (по системе)</option>
							</select>
						</div>
						<div class="grp-box">
							<label class="grp-field-label">Акцентный цвет</label>
							<div class="grp-color-row">
								<input type="color" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[accent_color]" value="<?php echo esc_attr( $s['accent_color'] ); ?>" id="grp-accent-picker">
								<code id="grp-accent-hex"><?php echo esc_html( $s['accent_color'] ); ?></code>
							</div>
						</div>
						<div class="grp-box">
							<label class="grp-field-label">Скругление углов: <strong id="grp-radius-val"><?php echo esc_html( (string) $s['border_radius'] ); ?></strong> px</label>
							<input type="range" min="0" max="28" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[border_radius]" value="<?php echo esc_attr( (string) $s['border_radius'] ); ?>" id="grp-radius-range">
						</div>
					</div>
				</div>

				<!-- TAB 2: FEATURES -->
				<div class="grp-tab-panel" id="grp-panel-features">
					<h2>Функции оценки и отзывов</h2>
					<div class="grp-toggles-grid">
						<?php
						$toggles = [
							'enable_summary'       => [ 'Сводный блок рейтинга', 'Большой виджет 0.0 / 5★ и полосы распределения над формой' ],
							'enable_star_rating'   => [ '5-звёздочный рейтинг', 'Выбор звёзд при отправке отзыва и звёзды в карточке' ],
							'rating_required'      => [ 'Обязательная оценка', 'Требовать выбор звёзд при отправке отзыва' ],
							'enable_criteria'      => [ 'Мульти-критерии оценки', 'До 5 отдельных критериев (Качество, Скорость и т.д.)' ],
							'enable_pros_cons'     => [ 'Поля «Плюсы и Минусы»', 'Отдельные строки для достоинств и недостатков' ],
							'enable_headline'      => [ 'Заголовок отзыва', 'Короткое резюме над текстом отзыва' ],
							'enable_company_field' => [ 'Поле «Компания / Город»', 'Отображается рядом с именем автора' ],
							'enable_votes'         => [ 'Лайки / Дизлайки (👍/👎)', 'Голосование за полезность отзыва' ],
							'enable_reactions'     => [ 'Эмодзи-реакции (❤️ 🔥 🤩 💯 🙏)', 'Быстрые реакции на отзывы' ],
							'enable_replies'       => [ 'Кнопка «Ответить» для гостей', 'Разрешить посетителям отвечать на отзывы (отключено для защиты от спама)' ],
							'enable_photo_upload'  => [ 'Загрузка фото к отзыву', 'Посетители могут прикрепить изображение (до 3 МБ)' ],
							'enable_search_filter' => [ 'Поиск, сортировка и фильтр', 'Фильтрация по звёздам, поиск по тексту, сортировка' ],
							'collapsible_form'     => [ 'Сворачивать форму отзыва', 'Показывать кнопку «Оставить отзыв» вместо открытой формы' ],
							'auto_approve'         => [ 'Авто-публикация отзывов', 'Публиковать сразу без ручной модерации' ],
							'require_email'        => [ 'Обязательный Email', 'Требовать email (на сайте не публикуется)' ],
						];
						foreach ( $toggles as $key => $meta ) :
						?>
							<label class="grp-toggle-card">
								<input type="checkbox" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( ! empty( $s[ $key ] ) ); ?>>
								<span class="grp-switch"></span>
								<div>
									<strong><?php echo esc_html( $meta[0] ); ?></strong>
									<small><?php echo esc_html( $meta[1] ); ?></small>
								</div>
							</label>
						<?php endforeach; ?>
					</div>

					<div class="grp-box" style="margin-top:16px;">
						<label class="grp-field-label">Критерии оценки (каждый с новой строки, максимум 5)</label>
						<textarea name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[criteria_list]" rows="4" class="grp-ctrl"><?php echo esc_textarea( $s['criteria_list'] ); ?></textarea>
					</div>
				</div>

				<!-- TAB 3: INTEGRATION -->
				<div class="grp-tab-panel" id="grp-panel-integration">
					<h2>Интеграция с сайтом и Шорткоды</h2>
					<div class="grp-toggles-grid">
						<label class="grp-toggle-card">
							<input type="checkbox" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[replace_wp_comments]" value="1" <?php checked( ! empty( $s['replace_wp_comments'] ) ); ?>>
							<span class="grp-switch"></span>
							<div>
								<strong>Заменять стандартные комментарии WordPress</strong>
								<small>Автоматически работает на страницах, где включены комментарии (например /otzyvy/, /reviews/)</small>
							</div>
						</label>
					</div>

					<div class="grp-grid-2" style="margin-top:16px;">
						<div class="grp-box">
							<label class="grp-field-label">Типы записей (Post Types)</label>
							<div class="grp-checkbox-list">
								<?php foreach ( $types as $pt ) : ?>
									<label>
										<input type="checkbox" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[enabled_post_types][]" value="<?php echo esc_attr( $pt->name ); ?>" <?php checked( in_array( $pt->name, (array) $s['enabled_post_types'], true ) ); ?>>
										<?php echo esc_html( $pt->labels->singular_name . ' (' . $pt->name . ')' ); ?>
									</label>
								<?php endforeach; ?>
							</div>
						</div>
						<div class="grp-box">
							<label class="grp-field-label">Отзывов на странице (пагинация AJAX)</label>
							<input type="number" min="3" max="500" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[per_page]" value="<?php echo esc_attr( (string) $s['per_page'] ); ?>" class="grp-ctrl">
						</div>
					</div>

					<div class="grp-box" style="margin-top:16px;">
						<label class="grp-field-label">Шорткоды для Flatsome UX Builder и страниц</label>
						<p><code>[gin_reviews]</code> — полный блок отзывов с формой и рейтингом.</p>
						<p><code>[gin_reviews theme="corporate"]</code> — принудительно задать тему (<code>glass</code>, <code>editorial</code>, <code>corporate</code>, <code>bubble</code>, <code>masonry</code>, <code>dark</code>).</p>
						<p><code>[gin_reviews_summary]</code> — только компактный виджет рейтинга (звёзды + распределение).</p>
					</div>
				</div>

				<!-- TAB 4: SECURITY & SEO -->
				<div class="grp-tab-panel" id="grp-panel-security">
					<h2>SEO (Schema.org), Антиспам и Telegram-уведомления</h2>
					<div class="grp-toggles-grid">
						<label class="grp-toggle-card">
							<input type="checkbox" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[enable_schema]" value="1" <?php checked( ! empty( $s['enable_schema'] ) ); ?>>
							<span class="grp-switch"></span>
							<div>
								<strong>JSON-LD Schema.org (звёздочки в Google)</strong>
								<small>Автоматически добавляет AggregateRating в &lt;head&gt;</small>
							</div>
						</label>
						<label class="grp-toggle-card">
							<input type="checkbox" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[enable_honeypot]" value="1" <?php checked( ! empty( $s['enable_honeypot'] ) ); ?>>
							<span class="grp-switch"></span>
							<div>
								<strong>Невидимая ловушка для ботов (Honeypot)</strong>
								<small>Блокирует автоматический спам без капчи</small>
							</div>
						</label>
						<label class="grp-toggle-card">
							<input type="checkbox" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[enable_captcha]" value="1" <?php checked( ! empty( $s['enable_captcha'] ) ); ?>>
							<span class="grp-switch"></span>
							<div>
								<strong>Капча (Cloudflare Turnstile / Математическая)</strong>
								<small>Автоматически использует Cloudflare Turnstile (если настроен) или компактную математическую капчу</small>
							</div>
						</label>
						<label class="grp-toggle-card">
							<input type="checkbox" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[one_review_per_device]" value="1" <?php checked( ! empty( $s['one_review_per_device'] ) ); ?>>
							<span class="grp-switch"></span>
							<div>
								<strong>1 оценка с одного IP / устройства</strong>
								<small>Запрещает повторные оценки и лайки с одного IP (CF-Connecting-IP) или устройства</small>
							</div>
						</label>
					</div>

					<div class="grp-grid-3" style="margin-top:16px;">
						<div class="grp-box">
							<label class="grp-field-label">Антифлуд-пауза (секунд между отзывами с 1 IP)</label>
							<input type="number" min="0" max="3600" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[rate_limit_seconds]" value="<?php echo esc_attr( (string) $s['rate_limit_seconds'] ); ?>" class="grp-ctrl">
						</div>
						<div class="grp-box">
							<label class="grp-field-label">Telegram Bot Token (опционально)</label>
							<input type="text" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[tg_bot_token]" value="<?php echo esc_attr( $s['tg_bot_token'] ); ?>" class="grp-ctrl" placeholder="123456:ABC-DEF...">
						</div>
						<div class="grp-box">
							<label class="grp-field-label">Telegram Chat ID</label>
							<input type="text" name="<?php echo esc_attr( GRP_OPTION_KEY ); ?>[tg_chat_id]" value="<?php echo esc_attr( $s['tg_chat_id'] ); ?>" class="grp-ctrl" placeholder="261784949">
						</div>
					</div>
				</div>

				<div class="grp-save-bar">
					<?php submit_button( '💾 Сохранить настройки', 'primary large', 'submit', false ); ?>
				</div>
			</form>
		</div>
		<?php
	}

	public static function add_comment_columns( array $columns ): array {
		$columns['grp_rating'] = '★ Оценка';
		return $columns;
	}

	public static function render_comment_column( string $column, string $comment_id ): void {
		if ( 'grp_rating' !== $column ) {
			return;
		}
		$cid      = (int) $comment_id;
		$rating   = (int) get_comment_meta( $cid, '_grp_rating', true );
		$verified = (int) get_comment_meta( $cid, '_grp_verified', true );
		$pinned   = (int) get_comment_meta( $cid, '_grp_pinned', true );

		echo $rating > 0 ? '<strong style="color:#f59e0b;">' . esc_html( str_repeat( '★', $rating ) ) . '</strong>' : '—';
		if ( $verified ) {
			echo ' <span title="Проверенный клиент" style="color:#10b981;">✓</span>';
		}
		if ( $pinned ) {
			echo ' <span title="Закреплён">📌</span>';
		}
	}

	public static function add_row_actions( array $actions, WP_Comment $comment ): array {
		$cid      = (int) $comment->comment_ID;
		$verified = (int) get_comment_meta( $cid, '_grp_verified', true );
		$pinned   = (int) get_comment_meta( $cid, '_grp_pinned', true );

		$verify_url = wp_nonce_url( admin_url( 'admin-post.php?action=grp_toggle_meta&meta=verified&cid=' . $cid ), 'grp_meta_' . $cid );
		$pin_url    = wp_nonce_url( admin_url( 'admin-post.php?action=grp_toggle_meta&meta=pinned&cid=' . $cid ), 'grp_meta_' . $cid );

		$actions['grp_verify'] = '<a href="' . esc_url( $verify_url ) . '">' . ( $verified ? 'Снять верификацию' : '✓ Верифицировать' ) . '</a>';
		$actions['grp_pin']    = '<a href="' . esc_url( $pin_url ) . '">' . ( $pinned ? 'Открепить' : '📌 Закрепить' ) . '</a>';

		return $actions;
	}

	public static function handle_toggle_meta(): void {
		if ( ! current_user_can( 'moderate_comments' ) ) {
			wp_die( 'Forbidden' );
		}
		$cid  = absint( $_GET['cid'] ?? 0 );
		$meta = sanitize_key( (string) ( $_GET['meta'] ?? '' ) );
		check_admin_referer( 'grp_meta_' . $cid );

		if ( $cid && in_array( $meta, [ 'verified', 'pinned' ], true ) ) {
			$key = '_grp_' . $meta;
			$cur = (int) get_comment_meta( $cid, $key, true );
			update_comment_meta( $cid, $key, $cur ? 0 : 1 );
		}

		wp_safe_redirect( wp_get_referer() ?: admin_url( 'edit-comments.php' ) );
		exit;
	}
}
