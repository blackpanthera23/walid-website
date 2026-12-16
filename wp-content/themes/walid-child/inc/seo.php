<?php
/**
 * SEO, AEO and GEO for Poliklinik Walid.
 *
 * SureRank handles titles/meta/sitemap on the live site; this file adds what it does not:
 * - structured data (MedicalOrganization, Physician, MedicalClinic, Service, MedicalProcedure)
 * - keyword-led titles and meta descriptions for every page type via SureRank filters
 * - an llms.txt file and an explicit AI-crawler policy in robots.txt
 * - an admin warning when WordPress is set to discourage search engines (noindex)
 *
 * @package walid
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stable @id for the organisation node, referenced by doctors, services and branches.
 * Matches SureRank's own Organization @id so the two JSON-LD blocks describe one entity.
 *
 * @return string
 */
function walid_org_id() {
	return trailingslashit( home_url( '/' ) ) . '#organization';
}

/**
 * Print a JSON-LD script tag.
 *
 * @param array $data Schema graph.
 * @return void
 */
function walid_print_json_ld( $data ) {
	echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

/**
 * Decode entities and collapse whitespace for schema and plain-text output.
 *
 * @param string $text Raw text or HTML.
 * @return string
 */
function walid_plain_text( $text ) {
	$text = html_entity_decode( wp_strip_all_tags( strip_shortcodes( (string) $text ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return trim( preg_replace( '/\s+/', ' ', $text ) );
}

/**
 * Social profile URLs for sameAs. Drops non-profile links (e.g. a Google search query URL).
 *
 * @return string[]
 */
function walid_same_as() {
	$urls = array();
	foreach ( walid_social_links() as $s ) {
		if ( ! empty( $s['url'] ) && false === strpos( $s['url'], 'google.com/search' ) ) {
			$urls[] = $s['url'];
		}
	}
	if ( function_exists( 'walid_youtube_channel_url' ) ) {
		$yt = walid_youtube_channel_url();
		if ( $yt && ! in_array( $yt, $urls, true ) ) {
			$urls[] = $yt;
		}
	}
	return array_values( array_unique( $urls ) );
}

/**
 * States served, derived from published branch addresses.
 *
 * @return array<int,array{@type:string,name:string}>
 */
function walid_area_served() {
	$branches = get_posts(
		array(
			'post_type'      => 'branch',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'fields'         => 'ids',
		)
	);
	if ( ! $branches ) {
		return array();
	}
	$states = array(
		'Selangor'         => 'Selangor',
		'Pulau Pinang'     => 'Pulau Pinang',
		'Penang'           => 'Pulau Pinang',
		'Perak'            => 'Perak',
		'Kedah'            => 'Kedah',
		'Kuala Lumpur'     => 'Kuala Lumpur',
		'Johor'            => 'Johor',
		'Melaka'           => 'Melaka',
		'Malacca'          => 'Melaka',
		'Negeri Sembilan'  => 'Negeri Sembilan',
		'Pahang'           => 'Pahang',
		'Terengganu'       => 'Terengganu',
		'Kelantan'         => 'Kelantan',
		'Perlis'           => 'Perlis',
		'Sabah'            => 'Sabah',
		'Sarawak'          => 'Sarawak',
		'Putrajaya'        => 'Putrajaya',
		'Labuan'           => 'Labuan',
	);
	$found = array();
	foreach ( $branches as $bid ) {
		$address = (string) get_field( 'branch_address', $bid );
		if ( '' === $address ) {
			continue;
		}
		foreach ( $states as $needle => $canonical ) {
			if ( false !== stripos( $address, $needle ) ) {
				$found[ $canonical ] = true;
			}
		}
	}
	$out = array();
	foreach ( array_keys( $found ) as $name ) {
		$out[] = array(
			'@type' => 'State',
			'name'  => $name,
		);
	}
	return $out;
}

/**
 * Opening hours rows to schema. dayOfWeek is only set when the day text maps to real days;
 * the human-readable time stays in description.
 *
 * @param mixed $hours ACF repeater rows (day, time).
 * @return array<int,array<string,mixed>>
 */
function walid_opening_hours_spec( $hours ) {
	if ( ! is_array( $hours ) ) {
		return array();
	}
	$spec = array();
	foreach ( $hours as $row ) {
		if ( empty( $row['time'] ) ) {
			continue;
		}
		$entry = array(
			'@type'       => 'OpeningHoursSpecification',
			'description' => walid_plain_text( $row['time'] ),
		);
		$day   = isset( $row['day'] ) ? strtolower( trim( wp_strip_all_tags( $row['day'] ) ) ) : '';
		if ( in_array( $day, array( 'daily', 'every day', 'everyday', 'open daily', 'all days' ), true ) ) {
			$entry['dayOfWeek'] = array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' );
		} elseif ( in_array( $day, array( 'weekdays', 'monday - friday', 'monday to friday', 'monday-friday', 'mon-fri' ), true ) ) {
			$entry['dayOfWeek'] = array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' );
		}
		$spec[] = $entry;
	}
	return $spec;
}

/**
 * MedicalOrganization node. Rating figures come from walid_stats() (owner-confirmed).
 *
 * @return array<string,mixed>
 */
function walid_organization_node() {
	$stats    = walid_stats();
	$logo_id  = (int) get_theme_mod( 'custom_logo' );
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	if ( ! $logo_url ) {
		$logo_url = get_stylesheet_directory_uri() . '/assets/logo.jpg';
	}
	$data = array(
		'@type'             => 'MedicalOrganization',
		'@id'               => walid_org_id(),
		'name'              => 'Poliklinik Walid',
		'alternateName'     => array( 'DrWalid', 'Dr Walid' ),
		'legalName'         => 'Walid Healthcare Group Sdn. Bhd.',
		'url'               => home_url( '/' ),
		'logo'              => $logo_url,
		'telephone'         => '+' . WALID_WA_GENERAL,
		'medicalSpecialty'  => array( 'PrimaryCare', 'Surgical' ),
		'sameAs'            => walid_same_as(),
		'aggregateRating'   => array(
			'@type'       => 'AggregateRating',
			'ratingValue' => $stats['rating'],
			'reviewCount' => str_replace( ',', '', $stats['reviews'] ),
			'bestRating'  => '5',
		),
	);
	$tagline = walid_plain_text( get_bloginfo( 'description' ) );
	if ( $tagline ) {
		$data['slogan'] = $tagline;
	}
	$area = walid_area_served();
	if ( $area ) {
		$data['areaServed'] = $area;
	}
	return apply_filters( 'walid_organization_schema', $data );
}

/**
 * MedicalClinic node for one branch post. Only outputs fields that exist.
 *
 * @param int $id Branch post ID.
 * @return array<string,mixed>
 */
function walid_clinic_node( $id ) {
	$address = get_field( 'branch_address', $id );
	$phone   = get_field( 'branch_phone', $id );
	$hours   = get_field( 'branch_hours', $id );
	$minor   = (bool) get_field( 'branch_provides_minor_surgery', $id );
	$node    = array(
		'@type'              => 'MedicalClinic',
		'@id'                => get_permalink( $id ) . '#clinic',
		'name'               => walid_plain_text( get_the_title( $id ) ),
		'url'                => get_permalink( $id ),
		'parentOrganization' => array( '@id' => walid_org_id() ),
		'medicalSpecialty'   => $minor ? array( 'PrimaryCare', 'Surgical' ) : array( 'PrimaryCare' ),
	);
	if ( $address ) {
		$node['address'] = array(
			'@type'          => 'PostalAddress',
			'streetAddress'  => walid_plain_text( $address ),
			'addressCountry' => 'MY',
		);
	}
	if ( $phone ) {
		$node['telephone'] = walid_plain_text( $phone );
	}
	$spec = walid_opening_hours_spec( $hours );
	if ( $spec ) {
		$node['openingHoursSpecification'] = $spec;
	}
	return $node;
}

/**
 * Physician node for one doctor post.
 *
 * @param int $id Doctor post ID.
 * @return array<string,mixed>
 */
function walid_physician_node( $id ) {
	$node = array(
		'@type'    => 'Physician',
		'@id'      => get_permalink( $id ) . '#physician',
		'name'     => walid_plain_text( get_the_title( $id ) ),
		'url'      => get_permalink( $id ),
		'worksFor' => array( '@id' => walid_org_id() ),
	);
	$role = get_field( 'doctor_role', $id );
	if ( $role ) {
		$node['jobTitle'] = walid_plain_text( $role );
	}
	$mmc = get_field( 'doctor_mmc_url', $id );
	if ( $mmc ) {
		$node['sameAs'] = array( esc_url_raw( $mmc ) );
	}
	$lead = get_field( 'doctor_lead_for', $id );
	if ( is_array( $lead ) && $lead ) {
		$about = array();
		foreach ( $lead as $sid ) {
			$about[] = walid_plain_text( get_the_title( $sid ) );
		}
		if ( $about ) {
			$node['knowsAbout'] = array_values( array_unique( $about ) );
		}
	}
	return $node;
}

/**
 * Emit MedicalOrganization + MedicalClinic JSON-LD on single Branch pages.
 */
function walid_branch_schema() {
	if ( ! is_singular( 'branch' ) ) {
		return;
	}
	walid_print_json_ld(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				walid_organization_node(),
				walid_clinic_node( get_the_ID() ),
			),
		)
	);
}
add_action( 'wp_head', 'walid_branch_schema' );

/**
 * Organization + aggregate rating + doctors + branches on the front page.
 * Marked owner-confirmed; keep in sync with real figures before launch.
 */
function walid_front_page_schema() {
	if ( ! is_front_page() ) {
		return;
	}
	$graph = array( walid_organization_node() );

	$doctors = get_posts(
		array(
			'post_type'      => 'doctor',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
			'fields'         => 'ids',
		)
	);
	foreach ( $doctors as $did ) {
		$graph[] = walid_physician_node( $did );
	}

	$branches = get_posts(
		array(
			'post_type'      => 'branch',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
			'fields'         => 'ids',
		)
	);
	foreach ( $branches as $bid ) {
		$graph[] = walid_clinic_node( $bid );
	}

	walid_print_json_ld(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		)
	);
}
add_action( 'wp_head', 'walid_front_page_schema' );

/**
 * Physician JSON-LD on single Doctor pages.
 */
function walid_doctor_schema() {
	if ( ! is_singular( 'doctor' ) ) {
		return;
	}
	walid_print_json_ld(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				walid_organization_node(),
				walid_physician_node( get_the_ID() ),
			),
		)
	);
}
add_action( 'wp_head', 'walid_doctor_schema' );

