<?php
/**
 * Contact form handler (template-parts/flexible/contact-form.php).
 *
 * Posts to admin-post.php, checks a nonce and a honeypot, validates, and
 * sends with wp_mail() to the Site Settings recipient (or the admin email).
 * The result is kept in a short-lived transient named by a token in the
 * redirect URL, so the page shows errors and keeps what was typed.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Fields the form accepts.
 *
 * @return string[]
 */
function sdbx_contact_form_fields() {
	return array( 'name', 'subject', 'phone', 'message' );
}

/**
 * Handle a submission.
 */
function sdbx_contact_form_handle() {
	$return = isset( $_POST['sdbx_return'] ) ? wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['sdbx_return'] ) ), home_url( '/' ) ) : home_url( '/' );

	$nonce = isset( $_POST['sdbx_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['sdbx_contact_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'sdbx_contact' ) ) {
		sdbx_contact_form_redirect( $return, 'error', array(), array(), __( 'Your session expired. Please try again.', 'sdbx-theme' ) );
	}

	// Honeypot: bots fill every field. Pretend it worked.
	if ( ! empty( $_POST['website'] ) ) {
		sdbx_contact_form_redirect( $return, 'sent' );
	}

	$values = array();
	foreach ( sdbx_contact_form_fields() as $field ) {
		$raw              = isset( $_POST[ $field ] ) ? wp_unslash( $_POST[ $field ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised below.
		$values[ $field ] = 'message' === $field ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
	}

	$errors = array();
	if ( '' === $values['name'] ) {
		$errors['name'] = __( 'Enter your full name.', 'sdbx-theme' );
	}
	if ( '' === $values['subject'] ) {
		$errors['subject'] = __( 'Enter a subject.', 'sdbx-theme' );
	}
	if ( strlen( preg_replace( '/\D/', '', $values['phone'] ) ) < 7 ) {
		$errors['phone'] = __( 'Enter a phone number we can reach you on.', 'sdbx-theme' );
	}
	if ( '' === $values['message'] ) {
		$errors['message'] = __( 'Enter a message.', 'sdbx-theme' );
	}

	if ( $errors ) {
		sdbx_contact_form_redirect( $return, 'error', $values, $errors, __( 'Please correct the fields marked below.', 'sdbx-theme' ) );
	}

	$to = sanitize_email( (string) sdbx_option( 'contact_email', '' ) );
	$to = is_email( $to ) ? $to : get_option( 'admin_email' );

	$body = sprintf(
		"%s: %s\n%s: %s\n%s: %s\n\n%s",
		__( 'Name', 'sdbx-theme' ),
		$values['name'],
		__( 'Phone', 'sdbx-theme' ),
		$values['phone'],
		__( 'Subject', 'sdbx-theme' ),
		$values['subject'],
		$values['message']
	);

	/* translators: 1: site name, 2: subject. */
	$subject = sprintf( __( '[%1$s] Contact form: %2$s', 'sdbx-theme' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $values['subject'] );

	if ( ! wp_mail( $to, $subject, $body ) ) {
		sdbx_contact_form_redirect( $return, 'error', $values, array(), __( 'Sorry, your message could not be sent. Please try again or call us.', 'sdbx-theme' ) );
	}

	sdbx_contact_form_redirect( $return, 'sent' );
}
add_action( 'admin_post_sdbx_contact', 'sdbx_contact_form_handle' );
add_action( 'admin_post_nopriv_sdbx_contact', 'sdbx_contact_form_handle' );

/**
 * Store the result and go back to the form.
 *
 * @param string $url     Return URL (may include a #fragment).
 * @param string $state   'sent' or 'error'.
 * @param array  $values  Submitted values.
 * @param array  $errors  Field errors.
 * @param string $message Summary message.
 */
function sdbx_contact_form_redirect( $url, $state, $values = array(), $errors = array(), $message = '' ) {
	$token = wp_generate_password( 20, false );
	set_transient(
		'sdbx_contact_' . $token,
		array(
			'state'   => $state,
			'values'  => $values,
			'errors'  => $errors,
			'message' => $message,
		),
		10 * MINUTE_IN_SECONDS
	);

	$parts    = explode( '#', $url, 2 );
	$redirect = add_query_arg( 'sdbx_form', $token, $parts[0] ) . ( isset( $parts[1] ) ? '#' . $parts[1] : '' );

	wp_safe_redirect( $redirect, 303 );
	exit;
}

/**
 * Result of the last submission for this visitor, if any.
 *
 * @return array{state:string,values:array,errors:array,message:string}
 */
function sdbx_contact_form_status() {
	static $status = null;

	if ( null !== $status ) {
		return $status;
	}

	$status = array(
		'state'   => '',
		'values'  => array(),
		'errors'  => array(),
		'message' => '',
	);

	$token = isset( $_GET['sdbx_form'] ) ? sanitize_key( wp_unslash( $_GET['sdbx_form'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only lookup by random token.
	if ( '' !== $token ) {
		$stored = get_transient( 'sdbx_contact_' . $token );
		if ( is_array( $stored ) ) {
			$status = array_merge( $status, $stored );
		}
	}

	return $status;
}

/**
 * Keep result pages out of search engines.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function sdbx_contact_form_robots( $robots ) {
	if ( isset( $_GET['sdbx_form'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$robots['noindex'] = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'sdbx_contact_form_robots' );
