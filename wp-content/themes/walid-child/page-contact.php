<?php
/**
 * Template Name: Contact
 *
 * v2 design, generated from prototype-v5/contact.html by bin/build-v2-templates.py, then wired to WordPress data.
 *
 * @package walid
 */

$u = walid_v2_urls();
walid_v2_open( array( 'current' => 'contact', 'theme_color' => '#161C66' ) );
?>
<?php
$walid_b     = walid_v2_branches();
$walid_nb    = count( $walid_b );
$walid_nms   = count( array_filter( $walid_b, static function ( $b ) { return $b['minor']; } ) );
$walid_stats = walid_stats();
?>


<!-- ============================ PAGE HERO ============================ -->
<section class="page-hero page-hero--plate">
	<div class="slot-plate" data-slot="contact-hero" aria-hidden="true"><i class="sp-ring"></i><i class="sp-dot sp-dot--a"></i><i class="sp-dot sp-dot--b"></i><i class="sp-dot sp-dot--c"></i></div>
	<div class="container page-hero-grid">
		<div class="page-hero-copy">
			<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( $u['home'] ); ?>">Home</a><span aria-hidden="true">/</span><span aria-current="page">Contact</span></nav>
			<p class="kicker kicker--light" data-rise><i></i>Contact</p>
			<h1 data-rise>Message us on WhatsApp</h1>
			<p class="lead" data-rise>Tell us what you need and our team replies with the right branch, doctor and time. Every appointment is arranged on WhatsApp.</p>
			<div class="hero-actions" data-rise>
				<a class="pill pill-wa" href="https://wa.me/60142521684?text=Hi%20Poliklinik%20Walid%2C%20I%20have%20a%20general%20enquiry." target="_blank" rel="noopener"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><span>WhatsApp us</span></a>
				<a class="pill pill-ghost" href="#branches"><span>Find a branch</span></a>
			</div>
		</div>
		<figure class="page-hero-visual" data-rise>
			<img src="<?php echo esc_url( walid_v2_img( 'br-ampang.webp' ) ); ?>" alt="Poliklinik Walid Ampang shopfront" width="640" height="480" fetchpriority="high" />
		</figure>
	</div>
	<svg class="page-arch" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true" focusable="false">
		<path class="arch-line" d="M0 114C400 18 1040 18 1440 114" />
		<path d="M0 120V112C400 30 1040 30 1440 112V120Z" fill="#fff" />
	</svg>
</section>

<!-- ============================ LINES ============================ -->
<section class="band band-white" id="lines">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>Two WhatsApp lines</p>
				<h2>Pick the line that fits your question</h2>
			</div>
		</header>
		<div class="lines" data-group>
			<article class="line-card">
				<span class="line-ico"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg></span>
				<p class="pillar">General enquiries</p>
				<h3>014-252 1684</h3>
				<p>Appointments, family practice, antenatal care and pregnancy scans, aesthetics, physiotherapy and international patients.</p>
				<a class="pill pill-wa" href="https://wa.me/60142521684?text=Hi%20Poliklinik%20Walid%2C%20I%20have%20a%20general%20enquiry." target="_blank" rel="noopener"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><span>WhatsApp general</span></a>
			</article>
			<article class="line-card line-card--ms p-minor">
				<span class="line-ico"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg></span>
				<p class="pillar">Minor surgery</p>
				<h3>017-549 7593</h3>
				<p>Lipoma, cysts, moles, skin tags, warts, xanthelasma, circumcision and other day-care procedures at our four surgical centres.</p>
				<a class="pill pill-wa" href="https://wa.me/60175497593?text=Hi%2C%20I%20would%20like%20to%20ask%20about%20minor%20surgery." target="_blank" rel="noopener"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><span>WhatsApp minor surgery</span></a>
			</article>
		</div>
	</div>
</section>

<!-- ============================ BRANCH DIRECTORY ============================ -->
<section class="band band-cream" id="branches">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>Our branches</p>
				<h2><?php echo esc_html( $walid_nb ? sprintf( /* translators: %s: number word */ __( '%s clinics, one WhatsApp away', 'walid' ), ucfirst( walid_number_word( $walid_nb ) ) ) : __( 'Our clinics, one WhatsApp away', 'walid' ) ); ?></h2>
			</div>
			<p class="sec-note">Message us before you visit and we will confirm the right branch for you.</p>
		</header>
		<div class="dir">
			<?php foreach ( walid_v2_region_labels() as $walid_g => $walid_label ) : ?>
				<?php
				$walid_in = array_filter( walid_v2_branches(), static function ( $b ) use ( $walid_g ) { return $b['group'] === $walid_g; } );
				if ( ! $walid_in ) {
					continue;
				}
				?>
				<div class="dir-region" data-group>
					<h3 class="region"><?php echo esc_html( $walid_label ); ?></h3>
					<?php foreach ( $walid_in as $b ) : ?>
						<article class="br" id="br-<?php echo esc_attr( $b['slug'] ); ?>">
							<img src="<?php echo esc_url( $b['img'] ); ?>" alt="<?php echo esc_attr( $b['alt'] ); ?>" width="640" height="480" loading="lazy" />
							<div class="br-body">
								<h4><a href="<?php echo esc_url( $b['url'] ); ?>"><?php echo esc_html( $b['name'] ); ?></a><?php echo $b['hq'] ? ' <span class="badge badge--gold">HQ</span>' : ''; ?></h4>
								<p class="badges"><?php echo walid_v2_branch_badges( $b ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
								<p class="pin-line"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg><?php echo esc_html( $b['addr'] ? $b['addr'] : $b['area'] ); ?></p>
								<p class="br-actions"><a class="wa-link" href="<?php echo $b['wa']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><?php esc_html_e( 'WhatsApp', 'walid' ); ?></a><a class="dir-link" href="<?php echo esc_url( $b['dir'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Directions', 'walid' ); ?></a></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ============================ HEAD OFFICE + SOCIAL ============================ -->
<section class="band band-white" id="head-office">
	<div class="container hq-grid">
		<article class="hq-card" data-reveal>
			<p class="kicker"><i></i>Head office</p>
			<h2>Poliklinik Walid Ampang</h2>
			<p class="pin-line"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg>No 1, Block 2, City Garden Commercial Centre, Taman Nirwana, 68000 Ampang, Selangor</p>
			<a class="pill pill-outline" href="https://www.google.com/maps/search/?api=1&amp;query=Poliklinik%20Walid%20Ampang" target="_blank" rel="noopener"><span>Directions to head office</span></a>
		</article>
		<article class="social-card" data-reveal>
			<p class="kicker"><i></i>Follow us</p>
			<h2>See our work on social media</h2>
			<p>Dr Walid explains common procedures in short videos, in Bahasa Malaysia.</p>
			<ul class="social social--dark">
				<li><a href="https://www.tiktok.com/@drwalidutagha" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-tiktok"/></svg><span>TikTok <b>561K</b></span></a></li>
				<li><a href="https://www.facebook.com/profile.php?id=100080089330356" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-facebook"/></svg><span>Facebook <b>119K</b></span></a></li>
				<li><a href="https://www.instagram.com/drwalidutagha/" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-instagram"/></svg><span>Instagram <b>30.8K</b></span></a></li>
			</ul>
		</article>
	</div>
</section>

<?php
walid_v2_close( array( 'cta_title' => __( 'Ready when you are. Message us.', 'walid' ), 'cta_text' => __( 'Tell us what you need. Our team replies with the right branch, doctor and time for you.', 'walid' ) ) );