/**
 * Service JSON-LD on single Service pages.
 */
function walid_service_schema() {
	if ( ! is_singular( 'service' ) ) {
		return;
	}
	$id      = get_the_ID();
	$pillars = wp_get_post_terms( $id, 'pillar', array( 'fields' => 'names' ) );
	$node    = array(
		'@type'       => 'Service',
		'@id'         => get_permalink( $id ) . '#service',
		'name'        => walid_plain_text( get_the_title( $id ) ),
		'serviceType' => ( ! is_wp_error( $pillars ) && ! empty( $pillars ) ) ? walid_plain_text( $pillars[0] ) : __( 'Medical service', 'walid' ),
		'url'         => get_permalink( $id ),
		'provider'    => array( '@id' => walid_org_id() ),
	);
	$desc = get_field( 'service_short_desc', $id );
	if ( ! $desc ) {
		$desc = get_the_excerpt( $id );
	}
	if ( $desc ) {
		$node['description'] = walid_plain_text( $desc );
	}
	walid_print_json_ld(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				walid_organization_node(),
				$node,
			),
		)
	);
}
add_action( 'wp_head', 'walid_service_schema' );

/**
 * MedicalProcedure JSON-LD on single Procedure pages.
 */
function walid_procedure_schema() {
	if ( ! is_singular( 'procedure' ) ) {
		return;
	}
	$id      = get_the_ID();
	$routing = get_field( 'proc_wa_routing', $id );
	$node    = array(
		'@type'    => 'MedicalProcedure',
		'@id'      => get_permalink( $id ) . '#procedure',
		'name'     => walid_plain_text( get_the_title( $id ) ),
		'url'      => get_permalink( $id ),
		'provider' => array( '@id' => walid_org_id() ),
	);
	$summary = get_field( 'proc_summary', $id );
	if ( $summary ) {
		$node['description'] = walid_plain_text( $summary );
	}
	if ( ! $routing || 'minor_surgery' === $routing ) {
		$node['procedureType'] = 'https://schema.org/SurgicalProcedure';
	}
	walid_print_json_ld(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				walid_organization_node(),
				$node,
			),
		)
	);
}
add_action( 'wp_head', 'walid_procedure_schema' );

