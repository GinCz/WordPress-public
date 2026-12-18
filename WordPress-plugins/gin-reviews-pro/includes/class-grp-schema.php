<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Outputs JSON-LD Schema.org AggregateRating & Review markup for SEO.
 */
final class GRP_Schema {

	public static function init(): void {
		add_action( 'wp_head', [ __CLASS__, 'output_json_ld' ], 30 );
	}

	public static function output_json_ld(): void {
		if ( is_admin() || ! is_singular() ) {
			return;
		}

		$settings = GRP_Settings::get_all();
		if ( empty( $settings['enable_schema'] ) ) {
			return;
		}

		global $post;
		if ( ! $post instanceof WP_Post ) {
			return;
		}

		if ( ! comments_open( $post->ID ) && 0 === (int) get_comments_number( $post->ID ) ) {
			return;
		}

		$stats = GRP_Render::get_stats( $post->ID );
		if ( $stats['rated_count'] < 1 ) {
			return;
		}

		$schema = [
			'@context'        => 'https://schema.org',
			'@type'           => 'Product',
			'name'            => get_the_title( $post->ID ),
			'url'             => get_permalink( $post->ID ),
			'aggregateRating' => [
				'@type'       => 'AggregateRating',
				'ratingValue' => (string) $stats['average'],
				'reviewCount' => (string) $stats['rated_count'],
				'bestRating'  => '5',
				'worstRating' => '1',
			],
		];

		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}
