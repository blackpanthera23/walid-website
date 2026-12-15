<?php
/**
 * Front-end asset trimming: drop plugin CSS/JS that loads site-wide but is never rendered.
 *
 * @package walid
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dequeue unused third-party assets on the public front end.
 *
 * - LatePoint booking widget (~938 KB CSS+JS): not rendered on any page, the site routes
 *   bookings through WhatsApp. If the owner later enables a LatePoint widget, remove these
 *   three dequeues.
 * - Spectra blocks (~400 KB inline utility CSS + token/extension styles): no page renders a
 *   spectra-* class.
 * - Astra Google Fonts: the child theme self-hosts Fraunces/Inter via walid-fonts, so the
 *   remote Google request is dead weight (and was blocked by the cookie banner anyway).
 *
 * Runs late on wp_enqueue_scripts so the plugins have registered their handles first.
 */
function walid_dequeue_unused_plugin_assets() {
	// LatePoint booking widget.
	wp_dequeue_script( 'latepoint-vendor-front' );
	wp_dequeue_script( 'latepoint-main-front' );
	wp_dequeue_style( 'latepoint-main-front' );

	// Spectra block library.
	wp_dequeue_style( 'spectra-gs-utility-classes' );
	wp_dequeue_style( 'spectra-style-guide-tokens' );
	wp_dequeue_style( 'spectra-component-tokens' );
	wp_dequeue_style( 'spectra-blocks-extensions-display-conditions' );
	wp_dequeue_style( 'spectra-blocks-extensions-responsive-conditions' );
	wp_dequeue_style( 'spectra-blocks-extensions-responsive-controls' );

	// Astra Google Fonts (theme self-hosts its fonts).
	wp_dequeue_style( 'astra-google-fonts' );
}
add_action( 'wp_enqueue_scripts', 'walid_dequeue_unused_plugin_assets', 100 );