/**
 * Accessibility: a skip link to the main content.
 */
function walid_skip_link() {
	echo '<a class="walid-skip-link screen-reader-text" href="#primary">' . esc_html__( 'Skip to content', 'walid' ) . '</a>';
}
add_action( 'wp_body_open', 'walid_skip_link' );

/**
 * Trim plain text to a meta-description length, at a word boundary.
 *
 * @param string $text  Raw text or HTML.
 * @param int    $limit Max characters.
 * @return string
 */
function walid_trim_description( $text, $limit = 158 ) {
	$text = walid_plain_text( $text );
	if ( '' === $text ) {
		return '';
	}
	if ( mb_strlen( $text ) <= $limit ) {
		return $text;
	}
	$cut   = mb_substr( $text, 0, $limit - 1 );
	$space = mb_strrpos( $cut, ' ' );
	if ( $space > 0 ) {
		$cut = mb_substr( $cut, 0, $space );
	}
	return rtrim( $cut, " ,.;:-" ) . '…';
}

/**
 * Front-page SEO title and description.
 *
 * On the live site meta comes from SureRank: without this the home title falls back to
 * "<page title> - DrWalid" and the description is auto-pulled from the emergency notice at the
 * top of the page content.
 */
function walid_front_page_seo_title() {
	return __( "Poliklinik Walid | Minor Surgery, Aesthetics and Women's Health", 'walid' );
}

