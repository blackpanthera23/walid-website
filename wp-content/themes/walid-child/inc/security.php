<?php
/**
 * Baseline HTTP security headers for front-end responses.
 *
 * @package walid
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Send conservative security headers on public pages.
 *
 * HSTS is only sent over HTTPS so local/dev HTTP is unaffected. No CSP here: the site relies
 * on inline scripts/styles from plugins (SureCookie, Jetpack stats, latepoint leftovers), so a
 * CSP needs its own audit before it can ship without breaking the front end.
 */
function walid_security_headers() {
	if ( is_admin() || headers_sent() ) {
		return;
	}

	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );

	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
}
add_action( 'template_redirect', 'walid_security_headers' );
