<?php
/**
 * Creates the Thank You page (/thank-you/) that visitors see after sending the contact form.
 *
 * Run on the server, from the WordPress folder:
 *   wp eval-file wp-content/themes/loopin/tools/create-thank-you-page.php
 *
 * The page's look comes from templates/page-thank-you.html, so the page itself
 * stays empty. It is hidden from Google (noindex) because it only makes sense
 * after an enquiry.
 *
 * @package Loopin
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$loopin_page = get_page_by_path( 'thank-you' );

if ( $loopin_page ) {
	$loopin_id = $loopin_page->ID;
	WP_CLI::log( sprintf( 'Thank You page already exists (ID %d)', $loopin_id ) );
} else {
	$loopin_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Thank You',
			'post_name'    => 'thank-you',
			'post_content' => '',
		),
		true
	);
	if ( is_wp_error( $loopin_id ) ) {
		WP_CLI::error( $loopin_id->get_error_message() );
	}
	WP_CLI::log( sprintf( 'Created Thank You page (ID %d)', $loopin_id ) );
}

update_post_meta( $loopin_id, 'rank_math_robots', array( 'noindex', 'nofollow' ) );
update_post_meta( $loopin_id, 'rank_math_title', 'Thank You | Loopin Marketing' );

WP_CLI::success( 'Thank You page ready at ' . get_permalink( $loopin_id ) );
