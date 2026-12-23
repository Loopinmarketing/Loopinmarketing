<?php
/**
 * Adds the "Fresh From Loopin" reels section to the Home page, right after the hero.
 *
 * Run on the server, from the WordPress folder:
 *   wp eval-file wp-content/themes/loopin/tools/add-reels-section.php
 *
 * The section is added as a pattern reference, so its reels and text keep coming
 * from patterns/reels.php. Running it again does nothing if the section is already there.
 *
 * @package Loopin
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$loopin_home_id = (int) get_option( 'page_on_front' );
$loopin_home    = $loopin_home_id ? get_post( $loopin_home_id ) : null;
if ( ! $loopin_home ) {
	WP_CLI::error( 'No Home page is set.' );
}

$loopin_content = $loopin_home->post_content;
if ( false !== strpos( $loopin_content, 'loopin/reels' ) ) {
	WP_CLI::success( 'The reels section is already on the Home page.' );
	return;
}

// The trust strip comes straight after the hero: put the reels before it.
$loopin_marker = '<!-- wp:group {"metadata":{"patternName":"loopin/trust-strip"';
$loopin_pos    = strpos( $loopin_content, $loopin_marker );
if ( false === $loopin_pos ) {
	WP_CLI::error( 'Could not find the trust strip on the Home page.' );
}

$loopin_new = substr( $loopin_content, 0, $loopin_pos )
	. "<!-- wp:pattern {\"slug\":\"loopin/reels\"} /-->\n\n"
	. substr( $loopin_content, $loopin_pos );

$loopin_result = wp_update_post(
	array(
		'ID'           => $loopin_home_id,
		'post_content' => wp_slash( $loopin_new ),
	),
	true
);
if ( is_wp_error( $loopin_result ) ) {
	WP_CLI::error( $loopin_result->get_error_message() );
}

WP_CLI::success( sprintf( 'Reels section added to the Home page (ID %d), after the hero.', $loopin_home_id ) );
