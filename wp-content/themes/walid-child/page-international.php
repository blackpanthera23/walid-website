<?php
/**
 * Template Name: International Patients
 *
 * v2 design, generated from prototype-v5/international.html by bin/build-v2-templates.py, then wired to WordPress data.
 *
 * @package walid
 */

$u = walid_v2_urls();
walid_v2_open( array( 'current' => 'international', 'theme_color' => '#161C66' ) );
?>
<?php
$walid_b     = walid_v2_branches();
$walid_nb    = count( $walid_b );
$walid_nms   = count( array_filter( $walid_b, static function ( $b ) { return $b['minor']; } ) );
$walid_stats = walid_stats();
?>


<!-- ============================ PAGE HERO ============================ -->
<section class="page-hero">
	<div class="container page-hero-grid">
		<div class="page-hero-copy">
			<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( $u['home'] ); ?>">Home</a><span aria-hidden="true">/</span><span aria-current="page">International patients</span></nav>
			<p class="kicker kicker--light" data-rise><i></i>International patients</p>
			<h1 data-rise>Trusted across the region and beyond</h1>
			<p class="lead" data-rise>Patients travel from across the region and beyond for care with Poliklinik Walid. Message the clinic and our team will help you plan your visit.</p>
			<div class="hero-actions" data-rise>
				<a class="pill pill-wa" href="https://wa.me/60142521684?text=Hi%2C%20I%20am%20an%20international%20patient%20and%20would%20like%20to%20plan%20a%20visit." target="_blank" rel="noopener"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><span>WhatsApp us to plan a visit</span></a>
			</div>
			<ul class="hero-stats" data-rise>
				<li><b><?php echo esc_html( count( walid_international_countries() ) ); ?></b><span><?php esc_html_e( 'countries', 'walid' ); ?></span></li>
				<li><b><?php echo esc_html( $walid_stats['rating'] ); ?></b><span><?php esc_html_e( 'Google rating', 'walid' ); ?></span></li>
				<li><b><?php echo esc_html( $walid_stats['tiktok'] ); ?></b><span><?php esc_html_e( 'on TikTok', 'walid' ); ?></span></li>
			</ul>
		</div>
		<figure class="page-hero-visual" data-rise>
			<img src="<?php echo esc_url( walid_v2_img( 'intl.webp' ) ); ?>" alt="Waiting area at a Poliklinik Walid clinic, with flags of patients' home countries along the ceiling" width="1080" height="810" fetchpriority="high" />
		</figure>
	</div>
	<svg class="page-arch" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true" focusable="false">
		<path class="arch-line" d="M0 114C400 18 1040 18 1440 114" />
		<path d="M0 120V112C400 30 1040 30 1440 112V120Z" fill="#fff" />
	</svg>
</section>

<!-- ============================ COUNTRIES ============================ -->
<section class="band band-white">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>Where our patients come from</p>
				<h2>Patients travel from around the world</h2>
			</div>
			<p class="sec-note">A snapshot of the countries our patients come from.</p>
		</header>
		<ul class="flag-grid" data-group>
			<?php foreach ( walid_international_countries() as $c ) : ?>
				<li><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/flags/' . strtolower( $c['iso'] ) . '.png' ); ?>" alt="" width="80" height="53" loading="lazy" /><?php echo esc_html( $c['name'] ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<!-- ============================ WHY ============================ -->
<section class="band band-cream">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>Why patients travel to us</p>
				<h2>Care worth the journey</h2>
			</div>
		</header>
		<ul class="why" data-group>
			<li>
				<span class="std-ico"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M24 4 40 10v12c0 10-7 18-16 22C15 40 8 32 8 22V10z"/><path d="m17 24 5 5 9-10"/></svg></span>
				<h3>Surgeon-led, widely trusted</h3>
				<p>Surgeon-led day-care surgery and specialist care, backed by a large and active community across TikTok, Facebook and Instagram and a strong record of Google reviews.</p>
			</li>
			<li>
				<span class="std-ico"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="17"/><path d="M24 13v11l7 4"/></svg></span>
				<h3>Care that respects your time</h3>
				<p>Hospital-grade care, the smart choice, with many procedures assessed and completed in a single day.</p>
			</li>
			<li>
				<span class="std-ico"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M8 10h32v22H22l-9 8v-8H8z"/><path d="M16 19h16M16 25h9"/></svg></span>
				<h3>Plan with a real person</h3>
				<p>Message us on WhatsApp before you travel. We will confirm which branch to visit, suggest timing, and tell you what to prepare, so your trip is straightforward from the start.</p>
			</li>
		</ul>
	</div>
