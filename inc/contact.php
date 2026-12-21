<?php
/**
 * Contact form: [loopin_contact_form]
 * Shows the enquiry form, checks what was typed, saves it under Enquiries and
 * emails it to the address in Settings -> General -> "Enquiry emails go to".
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Budget choices (client to confirm).
 *
 * @return string[]
 */
function loopin_budget_options() {
	return array(
		'Under ₹25,000 / month',
		'₹25,000 to ₹50,000 / month',
		'₹50,000 to ₹1,00,000 / month',
		'₹1,00,000 to ₹3,00,000 / month',
		'Above ₹3,00,000 / month',
	);
}

/**
 * How a price plan is named in the contact form, e.g. "Foundation (₹6,999/month)".
 * The plan buttons on service pages send this same name to the Contact page.
 *
 * @param array $plan One plan from loopin_service_details().
 * @return string
 */
function loopin_plan_label( $plan ) {
	if ( isset( $plan['enquiry'] ) ) {
		return $plan['enquiry'];
	}
	$price  = isset( $plan['price'] ) ? $plan['price'] : '';
	$period = isset( $plan['period'] ) ? $plan['period'] : '';
	return $plan['name'] . ( '' !== $price ? ' (' . $price . $period . ')' : '' );
}

/**
 * Budget choices for each service: its price plans, or the general ranges for a
 * service that has no plans yet.
 *
 * @return array<string, array{url: string, plans: bool, options: string[]}>
 */
function loopin_plan_options() {
	static $options = null;
	if ( null !== $options ) {
		return $options;
	}
	require_once get_theme_file_path( 'inc/service-details.php' );
	$details = loopin_service_details();
	$options = array();
	foreach ( loopin_services() as $slug => $service ) {
		$labels = array();
		if ( ! empty( $details[ $slug ]['plans'] ) ) {
			foreach ( $details[ $slug ]['plans'] as $plan ) {
				$labels[] = loopin_plan_label( $plan );
			}
		}
		$options[ $service['name'] ] = array(
			'url'     => loopin_service_url( $slug ),
			'plans'   => ! empty( $labels ),
			'options' => $labels ? $labels : loopin_budget_options(),
		);
	}
	return $options;
}

/**
 * Phone country codes offered in the form.
 *
 * @return array<string, string>
 */
function loopin_phone_codes() {
	return array(
		'+91'  => '+91 India',
		'+971' => '+971 UAE',
		'+65'  => '+65 Singapore',
		'+1'   => '+1 USA / Canada',
		'+44'  => '+44 UK',
		'+61'  => '+61 Australia',
	);
}

/**
 * Address that receives enquiry emails.
 *
 * @return string
 */
function loopin_enquiry_recipient() {
	$email = get_option( 'loopin_enquiry_email', '' );
	return is_email( $email ) ? $email : loopin_contact( 'email' );
}

/**
 * "Enquiry emails go to" box in Settings -> General.
 */
function loopin_enquiry_setting() {
	register_setting(
		'general',
		'loopin_enquiry_email',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_email',
			'default'           => loopin_contact( 'email' ),
		)
	);
	add_settings_field(
		'loopin_enquiry_email',
		__( 'Enquiry emails go to', 'loopin' ),
		static function () {
			printf(
				'<input type="email" class="regular-text" name="loopin_enquiry_email" id="loopin_enquiry_email" value="%s"><p class="description">%s</p>',
				esc_attr( loopin_enquiry_recipient() ),
				esc_html__( 'Contact form messages are sent here and also saved under Enquiries.', 'loopin' )
			);
		},
		'general',
		'default',
		array( 'label_for' => 'loopin_enquiry_email' )
	);
}
add_action( 'admin_init', 'loopin_enquiry_setting' );

/**
 * The form.
 *
 * @return string
 */
