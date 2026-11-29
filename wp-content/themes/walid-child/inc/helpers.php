<?php
/**
 * Walid theme helpers: WhatsApp links, social config, and small render utilities.
 *
 * @package walid
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Social proof / rating stats, in ONE place (owner-confirmed figures).
 * Filterable so they can be updated without touching templates, and so a future options page or
 * live Google data can override them. Verify counts periodically; socials drift.
 *
 * @return array{tiktok:string,facebook:string,instagram:string,rating:string,reviews:string}
 */
function walid_stats() {
	return apply_filters(
		'walid_stats',
		array(
			'tiktok'    => '561K',
			'facebook'  => '119K',
			'instagram' => '30.8K',
			'rating'    => '4.9',
			'reviews'   => '1,130', // Ampang on Google Maps, 16 Nov 2026 (was 1,098).
		)
	);
}

/**
 * Build a wa.me link for a given routing context.
 *
 * @param string $context 'general' or 'minor_surgery'.
 * @param string $text    Optional prefilled message.
 * @return string
 */
function walid_whatsapp_url( $context = 'general', $text = '' ) {
	$number = ( 'minor_surgery' === $context ) ? WALID_WA_MINOR_SURGERY : WALID_WA_GENERAL;
	$url    = 'https://wa.me/' . rawurlencode( $number );
	if ( $text ) {
		$url .= '?text=' . rawurlencode( $text );
	}
	return esc_url( $url );
}

/**
 * Social profiles. Every entry MUST have a real URL (a prior build shipped empty hrefs).
 * Owner to confirm/replace these handles; they are the known public profiles.
 *
 * @return array<int,array{label:string,short:string,url:string}>
 */
function walid_social_links() {
	return array(
		array(
			'label' => 'TikTok',
			'short' => 'TikTok',
			'url'   => 'https://www.tiktok.com/@drwalidutagha',
		),
		array(
			'label' => 'Facebook',
			'short' => 'f',
			'url'   => 'https://www.facebook.com/profile.php?id=100080089330356',
		),
		array(
			'label' => 'Instagram',
			'short' => 'IG',
			'url'   => 'https://www.instagram.com/drwalidutagha/',
		),
		array(
			'label' => 'Google',
			'short' => 'G',
			'url'   => 'https://www.google.com/search?q=Poliklinik+Walid',
		),
	);
}

/**
 * Query branches by region term name, returning post objects.
 * Falls back to an empty array if no branches exist yet (template shows draft copy).
 *
 * @param string $region_name Region term name.
 * @return WP_Post[]
 */
function walid_branches_in_region( $region_name ) {
	$term = get_term_by( 'name', $region_name, 'region' );
	if ( ! $term ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'      => 'branch',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'region',
					'field'    => 'term_id',
					'terms'    => $term->term_id,
				),
			),
		)
	);
}

/**
 * URI for a branded placeholder image (used until real photos are supplied).
 *
 * @param string $name One of: hero, procedure, doctor, branch.
 * @return string
 */
function walid_placeholder( $name ) {
	$allowed = array( 'hero', 'procedure', 'doctor', 'branch', 'service' );
	$name    = in_array( $name, $allowed, true ) ? $name : 'procedure';
	return esc_url( get_stylesheet_directory_uri() . '/assets/img/placeholder-' . $name . '.svg' );
}

/**
 * Hero ambient loop video, if one has been placed in the theme.
 * Returns an array of source URLs + poster, or false if no video exists yet (so the hero falls
 * back to the placeholder image). Drop the generated files in assets/video/ named:
 *   hero-loop.mp4 · hero-loop.webm (optional) · hero-poster.webp (optional)
 *
 * @return array{mp4:string,webm:string,poster:string}|false
 */
function walid_hero_video() {
	$dir = get_stylesheet_directory() . '/assets/video/';
	$uri = get_stylesheet_directory_uri() . '/assets/video/';
	if ( ! file_exists( $dir . 'hero-loop.mp4' ) ) {
		return false;
	}
	$poster = file_exists( $dir . 'hero-poster.webp' ) ? $uri . 'hero-poster.webp' : walid_placeholder( 'hero' );
	return array(
		'mp4'    => esc_url( $uri . 'hero-loop.mp4' ),
		'webm'   => file_exists( $dir . 'hero-loop.webm' ) ? esc_url( $uri . 'hero-loop.webm' ) : '',
		'poster' => esc_url( $poster ),
	);
}

