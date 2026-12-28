<?php
/**
 * Title: Videos page
 * Slug: loopin/works-page
 * Categories: loopin
 * Inserter: no
 * Description: All sections of the Videos page (/videos/) in order: heading, then one row of videos per category. Videos play on the page.
 *
 * Videos are added in WordPress -> Videos (see inc/videos.php).
 *
 * @package Loopin
 */

?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-page-intro","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-page-intro"><!-- wp:group {"align":"wide","className":"loopin-page-intro__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-page-intro__inner"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Our Videos</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Videos We’re <em>Proud Of.</em></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"loopin-section loopin-works","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-works"><!-- wp:html -->
<div class="alignwide loopin-works__list">
<?php echo loopin_videos_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- built and escaped in inc/videos.php. ?>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->
