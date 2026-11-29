<?php
/**
 * Front page (v2 homepage).
 *
 * v2 design, generated from prototype-v5/index.html by bin/build-v2-templates.py, then wired to WordPress data.
 *
 * @package walid
 */

$u = walid_v2_urls();
walid_v2_open( array( 'current' => '', 'theme_color' => '#232B8F' ) );
?>
<?php
$walid_b     = walid_v2_branches();
$walid_nb    = count( $walid_b );
$walid_nms   = count( array_filter( $walid_b, static function ( $b ) { return $b['minor']; } ) );
$walid_stats = walid_stats();
?>


<!-- ============================ HERO ============================ -->
<section class="hero" id="top">
	<div class="hero-bg" aria-hidden="true"></div>
	<div class="container hero-grid">
		<div class="hero-copy">
			<p class="kicker" data-rise><i></i>Walid Healthcare Group</p>
			<h1 data-rise>Surgeon-led care for the whole family</h1>
			<p class="lead" data-rise>Day-care minor surgery, antenatal care, aesthetics and general practice across our clinics in the Klang Valley and the North.</p>
			<div class="hero-actions" data-rise>
				<a class="pill pill-wa" href="https://wa.me/60142521684?text=Hi%20Poliklinik%20Walid%2C%20I%20have%20a%20question." target="_blank" rel="noopener">
					<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><span>WhatsApp us</span>
				</a>
				<a class="pill pill-outline" href="#services"><span>View services</span></a>
			</div>
		</div>

		<div class="hero-team">
			<span class="halo" aria-hidden="true"><i></i></span>
			<figure class="hero-doc hero-doc--walid">
				<img src="<?php echo esc_url( walid_v2_img( 'dr-walid.webp' ) ); ?>" alt="Dr Walid Utagha" width="314" height="1150" fetchpriority="high" />
				<figcaption class="doc-chip" data-pop><b>Dr Walid Utagha</b><span>Minor surgery</span></figcaption>
			</figure>
			<figure class="hero-doc hero-doc--anis">
				<img src="<?php echo esc_url( walid_v2_img( 'dr-anis.webp' ) ); ?>" alt="Dr Anis" width="283" height="1150" />
				<figcaption class="doc-chip doc-chip--rose" data-pop><b>Dr Anis</b><span>Antenatal &amp; women&rsquo;s health</span></figcaption>
			</figure>
		</div>
	</div>

	<!-- The Walid arch: a single navy dome with a gold hairline above it. -->
	<svg class="hero-arch" viewBox="0 0 1440 160" preserveAspectRatio="none" aria-hidden="true" focusable="false">
		<path class="arch-line" d="M0 127C400 27 1040 27 1440 127" />
		<path class="arch-fill" d="M0 160V146C400 52 1040 52 1440 146V160Z" />
	</svg>
</section>

<!-- ============================ PROOF ============================ -->
<div class="proof-wrap">
	<div class="container">
		<?php walid_v2_proof(); ?>
	</div>
</div>

