<?php
/**
 * Moves the first 9 videos into the Videos menu, so they can be edited in WordPress.
 *
 * Run once on the server, from the WordPress folder:
 *   wp eval-file wp-content/themes/loopin/tools/import-videos.php
 *
 * The files are already in wp-content/uploads/works/ (covers come from
 * assets/images/works/). Safe to run again: videos already added are skipped.
 *
 * @package Loopin
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';

// File name => array( category, title ). The first of each category shows first.
$loopin_first_videos = array(
	'creative-content-1'  => array( 'creative-content', 'Coat Union: Coat for Everyone' ),
	'creative-content-2'  => array( 'creative-content', 'Coat Union: Store Launch' ),
	'personal-branding-1' => array( 'personal-branding', 'Scripto Tattoo' ),
	'models-1'            => array( 'models', 'Male Model Shoot' ),
	'models-2'            => array( 'models', 'Female Model Shoot' ),
	'product-showcase-1'  => array( 'product-showcase', 'Coat Union: Ethnic Wear' ),
	'product-showcase-2'  => array( 'product-showcase', 'Coat Union: Party Blazers' ),
	'ai-video-1'          => array( 'ai-videos', 'Coat Union: New Stock' ),
	'ai-video-2'          => array( 'ai-videos', 'Pawzo: The Pet Spa' ),
);

/**
 * Add a file from uploads/works/ to the Media Library, or find it if it is there.
 *
 * @param string $name  File name.
 * @param string $mime  File type.
 * @param string $title Title.
 * @return int
 */
function loopin_import_file( $name, $mime, $title ) {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_wp_attached_file', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => 'works/' . $name, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	$path = wp_get_upload_dir()['basedir'] . '/works/' . $name;
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $mime,
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$path,
		0,
		true
	);
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $path ) );
	return $id;
}

$loopin_folder = wp_get_upload_dir()['basedir'] . '/works/';
$loopin_time   = time();

foreach ( $loopin_first_videos as $loopin_name => list( $loopin_category, $loopin_title ) ) {
	$loopin_time -= MINUTE_IN_SECONDS;

	$loopin_done = get_posts(
		array(
			'post_type'   => 'loopin_video',
			'post_status' => array( 'publish', 'draft', 'pending', 'future', 'private', 'trash' ),
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_loopin_video_import', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $loopin_name, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $loopin_done ) {
		WP_CLI::log( "Already added: $loopin_title" );
		continue;
	}
	if ( ! file_exists( $loopin_folder . $loopin_name . '.mp4' ) ) {
		WP_CLI::warning( "Video file missing: $loopin_name.mp4" );
		continue;
	}
	if ( ! file_exists( $loopin_folder . $loopin_name . '.webp' ) ) {
		copy( get_theme_file_path( 'assets/images/works/' . $loopin_name . '.webp' ), $loopin_folder . $loopin_name . '.webp' );
	}

	$loopin_video = loopin_import_file( $loopin_name . '.mp4', 'video/mp4', $loopin_title );
	$loopin_cover = loopin_import_file( $loopin_name . '.webp', 'image/webp', $loopin_title . ' (cover)' );
	$loopin_id    = wp_insert_post(
		array(
			'post_type'     => 'loopin_video',
			'post_status'   => 'publish',
			'post_title'    => $loopin_title,
			'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $loopin_time ),
			'post_date'     => get_date_from_gmt( gmdate( 'Y-m-d H:i:s', $loopin_time ) ),
			'meta_input'    => array(
				'_loopin_video_file'     => $loopin_video,
				'_loopin_video_category' => $loopin_category,
				'_loopin_video_import'   => $loopin_name,
				'_thumbnail_id'          => $loopin_cover,
			),
		),
		true
	);
	if ( is_wp_error( $loopin_id ) ) {
		WP_CLI::error( $loopin_id->get_error_message() );
	}
	WP_CLI::log( "Added: $loopin_title (ID $loopin_id)" );
}

WP_CLI::success( 'Videos are ready in WordPress -> Videos.' );
