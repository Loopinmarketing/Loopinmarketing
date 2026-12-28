<?php
/**
 * Creates the Videos page (/videos/). If the page still has its first name, Works (/works/), it is renamed.
 *
 * Run on the server, from the WordPress folder:
 *   wp eval-file wp-content/themes/loopin/tools/create-works-page.php
 *
 * The page shows patterns/works-page.php, so its content is edited there.
 * It starts hidden from Google (noindex) because the client is still checking the videos.
 * When the client approves, run: wp post meta delete <page ID> rank_math_robots
 *
 * @package Loopin
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$loopin_old = get_page_by_path( 'works' );

if ( $loopin_old && ! get_page_by_path( 'videos' ) ) {
	$loopin_result = wp_update_post(
		array(
			'ID'         => $loopin_old->ID,
			'post_title' => 'Videos',
			'post_name'  => 'videos',
		),
		true
	);
	if ( is_wp_error( $loopin_result ) ) {
		WP_CLI::error( $loopin_result->get_error_message() );
	}
	update_post_meta( $loopin_old->ID, 'rank_math_title', 'Our Videos | Loopin Marketing' );
	WP_CLI::success( sprintf( 'Works page renamed to Videos (ID %d) at %s', $loopin_old->ID, get_permalink( $loopin_old->ID ) ) );
	return;
}

$loopin_page = get_page_by_path( 'videos' );

if ( $loopin_page ) {
	WP_CLI::success( sprintf( 'Videos page already exists (ID %d), nothing changed.', $loopin_page->ID ) );
	return;
}

$loopin_id = wp_insert_post(
	array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Videos',
		'post_name'    => 'videos',
		'post_content' => '<!-- wp:pattern {"slug":"loopin/works-page"} /-->',
	),
	true
);

if ( is_wp_error( $loopin_id ) ) {
	WP_CLI::error( $loopin_id->get_error_message() );
}

update_post_meta( $loopin_id, '_wp_page_template', 'page-sections' );
update_post_meta( $loopin_id, 'rank_math_title', 'Our Videos | Loopin Marketing' );
update_post_meta( $loopin_id, 'rank_math_robots', array( 'noindex' ) );

WP_CLI::success( sprintf( 'Videos page created (ID %d) at %s', $loopin_id, get_permalink( $loopin_id ) ) );