/**
 * Proof-wall videos for the homepage social wall.
 * Each item: platform, url (to the post/profile), label. Owner replaces the URLs with real
 * video links; until then they point at the profiles. Filterable so a future options page can
 * supply them without template edits.
 *
 * @return array<int,array{platform:string,url:string,label:string}>
 */
function walid_proof_videos() {
	$defaults = array(
		array(
			'platform' => 'tiktok',
			'url'      => 'https://www.tiktok.com/@drwalidutagha',
			'label'    => __( 'Procedure clip', 'walid' ),
		),
		array(
			'platform' => 'tiktok',
			'url'      => 'https://www.tiktok.com/@drwalidutagha',
			'label'    => __( 'Patient story', 'walid' ),
		),
		array(
			'platform' => 'instagram',
			'url'      => 'https://www.instagram.com/drwalidutagha/',
			'label'    => __( 'Day-care explainer', 'walid' ),
		),
	);
	/**
	 * Filter the proof-wall videos. Return an array of {platform,url,label}.
	 * [confirm] real video URLs before launch.
	 */
	return apply_filters( 'walid_proof_videos', $defaults );
}

/**
 * Permitted reviews tied to a specific branch (no cross-branch borrowing).
 *
 * @param int $branch_id Branch post ID.
 * @param int $limit     Max reviews.
 * @return WP_Post[]
 */
function walid_branch_reviews( $branch_id, $limit = 6 ) {
	return get_posts(
		array(
			'post_type'      => 'review',
			'posts_per_page' => $limit,
			// phpcs:disable WordPress.DB.SlowDBQuery
			'meta_query'     => array(
				'relation' => 'AND',
				array(
					'key'   => 'review_permission',
					'value' => '1',
				),
				array(
					'key'   => 'review_branch',
					'value' => $branch_id,
				),
			),
			// phpcs:enable WordPress.DB.SlowDBQuery
		)
	);
}

/**
 * Published reviews that have permission to be shown.
 *
 * @param int $limit Max reviews.
 * @return WP_Post[]
 */