function walid_front_page_seo_description() {
	return __( 'Surgeon-led day-care minor surgery, aesthetics and women\'s health, with general practice across our branch network. Book via WhatsApp.', 'walid' );
}

/**
 * Title and description for the current request, or empty strings when nothing custom applies.
 *
 * @return array{title:string,description:string}
 */
function walid_seo_meta_for_request() {
	static $seo = null;
	if ( null !== $seo ) {
		return $seo;
	}
	$seo = array(
		'title'       => '',
		'description' => '',
	);

	if ( is_front_page() ) {
		$seo['title']       = walid_front_page_seo_title();
		$seo['description'] = walid_front_page_seo_description();
		return $seo;
	}

	if ( is_post_type_archive( 'service' ) ) {
		$seo['title']       = __( "Services | Minor Surgery, Aesthetics and Women's Health | Poliklinik Walid", 'walid' );
		$seo['description'] = __( 'Explore Poliklinik Walid services: surgeon-led day-care minor surgery, aesthetics, antenatal and women\'s health, and general practice. WhatsApp us to book.', 'walid' );
		return $seo;
	}
	if ( is_post_type_archive( 'branch' ) ) {
		$seo['title']       = __( 'Clinic Locations | Poliklinik Walid', 'walid' );
		$seo['description'] = __( 'Find your nearest Poliklinik Walid clinic: addresses, opening hours, phone numbers and WhatsApp for every branch across our network in Malaysia.', 'walid' );
		return $seo;
	}
	if ( is_post_type_archive( 'doctor' ) ) {
		$seo['title']       = __( 'Our Doctors | Poliklinik Walid', 'walid' );
		$seo['description'] = __( 'Meet the MMC-registered doctors of Poliklinik Walid, including the surgeon-led minor surgery team and antenatal and women\'s health care. Book via WhatsApp.', 'walid' );
		return $seo;
	}
	if ( is_post_type_archive( 'procedure' ) ) {
		$seo['title']       = __( 'Minor Surgery Procedures | Poliklinik Walid', 'walid' );
		$seo['description'] = __( 'Patient guides to the day-care minor surgery procedures performed at Poliklinik Walid: what each treatment is, methods, what to expect and questions to ask.', 'walid' );
		return $seo;
	}

	if ( is_singular( 'branch' ) ) {
		$id    = get_the_ID();
		$minor = (bool) get_field( 'branch_provides_minor_surgery', $id );
		$seo['title'] = sprintf(
			'%s | %s',
			get_the_title( $id ),
			$minor ? __( 'Minor Surgery and GP', 'walid' ) : __( 'GP and Family Clinic', 'walid' )
		);
		$bits    = array();
		$address = get_field( 'branch_address', $id );
		$phone   = get_field( 'branch_phone', $id );
		if ( $address ) {
			$bits[] = rtrim( walid_plain_text( $address ), '.' ) . '.';
		}
		$bits[] = $minor ? __( 'Day-care minor surgery and general practice.', 'walid' ) : __( 'General practice and family clinic.', 'walid' );
		if ( $phone ) {
			$bits[] = sprintf( /* translators: %s: phone number */ __( 'Phone %s.', 'walid' ), walid_plain_text( $phone ) );
		}
		$seo['description'] = walid_trim_description( get_the_title( $id ) . ': ' . implode( ' ', $bits ), 160 );
		return $seo;
	}

	if ( is_singular( 'service' ) ) {
		$id           = get_the_ID();
		$seo['title'] = sprintf( '%s | Poliklinik Walid', get_the_title( $id ) );
		$desc         = get_field( 'service_short_desc', $id );
		if ( ! $desc ) {
			$desc = has_excerpt( $id ) ? get_the_excerpt( $id ) : get_the_content( null, false, $id );
		}
		$seo['description'] = walid_trim_description( $desc );
		return $seo;
	}

	if ( is_singular( 'doctor' ) ) {
		$id           = get_the_ID();
		$seo['title'] = sprintf( '%s | Poliklinik Walid', get_the_title( $id ) );
		$desc         = get_field( 'doctor_bio', $id );
		if ( ! $desc ) {
			$desc = has_excerpt( $id ) ? get_the_excerpt( $id ) : get_the_content( null, false, $id );
		}
		if ( ! $desc ) {
			$role = get_field( 'doctor_role', $id );
			$desc = sprintf(
				/* translators: 1: doctor name, 2: role suffix */
				__( '%1$s at Poliklinik Walid%2$s. Book an appointment via WhatsApp.', 'walid' ),
				get_the_title( $id ),
				$role ? ', ' . $role : ''
			);
		}
		$seo['description'] = walid_trim_description( $desc );
		return $seo;
	}

	if ( is_singular( 'procedure' ) ) {
		$id           = get_the_ID();
		$seo['title'] = sprintf( '%s | Poliklinik Walid', get_the_title( $id ) );
		$desc         = get_field( 'proc_summary', $id );
		if ( ! $desc ) {
			$desc = has_excerpt( $id ) ? get_the_excerpt( $id ) : get_the_content( null, false, $id );
		}
		$seo['description'] = walid_trim_description( $desc );
		return $seo;
	}

	if ( is_page() ) {
		$id   = get_the_ID();
		$slug = (string) get_post_field( 'post_name', $id );
		$map  = array(
			'about'                  => array(
				__( 'About Poliklinik Walid | Surgeon-Led Day-Care Minor Surgery', 'walid' ),
				__( "Poliklinik Walid is a Malaysian healthcare group built around surgeon-led day-care minor surgery, with aesthetics, women's health and general practice across its branches.", 'walid' ),
			),
			'contact'                => array(
				__( 'Contact Poliklinik Walid | WhatsApp & Clinic Locations', 'walid' ),
				__( 'Reach Poliklinik Walid on WhatsApp: 014-252 1684 for general enquiries, 017-549 7593 for minor surgery. Find branch addresses, opening hours and directions.', 'walid' ),
			),
			'international-patients' => array(
				__( 'International Patients | Poliklinik Walid', 'walid' ),
				__( 'Patients travel from across the region and beyond for surgeon-led day-care care with Poliklinik Walid. Message us on WhatsApp and our team will help you plan your visit.', 'walid' ),
			),
			'privacy-policy'         => array(
				__( 'Privacy Policy | Poliklinik Walid', 'walid' ),
				__( 'Read how Poliklinik Walid and Walid Healthcare Group Sdn. Bhd. handle personal data collected through this website.', 'walid' ),
			),
			'patient-reviews'        => array(
				__( 'Patient Reviews | Poliklinik Walid', 'walid' ),
				__( 'Read real Google reviews from patients treated at Poliklinik Walid for minor surgery, aesthetics and women\'s health across our branches.', 'walid' ),
			),
		);
		if ( isset( $map[ $slug ] ) ) {
			$seo['title']       = $map[ $slug ][0];
			$seo['description'] = $map[ $slug ][1];
			return $seo;
		}
		$seo['title'] = sprintf( '%s | Poliklinik Walid', get_the_title( $id ) );
		$desc         = has_excerpt( $id ) ? get_the_excerpt( $id ) : get_the_content( null, false, $id );
		$seo['description'] = walid_trim_description( $desc );
		return $seo;
	}

	return $seo;
}

