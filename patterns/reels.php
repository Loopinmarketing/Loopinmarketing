<?php
/**
 * Title: Fresh from Loopin (reels)
 * Slug: loopin/reels
 * Categories: loopin
 * Inserter: no
 * Description: Four Loopin Instagram reels as tall cards. A tap plays the reel in a popup (assets/js/reels.js); without JavaScript the card opens the reel on Instagram.
 *
 * To change a reel: put its cover (540 x 960 WebP) in assets/images/reels/ named after the reel code,
 * then change the code and alt text below. The code is the part after /reel/ in the Instagram link.
 *
 * To play a reel on the website itself, upload its video as wp-content/uploads/reels/<code>.mp4
 * (the original export, with music Loopin has the rights to use outside Instagram).
 * Reels without a video file open Instagram's own player in the popup instead.
 *
 * @package Loopin
 */

$loopin_reels = array(
	'Dg5ewSKTnDe' => 'Muniyamma Won What Money Can’t Buy',
	'DhLYaNRhPrK' => 'TTF Vasan’s Biggest Masterstroke',
	'DhOIFMbBXGe' => 'ChatGPT Ads: Truth Revealed',
	'DgtZwaABAwC' => 'DMart-la Ellame Cheap-nu Nambureengala?',
);
$loopin_uploads = wp_get_upload_dir();
?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-reels","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-reels"><!-- wp:group {"align":"wide","className":"loopin-reels__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-reels__head"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Fresh From Loopin</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Content That <em>Performs.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-reels__intro"} -->
<p class="loopin-reels__intro">Real reels planned, shot and edited by the Loopin team. Tap any reel to watch.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="alignwide loopin-reels__grid">
<?php
foreach ( $loopin_reels as $loopin_code => $loopin_title ) :
	$loopin_video = file_exists( $loopin_uploads['basedir'] . '/reels/' . $loopin_code . '.mp4' ) ? $loopin_uploads['baseurl'] . '/reels/' . $loopin_code . '.mp4' : '';
	?>
	<a class="loopin-reel" href="<?php echo esc_url( 'https://www.instagram.com/reel/' . $loopin_code . '/' ); ?>" data-reel="<?php echo esc_attr( $loopin_code ); ?>"<?php echo $loopin_video ? ' data-video="' . esc_url( $loopin_video ) . '"' : ''; ?> target="_blank" rel="noopener" aria-label="<?php echo esc_attr( 'Watch the reel: ' . $loopin_title ); ?>">
		<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/reels/' . $loopin_code . '.webp' ) ); ?>" width="540" height="960" loading="lazy" decoding="async" alt="<?php echo esc_attr( $loopin_title ); ?>">
		<span class="loopin-reel__play" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
	</a>
<?php endforeach; ?>
</div>
<!-- /wp:html -->

<!-- wp:buttons {"className":"loopin-reels__actions"} -->
<div class="wp-block-buttons loopin-reels__actions"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( loopin_contact( 'instagram' ) ); ?>" target="_blank" rel="noopener">Follow @loopin.marketing →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
