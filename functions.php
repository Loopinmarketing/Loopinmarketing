<?php
/**
 * Loopin theme setup.
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LOOPIN_VERSION', '0.45.0' );

require_once get_theme_file_path( 'inc/services.php' );
require_once get_theme_file_path( 'inc/blog.php' );
require_once get_theme_file_path( 'inc/contact-details.php' );
require_once get_theme_file_path( 'inc/enquiries.php' );
require_once get_theme_file_path( 'inc/contact.php' );
require_once get_theme_file_path( 'inc/videos.php' );
require_once get_theme_file_path( 'inc/reels.php' );
require_once get_theme_file_path( 'inc/performance.php' );
require_once get_theme_file_path( 'inc/offer-popup.php' );
require_once get_theme_file_path( 'inc/whatsapp-button.php' );
require_once get_theme_file_path( 'inc/home-faq.php' );
require_once get_theme_file_path( 'inc/logo.php' );

/**
 * "Loopin sections" group in the editor's + (Patterns) menu, so the client can
 * add the site's ready-made sections to any page.
 */
function loopin_register_pattern_category() {
	register_block_pattern_category(
		'loopin',
		array(
			'label'       => __( 'Loopin sections', 'loopin' ),
			'description' => __( 'Ready-made Loopin Marketing sections.', 'loopin' ),
		)
	);
}
add_action( 'init', 'loopin_register_pattern_category', 9 );

/**
 * Google Fonts used by the design: Mulish (headings), Instrument Sans (text),
 * Cormorant italic (gold accent words).
 */
function loopin_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Cormorant:ital,wght@1,500&family=Instrument+Sans:wght@400;500;600&family=Mulish:wght@500;600;700&display=swap';
}

/**
 * Theme supports.
 */
function loopin_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	// Same fonts and styles inside the WordPress editor, so it looks like the live site.
	add_editor_style( array( loopin_fonts_url(), 'assets/css/theme.css' ) );
}
add_action( 'after_setup_theme', 'loopin_setup' );

/**
 * Front-end fonts and styles.
 */
function loopin_enqueue_assets() {
	wp_enqueue_style( 'loopin-fonts', loopin_fonts_url(), array(), null );
	wp_enqueue_style(
		'loopin-theme',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array( 'loopin-fonts' ),
		LOOPIN_VERSION
	);
	wp_enqueue_script(
		'loopin-motion',
		get_theme_file_uri( 'assets/js/motion.js' ),
		array(),
		LOOPIN_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
	if ( is_front_page() ) {
		wp_enqueue_script(
			'loopin-rotator',
			get_theme_file_uri( 'assets/js/rotator.js' ),
			array(),
			LOOPIN_VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
	if ( is_page( 'videos' ) ) {
		wp_enqueue_script(
			'loopin-works',
			get_theme_file_uri( 'assets/js/works.js' ),
			array(),
			LOOPIN_VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
	wp_enqueue_script(
		'loopin-navigation',
		get_theme_file_uri( 'assets/js/navigation.js' ),
		array(),
		LOOPIN_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'loopin_enqueue_assets' );

/**
 * Browser-tab icon: the gold Loopin mark, until a Site Icon is set in
 * Settings -> General (that one wins when it exists).
 */
function loopin_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	printf(
		'<link rel="icon" href="%s" type="image/svg+xml">' . "\n",
		esc_url( get_theme_file_uri( 'assets/images/logo-mark.svg' ) )
	);
}
add_action( 'wp_head', 'loopin_favicon' );

/**
 * Connect early to the font servers so text appears faster.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array
 */
function loopin_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'loopin_resource_hints', 10, 2 );

/**
 * Extra block styles the client can pick in the editor (Block → Styles).
 */
function loopin_register_block_styles() {
	// Small gold uppercase line above headings, e.g. "DIGITAL MARKETING AGENCY".
	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'label',
			'label' => __( 'Gold label', 'loopin' ),
		)
	);

	// Dark card with a thin border, used for forms and boxes.
	register_block_style(
		'core/group',
		array(
			'name'  => 'card',
			'label' => __( 'Card', 'loopin' ),
		)
	);
}
add_action( 'init', 'loopin_register_block_styles' );
