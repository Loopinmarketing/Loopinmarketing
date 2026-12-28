<?php
/**
 * Title: Works page
 * Slug: loopin/works-page
 * Categories: loopin
 * Inserter: no
 * Description: All Works page sections in order: intro, then one row of videos per category. Videos play on the page.
 *
 * To add a video:
 * 1. Put its cover (540 x 960 WebP) in assets/images/works/, e.g. ai-video-3.webp
 * 2. Put the video (720 x 1280 MP4) on the server in wp-content/uploads/works/ with the same name, e.g. ai-video-3.mp4
 *    (videos are too big for GitHub, so they are not part of the theme)
 * 3. Add it to its category below: file name => title.
 *
 * @package Loopin
 */

$loopin_works = array(
	'Product Showcase'  => array(
		'product-showcase-1' => 'Coat Union: Ethnic Wear',
		'product-showcase-2' => 'Coat Union: Party Blazers',
	),
	'Creative Content'  => array(
		'creative-content-1' => 'Coat Union: Coat for Everyone',
		'creative-content-2' => 'Coat Union: Store Launch',
	),
	'Personal Branding' => array(
		'personal-branding-1' => 'Scripto Tattoo',
	),
	'AI Videos'         => array(
		'ai-video-1' => 'Coat Union: New Stock',
		'ai-video-2' => 'Pawzo: The Pet Spa',
	),
	'Models'            => array(
		'models-1' => 'Male Model Shoot',
		'models-2' => 'Female Model Shoot',
	),
);

$loopin_uploads = wp_get_upload_dir();
$loopin_videos  = $loopin_uploads['baseurl'] . '/works/';
$loopin_number  = 0;
?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-page-intro","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-page-intro"><!-- wp:group {"align":"wide","className":"loopin-page-intro__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-page-intro__inner"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Our Works</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Work We’re <em>Proud Of.</em></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-page-intro__text"} -->
<p class="loopin-page-intro__text">A look at the content we create for brands. Tap any video to play it right here.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"loopin-section loopin-works","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-works"><!-- wp:html -->
<div class="alignwide loopin-works__list">
<?php
foreach ( $loopin_works as $loopin_category => $loopin_items ) :
	++$loopin_number;
	$loopin_heading_id = 'works-' . sanitize_title( $loopin_category );
	?>
	<section class="loopin-works__row" aria-labelledby="<?php echo esc_attr( $loopin_heading_id ); ?>">
		<div class="loopin-works__head">
			<span class="loopin-works__number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $loopin_number ) ); ?></span>
			<h2 class="loopin-works__title" id="<?php echo esc_attr( $loopin_heading_id ); ?>"><?php echo esc_html( $loopin_category ); ?></h2>
		</div>
		<div class="loopin-works__videos">
		<?php foreach ( $loopin_items as $loopin_file => $loopin_title ) : ?>
			<figure class="loopin-work">
				<div class="loopin-work__frame">
					<video class="loopin-work__video" controls playsinline preload="none" width="720" height="1280" data-no-lazy="1" poster="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/' . $loopin_file . '.webp' ) ); ?>" src="<?php echo esc_url( $loopin_videos . $loopin_file . '.mp4' ); ?>" aria-label="<?php echo esc_attr( $loopin_title ); ?>"></video>
				</div>
				<figcaption class="loopin-work__title"><?php echo esc_html( $loopin_title ); ?></figcaption>
			</figure>
		<?php endforeach; ?>
		</div>
	</section>
<?php endforeach; ?>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"loopin/cta-band"} /-->
