<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Built-in multilingual dictionary (RU / EN / CS) with Polylang & WP locale auto-detection.
 */
final class GRP_I18n {

	public static function detect_lang(): string {
		if ( function_exists( 'pll_current_language' ) ) {
			$pll = pll_current_language( 'slug' );
			if ( is_string( $pll ) && '' !== $pll ) {
				$short = strtolower( substr( $pll, 0, 2 ) );
				if ( in_array( $short, [ 'ru', 'en', 'cs' ], true ) ) {
					return $short;
				}
			}
		}

		$locale = strtolower( substr( (string) get_locale(), 0, 2 ) );
		if ( in_array( $locale, [ 'ru', 'en', 'cs' ], true ) ) {
			return $locale;
		}
		if ( 'uk' === $locale || 'be' === $locale ) {
			return 'ru';
		}
		if ( 'sk' === $locale ) {
			return 'cs';
		}

		return 'en';
	}

	public static function t( string $key ): string {
		$lang = self::detect_lang();
		$dict = self::dictionary();
		return $dict[ $lang ][ $key ] ?? $dict['en'][ $key ] ?? $key;
	}

	public static function get_js_strings(): array {
		$keys = [
			'submitting',
			'submit_btn',
			'error_generic',
			'error_rating',
			'success_published',
			'success_moderation',
			'load_more',
			'loading',
			'reply_to',
			'cancel',
			'edit',
			'save',
			'edited_success',
			'vote_thanks',
			'already_voted',
			'already_reviewed',
			'file_too_large',
		];
		$out = [];
		foreach ( $keys as $k ) {
			$out[ $k ] = self::t( $k );
		}
		return $out;
	}

