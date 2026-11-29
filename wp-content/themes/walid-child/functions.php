<?php
/**
 * Walid Child theme bootstrap.
 *
 * Child theme on Astra. Loads brand tokens (ported from the prototype) + Fraunces/Inter,
 * registers the WhatsApp config, and wires custom templates/patterns (added in later tasks).
 *
 * @package walid
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ACF safety shim.
 *
 * The theme reads CPT data via get_field(). If ACF is ever missing/deactivated, calling it would
 * be a PHP fatal (white screen). This fallback returns null so templates degrade to their draft
 * copy instead of crashing. When ACF is active, this stub is NOT defined and the real function
 * is used. Also surfaces an admin notice so the missing dependency is obvious.
 */
if ( ! function_exists( 'get_field' ) ) {
	/**
	 * Fallback get_field() when ACF is not active.
	 *
	 * @return null Always null (no field data available).
	 */
	function get_field() {
		return null;
	}

	add_action(
		'admin_notices',
		function () {
			if ( current_user_can( 'activate_plugins' ) ) {
				echo '<div class="notice notice-error"><p><strong>Walid theme:</strong> Advanced Custom Fields (ACF) is required and not active. Activate it so branch, service, doctor, and procedure content displays.</p></div>';
			}
		}
	);
}

/**
 * WhatsApp numbers, in one place (used by the floating button + CTAs).
 * Minor-surgery pages route to the minor-surgery line; everything else to general.
 */
define( 'WALID_WA_GENERAL', '60142521684' );       // 014-252 1684
define( 'WALID_WA_MINOR_SURGERY', '60175497593' ); // 017-549 7593

// Theme helpers (WhatsApp links, social config, CPT queries).
require_once get_stylesheet_directory() . '/inc/helpers.php';

// SEO + schema (branch MedicalClinic, org aggregate rating, skip link).
require_once get_stylesheet_directory() . '/inc/seo.php';

// Google Places reviews (live, cached) for branch pages.
require_once get_stylesheet_directory() . '/inc/google-reviews.php';

// WhatsApp click counters (first-party, no personal data). Report: Tools > WhatsApp clicks.
require_once get_stylesheet_directory() . '/inc/wa-tracking.php';
// Parent (Astra) settings cannot override the brand palette or turn on a transparent header.
require_once get_stylesheet_directory() . '/inc/parent-compat.php';
// Tools > Walid content: creates the bundled branches, services, doctors and reviews if missing.
require_once get_stylesheet_directory() . '/inc/content-import.php';

// Editor block patterns (reusable branded sections for staff).
require_once get_stylesheet_directory() . '/inc/patterns.php';

/**
 * Enqueue parent styles, child brand tokens, and web fonts.
 */
