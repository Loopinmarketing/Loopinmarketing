<?php
/**
 * Creates the Works page (/works/).
 *
 * Run on the server, from the WordPress folder:
 *   wp eval-file wp-content/themes/loopin/tools/create-works-page.php
 *
 * The page shows patterns/works-page.php, so its content is edited there.
 * It starts hidden from Google (noindex) because it has no projects yet.
 * When the content is in, run: wp post meta delete <page ID> rank_math_robots
 *
 * @package Loopin
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$loopin_page = get_page_by_path( 'works' );

if ( $loopin_page ) {
	WP_CLI::success( sprintf( 'Works page already exists (ID %d), nothing changed.', $loopin_page->ID ) );
	return;
}

$loopin_id = wp_insert_post(
	array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Works',
		'post_name'    => 'works',
		'post_content' => '<!-- wp:pattern {"slug":"loopin/works-page"} /-->',
	),
	true
);

if ( is_wp_error( $loopin_id ) ) {
	WP_CLI::error( $loopin_id->get_error_message() );
}

update_post_meta( $loopin_id, '_wp_page_template', 'page-sections' );
update_post_meta( $loopin_id, 'rank_math_title', 'Our Works | Loopin Marketing' );
update_post_meta( $loopin_id, 'rank_math_robots', array( 'noindex' ) );

WP_CLI::success( sprintf( 'Works page created (ID %d) at %s', $loopin_id, get_permalink( $loopin_id ) ) );