	private static function dictionary(): array {
		return [
			'ru' => [
				'reviews_title'      => 'Отзывы клиентов',
				'based_on'           => 'На основе',
				'reviews_count_1'    => 'отзыва',
				'reviews_count_2'    => 'отзывов',
				'reviews_count_5'    => 'отзывов',
				'write_review'       => 'Напишите ваш отзыв',
				'your_rating'        => 'Ваша оценка',
				'criteria_ratings'   => 'Оценка по критериям',
				'your_name'          => 'Ваше имя',
				'your_email'         => 'Email (не публикуется)',
				'your_company'       => 'Компания / Город',
				'review_title'       => 'Заголовок отзыва',
				'your_review'        => 'Ваш отзыв',
				'pros'               => 'Достоинства',
				'cons'               => 'Недостатки',
				'attach_photo'       => 'Прикрепить фото (до 3 МБ)',
				'submit_btn'         => 'Опубликовать отзыв',
				'submitting'         => 'Отправка...',
				'sort_newest'        => 'Сначала новые',
				'sort_oldest'        => 'Сначала старые',
				'sort_highest'       => 'Высокий рейтинг',
				'sort_helpful'       => 'Самые полезные',
				'filter_all'         => 'Все оценки',
				'search_placeholder' => 'Поиск по отзывам...',
				'verified_client'    => 'Проверенный клиент',
				'official_reply'     => 'Официальный ответ',
				'pinned'             => 'Закреплён',
				'helpful'            => 'Полезно',
				'reply'              => 'Ответить',
				'reply_to'           => 'Ответ для',
				'cancel'             => 'Отмена',
				'edit'               => 'Изменить',
				'save'               => 'Сохранить',
				'load_more'          => 'Показать ещё отзывы',
				'loading'            => 'Загрузка...',
				'no_reviews'         => 'Пока нет отзывов. Будьте первым!',
				'error_generic'      => 'Произошла ошибка. Проверьте поля и попробуйте снова.',
				'error_rating'       => 'Пожалуйста, поставьте общую оценку (звёзды).',
				'success_published'  => 'Спасибо! Ваш отзыв опубликован.',
				'success_moderation' => 'Спасибо! Ваш отзыв отправлен на модерацию.',
				'edited_success'     => 'Отзыв обновлён.',
				'vote_thanks'        => 'Голос учтён',
				'already_voted'      => 'Вы уже оценили этот отзыв',
				'already_reviewed'   => 'Вы уже оставили оценку на этой странице',
				'file_too_large'     => 'Файл слишком большой (макс. 3 МБ).',
				'recommend_pct'      => 'рекомендуют',
				'stars_label'        => 'зв.',
			],
			'en' => [
				'reviews_title'      => 'Customer Reviews',
				'based_on'           => 'Based on',
				'reviews_count_1'    => 'review',
				'reviews_count_2'    => 'reviews',
				'reviews_count_5'    => 'reviews',
				'write_review'       => 'Write your review',
				'your_rating'        => 'Your Rating',
				'criteria_ratings'   => 'Rate by Criteria',
				'your_name'          => 'Your Name',
				'your_email'         => 'Email (not published)',
				'your_company'       => 'Company / City',
				'review_title'       => 'Review Headline',
				'your_review'        => 'Your Review',
				'pros'               => 'Pros',
				'cons'               => 'Cons',
				'attach_photo'       => 'Attach Photo (max 3 MB)',
				'submit_btn'         => 'Publish Review',
				'submitting'         => 'Submitting...',
				'sort_newest'        => 'Newest First',
				'sort_oldest'        => 'Oldest First',
				'sort_highest'       => 'Highest Rated',
				'sort_helpful'       => 'Most Helpful',
				'filter_all'         => 'All Ratings',
				'search_placeholder' => 'Search reviews...',
				'verified_client'    => 'Verified Client',
				'official_reply'     => 'Official Reply',
				'pinned'             => 'Pinned',
				'helpful'            => 'Helpful',
				'reply'              => 'Reply',
				'reply_to'           => 'Replying to',
				'cancel'             => 'Cancel',
				'edit'               => 'Edit',
				'save'               => 'Save',
				'load_more'          => 'Load More Reviews',
				'loading'            => 'Loading...',
				'no_reviews'         => 'No reviews yet. Be the first to leave one!',
				'error_generic'      => 'An error occurred. Please check your input and try again.',
				'error_rating'       => 'Please select a star rating.',
				'success_published'  => 'Thank you! Your review has been published.',
				'success_moderation' => 'Thank you! Your review is awaiting moderation.',
				'edited_success'     => 'Review updated.',
				'vote_thanks'        => 'Vote recorded',
				'already_voted'      => 'You have already voted on this review',
				'already_reviewed'   => 'You have already submitted a review on this page',
				'file_too_large'     => 'File is too large (max 3 MB).',
				'recommend_pct'      => 'recommend',
				'stars_label'        => 'stars',
			],
			'cs' => [
				'reviews_title'      => 'Recenze klientů',
				'based_on'           => 'Na základě',
				'reviews_count_1'    => 'recenze',
				'reviews_count_2'    => 'recenzí',
				'reviews_count_5'    => 'recenzí',
				'write_review'       => 'Napište svou recenzi',
				'your_rating'        => 'Vaše hodnocení',
				'criteria_ratings'   => 'Hodnocení podle kritérií',
				'your_name'          => 'Vaše jméno',
				'your_email'         => 'Email (nezveřejňuje se)',
				'your_company'       => 'Společnost / Město',
				'review_title'       => 'Nadpis recenze',
				'your_review'        => 'Vaše recenze',
				'pros'               => 'Klady',
				'cons'               => 'Zápory',
				'attach_photo'       => 'Přiložit foto (max 3 MB)',
				'submit_btn'         => 'Zveřejnit recenzi',
				'submitting'         => 'Odesílání...',
				'sort_newest'        => 'Nejnovější',
				'sort_oldest'        => 'Nejstarší',
				'sort_highest'       => 'Nejvyšší hodnocení',
				'sort_helpful'       => 'Nejužitečnější',
				'filter_all'         => 'Všechna hodnocení',
				'search_placeholder' => 'Hledat v recenzích...',
				'verified_client'    => 'Ověřený klient',
				'official_reply'     => 'Oficiální odpověď',
				'pinned'             => 'Připnuto',
				'helpful'            => 'Užitečné',
				'reply'              => 'Odpovědět',
				'reply_to'           => 'Odpověď pro',
				'cancel'             => 'Zrušit',
				'edit'               => 'Upravit',
				'save'               => 'Uložit',
				'load_more'          => 'Načíst další recenze',
				'loading'            => 'Načítání...',
				'no_reviews'         => 'Zatím žádné recenze. Buďte první!',
				'error_generic'      => 'Došlo k chybě. Zkontrolujte údaje a zkuste to znovu.',
				'error_rating'       => 'Prosím, vyberte hvězdičkové hodnocení.',
				'success_published'  => 'Děkujeme! Vaše recenze byla zveřejněna.',
				'success_moderation' => 'Děkujeme! Vaše recenze čeká na schválení.',
				'edited_success'     => 'Recenze byla upravena.',
				'vote_thanks'        => 'Hlas započítán',
				'already_voted'      => 'Tuto recenzi jste již ohodnotili',
				'already_reviewed'   => 'Na této stránce jste již recenzi odeslali',
				'file_too_large'     => 'Soubor je příliš velký (max 3 MB).',
				'recommend_pct'      => 'doporučuje',
				'stars_label'        => 'hv.',
			],
		];
	}
}