function walid_enqueue_assets() {
	$theme   = wp_get_theme();
	$version = $theme->get( 'Version' );

	// Parent (Astra) stylesheet.
	wp_enqueue_style(
		'astra-parent',
		get_template_directory_uri() . '/style.css',
		array(),
		$theme->parent() ? $theme->parent()->get( 'Version' ) : $version
	);

	// Web fonts: Fraunces (headings) + Inter (body), self-hosted in assets/fonts/ (variable woff2,
	// latin + latin-ext). Not loaded from Google: on the live site the cookie banner held back
	// Google requests until consent, so first-time visitors saw Georgia and Arial instead.
	wp_enqueue_style(
		'walid-fonts',
		get_stylesheet_directory_uri() . '/assets/fonts/fonts.css',
		array(),
		$version
	);

	// Child brand tokens (ported 1:1 from the prototype :root).
	wp_enqueue_style(
		'walid-brand',
		get_stylesheet_directory_uri() . '/assets/css/brand.css',
		array( 'astra-parent', 'walid-fonts' ),
		$version
	);

	// The theme header file (style.css) so WP registers the active child stylesheet.
	wp_enqueue_style(
		'walid-child',
		get_stylesheet_uri(),
		array( 'walid-brand' ),
		$version
	);

	// UI/UX polish + motion (site-wide).
	wp_enqueue_style(
		'walid-enhance',
		get_stylesheet_directory_uri() . '/assets/css/enhance.css',
		array( 'walid-brand' ),
		$version
	);

	// Scroll-reveal (deferred, reduced-motion aware).
	wp_enqueue_script(
		'walid-reveal',
		get_stylesheet_directory_uri() . '/assets/js/reveal.js',
		array(),
		$version,
		true
	);

	// Professional motion system (hero choreography, scroll reveals, stagger, polish).
	// filemtime() as version so edits bust the cache during development.
	$motion_css = get_stylesheet_directory() . '/assets/css/motion.css';
	$motion_js  = get_stylesheet_directory() . '/assets/js/motion.js';
	wp_enqueue_style(
		'walid-motion',
		get_stylesheet_directory_uri() . '/assets/css/motion.css',
		array( 'walid-enhance' ),
		file_exists( $motion_css ) ? (string) filemtime( $motion_css ) : $version
	);
	wp_enqueue_script(
		'walid-motion',
		get_stylesheet_directory_uri() . '/assets/js/motion.js',
		array( 'walid-reveal' ),
		file_exists( $motion_js ) ? (string) filemtime( $motion_js ) : $version,
		true
	);

	// Homepage (Concept 4, editorial). Self-contained: its own styles and motion, so the site-wide
	// motion layer (which targets the older markup) is switched off on this page only.
	if ( is_front_page() ) {
		$home_css = get_stylesheet_directory() . '/assets/css/home.css';
		$home_js  = get_stylesheet_directory() . '/assets/js/home.js';
		wp_dequeue_style( 'walid-motion' );
		wp_dequeue_script( 'walid-motion' );
		wp_enqueue_style(
			'walid-home',
			get_stylesheet_directory_uri() . '/assets/css/home.css',
			array( 'walid-brand', 'walid-enhance' ),
			file_exists( $home_css ) ? (string) filemtime( $home_css ) : $version
		);
		wp_enqueue_script(
			'walid-home',
			get_stylesheet_directory_uri() . '/assets/js/home.js',
			array(),
			file_exists( $home_js ) ? (string) filemtime( $home_js ) : $version,
			true
		);
	}

	// Singular CPT template styles.
	if ( is_singular( array( 'branch', 'service', 'doctor' ) ) ) {
		wp_enqueue_style(
			'walid-single',
			get_stylesheet_directory_uri() . '/assets/css/single.css',
			array( 'walid-brand' ),
			$version
		);
	}

	// Procedure (per-treatment) page styles.
	if ( is_singular( 'procedure' ) ) {
		wp_enqueue_style(
			'walid-procedure',
			get_stylesheet_directory_uri() . '/assets/css/procedure.css',
			array( 'walid-brand' ),
			$version
		);
	}

	// Archive (listing) + custom page template styles (all use the .walid-archive shell).
	if (
		is_post_type_archive( array( 'branch', 'service', 'doctor' ) )
		|| is_page_template( array( 'page-international.php', 'page-governance.php', 'page-contact.php' ) )
	) {
		wp_enqueue_style(
			'walid-archive',
			get_stylesheet_directory_uri() . '/assets/css/archive.css',
			array( 'walid-brand' ),
			$version
		);
	}

	// Services archive: premium procedure show-more toggle.
	if ( is_post_type_archive( 'service' ) ) {
		wp_enqueue_script(
			'walid-services',
			get_stylesheet_directory_uri() . '/assets/js/services.js',
			array(),
			$version,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'walid_enqueue_assets' );

/**
 * Motion flag. Runs in <head> before first paint: marks the page as "motion allowed" so the hidden
 * start states in motion.css apply with no flash. Skipped for reduced-motion users. If motion.js has
 * not taken over within 3.5s (blocked, slow or errored), the flag is removed and content shows.
 */
function walid_motion_flag() {
	?>
<script>(function(d){try{var m=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;if(m||!('IntersectionObserver' in window)){return;}var c=d.documentElement;c.classList.add('m-js');setTimeout(function(){if(!c.classList.contains('m-ready')){c.classList.remove('m-js');}},3500);}catch(e){}})(document);</script>
	<?php
}
add_action( 'wp_head', 'walid_motion_flag', 1 );

/**
 * Site-wide brand footer: group blurb, social links (real hrefs), explore links, contact,
 * and the compliance line. Rendered before the floating button.
 */
function walid_brand_footer() {
	$socials = walid_social_links();
	?>
	<footer class="walid-footer" role="contentinfo">
		<div class="container">
			<div class="walid-footer-grid">
				<div>
					<div class="walid-footer-brand">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/logo.jpg' ); ?>" alt="<?php esc_attr_e( 'Poliklinik Walid', 'walid' ); ?>" width="40" height="40" />
						<span><?php esc_html_e( 'Poliklinik Walid', 'walid' ); ?></span>
					</div>
					<p><?php esc_html_e( 'Surgeon-led day-care minor surgery, aesthetics and women\'s health, with general practice across our branch network.', 'walid' ); ?></p>
					<div class="walid-socials">
						<?php foreach ( $socials as $s ) : ?>
							<a href="<?php echo esc_url( $s['url'] ); ?>" title="<?php echo esc_attr( $s['label'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $s['short'] ); ?></a>
						<?php endforeach; ?>
					</div>
				</div>
				<div>
					<h4><?php esc_html_e( 'Services', 'walid' ); ?></h4>
					<ul>
						<?php
						// The four care pillars, each linking to its lead service page when one
						// exists, else falling back to the services archive.
						$footer_pillars = array(
							'Minor Surgery',
							'Aesthetics',
							"Antenatal & Women's Health",
							'General Medicine',
						);
						$services_archive = get_post_type_archive_link( 'service' );
						foreach ( $footer_pillars as $fp ) :
							$fp_term = get_term_by( 'name', $fp, 'pillar' );
							$fp_link = $services_archive;
							if ( $fp_term ) {
								$fp_services = get_posts(
									array(
										'post_type'      => 'service',
										'posts_per_page' => 1,
										'orderby'        => 'menu_order title',
										'order'          => 'ASC',
										'fields'         => 'ids',
										'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
											array(
												'taxonomy' => 'pillar',
												'field'    => 'term_id',
												'terms'    => $fp_term->term_id,
											),
										),
									)
								);
								if ( $fp_services ) {
									$fp_link = get_permalink( $fp_services[0] );
								}
							}
							?>
							<li><a href="<?php echo esc_url( $fp_link ); ?>"><?php echo esc_html( $fp ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<div>
					<h4><?php esc_html_e( 'Branches', 'walid' ); ?></h4>
					<ul>
						<?php
						// Up to six branches, then a link to the full network.
						$footer_branches = get_posts(
							array(
								'post_type'      => 'branch',
								'posts_per_page' => 6,
								'orderby'        => 'menu_order title',
								'order'          => 'ASC',
							)
						);
						if ( $footer_branches ) :
							foreach ( $footer_branches as $fb ) :
								?>
								<li><a href="<?php echo esc_url( get_permalink( $fb ) ); ?>"><?php echo esc_html( get_the_title( $fb ) ); ?></a></li>
							<?php endforeach; ?>
							<li><a href="<?php echo esc_url( get_post_type_archive_link( 'branch' ) ); ?>"><?php esc_html_e( 'All branches', 'walid' ); ?></a></li>
						<?php else : ?>
							<li><a href="<?php echo esc_url( get_post_type_archive_link( 'branch' ) ); ?>"><?php esc_html_e( 'All branches', 'walid' ); ?></a></li>
							<li><a href="<?php echo esc_url( get_post_type_archive_link( 'doctor' ) ); ?>"><?php esc_html_e( 'Our doctors', 'walid' ); ?></a></li>
						<?php endif; ?>
					</ul>
				</div>
				<div>
					<h4><?php esc_html_e( 'Contact', 'walid' ); ?></h4>
					<ul>
						<li><a href="<?php echo walid_whatsapp_url( 'general' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp (general): 014-252 1684', 'walid' ); ?></a></li>
						<li><a href="<?php echo walid_whatsapp_url( 'minor_surgery' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp (surgery): 017-549 7593', 'walid' ); ?></a></li>
					</ul>
				</div>
			</div>
			<div class="walid-legal">
				<?php esc_html_e( 'MMC-registered doctors. Patient records kept confidential under the PDPA 2010.', 'walid' ); ?><br />
				<?php esc_html_e( 'Walid Healthcare Group Sdn. Bhd. (1466692-A).', 'walid' ); ?>
			</div>
		</div>
	</footer>
	<?php
}
add_action( 'wp_footer', 'walid_brand_footer', 5 );

/**
 * Site-wide floating WhatsApp button. Minor-surgery singulars route to the surgery line.
 */
function walid_floating_whatsapp() {
	$context = 'general';
	if ( is_singular( 'service' ) && 'minor_surgery' === get_field( 'service_wa_routing' ) ) {
		$context = 'minor_surgery';
	}
	if ( is_singular( 'branch' ) && get_field( 'branch_provides_minor_surgery' ) ) {
		$context = 'minor_surgery';
	}
	printf(
		'<a class="walid-fab" href="%s" target="_blank" rel="noopener">%s %s</a>',
		walid_whatsapp_url( $context, __( 'Hi Poliklinik Walid, I have a question.', 'walid' ) ),
		'&#128172;',
		esc_html__( 'WhatsApp us', 'walid' )
	);
}
add_action( 'wp_footer', 'walid_floating_whatsapp' );

/**
 * Preload the two latin font files used above the fold so text renders in the brand fonts
 * without a swap. (Fonts are self-hosted; no third-party preconnect is needed.)
 */
function walid_font_preload() {
	$base = get_stylesheet_directory_uri() . '/assets/fonts/';
	// v2 pages use Inter only.
	$files = ( function_exists( 'walid_is_v2_page' ) && walid_is_v2_page() ) ? array( 'inter-latin.woff2' ) : array( 'fraunces-latin.woff2', 'inter-latin.woff2' );
	foreach ( $files as $file ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $base . $file ) );
	}
}
add_action( 'wp_head', 'walid_font_preload', 2 );

/**
 * Theme setup: text domain (translatable later, English-only now) + supports.
 */
function walid_setup() {
	load_child_theme_textdomain( 'walid', get_stylesheet_directory() . '/languages' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'style', 'script', 'navigation-widgets' ) );
}
add_action( 'after_setup_theme', 'walid_setup' );

/**
 * Point ACF local JSON at the child theme so field groups are version-controlled and auto-sync
 * on any install (no manual admin setup needed).
 */
function walid_acf_json_save_point( $path ) {
	return get_stylesheet_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'walid_acf_json_save_point' );

function walid_acf_json_load_point( $paths ) {
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'walid_acf_json_load_point' );

// v2 design (theme 1.0.0): v2 header and footer site-wide; full v2 homepage, International, About, Contact.
require_once get_stylesheet_directory() . '/inc/v2.php';
