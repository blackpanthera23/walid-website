<?php
/**
 * SEO + schema for Poliklinik Walid.
 *
 * Branch pages are the local-search engine, so they emit MedicalClinic JSON-LD built from CPT
 * fields. SureRank handles titles/meta/sitemap on the live site; this adds the structured data it
 * does not and overrides the front-page title/description.
 *
 * @package walid
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Emit MedicalClinic / LocalBusiness JSON-LD on single Branch pages.
 * Only outputs fields that exist, so an unfinished branch stays valid.
 */
function walid_branch_schema() {
	if ( ! is_singular( 'branch' ) ) {
		return;
	}

	$id      = get_the_ID();
	$address = get_field( 'branch_address', $id );
	$phone   = get_field( 'branch_phone', $id );
	$hours   = get_field( 'branch_hours', $id );

	$data = array(
		'@context' => 'https://schema.org',
		'@type'    => 'MedicalClinic',
		'name'     => wp_strip_all_tags( get_the_title( $id ) ),
		'url'      => get_permalink( $id ),
		'parentOrganization' => array(
			'@type' => 'Organization',
			'name'  => 'Walid Healthcare Group Sdn. Bhd.',
		),
	);

	if ( $address ) {
		$data['address'] = array(
			'@type'         => 'PostalAddress',
			'streetAddress' => wp_strip_all_tags( $address ),
			'addressCountry' => 'MY',
		);
	}
	if ( $phone ) {
		$data['telephone'] = wp_strip_all_tags( $phone );
	}
	if ( $hours && is_array( $hours ) ) {
		$spec = array();
		foreach ( $hours as $row ) {
			if ( ! empty( $row['day'] ) && ! empty( $row['time'] ) ) {
				$spec[] = array(
					'@type'  => 'OpeningHoursSpecification',
					'dayOfWeek' => wp_strip_all_tags( $row['day'] ),
					'description' => wp_strip_all_tags( $row['time'] ),
				);
			}
		}
		if ( $spec ) {
			$data['openingHoursSpecification'] = $spec;
		}
	}

	echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'walid_branch_schema' );

/**
 * Organization + aggregate rating on the front page (the 4.9 / 1,098 proof).
 * Marked owner-confirmed; keep in sync with real figures before launch.
 */
function walid_org_schema() {
	if ( ! is_front_page() ) {
		return;
	}
	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'MedicalOrganization',
		'name'        => 'Poliklinik Walid',
		'legalName'   => 'Walid Healthcare Group Sdn. Bhd.',
		'url'         => home_url( '/' ),
		'sameAs'      => wp_list_pluck( walid_social_links(), 'url' ),
		'aggregateRating' => array(
			'@type'       => 'AggregateRating',
			'ratingValue' => walid_stats()['rating'],
			'reviewCount' => str_replace( ',', '', walid_stats()['reviews'] ),
		),
	);
	echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'walid_org_schema' );

/**
 * Accessibility: a skip link to the main content.
 */
function walid_skip_link() {
	echo '<a class="walid-skip-link screen-reader-text" href="#primary">' . esc_html__( 'Skip to content', 'walid' ) . '</a>';
}
add_action( 'wp_body_open', 'walid_skip_link' );

/**
 * Front-page SEO title and description.
 *
 * On the live site meta comes from SureRank: without this the home title falls back to
 * "<page title> - DrWalid" and the description is auto-pulled from the emergency notice at the
 * top of the page content. Filter both while SureRank renders the front page; core title parts
 * cover a stack where SureRank is absent.
 */
function walid_front_page_seo_title() {
	return __( "Poliklinik Walid | Minor Surgery, Aesthetics & Women's Health", 'walid' );
}

function walid_front_page_seo_description() {
	return __( 'Surgeon-led day-care minor surgery, aesthetics and women\'s health, with general practice across our branch network. Book via WhatsApp.', 'walid' );
}

function walid_filter_front_page_title( $title ) {
	return is_front_page() ? walid_front_page_seo_title() : $title;
}
add_filter( 'surerank_final_title', 'walid_filter_front_page_title', 20 );

function walid_filter_front_page_meta( $meta_data ) {
	if ( is_front_page() && is_array( $meta_data ) ) {
		$description                       = walid_front_page_seo_description();
		$meta_data['page_description']     = $description;
		$meta_data['facebook_description'] = $description;
		$meta_data['twitter_description']  = $description;
	}
	return $meta_data;
}
add_filter( 'surerank_set_meta', 'walid_filter_front_page_meta', 20 );

function walid_filter_front_page_title_parts( $parts ) {
	if ( is_front_page() ) {
		$parts['title'] = walid_front_page_seo_title();
		unset( $parts['tagline'], $parts['site'] );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'walid_filter_front_page_title_parts' );