<!-- ============================ ABOUT + WALID STANDARD ============================ -->
<section class="band band-cream" id="about">
	<div class="container">
		<div class="about-card" data-reveal>
			<div class="about-copy">
				<p class="kicker"><i></i>About us</p>
				<h2>Poliklinik Walid</h2>
				<p>Poliklinik Walid is a network of clinics under Walid Healthcare Group Sdn. Bhd., led by our principal doctor, Dr Walid Utagha. We are known for day-care minor surgery: you are assessed, treated in one visit and home the same day.</p>
				<p>Our surgical centres in Ampang, Jalan Baru, Tasek Gelugor and Sungai Petani are backed by general practice across the network, with antenatal care, aesthetics and physiotherapy alongside.</p>
				<ul class="facts">
					<?php if ( $walid_nb ) : ?><li><b><?php echo esc_html( $walid_nb ); ?></b><span><?php esc_html_e( 'branches', 'walid' ); ?></span></li><?php endif; ?>
					<?php if ( $walid_nms ) : ?><li><b><?php echo esc_html( $walid_nms ); ?></b><span><?php esc_html_e( 'minor surgery centres', 'walid' ); ?></span></li><?php endif; ?>
					<li><b>2021</b><span><?php esc_html_e( 'founded', 'walid' ); ?></span></li>
				</ul>
				<a class="text-link" href="<?php echo esc_url( $u['about'] ); ?>">About &amp; governance <svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-arrow"/></svg></a>
			</div>
			<figure class="about-photo">
				<img src="<?php echo esc_url( walid_v2_img( 'about.webp' ) ); ?>" alt="Reception counter at a Poliklinik Walid clinic" width="960" height="720" loading="lazy" />
			</figure>
		</div>

		<header class="sec-head sec-head--center" data-reveal>
			<div>
				<p class="kicker"><i></i>The Walid standard</p>
				<h2>What you can expect, every visit</h2>
			</div>
		</header>
		<ul class="standard" data-group>
			<li>
				<span class="std-ico"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M24 4 40 10v12c0 10-7 18-16 22C15 40 8 32 8 22V10z"/><path d="m17 24 5 5 9-10"/></svg></span>
				<h3>Surgeon-led</h3>
				<p>Assessed by experienced, MMC-registered doctors who explain every option clearly.</p>
			</li>
			<li>
				<span class="std-ico"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="17"/><path d="M24 13v11l7 4"/></svg></span>
				<h3>Day-care</h3>
				<p>Treated in one visit and home the same day, with less time away from work and family.</p>
			</li>
			<li>
				<span class="std-ico"><svg viewBox="0 0 48 48" aria-hidden="true"><rect x="8" y="8" width="32" height="32" rx="9"/><path d="M24 16v16M16 24h16"/></svg></span>
				<h3>Hospital-grade</h3>
				<p>The clinical standard you would expect from a hospital, at the speed and price of a clinic.</p>
			</li>
			<li>
				<span class="std-ico"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M8 10h32v22H22l-9 8v-8H8z"/><path d="M16 19h16M16 25h9"/></svg></span>
				<h3>Always reachable</h3>
				<p>Message our team on WhatsApp before and after your visit. A real person replies.</p>
			</li>
		</ul>
	</div>
</section>