/**
 * SureRank title filter (output time).
 *
 * @param string $title      Current title.
 * @param string $meta_title Stored meta title.
 * @return string
 */
function walid_filter_surerank_title( $title, $meta_title = '' ) {
	$seo = walid_seo_meta_for_request();
	return ! empty( $seo['title'] ) ? $seo['title'] : $title;
}
add_filter( 'surerank_final_title', 'walid_filter_surerank_title', 20, 2 );

/**
 * SureRank meta_data filter (description, OG and Twitter descriptions, stored title).
 *
 * @param mixed $meta_data Meta data array.
 * @return mixed
 */
function walid_filter_surerank_meta( $meta_data ) {
	$seo = walid_seo_meta_for_request();
	if ( ! is_array( $meta_data ) || empty( $seo ) ) {
		return $meta_data;
	}
	if ( ! empty( $seo['title'] ) ) {
		$meta_data['page_title'] = $seo['title'];
	}
	if ( ! empty( $seo['description'] ) ) {
		$description                       = $seo['description'];
		$meta_data['page_description']     = $description;
		$meta_data['facebook_description'] = $description;
		$meta_data['twitter_description']  = $description;
	}
	return $meta_data;
}
add_filter( 'surerank_set_meta', 'walid_filter_surerank_meta', 20 );