function loopin_contact_form_shortcode() {
	wp_enqueue_script(
		'loopin-contact',
		get_theme_file_uri( 'assets/js/contact.js' ),
		array(),
		LOOPIN_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Result of a form sent without JavaScript (page reloads with ?enquiry=...).
	$status = isset( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$notice = '';
	if ( 'sent' === $status ) {
		$notice = '<p class="loopin-form__notice is-success" role="status">' . esc_html__( 'Thank you. Your message has been sent. We reply within one business day.', 'loopin' ) . '</p>';
	} elseif ( 'error' === $status ) {
		$notice = '<p class="loopin-form__notice is-error" role="alert">' . esc_html__( 'Sorry, something was missing or went wrong. Please check the form and try again.', 'loopin' ) . '</p>';
	}

	$privacy = home_url( '/privacy-policy/' );
	$started = time();

	ob_start();
	?>
<form class="loopin-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
	<input type="hidden" name="action" value="loopin_enquiry">
	<input type="hidden" name="loopin_started" value="<?php echo esc_attr( $started . '.' . wp_hash( 'loopin' . $started ) ); ?>">
	<input type="hidden" name="loopin_page" value="<?php echo esc_url( get_permalink() ); ?>">

	<p class="loopin-form__hint"><?php esc_html_e( 'All fields are required unless marked optional.', 'loopin' ); ?></p>

	<div class="loopin-form__grid">
		<p class="loopin-field">
			<label for="loopin-name"><?php esc_html_e( 'Name', 'loopin' ); ?></label>
			<input id="loopin-name" name="loopin_name" type="text" autocomplete="name" maxlength="100" placeholder="Your full name" required>
		</p>

		<p class="loopin-field">
			<label for="loopin-email"><?php esc_html_e( 'Email', 'loopin' ); ?></label>
			<input id="loopin-email" name="loopin_email" type="email" autocomplete="email" maxlength="150" placeholder="you@company.com" required>
		</p>

		<div class="loopin-field">
			<label for="loopin-phone"><?php esc_html_e( 'Phone', 'loopin' ); ?></label>
			<div class="loopin-field__phone">
				<select name="loopin_phone_code" aria-label="<?php esc_attr_e( 'Country code', 'loopin' ); ?>">
					<?php foreach ( loopin_phone_codes() as $code => $label ) : // Shows just the code, e.g. +91. ?>
						<option value="<?php echo esc_attr( $code ); ?>" title="<?php echo esc_attr( $label ); ?>"><?php echo esc_html( $code ); ?></option>
					<?php endforeach; ?>
				</select>
				<input id="loopin-phone" name="loopin_phone" type="tel" autocomplete="tel-national" inputmode="tel" maxlength="20" placeholder="98765 43210" required>
			</div>
		</div>

		<p class="loopin-field">
			<label for="loopin-company"><?php esc_html_e( 'Company name', 'loopin' ); ?> <span class="loopin-optional">(<?php esc_html_e( 'optional', 'loopin' ); ?>)</span></label>
			<input id="loopin-company" name="loopin_company" type="text" autocomplete="organization" maxlength="120" placeholder="Your company">
		</p>

		<p class="loopin-field">
			<label for="loopin-service"><?php esc_html_e( 'Service', 'loopin' ); ?></label>
			<select id="loopin-service" name="loopin_service" required>
				<option value=""><?php esc_html_e( 'Select a service', 'loopin' ); ?></option>
				<?php foreach ( loopin_services() as $service ) : ?>
					<option value="<?php echo esc_attr( $service['name'] ); ?>"><?php echo esc_html( $service['name'] ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>

		<p class="loopin-field">
			<label for="loopin-budget"><?php esc_html_e( 'Budget range', 'loopin' ); ?> <span class="loopin-optional">(<?php esc_html_e( 'optional', 'loopin' ); ?>)</span></label>
			<?php // The script swaps these for the chosen service's plans; without it the general ranges show. ?>
			<select id="loopin-budget" name="loopin_budget" data-plans="<?php echo esc_attr( wp_json_encode( loopin_plan_options() ) ); ?>">
				<option value=""><?php esc_html_e( 'Select a range', 'loopin' ); ?></option>
				<?php foreach ( loopin_budget_options() as $budget ) : ?>
					<option value="<?php echo esc_attr( $budget ); ?>"><?php echo esc_html( $budget ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>

		<p class="loopin-field--full loopin-form__chosen" data-loopin-chosen hidden></p>

		<p class="loopin-field loopin-field--full">
			<label for="loopin-message"><?php esc_html_e( 'Message', 'loopin' ); ?></label>
			<textarea id="loopin-message" name="loopin_message" rows="5" maxlength="2000" placeholder="Briefly describe your goals, timeline, and current channels..." required></textarea>
			<span class="loopin-field__count" aria-live="polite"><span data-loopin-count>0</span> / 2000</span>
		</p>

		<p class="loopin-field loopin-field--hp" aria-hidden="true">
			<label for="loopin-website">Website</label>
			<input id="loopin-website" name="loopin_website" type="text" tabindex="-1" autocomplete="off">
		</p>

		<p class="loopin-field loopin-field--full loopin-field--check">
			<input id="loopin-consent" name="loopin_consent" type="checkbox" value="1" required>
			<label for="loopin-consent">
				<?php
				printf(
					/* translators: %s: link to the Privacy Policy. */
					esc_html__( 'I agree to the %s.', 'loopin' ),
					'<a href="' . esc_url( $privacy ) . '">' . esc_html__( 'Privacy Policy', 'loopin' ) . '</a>'
				);
				?>
			</label>
		</p>
	</div>

	<div class="loopin-form__footer">
		<button type="submit" class="wp-element-button loopin-form__submit"><?php esc_html_e( 'Send Enquiry →', 'loopin' ); ?></button>
		<div class="loopin-form__result" aria-live="polite"><?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div>
</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'loopin_contact_form', 'loopin_contact_form_shortcode' );

/**
 * Check, save and email an enquiry. Answers with JSON when sent by the page's
 * script, otherwise sends the visitor back to the Contact page.
 */
function loopin_handle_enquiry() {
	// phpcs:disable WordPress.Security.NonceVerification -- public form; protected by honeypot, timing and rate limit.
	$wants_json = isset( $_SERVER['HTTP_ACCEPT'] ) && false !== strpos( sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT'] ) ), 'application/json' );
	$back       = isset( $_POST['loopin_page'] ) ? esc_url_raw( wp_unslash( $_POST['loopin_page'] ) ) : home_url( '/contact/' );
	$back       = wp_validate_redirect( $back, home_url( '/contact/' ) );

	$fail = static function ( $message, $errors = array() ) use ( $wants_json, $back ) {
		if ( $wants_json ) {
			wp_send_json_error(
				array(
					'message' => $message,
					'errors'  => $errors,
				),
				400
			);
		}
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $back ) . '#contact-form' );
		exit;
	};

	$field = static function ( $key, $max ) {
		$value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
		return mb_substr( $value, 0, $max );
	};

	// Spam checks: hidden field must be empty, form must take at least 3 seconds.
	if ( '' !== $field( 'loopin_website', 200 ) ) {
		$fail( __( 'Your message could not be sent.', 'loopin' ) );
	}
	$started = explode( '.', $field( 'loopin_started', 80 ) );
	if ( 2 !== count( $started ) || ! hash_equals( wp_hash( 'loopin' . $started[0] ), $started[1] ) || ( time() - (int) $started[0] ) < 3 ) {
		$fail( __( 'Please wait a moment and try again.', 'loopin' ) );
	}

	// At most 5 enquiries an hour from one connection.
	$ip_key = 'loopin_enq_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		$fail( sprintf( /* translators: %s: email address. */ __( 'Too many messages. Please email us directly at %s.', 'loopin' ), loopin_contact( 'email' ) ) );
	}

	$data = array(
		'name'    => $field( 'loopin_name', 100 ),
		'email'   => sanitize_email( $field( 'loopin_email', 150 ) ),
		'code'    => $field( 'loopin_phone_code', 5 ),
		'phone'   => preg_replace( '/[^0-9 +()-]/', '', $field( 'loopin_phone', 20 ) ),
		'company' => $field( 'loopin_company', 120 ),
		'service' => $field( 'loopin_service', 60 ),
		'budget'  => $field( 'loopin_budget', 100 ),
		'message' => isset( $_POST['loopin_message'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['loopin_message'] ) ), 0, 2000 ) : '',
		'consent' => ! empty( $_POST['loopin_consent'] ),
	);
	// phpcs:enable

	$services = wp_list_pluck( loopin_services(), 'name' );
	$errors   = array();
	if ( '' === $data['name'] ) {
		$errors['loopin_name'] = __( 'Please enter your name.', 'loopin' );
	}
	if ( ! is_email( $data['email'] ) ) {
		$errors['loopin_email'] = __( 'Please enter a valid email address.', 'loopin' );
	}
	if ( strlen( preg_replace( '/\D/', '', $data['phone'] ) ) < 7 ) {
		$errors['loopin_phone'] = __( 'Please enter a valid phone number.', 'loopin' );
	}
	if ( ! array_key_exists( $data['code'], loopin_phone_codes() ) ) {
		$data['code'] = '+91';
	}
	if ( ! in_array( $data['service'], $services, true ) ) {
		$errors['loopin_service'] = __( 'Please choose a service.', 'loopin' );
	}
	$plan_options = loopin_plan_options();
	$budgets      = loopin_budget_options();
	if ( isset( $plan_options[ $data['service'] ] ) ) {
		$budgets = array_merge( $budgets, $plan_options[ $data['service'] ]['options'] );
	}
	if ( '' !== $data['budget'] && ! in_array( $data['budget'], $budgets, true ) ) {
		$data['budget'] = '';
	}
	if ( mb_strlen( trim( $data['message'] ) ) < 10 ) {
		$errors['loopin_message'] = __( 'Please tell us a little more (at least 10 characters).', 'loopin' );
	}
	if ( ! $data['consent'] ) {
		$errors['loopin_consent'] = __( 'Please agree to the Privacy Policy.', 'loopin' );
	}
	if ( $errors ) {
		$fail( __( 'Please check the highlighted fields.', 'loopin' ), $errors );
	}

	$phone = trim( $data['code'] . ' ' . $data['phone'] );

	// 1. Save it under Enquiries ("private" = new / unread).
	$enquiry_id = wp_insert_post(
		array(
			'post_type'   => 'loopin_enquiry',
			'post_status' => 'private',
			'post_title'  => sprintf( '%s | %s', $data['name'], $data['service'] ),
			'meta_input'  => array(
				'_loopin_name'    => $data['name'],
				'_loopin_email'   => $data['email'],
				'_loopin_phone'   => $phone,
				'_loopin_company' => $data['company'],
				'_loopin_service' => $data['service'],
				'_loopin_budget'  => $data['budget'],
				'_loopin_message' => $data['message'],
				'_loopin_page'    => $back,
			),
		),
		true
	);
	if ( is_wp_error( $enquiry_id ) ) {
		$fail( sprintf( /* translators: %s: email address. */ __( 'Sorry, your message could not be saved. Please email %s.', 'loopin' ), loopin_contact( 'email' ) ) );
	}
	set_transient( $ip_key, $count + 1, HOUR_IN_SECONDS );

	// 2. Email it. Replying to the email answers the visitor directly.
	$lines = array(
		'New enquiry from the Loopin Marketing website',
		'',
		'Name:     ' . $data['name'],
		'Email:    ' . $data['email'],
		'Phone:    ' . $phone,
		'Company:  ' . ( $data['company'] ? $data['company'] : 'Not given' ),
		'Service:  ' . $data['service'],
		'Budget:   ' . ( $data['budget'] ? $data['budget'] : 'Not given' ),
		'',
		'Message:',
		$data['message'],
		'',
		'Saved in WordPress: ' . admin_url( 'post.php?post=' . $enquiry_id . '&action=edit' ),
	);
	wp_mail(
		loopin_enquiry_recipient(),
		sprintf( 'New enquiry: %s | %s', $data['name'], $data['service'] ),
		implode( "\n", $lines ),
		array( 'Reply-To: ' . $data['email'] )
	);

	// 3. Show the Thank You page (falls back to the form page if it is missing).
	$thanks = get_page_by_path( 'thank-you' ) ? home_url( '/thank-you/' ) : add_query_arg( 'enquiry', 'sent', $back ) . '#contact-form';
	if ( $wants_json ) {
		wp_send_json_success(
			array(
				'message'  => __( 'Thank you. Your message has been sent. We reply within one business day.', 'loopin' ),
				'redirect' => $thanks,
			)
		);
	}
	wp_safe_redirect( $thanks );
	exit;
}
add_action( 'admin_post_nopriv_loopin_enquiry', 'loopin_handle_enquiry' );
add_action( 'admin_post_loopin_enquiry', 'loopin_handle_enquiry' );