</section>

<!-- ============================ PLANNING ============================ -->
<section class="band band-white">
	<div class="container plan">
		<div data-reveal>
			<p class="kicker"><i></i>Planning your visit</p>
			<h2 class="plan-title">A short trip, handled from start to finish</h2>
			<ul class="ticks ticks--dark">
				<li><b>Plan before you fly</b>Message us on WhatsApp with your questions. We confirm the right branch and what to prepare.</li>
				<li><b>Treated in one visit</b>Day-care procedures fit a short trip. Most patients are home the same day.</li>
				<li><b>Still reachable after</b>Aftercare advice before you leave, and a team you can still message once you are home.</li>
			</ul>
			<a class="pill pill-wa" href="https://wa.me/60142521684?text=Hi%2C%20I%20am%20an%20international%20patient%20and%20would%20like%20to%20plan%20a%20visit." target="_blank" rel="noopener"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><span>Plan my visit on WhatsApp</span></a>
		</div>
		<figure class="rev rev--feature" data-reveal>
			<p class="stars stars--sm" aria-label="5 out of 5"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-star"/></svg><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-star"/></svg><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-star"/></svg><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-star"/></svg><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-star"/></svg></p>
			<blockquote>I saw your clinic on tiktok and there were so many good feedbacks. So I came here to Malaysia to have ear keloid surgery 🥰 the staff are so friendly and the doctor also so niece. Anyways im from philippine . Thank you so much doc walid for doing great 🥰💕</blockquote>
			<figcaption><span class="av av--1" aria-hidden="true">EH</span><span class="rev-who"><b>Ellen Marie H.</b><span><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/flags/ph.png' ); ?>" alt="" width="20" height="13" /> From the Philippines &middot; Keloid removal &middot; Google review</span></span></figcaption>
		</figure>
	</div>
</section>

<!-- ============================ CENTRES ============================ -->
<section class="band band-cool">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>Where to go</p>
				<h2>Our minor surgery centres</h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( $u['branches'] ); ?>">All branches <svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-arrow"/></svg></a>
		</header>
		<div class="centres" data-group>
			<?php foreach ( array_filter( walid_v2_branches(), static function ( $b ) { return $b['minor']; } ) as $b ) : ?>
				<article class="centre">
					<img src="<?php echo esc_url( $b['img'] ); ?>" alt="<?php echo esc_attr( $b['alt'] ); ?>" width="640" height="480" loading="lazy" />
					<div>
						<h3><a href="<?php echo esc_url( $b['url'] ); ?>"><?php echo esc_html( $b['name'] ); ?></a><?php echo $b['hq'] ? ' <span class="badge badge--gold">HQ</span>' : ''; ?></h3>
						<p class="pin-line"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg><?php echo esc_html( $b['area'] ); ?></p>
						<a class="dir-link" href="<?php echo esc_url( $b['dir'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Directions', 'walid' ); ?></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ============================ FAQ ============================ -->
<section class="band band-white">
	<div class="container faq-wrap">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>Questions</p>
				<h2>Before you travel</h2>
			</div>
		</header>
		<div class="faq" data-reveal>
			<details open>
				<summary>How do I book as an international patient?</summary>
				<p>Message us on WhatsApp at 014-252 1684 before you travel. Our team will confirm the right branch, suggest timing and tell you what to prepare.</p>
			</details>
			<details>
				<summary>Which branch should I visit?</summary>
				<p>Minor surgery is performed at our centres in Ampang, Jalan Baru, Tasek Gelugor and Sungai Petani. We will suggest the one that fits your trip.</p>
			</details>
			<details>
				<summary>Can my procedure fit a short trip?</summary>
				<p>Many day-care procedures are assessed and completed in a single visit, and most patients are home the same day. We confirm timing once we understand your case.</p>
			</details>
			<details>
				<summary>Can I still reach you after I fly home?</summary>
				<p>Yes. You get aftercare advice before you leave, and you can still message our team once you are home.</p>
			</details>
		</div>
	</div>
</section>

<?php
walid_v2_close( array( 'cta_title' => __( 'Planning a trip for treatment? Message us.', 'walid' ), 'cta_text' => __( 'Tell us what you need and when you arrive. Our team replies with the right branch, doctor and time for you.', 'walid' ) ) );