/**
 * Core title fallback (used when SureRank is not active).
 *
 * @param array $parts Title parts.
 * @return array
 */
function walid_filter_document_title_parts( $parts ) {
	$seo = walid_seo_meta_for_request();
	if ( ! empty( $seo['title'] ) ) {
		$parts['title'] = $seo['title'];
		unset( $parts['tagline'], $parts['site'] );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'walid_filter_document_title_parts' );

/**
 * Rank Math description (local/dev stack, where Rank Math replaces SureRank).
 *
 * @param string $description Description.
 * @return string
 */
function walid_filter_rank_math_description( $description ) {
	$seo = walid_seo_meta_for_request();
	return ! empty( $seo['description'] ) ? $seo['description'] : $description;
}
add_filter( 'rank_math/frontend/description', 'walid_filter_rank_math_description' );
add_filter( 'rank_math/frontend/title', 'walid_filter_surerank_title', 20 );

/**
 * Warn admins when WordPress is set to discourage search engines.
 *
 * SureRank prints "noindex, nofollow" on every page while Settings > Reading has
 * "Discourage search engines from indexing this site" ticked (blog_public = 0).
 */
function walid_indexing_admin_notice() {
	if ( get_option( 'blog_public' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>Walid SEO:</strong> Search engines are discouraged in Settings &gt; Reading, so every page is sent as <code>noindex, nofollow</code>. Untick "Discourage search engines from indexing this site" when the site is ready to be indexed.</p></div>';
}
add_action( 'admin_notices', 'walid_indexing_admin_notice' );

/**
 * Append an explicit AI-crawler policy and the sitemap URL to robots.txt.
 *
 * @param string $output Robots.txt body.
 * @param bool   $public Whether the site is public.
 * @return string
 */
function walid_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	$lines = array(
		'# AI search and assistant crawlers: allowed to read public pages for search and citation.',
		'User-agent: GPTBot',
		'User-agent: OAI-SearchBot',
		'User-agent: ChatGPT-User',
		'User-agent: PerplexityBot',
		'User-agent: ClaudeBot',
		'User-agent: Claude-SearchBot',
		'User-agent: Claude-User',
		'User-agent: Google-Extended',
		'User-agent: Applebot-Extended',
		'Allow: /',
		'Disallow: /wp-admin/',
		'',
		'# Training-only crawler: not used for search or citations.',
		'User-agent: CCBot',
		'Disallow: /',
	);
	if ( false === stripos( (string) $output, 'Sitemap:' ) ) {
		$lines[] = '';
		$lines[] = 'Sitemap: ' . home_url( '/wp-sitemap.xml' );
	}
	return rtrim( (string) $output ) . "\n\n" . implode( "\n", $lines ) . "\n";
}
add_filter( 'robots_txt', 'walid_robots_txt', 20, 2 );

/**
 * Format a WhatsApp number constant as a local display number (e.g. 014-252 1684).
 *
 * @param string $digits International digits, e.g. 60142521684.
 * @return string
 */
function walid_format_wa_number( $digits ) {
	$d = preg_replace( '/\D/', '', (string) $digits );
	if ( 0 === strpos( $d, '60' ) ) {
		$d = '0' . substr( $d, 2 );
	}
	if ( 10 === strlen( $d ) ) {
		return substr( $d, 0, 3 ) . '-' . substr( $d, 3, 3 ) . ' ' . substr( $d, 6 );
	}
	return $d;
}

/**
 * Build the /llms.txt markdown (https://llmstxt.org) from live site data.
 *
 * @return string
 */
function walid_llms_txt_markdown() {
	$lines   = array();
	$lines[] = '# Poliklinik Walid';
	$lines[] = '';
	$lines[] = '> Surgeon-led day-care minor surgery, aesthetics and women\'s health, with general practice across our branch network in Malaysia.';
	$lines[] = '';
	$lines[] = 'Official website: ' . home_url( '/' ) . ' (Walid Healthcare Group Sdn. Bhd., 1466692-A). MMC-registered doctors. Enquiries and appointments are handled by WhatsApp only: general ' . walid_format_wa_number( WALID_WA_GENERAL ) . ', minor surgery ' . walid_format_wa_number( WALID_WA_MINOR_SURGERY ) . '.';
	$lines[] = '';

	$page_link = static function ( $slug ) {
		$page = get_page_by_path( $slug );
		return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
	};

	$lines[] = '## Main pages';
	$lines[] = '- [Home](' . home_url( '/' ) . '): overview of Poliklinik Walid, our care pillars and patient proof.';
	if ( get_post_type_archive_link( 'service' ) ) {
		$lines[] = '- [Services](' . get_post_type_archive_link( 'service' ) . '): all services across minor surgery, aesthetics, antenatal and women\'s health, and general practice.';
	}
	if ( get_post_type_archive_link( 'branch' ) ) {
		$lines[] = '- [Branches](' . get_post_type_archive_link( 'branch' ) . '): clinic locations with addresses, phone numbers and opening hours.';
	}
	if ( get_post_type_archive_link( 'doctor' ) ) {
		$lines[] = '- [Doctors](' . get_post_type_archive_link( 'doctor' ) . '): our MMC-registered doctors.';
	}
	$lines[] = '- [About](' . $page_link( 'about' ) . '): who we are and how we work.';
	$lines[] = '- [Contact](' . $page_link( 'contact' ) . '): WhatsApp lines, branch finder and directions.';
	$lines[] = '- [International patients](' . $page_link( 'international-patients' ) . '): help planning a visit from abroad.';
	$lines[] = '';

	$services = get_posts(
		array(
			'post_type'      => 'service',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	if ( $services ) {
		$lines[] = '## Services';
		foreach ( $services as $p ) {
			$desc    = get_field( 'service_short_desc', $p->ID );
			$lines[] = '- [' . walid_plain_text( get_the_title( $p ) ) . '](' . get_permalink( $p ) . ')' . ( $desc ? ': ' . walid_plain_text( $desc ) : '' );
		}
		$lines[] = '';
	}

	$branches = get_posts(
		array(
			'post_type'      => 'branch',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	if ( $branches ) {
		$lines[] = '## Clinic locations';
		foreach ( $branches as $p ) {
			$bits    = array();
			$address = get_field( 'branch_address', $p->ID );
			if ( $address ) {
				$bits[] = walid_plain_text( $address );
			}
			if ( get_field( 'branch_provides_minor_surgery', $p->ID ) ) {
				$bits[] = __( 'day-care minor surgery available', 'walid' );
			}
			$hours = get_field( 'branch_hours', $p->ID );
			if ( is_array( $hours ) && $hours ) {
				$hbits = array();
				foreach ( $hours as $row ) {
					if ( ! empty( $row['day'] ) && ! empty( $row['time'] ) ) {
						$hbits[] = walid_plain_text( $row['day'] ) . ' ' . walid_plain_text( $row['time'] );
					}
				}
				if ( $hbits ) {
					$bits[] = __('open', 'walid') . ' ' . implode( ', ', $hbits );
				}
			}
			$phone = get_field( 'branch_phone', $p->ID );
			if ( $phone ) {
				$bits[] = __( 'phone', 'walid' ) . ' ' . walid_plain_text( $phone );
			}
			$lines[] = '- [' . walid_plain_text( get_the_title( $p ) ) . '](' . get_permalink( $p ) . ')' . ( $bits ? ': ' . implode( '; ', $bits ) : '' );
		}
		$lines[] = '';
	}

	$doctors = get_posts(
		array(
			'post_type'      => 'doctor',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	if ( $doctors ) {
		$lines[] = '## Doctors';
		foreach ( $doctors as $p ) {
			$bits = array();
			$role = get_field( 'doctor_role', $p->ID );
			if ( $role ) {
				$bits[] = walid_plain_text( $role );
			}
			$qual = get_field( 'doctor_qualifications', $p->ID );
			if ( $qual ) {
				$bits[] = walid_plain_text( $qual );
			}
			$bio = get_field( 'doctor_bio', $p->ID );
			if ( $bio ) {
				$bits[] = walid_plain_text( $bio );
			}
			$lines[] = '- [' . walid_plain_text( get_the_title( $p ) ) . '](' . get_permalink( $p ) . ')' . ( $bits ? ': ' . implode( '. ', $bits ) : '' );
		}
		$lines[] = '';
	}

	$procedures = get_posts(
		array(
			'post_type'      => 'procedure',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	if ( $procedures ) {
		$lines[] = '## Procedure guides';
		foreach ( $procedures as $p ) {
			$summary = get_field( 'proc_summary', $p->ID );
			$lines[] = '- [' . walid_plain_text( get_the_title( $p ) ) . '](' . get_permalink( $p ) . ')' . ( $summary ? ': ' . walid_plain_text( $summary ) : '' );
		}
		$lines[] = '';
	}

	$lines[] = '## Contact';
	$lines[] = '- WhatsApp (general enquiries): ' . walid_format_wa_number( WALID_WA_GENERAL ) . ', https://wa.me/' . WALID_WA_GENERAL;
	$lines[] = '- WhatsApp (minor surgery): ' . walid_format_wa_number( WALID_WA_MINOR_SURGERY ) . ', https://wa.me/' . WALID_WA_MINOR_SURGERY;
	foreach ( walid_social_links() as $s ) {
		if ( ! empty( $s['url'] ) && false === strpos( $s['url'], 'google.com/search' ) ) {
			$lines[] = '- ' . $s['label'] . ': ' . $s['url'];
		}
	}
	$lines[] = '';
	$lines[] = '## Notes';
	$lines[] = '- Site language: English.';
	$lines[] = '- Google rating in our schema: ' . walid_stats()['rating'] . ' from ' . walid_stats()['reviews'] . ' reviews (Ampang listing).';
	$lines[] = '- This website is not an emergency channel. For emergencies call 999 or go to the nearest emergency department.';
	$lines[] = '';

	return implode( "\n", $lines );
}

/**
 * Serve /llms.txt without rewrite rules (works immediately on any install).
 */
function walid_serve_llms_txt() {
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$path = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( '/llms.txt' !== untrailingslashit( $path ) ) {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	echo walid_llms_txt_markdown(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain-text markdown.
	exit;
}
add_action( 'template_redirect', 'walid_serve_llms_txt', 0 );

/**
 * Permanently redirect the retired /governance/ URL to the About page.
 */
function walid_redirect_retired_paths() {
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$path = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( '/governance' === untrailingslashit( $path ) ) {
		wp_safe_redirect( home_url( '/about/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'walid_redirect_retired_paths', 1 );

/**
 * Google Search Console URL-prefix verification tag for https://poliklinikdrwalid.com/.
 */
function walid_gsc_verification_tag() {
	echo '<meta name="google-site-verification" content="h7F9HHBMtgplU7W_9VJepVqnRdMqMxJI2FZa2NwdLwk" />' . "\n";
}
add_action( 'wp_head', 'walid_gsc_verification_tag', 1 );
