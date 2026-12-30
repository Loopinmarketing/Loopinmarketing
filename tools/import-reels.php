<?php
/**
 * Moves the first 4 Instagram reels into the Reels menu, so they can be edited in WordPress.
 *
 * Run once on the server, from the WordPress folder:
 *   wp eval-file wp-content/themes/loopin/tools/import-reels.php
 *
 * Covers come from assets/images/reels/. Safe to run again: reels already added are skipped.
 *
 * @package Loopin
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/image.php';

// Instagram code => title. The first one shows first.
$loopin_first_reels = array(
	'DhOIFMbBXGe' => 'ChatGPT Ads: Truth Revealed',
	'Dg5ewSKTnDe' => 'Muniyamma Won What Money Can’t Buy',
	'DhLYaNRhPrK' => 'TTF Vasan’s Biggest Masterstroke',
	'DgtZwaABAwC' => 'DMart-la Ellame Cheap-nu Nambureengala?',
);
$loopin_time        = time();

foreach ( $loopin_first_reels as $loopin_code => $loopin_title ) {
	$loopin_time -= MINUTE_IN_SECONDS;
	$loopin_link  = 'https://www.instagram.com/reel/' . $loopin_code . '/';

	$loopin_done = get_posts(
		array(
			'post_type'   => 'loopin_reel',
			'post_status' => array( 'publish', 'draft', 'pending', 'future', 'private', 'trash' ),
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_loopin_reel_link', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $loopin_link, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $loopin_done ) {
		WP_CLI::log( "Already added: $loopin_title" );
		continue;
	}

	$loopin_file = wp_upload_bits( 'reel-' . strtolower( $loopin_code ) . '.webp', null, file_get_contents( get_theme_file_path( 'assets/images/reels/' . $loopin_code . '.webp' ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( $loopin_file['error'] ) {
		WP_CLI::error( $loopin_file['error'] );
	}
	$loopin_id = wp_insert_post(
		array(
			'post_type'     => 'loopin_reel',
			'post_status'   => 'publish',
			'post_title'    => $loopin_title,
			'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $loopin_time ),
			'post_date'     => get_date_from_gmt( gmdate( 'Y-m-d H:i:s', $loopin_time ) ),
			'meta_input'    => array( '_loopin_reel_link' => $loopin_link ),
		),
		true
	);
	if ( is_wp_error( $loopin_id ) ) {
		WP_CLI::error( $loopin_id->get_error_message() );
	}
	$loopin_cover = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/webp',
			'post_title'     => $loopin_title . ' (cover)',
			'post_status'    => 'inherit',
		),
		$loopin_file['file'],
		$loopin_id
	);
	wp_update_attachment_metadata( $loopin_cover, wp_generate_attachment_metadata( $loopin_cover, $loopin_file['file'] ) );
	set_post_thumbnail( $loopin_id, $loopin_cover );
	update_post_meta( $loopin_id, '_loopin_reel_auto_cover', $loopin_cover );
	WP_CLI::log( "Added: $loopin_title (ID $loopin_id)" );
}

WP_CLI::success( 'Reels are ready in WordPress -> Reels.' );