<!-- ============================ SERVICES ============================ -->
<section class="band band-white" id="services">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>Our services</p>
				<h2>Care for every stage of life</h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( $u['services'] ); ?>">See all services <svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-arrow"/></svg></a>
		</header>

		<div class="svc-grid" data-group>
			<article class="svc svc--feature p-minor">
				<div class="svc-media"><img src="<?php echo esc_url( walid_v2_img( 'svc-minor.webp' ) ); ?>" alt="Dr Walid giving local anaesthetic before a minor procedure" width="720" height="1018" loading="lazy" /><span class="tag">Our specialty</span></div>
				<div class="svc-body">
					<p class="pillar">Minor surgery</p>
					<h3>Minor surgery, done in a day</h3>
					<p>Surgeon-led day-care minor surgery at our Central and Northern centres.</p>
					<ul class="chips"><li>Lipoma</li><li>Cysts</li><li>Moles &amp; skin tags</li><li>Warts</li><li>Xanthelasma</li><li>Circumcision</li></ul>
					<a class="pill pill-wa pill-sm" href="https://wa.me/60175497593?text=Hi%2C%20I%20would%20like%20to%20ask%20about%20minor%20surgery." target="_blank" rel="noopener"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><span>WhatsApp the surgery team</span></a>
				</div>
			</article>
			<article class="svc p-women">
				<div class="svc-media"><img src="<?php echo esc_url( walid_v2_img( 'svc-antenatal.webp' ) ); ?>" alt="Antenatal room with an ultrasound machine" width="800" height="500" loading="lazy" /></div>
				<div class="svc-body">
					<p class="pillar">Women&rsquo;s health</p>
					<h3>Antenatal care</h3>
					<p>Antenatal care led by a dedicated doctor.</p>
					<a class="wa-link" href="https://wa.me/60142521684?text=Hi%2C%20I%20would%20like%20to%20ask%20about%20antenatal%20care." target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg>Ask on WhatsApp</a>
				</div>
			</article>
			<article class="svc p-women">
				<div class="svc-media"><img src="<?php echo esc_url( walid_v2_img( 'svc-scan.webp' ) ); ?>" alt="Scan room with an ultrasound machine and examination bed" width="800" height="500" loading="lazy" /></div>
				<div class="svc-body">
					<p class="pillar">Women&rsquo;s health</p>
					<h3>Pregnancy scan</h3>
					<p>Pregnancy checks from 7 weeks of gestation.</p>
					<a class="wa-link" href="https://wa.me/60142521684?text=Hi%2C%20I%20would%20like%20to%20ask%20about%20a%20pregnancy%20scan." target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg>Ask on WhatsApp</a>
				</div>
			</article>
			<article class="svc p-aes">
				<div class="svc-media"><img src="<?php echo esc_url( walid_v2_img( 'svc-aesthetic.webp' ) ); ?>" alt="Treatment room with a padded bed" width="800" height="500" loading="lazy" /></div>
				<div class="svc-body">
					<p class="pillar">Aesthetics</p>
					<h3>Wellness &amp; aesthetics</h3>
					<p>Doctor-led wellness and aesthetic treatments.</p>
					<a class="wa-link" href="https://wa.me/60142521684?text=Hi%2C%20I%20would%20like%20to%20ask%20about%20wellness%20and%20aesthetic%20treatments." target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg>Ask on WhatsApp</a>
				</div>
			</article>
			<article class="svc p-family">
				<div class="svc-media"><img src="<?php echo esc_url( walid_v2_img( 'svc-outpatient.webp' ) ); ?>" alt="Doctor's consultation room" width="800" height="500" loading="lazy" /></div>
				<div class="svc-body">
					<p class="pillar">Family practice</p>
					<h3>Outpatient care</h3>
					<p>Treatment for fever, cough, cold and more.</p>
					<a class="wa-link" href="https://wa.me/60142521684?text=Hi%2C%20I%20would%20like%20to%20see%20a%20doctor." target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg>Ask on WhatsApp</a>
				</div>
			</article>
			<article class="svc p-family">
				<div class="svc-media"><img src="<?php echo esc_url( walid_v2_img( 'svc-knee.webp' ) ); ?>" alt="Examination room with anatomy models on the shelf" width="800" height="500" loading="lazy" /></div>
				<div class="svc-body">
					<p class="pillar">Family practice</p>
					<h3>Knee injection</h3>
					<p>PRP knee injections and treatment for knee pain.</p>
					<a class="wa-link" href="https://wa.me/60142521684?text=Hi%2C%20I%20would%20like%20to%20ask%20about%20knee%20injections." target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg>Ask on WhatsApp</a>
				</div>
			</article>
			<article class="svc p-family">
				<div class="svc-media"><img src="<?php echo esc_url( walid_v2_img( 'svc-physio.webp' ) ); ?>" alt="Walid physiotherapy and rehabilitation centre signboard above the Jalan Baru clinic" width="800" height="500" loading="lazy" /></div>
				<div class="svc-body">
					<p class="pillar">Family practice</p>
					<h3>Physiotherapy</h3>
					<p>Physiotherapy, including rehabilitation.</p>
					<a class="wa-link" href="https://wa.me/60142521684?text=Hi%2C%20I%20would%20like%20to%20ask%20about%20physiotherapy." target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg>Ask on WhatsApp</a>
				</div>
			</article>
			<article class="svc p-women">
				<div class="svc-media"><img src="<?php echo esc_url( walid_v2_img( 'svc-mother-child.webp' ) ); ?>" alt="Treatment room with a child-friendly poster on the wall" width="800" height="500" loading="lazy" /></div>
				<div class="svc-body">
					<p class="pillar">Women&rsquo;s health</p>
					<h3>Mother &amp; child health</h3>
					<p>Health checks for mother and child.</p>
					<a class="wa-link" href="https://wa.me/60142521684?text=Hi%2C%20I%20would%20like%20to%20ask%20about%20mother%20and%20child%20health%20checks." target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg>Ask on WhatsApp</a>
				</div>
			</article>
		</div>

		<div class="also" data-reveal>
			<p>Also available</p>
			<ul class="chips chips--light"><li>Immunisation</li><li>Nebuliser &amp; suction</li><li>Family planning</li><li>Fertility treatment</li><li>ENT</li><li>Men&rsquo;s health</li><li>Occupational health</li><li>Medispa</li></ul>
		</div>
	</div>