function walid_permitted_reviews( $limit = 3 ) {
	return get_posts(
		array(
			'post_type'      => 'review',
			'posts_per_page' => $limit,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'meta_key'       => 'review_permission', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
}

/**
 * Permitted reviews associated with a pillar (optional review_pillar meta).
 *
 * Lets each pillar page show reviews relevant to it. Reviews are matched when their
 * review_pillar meta equals the pillar name. Returns an empty array when none match, so the
 * caller can fall back to pillar-tailored sample quotes.
 *
 * @param string $pillar_name Pillar term name (e.g. "Minor Surgery").
 * @param int    $limit       Max reviews.
 * @return WP_Post[]
 */
function walid_permitted_reviews_for_pillar( $pillar_name, $limit = 3 ) {
	if ( '' === (string) $pillar_name ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'      => 'review',
			'posts_per_page' => $limit,
			// phpcs:disable WordPress.DB.SlowDBQuery
			'meta_query'     => array(
				'relation' => 'AND',
				array(
					'key'   => 'review_permission',
					'value' => '1',
				),
				array(
					'key'   => 'review_pillar',
					'value' => $pillar_name,
				),
			),
			// phpcs:enable WordPress.DB.SlowDBQuery
		)
	);
}

/**
 * Pillar-tailored sample testimonials for service pages.
 *
 * Used as a graceful fallback until permitted Review CPT posts exist. Each quote is written to
 * feel relevant to the pillar (minor surgery / aesthetics / antenatal / general). Flagged as
 * pending permission so nothing unpermitted is presented as a verified named review.
 *
 * @param string $pillar Pillar name (e.g. "Minor Surgery").
 * @return array<int,array{q:string,w:string,s:int}>
 */
function walid_pillar_sample_reviews( $pillar ) {
	$pending = __( 'Google review [permission pending]', 'walid' );

	if ( false !== stripos( $pillar, 'Antenatal' ) ) {
		$set = array(
			__( 'Dr Anis was gentle and thorough at every visit. I felt safe through the whole pregnancy.', 'walid' ),
			__( 'Clear answers to every question and a calm, caring approach. Highly recommended for mums.', 'walid' ),
			__( 'Warm, professional and never rushed. The women\'s health care here is excellent.', 'walid' ),
		);
	} elseif ( false !== stripos( $pillar, 'Aesthetic' ) ) {
		$set = array(
			__( 'Natural-looking result and honest advice on what would actually suit me.', 'walid' ),
			__( 'Clean, modern and professional. The team explained every step before starting.', 'walid' ),
			__( 'Comfortable throughout and genuinely happy with how it turned out.', 'walid' ),
		);
	} elseif ( false !== stripos( $pillar, 'General' ) ) {
		$set = array(
			__( 'Seen quickly and treated with real care. The doctor listened properly.', 'walid' ),
			__( 'Friendly staff, clean clinic and clear advice. My go-to for the family.', 'walid' ),
			__( 'Easy to reach on WhatsApp and sorted my concern the same day.', 'walid' ),
		);
	} else { // Minor Surgery (default).
		$set = array(
			__( 'Quick day-care procedure and a clear explanation. Home the same afternoon.', 'walid' ),
			__( 'The surgeon talked me through everything first. Calm, clean and professional.', 'walid' ),
			__( 'Booked over WhatsApp and seen fast. Minor surgery done without the hospital wait.', 'walid' ),
		);
	}

	$out = array();
	foreach ( $set as $q ) {
		$out[] = array(
			'q' => $q,
			'w' => $pending,
			's' => 5,
		);
	}
	return $out;
}

/**
 * Inline line-icon for a Minor Surgery category card header.
 *
 * Returns an SVG that uses currentColor so the card can tint it. Abstract, non-clinical marks
 * (no blood, needles or gore) in keeping with the brand's calm, premium imagery rules.
 *
 * @param string $key Category icon key.
 * @return string SVG markup.
 */
function walid_category_icon( $key ) {
	$icons = array(
		// Skin and subcutaneous tissue: concentric soft layers.
		'skin'      => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 30c0-9 7-16 16-16s16 7 16 16"/><path d="M15 31c0-5 4-9 9-9s9 4 9 9"/><circle cx="24" cy="31" r="2.6" fill="currentColor" stroke="none"/></svg>',
		// Wound care and trauma repair: dressing / plaster cross.
		'wound'     => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="11" y="18" width="26" height="12" rx="6" transform="rotate(-25 24 24)"/><path d="M24 20v8M20 24h8"/></svg>',
		// Nail and minor dermatological surgeries: fine precision point.
		'nail'      => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 34l16-16 4 4-16 16-6 2z"/><path d="M28 16l4-4 4 4-4 4"/></svg>',
		// Therapeutic and joint injections: joint / pivot marks.
		'injection' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="24" cy="24" r="6"/><path d="M24 6v8M24 34v8M6 24h8M34 24h8"/></svg>',
		// Minor gynaecological and urological: shield of care.
		'gynae'     => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M24 7l14 5v9c0 9-6 15-14 20-8-5-14-11-14-20v-9z"/><path d="M19 24l4 4 7-8"/></svg>',
		// Others: soft cluster of dots.
		'others'    => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="17" cy="19" r="4"/><circle cx="31" cy="19" r="4"/><circle cx="24" cy="31" r="4"/></svg>',
	);
	return isset( $icons[ $key ] ) ? $icons[ $key ] : $icons['others'];
}

/**
 * Convert a two-letter ISO country code to its flag emoji (regional indicator pair).
 *
 * @param string $iso2 Two-letter code, e.g. "MY".
 * @return string Flag emoji, or empty string on bad input.
 */
function walid_flag_emoji( $iso2 ) {
	$iso2 = strtoupper( trim( (string) $iso2 ) );
	if ( ! preg_match( '/^[A-Z]{2}$/', $iso2 ) ) {
		return '';
	}
	$base  = 0x1F1E6; // Regional Indicator Symbol Letter A.
	$out   = '';
	foreach ( str_split( $iso2 ) as $ch ) {
		$out .= mb_convert_encoding( '&#' . ( $base + ( ord( $ch ) - ord( 'A' ) ) ) . ';', 'UTF-8', 'HTML-ENTITIES' );
	}
	return $out;
}

/**
 * Countries that patients travel from, for the International Patients page.
 * Owner-confirmed list. Filterable so it can be extended without template edits.
 *
 * @return array<int,array{name:string,iso:string}>
 */
function walid_international_countries() {
	$countries = array(
		array( 'name' => 'Singapore', 'iso' => 'SG' ),
		array( 'name' => 'Indonesia', 'iso' => 'ID' ),
		array( 'name' => 'Brunei', 'iso' => 'BN' ),
		array( 'name' => 'Thailand', 'iso' => 'TH' ),
		array( 'name' => 'Vietnam', 'iso' => 'VN' ),
		array( 'name' => 'Laos', 'iso' => 'LA' ),
		array( 'name' => 'Myanmar', 'iso' => 'MM' ),
		array( 'name' => 'Philippines', 'iso' => 'PH' ),
		array( 'name' => 'China', 'iso' => 'CN' ),
		array( 'name' => 'Korea', 'iso' => 'KR' ),
		array( 'name' => 'India', 'iso' => 'IN' ),
		array( 'name' => 'Bangladesh', 'iso' => 'BD' ),
		array( 'name' => 'Sri Lanka', 'iso' => 'LK' ),
		array( 'name' => 'Nepal', 'iso' => 'NP' ),
		array( 'name' => 'Pakistan', 'iso' => 'PK' ),
		array( 'name' => 'Afghanistan', 'iso' => 'AF' ),
		array( 'name' => 'Kazakhstan', 'iso' => 'KZ' ),
		array( 'name' => 'Iran', 'iso' => 'IR' ),
		array( 'name' => 'Turkey', 'iso' => 'TR' ),
		array( 'name' => 'Saudi Arabia', 'iso' => 'SA' ),
		array( 'name' => 'Oman', 'iso' => 'OM' ),
		array( 'name' => 'Yemen', 'iso' => 'YE' ),
		array( 'name' => 'Syria', 'iso' => 'SY' ),
		array( 'name' => 'Egypt', 'iso' => 'EG' ),
		array( 'name' => 'Libya', 'iso' => 'LY' ),
		array( 'name' => 'Algeria', 'iso' => 'DZ' ),
		array( 'name' => 'Sudan', 'iso' => 'SD' ),
		array( 'name' => 'Somalia', 'iso' => 'SO' ),
		array( 'name' => 'Nigeria', 'iso' => 'NG' ),
		array( 'name' => 'France', 'iso' => 'FR' ),
		array( 'name' => 'United States', 'iso' => 'US' ),
		array( 'name' => 'Australia', 'iso' => 'AU' ),
	);
	return apply_filters( 'walid_international_countries', $countries );
}

/**
 * Remove the parent theme's footer bar ("(c) year Site - WordPress Theme by Kadence WP" locally,
 * "Powered by Astra" on the live host). The site has its own brand footer (walid_brand_footer),
 * which carries the legal line, so the parent credit is redundant.
 *
 * Runs on `wp` so the parent has already registered its hooks. remove_action() is a no-op for a
 * hook that is not registered, so one callback covers both Kadence and Astra.
 */
function walid_remove_parent_footer() {
	// Kadence (local dev parent).
	remove_action( 'kadence_footer', 'Kadence\footer_markup' );
	// Astra (live parent): legacy footer and the footer builder ("Copyright ... | Powered by Astra").
	remove_action( 'astra_footer', 'astra_footer_markup' );
	if ( class_exists( 'Astra_Builder_Footer' ) && method_exists( 'Astra_Builder_Footer', 'get_instance' ) ) {
		remove_action( 'astra_footer', array( Astra_Builder_Footer::get_instance(), 'footer_markup' ), 10 );
	}
}
add_action( 'wp', 'walid_remove_parent_footer', 20 );

/**
 * Dr Walid's YouTube channel (public). Used for the "See it explained" video strip.
 *
 * @return string
 */
function walid_youtube_channel_url() {
	return 'https://www.youtube.com/@Drwalidchannel';
}

/**
 * Curated videos from Dr Walid's channel for the services pages.
 *
 * Picked for calm, explanatory thumbnails (no graphic surgical frames). Thumbnails are self-hosted
 * in assets/img/videos/<id>.webp so the page makes no request to YouTube until a visitor plays one.
 * Filterable so the list can change without template edits.
 *
 * @return array<int,array{id:string,title:string}>
 */
function walid_video_items() {
	$items = array(
		array(
			'id'    => 'gCNfu4x79ak',
			'title' => __( 'Pilar cyst', 'walid' ),
		),
		array(
			'id'    => 'bUQ41MfRgOk',
			'title' => __( 'Xanthelasma', 'walid' ),
		),
		array(
			'id'    => 'Gw5euq8gy0U',
			'title' => __( 'Keloid', 'walid' ),
		),
		array(
			'id'    => 'JE9EWJoJeA8',
			'title' => __( 'Neurofibromatosis type 1', 'walid' ),
		),
	);
	return apply_filters( 'walid_video_items', $items );
}

/**
 * Render the "See it explained" video strip.
 *
 * Each card is a real link to the video on YouTube (works without JavaScript). With JavaScript,
 * clicking swaps the thumbnail for a privacy-enhanced (youtube-nocookie) player and starts it.
 *
 * @param array $args { @type string $position 'bottom' (default, after page content) or 'top'
 *                      (directly under the page heading, as on /services/). }
 */
function walid_render_video_strip( $args = array() ) {
	$args     = wp_parse_args( (array) $args, array( 'position' => 'bottom' ) );
	$is_top   = ( 'top' === $args['position'] );
	$dir   = get_stylesheet_directory() . '/assets/img/videos/';
	$uri   = get_stylesheet_directory_uri() . '/assets/img/videos/';
	$items = array();
	foreach ( walid_video_items() as $v ) {
		if ( ! empty( $v['id'] ) && preg_match( '/^[A-Za-z0-9_-]{11}$/', $v['id'] ) && file_exists( $dir . $v['id'] . '.webp' ) ) {
			$items[] = $v;
		}
	}
	if ( ! $items ) {
		return;
	}
	?>
	<section class="vid-strip<?php echo $is_top ? ' vid-strip--top' : ''; ?> reveal" aria-labelledby="vid-strip-title">
		<div class="vid-strip-head">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Watch', 'walid' ); ?></p>
				<h2 id="vid-strip-title"><?php esc_html_e( 'See it explained', 'walid' ); ?></h2>
				<p><?php esc_html_e( 'Short videos from Dr Walid\'s YouTube channel, in Bahasa Malaysia.', 'walid' ); ?></p>
			</div>
			<a class="btn btn-ghost" href="<?php echo esc_url( walid_youtube_channel_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'More on YouTube', 'walid' ); ?></a>
		</div>
		<div class="vid-grid reveal-group">
			<?php foreach ( $items as $v ) : ?>
				<figure class="vid-item">
					<div class="vid-media">
						<a class="vid-card" href="<?php echo esc_url( 'https://www.youtube.com/shorts/' . $v['id'] ); ?>" target="_blank" rel="noopener" data-yt="<?php echo esc_attr( $v['id'] ); ?>" data-title="<?php echo esc_attr( $v['title'] ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: video title */ __( 'Play video: %s', 'walid' ), $v['title'] ) ); ?>">
							<img src="<?php echo esc_url( $uri . $v['id'] . '.webp' ); ?>" alt="" width="360" height="640" loading="lazy" />
							<span class="vid-play" aria-hidden="true"></span>
						</a>
					</div>
					<figcaption>
						<b><?php echo esc_html( $v['title'] ); ?></b>
						<span><?php esc_html_e( 'Bahasa Malaysia', 'walid' ); ?></span>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
	walid_video_strip_script();
}

/**
 * Print the click-to-play script once, in the footer, only on pages that render the strip.
 */
function walid_video_strip_script() {
	static $queued = false;
	if ( $queued ) {
		return;
	}
	$queued = true;
	add_action(
		'wp_footer',
		static function () {
			?>
<script>
(function(){
	document.addEventListener('click',function(e){
		var a=e.target.closest&&e.target.closest('.vid-card[data-yt]');
		if(!a||e.button!==0||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey){return;}
		e.preventDefault();
		var f=document.createElement('iframe');
		f.src='https://www.youtube-nocookie.com/embed/'+encodeURIComponent(a.getAttribute('data-yt'))+'?autoplay=1&rel=0&playsinline=1';
		f.title=a.getAttribute('data-title')||'Video';
		f.allow='autoplay; encrypted-media; picture-in-picture; fullscreen';
		f.setAttribute('allowfullscreen','');
		a.parentNode.replaceChild(f,a);
	});
})();
</script>
			<?php
		},
		30
	);
}

/**
 * URL of a theme photo in assets/img/photos/ (illustrative stock imagery supplied by the owner).
 *
 * @param string $name File name without extension: surgeon-bright, surgeon-dark, surgeon-loupe, consult.
 * @return string Escaped URL, or '' if the file does not exist.
 */
function walid_photo( $name ) {
	$name = sanitize_file_name( (string) $name );
	if ( ! file_exists( get_stylesheet_directory() . '/assets/img/photos/' . $name . '.webp' ) ) {
		return '';
	}
	return esc_url( get_stylesheet_directory_uri() . '/assets/img/photos/' . $name . '.webp' );
}

/**
 * Real clinic interior photo (assets/img/clinic/interior-N.webp, owner-supplied, no people in frame).
 * Used as the fallback for branches with no uploaded photo. Picks one deterministically per post so a
 * branch keeps the same image across the archive and its own page. These are representative interiors,
 * not tied to a specific branch, so never give them branch-specific alt text.
 *
 * @param int $post_id Branch post ID.
 * @return string Escaped URL, or the neutral clinic still if no interior files exist.
 */
function walid_clinic_interior( $post_id = 0 ) {
	$files = glob( get_stylesheet_directory() . '/assets/img/clinic/interior-*.webp' );
	if ( empty( $files ) ) {
		return esc_url( get_stylesheet_directory_uri() . '/assets/img/home/clinic.webp' );
	}
	sort( $files );
	$file = $files[ absint( $post_id ) % count( $files ) ];
	return esc_url( get_stylesheet_directory_uri() . '/assets/img/clinic/' . basename( $file ) );
}

/**
 * Flag image for a country (self-hosted PNG in assets/img/flags/<iso>.png, public-domain flags).
 * Falls back to the emoji flag when the file is missing. Images render on every OS; emoji flags
 * show as two letters on Windows.
 *
 * @param string $iso2  Two-letter ISO code.
 * @param string $class CSS class for the image.
 * @return string HTML.
 */
function walid_flag_img( $iso2, $class = 'flag-img' ) {
	$iso = strtolower( preg_replace( '/[^A-Za-z]/', '', (string) $iso2 ) );
	if ( 2 === strlen( $iso ) && file_exists( get_stylesheet_directory() . '/assets/img/flags/' . $iso . '.png' ) ) {
		return '<img class="' . esc_attr( $class ) . '" src="' . esc_url( get_stylesheet_directory_uri() . '/assets/img/flags/' . $iso . '.png' ) . '" alt="" width="40" height="27" loading="lazy" decoding="async" />';
	}
	return '<span class="' . esc_attr( $class ) . ' flag-emoji" aria-hidden="true">' . esc_html( walid_flag_emoji( $iso ) ) . '</span>';
}

/**
 * Whether sample or unconfirmed content may render (sample review quotes, illustrative figures,
 * placeholder copy). On by default only when WP_DEBUG is on, so local previews look complete while
 * the live site never publishes invented reviews or numbers.
 *
 * @return bool
 */
function walid_show_samples() {
	return (bool) apply_filters( 'walid_show_sample_content', defined( 'WP_DEBUG' ) && WP_DEBUG );
}

/**
 * Day-care figures for the "Why day-care surgery" donuts: array( same_day_pct, local_anaesthetic_pct ).
 * Empty on the live site until the clinic confirms real numbers; set them here (or through the
 * walid_daycare_stats filter) once confirmed, and the donuts appear without the "illustrative" note.
 *
 * @return array{0?:int,1?:int,confirmed:bool}
 */
function walid_daycare_stats() {
	$confirmed = array(); // e.g. array( 92, 70 ) once the clinic confirms the figures.
	if ( $confirmed ) {
		return array( (int) $confirmed[0], (int) $confirmed[1], 'confirmed' => true );
	}
	$stats = walid_show_samples() ? array( 92, 70, 'confirmed' => false ) : array( 'confirmed' => false );
	return apply_filters( 'walid_daycare_stats', $stats );
}

/**
 * Review cards for the International Patients page: reviews tagged as international first, then other
 * permitted reviews, up to $limit. Empty when none exist (the section is then hidden on live).
 *
 * @param int $limit Max cards.
 * @return array<int,array{q:string,w:string,s:int}>
 */
function walid_international_review_cards( $limit = 3 ) {
	$intl  = get_posts(
		array(
			'post_type'      => 'review',
			'posts_per_page' => $limit,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'   => 'review_permission',
					'value' => '1',
				),
				array(
					'key'   => 'review_international',
					'value' => '1',
				),
			),
		)
	);
	$seen  = wp_list_pluck( $intl, 'ID' );
	$posts = $intl;
	foreach ( walid_permitted_reviews( $limit + count( $seen ) ) as $p ) {
		if ( count( $posts ) >= $limit ) {
			break;
		}
		if ( ! in_array( $p->ID, $seen, true ) ) {
			$posts[] = $p;
		}
	}
	$cards = array();
	foreach ( $posts as $p ) {
		$author  = (string) get_field( 'review_author', $p->ID );
		$source  = get_field( 'review_source', $p->ID ) ? get_field( 'review_source', $p->ID ) : __( 'Google review', 'walid' );
		$cards[] = array(
			'q' => (string) get_field( 'review_quote', $p->ID ),
			'w' => trim( $author . ( $author ? ' · ' : '' ) . $source ),
			's' => (int) ( get_field( 'review_rating', $p->ID ) ? get_field( 'review_rating', $p->ID ) : 5 ),
		);
	}
	return $cards;
}

