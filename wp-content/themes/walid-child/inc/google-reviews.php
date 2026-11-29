<?php
/**
 * Google Places reviews for branch pages.
 *
 * Fetches up to 5 reviews + the overall rating for a branch's Google Place ID, cached in a
 * transient (Google's terms disallow long-term storage; we cache short-term for speed/quota).
 *
 * Requires an API key defined in wp-config.php:
 *     define( 'WALID_GOOGLE_PLACES_KEY', 'your-key' );
 *
 * Degrades gracefully: no key or no Place ID -> returns empty, and the branch template falls
 * back to curated CPT reviews, then to the "read on Google" state.
 *
 * @package walid
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is the Google Places integration configured?
 *
 * @return bool
 */
function walid_google_key() {
	return defined( 'WALID_GOOGLE_PLACES_KEY' ) && WALID_GOOGLE_PLACES_KEY ? WALID_GOOGLE_PLACES_KEY : '';
}

/**
 * Fetch rating + reviews for a Place ID (cached 12h). Uses the Places API (new) Place Details.
 *
 * @param string $place_id Google Place ID.
 * @return array{rating:float,total:int,url:string,reviews:array<int,array{author:string,rating:int,text:string,time:string,url:string}>}|null
 */
function walid_google_reviews( $place_id ) {
	/*
	 * Test hook only: a fixture Places API body for this Place ID, parsed and returned without
	 * calling Google or caching. Production never sets this filter.
	 */
	$fixture = apply_filters( 'walid_google_place_fixture', null, $place_id );
	if ( is_array( $fixture ) ) {
		return walid_parse_google_place( $fixture );
	}

	$key = walid_google_key();
	if ( ! $key || ! $place_id ) {
		return null;
	}

	$cache_key = 'walid_gr_' . md5( $place_id );
	$cached    = get_transient( $cache_key );
	if ( false !== $cached ) {
		return $cached ? $cached : null;
	}

	$endpoint = 'https://places.googleapis.com/v1/places/' . rawurlencode( $place_id );
	$response = wp_remote_get(
		$endpoint,
		array(
			'timeout' => 8,
			'headers' => array(
				'X-Goog-Api-Key'   => $key,
				'X-Goog-FieldMask' => 'rating,userRatingCount,googleMapsUri,reviews',
			),
		)
	);

	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		// Cache the failure briefly so a bad key/quota doesn't hammer the API on every view.
		set_transient( $cache_key, array(), HOUR_IN_SECONDS );
		return null;
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $body ) ) {
		set_transient( $cache_key, array(), HOUR_IN_SECONDS );
		return null;
	}

	$data = walid_parse_google_place( $body );

	set_transient( $cache_key, $data, 12 * HOUR_IN_SECONDS );
	return $data;
}

/**
 * Keep a URI only when it is an https URL.
 *
 * @param mixed $uri Value from the API.
 * @return string Sanitised URL or ''.
 */
function walid_https_or_empty( $uri ) {
	if ( ! is_string( $uri ) || '' === $uri ) {
		return '';
	}
	$scheme = wp_parse_url( $uri, PHP_URL_SCHEME );
	return ( 'https' === strtolower( (string) $scheme ) ) ? esc_url_raw( $uri, array( 'https' ) ) : '';
}

/**
 * Turn a Places API (New) Place Details body into the data the branch template renders.
 * Keeps the author attribution Google requires (name, photo, profile link) and the link to each
 * review on Google Maps. Reviewer photos are referenced by Google's URL only, never stored.
 *
 * @param array $body Decoded JSON body.
 * @return array{rating:float,total:int,url:string,reviews:array<int,array{author:string,author_uri:string,photo:string,rating:int,text:string,time:string,url:string,translated:bool}>}
 */
function walid_parse_google_place( array $body ) {
	$reviews = array();
	foreach ( (array) ( $body['reviews'] ?? array() ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$author    = isset( $r['authorAttribution'] ) && is_array( $r['authorAttribution'] ) ? $r['authorAttribution'] : array();
		$text_lang = isset( $r['text']['languageCode'] ) ? (string) $r['text']['languageCode'] : '';
		$orig_lang = isset( $r['originalText']['languageCode'] ) ? (string) $r['originalText']['languageCode'] : '';
		$reviews[] = array(
			'author'     => isset( $author['displayName'] ) ? sanitize_text_field( $author['displayName'] ) : '',
			'author_uri' => walid_https_or_empty( $author['uri'] ?? '' ),
			'photo'      => walid_https_or_empty( $author['photoUri'] ?? '' ),
			'rating'     => isset( $r['rating'] ) ? max( 1, min( 5, (int) $r['rating'] ) ) : 5,
			'text'       => isset( $r['text']['text'] ) ? sanitize_textarea_field( $r['text']['text'] ) : '',
			'time'       => isset( $r['relativePublishTimeDescription'] ) ? sanitize_text_field( $r['relativePublishTimeDescription'] ) : '',
			'url'        => walid_https_or_empty( $r['googleMapsUri'] ?? '' ),
			'translated' => ( '' !== $text_lang && '' !== $orig_lang && strtolower( $text_lang ) !== strtolower( $orig_lang ) ),
		);
	}

	return array(
		'rating'  => isset( $body['rating'] ) ? (float) $body['rating'] : 0,
		'total'   => isset( $body['userRatingCount'] ) ? (int) $body['userRatingCount'] : 0,
		'url'     => walid_https_or_empty( $body['googleMapsUri'] ?? '' ),
		'reviews' => $reviews,
	);
}

/**
 * Clear all cached Google review data (e.g. after changing keys). Admin bar action or WP-CLI:
 *   wp eval 'walid_flush_google_reviews();'
 */
function walid_flush_google_reviews() {
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_walid_gr_%' OR option_name LIKE '_transient_timeout_walid_gr_%'" );
}