</section>

<!-- ============================ DOCTORS ============================ -->
<section class="band band-cool" id="doctors">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>Our doctors</p>
				<h2>The people behind every visit</h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( $u['doctors'] ); ?>">All doctors <svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-arrow"/></svg></a>
		</header>

		<div class="doc-grid" data-group>
			<article class="doc-card p-minor">
				<div class="doc-photo"><img src="<?php echo esc_url( walid_v2_img( 'dr-walid.webp' ) ); ?>" alt="Dr Walid Utagha" width="314" height="1150" loading="lazy" /></div>
				<div class="doc-body">
					<p class="pillar">Minor surgery</p>
					<h3><a href="<?php echo esc_url( walid_v2_doctor_url( 'dr-walid' ) ); ?>">Dr Walid Utagha</a></h3>
					<p class="doc-role">Principal doctor</p>
					<p class="pin"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg>Ampang HQ, with visiting days in the North</p>
				</div>
			</article>
			<article class="doc-card p-women">
				<div class="doc-photo"><img src="<?php echo esc_url( walid_v2_img( 'dr-anis.webp' ) ); ?>" alt="Dr Anis" width="283" height="1150" loading="lazy" /></div>
				<div class="doc-body">
					<p class="pillar">Antenatal &amp; women&rsquo;s health</p>
					<h3><a href="<?php echo esc_url( walid_v2_doctor_url( 'dr-anis' ) ); ?>">Dr Anis</a></h3>
					<p class="doc-role">Lead doctor</p>
					<p class="pin"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg>Ampang</p>
				</div>
			</article>
			<article class="doc-card doc-card--team">
				<h3>Resident doctors at every branch</h3>
				<p>MMC-registered resident doctors run each clinic day to day. Ask us who is on duty at the clinic nearest you.</p>
				<a class="pill pill-wa pill-sm" href="https://wa.me/60142521684?text=Hi%2C%20which%20doctor%20is%20on%20duty%20at%20my%20nearest%20branch%3F" target="_blank" rel="noopener"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><span>Ask who is on duty</span></a>
			</article>
		</div>
	</div>
</section>