/**
 * A branch's Google rating, from live Google data when an API key is set, else the snapshot stored on
 * the branch (branch_google_rating / _count / _name post meta, copied from Google Maps).
 *
 * @param int $branch_id Branch post ID.
 * @return array{rating:string,count:string,url:string}|null Null when no rating is known.
 */
function walid_branch_google( $branch_id ) {
	$rating = (string) get_post_meta( $branch_id, 'branch_google_rating', true );
	if ( '' === $rating ) {
		return null;
	}
	$name = (string) get_post_meta( $branch_id, 'branch_google_name', true );
	return array(
		'rating' => $rating,
		'count'  => (string) get_post_meta( $branch_id, 'branch_google_count', true ),
		'url'    => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $name ? $name : get_the_title( $branch_id ) ),
	);
}

/**
 * Accent palette class for a service pillar name (same mapping as the services archive).
 *
 * @param string $pillar_name Pillar term name.
 * @return string One of walid-minor, walid-antenatal, walid-aesthetic, walid-general.
 */
function walid_pillar_accent_class( $pillar_name ) {
	$pillar_name = (string) $pillar_name;
	if ( false !== stripos( $pillar_name, 'Antenatal' ) ) {
		return 'walid-antenatal';
	}
	if ( false !== stripos( $pillar_name, 'Aesthetic' ) ) {
		return 'walid-aesthetic';
	}
	if ( false !== stripos( $pillar_name, 'General' ) ) {
		return 'walid-general';
	}
	return 'walid-minor';
}

