<?php
/**
 * Title: Footer
 * Slug: loopin/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package Loopin
 */

$loopin_services = loopin_services();
?>
<!-- wp:group {"className":"loopin-footer","layout":{"type":"constrained"}} -->
<div class="wp-block-group loopin-footer"><!-- wp:columns {"align":"wide","className":"loopin-footer__columns"} -->
<div class="wp-block-columns alignwide loopin-footer__columns"><!-- wp:column {"width":"30%","className":"loopin-footer__about"} -->
<div class="wp-block-column loopin-footer__about" style="flex-basis:30%"><!-- wp:paragraph {"className":"loopin-logo"} -->
<p class="loopin-logo"><?php echo loopin_logo_html( 'f' ); // phpcs:ignore WordPress.Security.EscapeOutput -- built and escaped in inc/logo.php. ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-footer__text"} -->
<p class="loopin-footer__text">Loopin Marketing helps businesses grow with Social Media, Performance Marketing, SEO, Website Development and more.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"16%"} -->
<div class="wp-block-column" style="flex-basis:16%"><!-- wp:heading {"level":2,"className":"loopin-footer__heading"} -->
<h2 class="wp-block-heading loopin-footer__heading">Navigation</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"loopin-footer__links"} -->
<ul class="wp-block-list loopin-footer__links"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/videos/' ) ); ?>">Videos</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/blogs/' ) ); ?>">Blogs</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"24%"} -->
<div class="wp-block-column" style="flex-basis:24%"><!-- wp:heading {"level":2,"className":"loopin-footer__heading"} -->
<h2 class="wp-block-heading loopin-footer__heading">Services</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"loopin-footer__links"} -->
<ul class="wp-block-list loopin-footer__links"><?php foreach ( $loopin_services as $loopin_slug => $loopin_service ) : ?><!-- wp:list-item -->
<li><a href="<?php echo esc_url( loopin_service_url( $loopin_slug ) ); ?>"><?php echo esc_html( $loopin_service['name'] ); ?></a></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"30%"} -->
<div class="wp-block-column" style="flex-basis:30%"><!-- wp:heading {"level":2,"className":"loopin-footer__heading"} -->
<h2 class="wp-block-heading loopin-footer__heading">Contact</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"loopin-footer__links"} -->
<ul class="wp-block-list loopin-footer__links"><!-- wp:list-item -->
<li><a href="mailto:<?php echo esc_attr( loopin_contact( 'email' ) ); ?>"><?php echo esc_html( loopin_contact( 'email' ) ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( loopin_contact( 'maps' ) ); ?>" target="_blank" rel="noreferrer noopener" class="loopin-footer__address"><?php echo esc_html( loopin_contact( 'address' ) ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="tel:<?php echo esc_attr( loopin_contact( 'phone_link' ) ); ?>"><?php echo esc_html( loopin_contact( 'phone' ) ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:social-links {"className":"is-style-logos-only loopin-social"} -->
<ul class="wp-block-social-links is-style-logos-only loopin-social"><!-- wp:social-link {"url":"<?php echo esc_url( loopin_contact( 'instagram' ) ); ?>","service":"instagram","label":"Loopin Marketing on Instagram"} /-->

<!-- wp:social-link {"url":"<?php echo esc_url( loopin_contact( 'linkedin' ) ); ?>","service":"linkedin","label":"Loopin Marketing on LinkedIn"} /-->

<!-- wp:social-link {"url":"<?php echo esc_url( loopin_contact( 'whatsapp' ) ); ?>","service":"whatsapp","label":"Chat with Loopin Marketing on WhatsApp"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"loopin-footer__bottom","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide loopin-footer__bottom"><!-- wp:paragraph -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Loopin Marketing. All rights reserved.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-footer__legal"} -->
<p class="loopin-footer__legal"><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a><a href="<?php echo esc_url( home_url( '/terms-of-use/' ) ); ?>">Terms of Use</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
