<?php
/**
 * Speed and security tweaks.
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * New JPEG and PNG uploads are saved as WebP (smaller files, same quality),
 * so blog images load faster without an image plugin.
 *
 * @param array $formats Output formats by mime type.
 * @return array
 */
function loopin_upload_as_webp( $formats ) {
	$formats['image/jpeg'] = 'image/webp';
	$formats['image/png']  = 'image/webp';
	return $formats;
}
add_filter( 'image_editor_output_format', 'loopin_upload_as_webp' );

/**
 * WebP quality: 82 keeps photos sharp at a much smaller size.
 *
 * @param int    $quality   Quality 1-100.
 * @param string $mime_type Output mime type.
 * @return int
 */
function loopin_webp_quality( $quality, $mime_type ) {
	return 'image/webp' === $mime_type ? 82 : $quality;
}
add_filter( 'wp_editor_set_quality', 'loopin_webp_quality', 10, 2 );

/**
 * Switch off XML-RPC: an old remote-login channel the site does not use and
 * a common target for password-guessing attacks.
 */
add_filter( 'xmlrpc_enabled', '__return_false' );

/**
 * Do not show the WordPress version in the page source.
 */
remove_action( 'wp_head', 'wp_generator' );

/**
 * Old page addresses keep working: they forward (301) to the new page.
 */
function loopin_old_url_redirects() {
	if ( ! is_404() ) {
		return;
	}
	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	$map  = array(
		'/services/content-creation'         => '/services/video-production/',
		'/services/advertisement-commercials' => '/services/influencer-marketing/',
		'/works'                              => '/videos/',
	);
	$path = untrailingslashit( (string) $path );
	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( home_url( $map[ $path ] ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'loopin_old_url_redirects' );