<!-- ============================ REVIEWS ============================ -->
<!-- Initials avatar colours: crc32(lowercase name) % 6, as walid_avatar_colour_index() in v1. Noor A. also hashes to 5 (same as Malek A.), so it steps to the next free colour, 0. -->
<section class="band band-white" id="reviews">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>What patients say</p>
				<h2>In their own words</h2>
			</div>
		</header>
		<div class="rev-grid" data-group>
			<?php $walid_s = walid_stats(); ?>
			<div class="rev-score">
				<p class="rev-num"><?php echo esc_html( $walid_s['rating'] ); ?></p>
				<?php echo walid_v2_stars( 5, 'stars' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p><?php echo esc_html( sprintf( /* translators: %s: count */ __( 'from %s Google reviews', 'walid' ), $walid_s['reviews'] ) ); ?></p>
				<a class="pill pill-ghost pill-sm" href="https://www.google.com/maps/place/Poliklinik+Walid+Ampang/@3.1468426,101.7504647,17z" target="_blank" rel="noopener"><span><?php esc_html_e( 'Read reviews on Google', 'walid' ); ?></span></a>
			</div>
			<?php foreach ( walid_v2_reviews( 4 ) as $r ) : ?>
				<figure class="rev">
					<?php echo walid_v2_stars( $r['rating'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<blockquote><?php echo esc_html( $r['quote'] ); ?></blockquote>
					<figcaption><?php echo walid_avatar_html( $r['author'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="rev-who"><b><?php echo esc_html( $r['author'] ); ?></b><span><?php echo esc_html( $r['label'] ); ?></span></span></figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ============================ BRANCHES + MAP ============================ -->
<section class="band band-cream" id="branches">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>Our branches</p>
				<h2>Find the clinic nearest you</h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( $u['branches'] ); ?>">All branches <svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-arrow"/></svg></a>
		</header>

		<div class="net" data-reveal>
			<figure class="net-map" aria-label="Map of Peninsular Malaysia showing our branches">
				<svg viewBox="0 0 640 590" role="img" aria-labelledby="mapTitle">
					<title id="mapTitle">Peninsular Malaysia with Poliklinik Walid branches at Ampang, Jalan Baru, Tasek Gelugor, Sungai Petani, Parit Buntar and Kuala Kangsar</title>
					<g transform="translate(140 10)">
						<path class="land" d="M56.9 40.8 L58.8 36.1 L61.1 20.8 L62.7 17.8 L66.7 16.3 L71.1 16.7 L79.5 30.0 L101.4 38.2 L107.9 40.2 L116.6 36.9 L120.4 39.0 L124.4 42.4 L126.7 51.8 L132.4 60.5 L143.9 59.2 L147.9 60.5 L150.4 60.7 L152.6 68.4 L153.7 81.6 L152.6 89.4 L144.3 100.4 L143.2 107.9 L147.5 112.5 L153.2 117.5 L156.4 121.3 L159.8 120.7 L164.1 118.1 L168.0 111.6 L170.7 106.1 L185.4 99.8 L200.6 94.2 L202.7 94.8 L205.1 97.3 L210.0 105.4 L212.8 107.1 L217.0 107.9 L224.1 107.1 L232.4 102.5 L236.7 93.9 L238.6 87.1 L250.5 75.3 L251.8 66.5 L255.1 60.8 L272.4 64.7 L279.0 67.8 L298.4 98.7 L324.0 120.5 L334.9 128.6 L343.2 132.5 L354.7 144.2 L364.7 158.8 L386.6 200.0 L390.4 218.1 L391.9 245.7 L387.1 287.3 L381.2 308.1 L382.3 317.9 L390.4 332.9 L387.9 347.1 L389.5 358.9 L388.9 391.7 L393.5 401.3 L398.7 407.5 L426.2 427.0 L428.2 434.2 L441.8 458.9 L466.9 512.7 L473.8 536.9 L473.0 543.4 L470.0 546.1 L462.6 548.5 L456.5 543.8 L454.4 540.4 L455.1 536.2 L452.6 532.0 L446.6 527.1 L443.1 522.6 L444.1 530.0 L444.2 539.5 L436.5 540.3 L426.7 537.3 L414.5 540.0 L400.0 551.7 L393.0 552.1 L387.7 542.0 L385.0 535.2 L380.7 530.4 L334.7 505.8 L317.7 499.4 L299.8 480.8 L259.6 460.2 L234.0 440.1 L223.1 427.6 L197.0 416.6 L185.7 403.7 L180.1 401.1 L174.6 396.5 L180.4 383.9 L178.0 370.8 L175.0 359.7 L156.5 337.8 L147.5 322.5 L130.1 307.3 L123.2 298.6 L116.5 288.4 L120.7 284.8 L124.6 282.7 L121.0 275.3 L111.1 262.4 L106.5 247.7 L106.5 219.8 L92.3 180.6 L80.3 126.2 L82.4 107.2 L79.3 86.6 L71.3 66.7 L60.8 52.6 L56.9 40.8Z"/>
						<path class="land" d="M73.9 155.5 L71.4 158.3 L64.1 156.7 L65.4 140.3 L69.6 138.2 L76.0 141.2 L78.9 144.0 L73.9 155.5Z"/>
						<path class="land" d="M29.8 38.4 L36.9 49.1 L33.3 53.9 L31.6 55.3 L27.3 53.7 L23.3 57.8 L19.4 58.7 L15.5 51.2 L10.7 48.3 L9.6 43.2 L16.1 42.3 L19.9 44.0 L27.2 40.5 L29.8 38.4Z"/>

						<path class="leader" d="M34 92H60L94 120"/>
						<path class="leader" d="M34 128H64L95 135"/>
						<path class="leader" d="M34 164H62L89 149"/>
						<path class="leader" d="M34 200H64L94 172"/>

						<a class="pin pin--hub" href="#br-ampang" data-pin-id="ampang" aria-label="Ampang"><circle class="pulse" cx="221" cy="370" r="10"/><circle class="dot" cx="221" cy="370" r="9"/><circle class="core" cx="221" cy="370" r="3.2"/></a>
						<a class="pin pin--hub" href="#br-sungai-petani" data-pin-id="sungai-petani" aria-label="Sungai Petani"><circle class="dot" cx="94" cy="120" r="6"/><circle class="core" cx="94" cy="120" r="2.2"/></a>
						<a class="pin pin--hub" href="#br-tasek-gelugor" data-pin-id="tasek-gelugor" aria-label="Tasek Gelugor"><circle class="dot" cx="95" cy="135" r="6"/><circle class="core" cx="95" cy="135" r="2.2"/></a>
						<a class="pin pin--hub" href="#br-jalan-baru" data-pin-id="jalan-baru" aria-label="Jalan Baru"><circle class="dot" cx="89" cy="149" r="6"/><circle class="core" cx="89" cy="149" r="2.2"/></a>
						<a class="pin" href="#br-parit-buntar" data-pin-id="parit-buntar" aria-label="Parit Buntar"><circle class="dot" cx="94" cy="172" r="6"/><circle class="core" cx="94" cy="172" r="2.2"/></a>
						<a class="pin" href="#br-kuala-kangsar" data-pin-id="kuala-kangsar" aria-label="Kuala Kangsar"><circle class="dot" cx="139" cy="208" r="6"/><circle class="core" cx="139" cy="208" r="2.2"/></a>

						<text class="lbl" x="28" y="96" text-anchor="end" data-pin-id="sungai-petani">Sungai Petani</text>
						<text class="lbl" x="28" y="132" text-anchor="end" data-pin-id="tasek-gelugor">Tasek Gelugor</text>
						<text class="lbl" x="28" y="168" text-anchor="end" data-pin-id="jalan-baru">Jalan Baru</text>
						<text class="lbl" x="28" y="204" text-anchor="end" data-pin-id="parit-buntar">Parit Buntar</text>
						<text class="lbl" x="152" y="213" data-pin-id="kuala-kangsar">Kuala Kangsar</text>
						<text class="lbl lbl-main" x="238" y="368" data-pin-id="ampang">Ampang</text>
						<text class="lbl lbl-sub" x="238" y="388" data-pin-id="ampang">Flagship and HQ</text>
					</g>
				</svg>
				<figcaption><span><i class="lg lg--hub"></i>Minor surgery centre</span><span><i class="lg"></i>General practice</span></figcaption>
			</figure>

			<div class="net-list">
				<?php
				$walid_groups = walid_v2_region_labels();
				foreach ( $walid_groups as $walid_g => $walid_label ) :
					$walid_in = array_filter( walid_v2_branches(), static function ( $b ) use ( $walid_g ) { return $b['group'] === $walid_g; } );
					if ( ! $walid_in ) {
						continue;
					}
					?>
					<h3 class="region"><?php echo esc_html( $walid_label ); ?></h3>
					<?php foreach ( $walid_in as $b ) : ?>
						<article class="br" id="br-<?php echo esc_attr( $b['slug'] ); ?>" data-pin="<?php echo esc_attr( $b['slug'] ); ?>">
							<img src="<?php echo esc_url( $b['img'] ); ?>" alt="<?php echo esc_attr( $b['alt'] ); ?>" width="640" height="480" loading="lazy" />
							<div class="br-body">
								<h4><a href="<?php echo esc_url( $b['url'] ); ?>"><?php echo esc_html( $b['name'] ); ?></a><?php echo $b['hq'] ? ' <span class="badge badge--gold">HQ</span>' : ''; ?></h4>
								<p class="badges"><?php echo walid_v2_branch_badges( $b ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
								<p class="pin-line"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg><?php echo esc_html( $b['area'] ); ?></p>
								<p class="br-actions"><a class="wa-link" href="<?php echo $b['wa']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><?php esc_html_e( 'WhatsApp', 'walid' ); ?></a><a class="dir-link" href="<?php echo esc_url( $b['dir'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Directions', 'walid' ); ?></a></p>
							</div>
						</article>
					<?php endforeach; ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- ============================ INTERNATIONAL ============================ -->
<section class="intl" id="international">
	<div class="container intl-grid">
		<div class="intl-copy" data-reveal>
			<p class="kicker kicker--light"><i></i>International patients</p>
			<h2>Trusted across the region and beyond</h2>
			<p class="intl-lead">Patients from <?php echo esc_html( count( walid_international_countries() ) ); ?> countries have travelled to Malaysia for day-care surgery with Poliklinik Walid. Our team helps you plan the visit from start to finish.</p>
			<ul class="ticks">
				<li><b>Plan before you fly</b>Message us on WhatsApp with your questions. We confirm the right branch and what to prepare.</li>
				<li><b>Treated in one visit</b>Day-care procedures fit a short trip. Most patients are home the same day.</li>
				<li><b>Still reachable after</b>Aftercare advice before you leave, and a team you can still message once you are home.</li>
			</ul>
			<div class="intl-actions">
				<a class="pill pill-wa" href="https://wa.me/60142521684?text=Hi%2C%20I%20am%20an%20international%20patient%20and%20would%20like%20to%20plan%20a%20visit." target="_blank" rel="noopener"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><span>Plan my visit on WhatsApp</span></a>
				<a class="pill pill-ghost" href="<?php echo esc_url( $u['international'] ); ?>"><span>International patients guide</span></a>
			</div>
		</div>
		<figure class="intl-visual" data-reveal>
			<img src="<?php echo esc_url( walid_v2_img( 'intl.webp' ) ); ?>" alt="Waiting area at a Poliklinik Walid clinic, with flags of patients' home countries along the ceiling" width="1080" height="810" loading="lazy" />
			<div class="intl-badge"><b><?php echo esc_html( count( walid_international_countries() ) ); ?></b><span>countries our patients travel from</span></div>
			<blockquote class="intl-quote">
				<p>&ldquo;I saw your clinic on tiktok and there were so many good feedbacks. So I came here to Malaysia to have ear keloid surgery.&rdquo;</p>
				<footer><span class="av av--1" aria-hidden="true">EH</span><span><b>Ellen Marie H.</b> &middot; from the Philippines &middot; Google review</span></footer>
			</blockquote>
		</figure>
	</div>
	<div class="flags" data-strip aria-label="Countries our patients travel from">
		<ul class="strip-track">
			<?php foreach ( walid_international_countries() as $c ) : ?>
				<?php $walid_iso = strtolower( $c['iso'] ); ?>
				<li><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/flags/' . $walid_iso . '.png' ); ?>" alt="" width="80" height="53" loading="lazy" /><span><?php echo esc_html( $c['name'] ); ?></span></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php $walid_promos = walid_v2_promotions(); ?>
<?php if ( $walid_promos ) : ?>
<section class="band band-white" id="promotions">
	<div class="container" data-carousel data-autoplay="6500" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Current promotions', 'walid' ); ?>">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i><?php esc_html_e( 'Promotions', 'walid' ); ?></p>
				<h2><?php esc_html_e( 'Current offers and free programmes', 'walid' ); ?></h2>
			</div>
			<div class="car-nav">
				<button class="car-btn car-prev" type="button" aria-label="<?php esc_attr_e( 'Previous promotion', 'walid' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-chev"/></svg></button>
				<button class="car-btn car-next" type="button" aria-label="<?php esc_attr_e( 'Next promotion', 'walid' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-chev"/></svg></button>
			</div>
		</header>
		<div class="car-track" tabindex="0" aria-label="<?php esc_attr_e( 'Promotions, use arrow keys to scroll', 'walid' ); ?>">
			<?php foreach ( $walid_promos as $walid_p ) : ?>
				<?php
				$walid_img  = (int) get_field( 'promo_poster', $walid_p->ID );
				$walid_full = wp_get_attachment_image_url( $walid_img, 'full' );
				$walid_line = 'minor_surgery' === get_field( 'promo_line', $walid_p->ID ) ? 'minor_surgery' : 'general';
				$walid_msg  = (string) get_field( 'promo_message', $walid_p->ID );
				$walid_msg  = $walid_msg ? $walid_msg : sprintf( /* translators: %s: promotion */ __( 'Hi, I would like to ask about %s.', 'walid' ), get_the_title( $walid_p ) );
				?>
				<article class="promo" aria-roledescription="slide">
					<a class="promo-media" href="<?php echo esc_url( $walid_full ); ?>" target="_blank" rel="noopener"><?php echo wp_get_attachment_image( $walid_img, 'large', false, array( 'alt' => (string) get_field( 'promo_alt', $walid_p->ID ), 'loading' => 'lazy' ) ); ?></a>
					<div class="promo-body">
						<h3><?php echo esc_html( get_the_title( $walid_p ) ); ?></h3>
						<?php if ( get_field( 'promo_subtitle', $walid_p->ID ) ) : ?><p><?php echo esc_html( get_field( 'promo_subtitle', $walid_p->ID ) ); ?></p><?php endif; ?>
						<a class="wa-link" href="<?php echo walid_whatsapp_url( $walid_line, $walid_msg ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><?php esc_html_e( 'Ask on WhatsApp', 'walid' ); ?></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="car-dots" role="group" aria-label="<?php esc_attr_e( 'Choose promotion', 'walid' ); ?>"></div>
	</div>
</section>
<?php endif; ?>

<!-- ============================ COMMUNITY ============================ -->
<section class="band band-cool community" aria-labelledby="communityTitle">
	<div class="container">
		<div class="bento" data-group>
			<div class="bento-story">
				<p class="kicker"><i></i>In the community</p>
				<h2 id="communityTitle">Free health screening at Taman Nirwana</h2>
				<p>In February 2025 our team ran a free screening booth at Kompleks Muhibah, Taman Nirwana, with blood pressure checks, one-to-one health advice and free health products for visitors.</p>
			</div>
			<figure class="bento-big"><img src="<?php echo esc_url( walid_v2_img( 'ev-1.webp' ) ); ?>" alt="The Poliklinik Walid health screening booth" width="640" height="640" loading="lazy" /><figcaption>Our screening booth</figcaption></figure>
			<figure><img src="<?php echo esc_url( walid_v2_img( 'ev-3.webp' ) ); ?>" alt="A staff member checking a visitor's blood pressure" width="640" height="640" loading="lazy" /><figcaption>Blood pressure checks</figcaption></figure>
			<figure><img src="<?php echo esc_url( walid_v2_img( 'ev-2.webp' ) ); ?>" alt="Visitors seated at the booth talking with our team" width="640" height="640" loading="lazy" /><figcaption>One-to-one health advice</figcaption></figure>
			<figure><img src="<?php echo esc_url( walid_v2_img( 'ev-4.webp' ) ); ?>" alt="A table of free health products at the booth" width="640" height="640" loading="lazy" /><figcaption>Free health products</figcaption></figure>
			<figure><img src="<?php echo esc_url( walid_v2_img( 'ev-5.webp' ) ); ?>" alt="Visitors waiting for their screening" width="640" height="640" loading="lazy" /><figcaption>Visitors waiting for a check</figcaption></figure>
		</div>
	</div>
</section>

<?php
walid_v2_close( array( 'cta_title' => __( 'Questions before you visit? Message us.', 'walid' ), 'cta_text' => __( 'Tell us what you need. Our team replies with the right branch, doctor and time for you.', 'walid' ) ) );