/**
 * The pillar a doctor leads, from the first service in doctor_lead_for.
 *
 * @param int $doctor_id Doctor post ID.
 * @return array{name:string,accent:string}|null Null when the doctor leads no service.
 */
function walid_doctor_pillar( $doctor_id ) {
	$lead_for = (array) get_field( 'doctor_lead_for', $doctor_id );
	foreach ( $lead_for as $service ) {
		$service_id = is_object( $service ) ? $service->ID : (int) $service;
		if ( ! $service_id ) {
			continue;
		}
		$terms = get_the_terms( $service_id, 'pillar' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$name = $terms[0]->name;
			return array(
				'name'   => $name,
				'accent' => walid_pillar_accent_class( $name ),
			);
		}
	}
	return null;
}

/**
 * A doctor's photo: the photo set in wp-admin, else the portrait bundled with the theme
 * (assets/img/team/<post-slug>.webp), else the doctor placeholder.
 *
 * @param int|WP_Post $doctor Doctor post or ID.
 * @param string      $size   Image size for an uploaded photo.
 * @param array       $attr   Extra img attributes (class, loading).
 * @return array{type:string,html:string} type is acf, bundled or placeholder.
 */
function walid_doctor_photo( $doctor, $size = 'large', $attr = array() ) {
	$doctor = get_post( $doctor );
	if ( ! $doctor ) {
		return array( 'type' => 'placeholder', 'html' => '' );
	}
	$name  = get_the_title( $doctor );
	$attr  = wp_parse_args( (array) $attr, array( 'loading' => 'lazy' ) );
	$extra = '';
	foreach ( $attr as $k => $v ) {
		if ( 'alt' === $k || 'src' === $k ) {
			continue;
		}
		$extra .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}

	$photo = get_field( 'doctor_photo', $doctor->ID );
	if ( $photo ) {
		$photo_id = is_array( $photo ) ? (int) $photo['ID'] : (int) $photo;
		$html     = wp_get_attachment_image( $photo_id, $size, false, array_merge( $attr, array( 'alt' => $name ) ) );
		if ( $html ) {
			return array( 'type' => 'acf', 'html' => $html );
		}
	}

	$slug = sanitize_file_name( $doctor->post_name );
	$file = get_stylesheet_directory() . '/assets/img/team/' . $slug . '.webp';
	if ( $slug && file_exists( $file ) ) {
		$dims = @getimagesize( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		$w    = $dims ? (int) $dims[0] : 720;
		$h    = $dims ? (int) $dims[1] : 900;
		$src  = get_stylesheet_directory_uri() . '/assets/img/team/' . $slug . '.webp';
		return array(
			'type' => 'bundled',
			'html' => '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $name ) . '" width="' . $w . '" height="' . $h . '"' . $extra . ' />',
		);
	}

	return array(
		'type' => 'placeholder',
		'html' => '<img src="' . walid_placeholder( 'doctor' ) . '" alt="' . esc_attr( $name ) . '" width="600" height="600"' . $extra . ' />',
	);
}

/**
 * Number of published branches, so the homepage figure follows the real network.
 *
 * @return int
 */
function walid_branch_count() {
	$counts = wp_count_posts( 'branch' );
	$n      = ( $counts && isset( $counts->publish ) ) ? (int) $counts->publish : 0;
	return (int) apply_filters( 'walid_branch_count', $n );
}

/**
 * A small number as an English word (one to twelve), else the numeral.
 *
 * @param int $n Number.
 * @return string
 */
function walid_number_word( $n ) {
	$n     = (int) $n;
	$words = array(
		1  => __( 'one', 'walid' ),
		2  => __( 'two', 'walid' ),
		3  => __( 'three', 'walid' ),
		4  => __( 'four', 'walid' ),
		5  => __( 'five', 'walid' ),
		6  => __( 'six', 'walid' ),
		7  => __( 'seven', 'walid' ),
		8  => __( 'eight', 'walid' ),
		9  => __( 'nine', 'walid' ),
		10 => __( 'ten', 'walid' ),
		11 => __( 'eleven', 'walid' ),
		12 => __( 'twelve', 'walid' ),
	);
	return isset( $words[ $n ] ) ? $words[ $n ] : number_format_i18n( $n );
}

/**
 * Initials for a reviewer avatar: first letter of the first and last word ("Malek A." -> "MA").
 *
 * @param string $name Display name.
 * @return string Up to two capital letters.
 */
function walid_initials( $name ) {
	$words = preg_split( '/\s+/u', trim( wp_strip_all_tags( (string) $name ) ) );
	$words = array_values( array_filter( array_map( static function ( $w ) {
		return trim( $w, ".,'\"()" );
	}, (array) $words ) ) );
	if ( ! $words ) {
		return '';
	}
	$first = mb_substr( $words[0], 0, 1 );
	$last  = count( $words ) > 1 ? mb_substr( $words[ count( $words ) - 1 ], 0, 1 ) : '';
	return mb_strtoupper( $first . $last );
}

/**
 * Stable avatar colour index (0-5) for a name, so a reviewer keeps one colour everywhere.
 * 0 navy, 1 gold, 2 blue, 3 rose, 4 mauve, 5 teal (see .av--N in brand.css).
 *
 * @param string $name Display name.
 * @return int
 */
function walid_avatar_colour_index( $name ) {
	return (int) ( crc32( mb_strtolower( trim( (string) $name ) ) ) % 6 );
}

/**
 * Decorative initials avatar (hidden from screen readers; the name is read from the caption).
 *
 * @param string $name Display name.
 * @return string HTML.
 */
function walid_avatar_html( $name ) {
	$initials = walid_initials( $name );
	if ( '' === $initials ) {
		return '';
	}
	return '<span class="av av--' . walid_avatar_colour_index( $name ) . '" aria-hidden="true">' . esc_html( $initials ) . '</span>';
}
