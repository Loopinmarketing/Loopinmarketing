<?php
/**
 * Title: Fresh from Loopin (reels)
 * Slug: loopin/reels
 * Categories: loopin
 * Inserter: no
 * Description: The newest Loopin Instagram reels as tall cards. A tap opens the reel on Instagram in a new tab.
 *
 * The reels come from the Reels menu in WordPress (inc/reels.php). Without reels the section is hidden.
 *
 * @package Loopin
 */

$loopin_reels = loopin_live_reels();
if ( ! $loopin_reels ) {
	return;
}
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
<p class="loopin-reels__intro">Real reels planned, shot and edited by the Loopin team. Tap any reel to watch it on Instagram.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="alignwide loopin-reels__grid">
<?php
foreach ( $loopin_reels as $loopin_reel ) :
	$loopin_title = $loopin_reel->post_title ? $loopin_reel->post_title : __( 'Loopin Marketing reel', 'loopin' );
	$loopin_url   = loopin_reel_url( (string) get_post_meta( $loopin_reel->ID, '_loopin_reel_link', true ) );
	?>
	<a class="loopin-reel" href="<?php echo esc_url( $loopin_url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( 'Watch on Instagram: ' . $loopin_title ); ?>">
		<img src="<?php echo esc_url( get_the_post_thumbnail_url( $loopin_reel, 'large' ) ); ?>" width="540" height="960" loading="lazy" decoding="async" alt="<?php echo esc_attr( $loopin_title ); ?>">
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
