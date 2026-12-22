<?php
/**
 * Loopin Marketing contact details, in one place.
 * The footer, the Contact page and the enquiry emails all read from here.
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Business contact details.
 *
 * @return array{email: string, phone: string, phone_link: string, website: string, instagram: string, instagram_handle: string, linkedin: string, linkedin_name: string}
 */
function loopin_contact_details() {
	return array(
		'email'            => 'hello@loopinmarketing.com',
		'phone'            => '+91 93617 35234',
		'phone_link'       => '+919361735234',
		'address'          => '5/6, Bharathi Salai, Andavar Nagar, Ramapuram, Chennai 600089',
		'maps'             => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( '5/6, Bharathi Salai, Andavar Nagar, Ramapuram, Chennai 600089' ),
		'website'          => 'loopinmarketing.com',
		'instagram'        => 'https://www.instagram.com/loopin.marketing/',
		'instagram_handle' => '@loopin.marketing',
		'linkedin'         => 'https://www.linkedin.com/company/loopin-marketing/',
		'linkedin_name'    => 'Loopin Marketing',
		'whatsapp'         => 'https://wa.me/919361735234',
		'whatsapp_label'   => 'Chat on WhatsApp',
		'whatsapp_message' => 'Hi Loopin Marketing, I found you on your website and would like to know more about your services.',
	);
}

/**
 * One contact detail, e.g. loopin_contact( 'email' ).
 *
 * @param string $key Detail name.
 * @return string
 */
function loopin_contact( $key ) {
	$details = loopin_contact_details();
	return isset( $details[ $key ] ) ? $details[ $key ] : '';
}
