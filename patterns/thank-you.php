<?php
/**
 * Title: Thank you page
 * Slug: loopin/thank-you
 * Categories: loopin
 * Inserter: no
 * Description: Shown after the contact form is sent: tick, thank-you message, social links and a link to the services.
 *
 * @package Loopin
 */

?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-thanks","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-thanks"><!-- wp:group {"align":"wide","className":"loopin-thanks__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-thanks__inner"><!-- wp:html -->
<div class="loopin-thanks__tick" aria-hidden="true"><svg viewBox="0 0 24 24" width="30" height="30"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Enquiry Received</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"loopin-thanks__title"} -->
<h1 class="wp-block-heading loopin-thanks__title">Thank <em>you!</em></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-thanks__text"} -->
<p class="loopin-thanks__text">Your enquiry is with the Loopin team. We’ll get back to you within one business day. Meanwhile, say hello on our social pages or explore more of what we do.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"loopin-thanks__cards"} -->
<div class="wp-block-columns loopin-thanks__cards"><!-- wp:column {"className":"loopin-thanks__card"} -->
<div class="wp-block-column loopin-thanks__card"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Connect With Us</h2>
<!-- /wp:heading -->

<!-- wp:social-links {"className":"is-style-logos-only loopin-thanks__social"} -->
<ul class="wp-block-social-links is-style-logos-only loopin-thanks__social"><!-- wp:social-link {"url":"<?php echo esc_url( loopin_contact( 'instagram' ) ); ?>","service":"instagram","label":"Loopin Marketing on Instagram"} /-->

<!-- wp:social-link {"url":"<?php echo esc_url( loopin_contact( 'linkedin' ) ); ?>","service":"linkedin","label":"Loopin Marketing on LinkedIn"} /-->

<!-- wp:social-link {"url":"<?php echo esc_url( loopin_contact( 'whatsapp' ) ); ?>","service":"whatsapp","label":"Chat with Loopin Marketing on WhatsApp"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"loopin-thanks__card"} -->
<div class="wp-block-column loopin-thanks__card"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Explore Our Services</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/services/">View Services →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"loopin-thanks__card"} -->
<div class="wp-block-column loopin-thanks__card"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Explore More</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/">Back to Home →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
