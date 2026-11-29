<?php
/**
 * Template Name: About / Governance
 *
 * v2 design, generated from prototype-v5/about.html by bin/build-v2-templates.py, then wired to WordPress data.
 *
 * @package walid
 */

$u = walid_v2_urls();
walid_v2_open( array( 'current' => 'about', 'theme_color' => '#161C66' ) );
?>
<?php
$walid_b     = walid_v2_branches();
$walid_nb    = count( $walid_b );
$walid_nms   = count( array_filter( $walid_b, static function ( $b ) { return $b['minor']; } ) );
$walid_stats = walid_stats();
?>


<!-- ============================ PAGE HERO ============================ -->
<section class="page-hero page-hero--plate">
	<div class="slot-plate" data-slot="about-hero" aria-hidden="true"><i class="sp-ring"></i><i class="sp-dot sp-dot--a"></i><i class="sp-dot sp-dot--b"></i><i class="sp-dot sp-dot--c"></i></div>
	<div class="container page-hero-grid">
		<div class="page-hero-copy">
			<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( $u['home'] ); ?>">Home</a><span aria-hidden="true">/</span><span aria-current="page">About us</span></nav>
			<p class="kicker kicker--light" data-rise><i></i>About us</p>
			<h1 data-rise>A surgeon-led healthcare group, close to home</h1>
			<p class="lead" data-rise>Poliklinik Walid is a network of six clinics under Walid Healthcare Group Sdn. Bhd., known for day-care minor surgery, with antenatal care, aesthetics and family practice alongside.</p>
			<div class="hero-actions" data-rise>
				<a class="pill pill-wa" href="https://wa.me/60142521684?text=Hi%20Poliklinik%20Walid%2C%20I%20would%20like%20to%20know%20more%20about%20your%20clinics." target="_blank" rel="noopener"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><span>WhatsApp us</span></a>
			</div>
			<ul class="hero-stats" data-rise>
				<li><b>2021</b><span><?php esc_html_e( 'founded', 'walid' ); ?></span></li>
				<?php if ( $walid_nb ) : ?><li><b><?php echo esc_html( $walid_nb ); ?></b><span><?php esc_html_e( 'branches', 'walid' ); ?></span></li><?php endif; ?>
				<?php if ( $walid_nms ) : ?><li><b><?php echo esc_html( $walid_nms ); ?></b><span><?php esc_html_e( 'minor surgery centres', 'walid' ); ?></span></li><?php endif; ?>
			</ul>
		</div>
		<figure class="page-hero-visual" data-rise>
			<img src="<?php echo esc_url( walid_v2_img( 'about.webp' ) ); ?>" alt="Reception counter at a Poliklinik Walid clinic" width="960" height="720" fetchpriority="high" />
		</figure>
	</div>
	<svg class="page-arch" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true" focusable="false">
		<path class="arch-line" d="M0 114C400 18 1040 18 1440 114" />
		<path d="M0 120V112C400 30 1040 30 1440 112V120Z" fill="#fff" />
	</svg>
</section>

<!-- ============================ STORY ============================ -->
<section class="band band-white" id="story">
	<div class="container story">
		<div class="story-copy" data-reveal>
			<p class="kicker"><i></i>Our story</p>
			<h2>From one clinic to a network of six</h2>
			<p>Walid Healthcare Group was established in August 2021. It began as a single general practice clinic in Teluk Air Tawar, Penang, caring for local families with a multi-disciplinary approach, and expanded to Seberang Jaya soon after. During the COVID-19 pandemic our team ran affordable screening for the community.</p>
			<p>Today we run six clinics across the Klang Valley, Penang, Kedah and Perak. Our focus is simple: hospital-grade care at clinic speed and value. Many procedures are assessed and treated in a single visit, so patients are cared for properly and home the same day.</p>
			<p>Minor surgery is concentrated at our surgical centres in Ampang, Jalan Baru, Tasek Gelugor and Sungai Petani, so the right expertise is where it is needed.</p>
		</div>
		<ol class="milestones" data-group>
			<li><b>2021</b><span>Founded in August, starting with one general practice clinic in Teluk Air Tawar, Penang.</span></li>
			<li><b>Penang</b><span>Expanded to Seberang Jaya, now home to our Jalan Baru clinic and the Walid physiotherapy centre above it.</span></li>
			<li><b>North</b><span>Clinics opened in Tasek Gelugor, Sungai Petani, Parit Buntar and Kuala Kangsar.</span></li>
			<li><b>Ampang</b><span>Our flagship and head office in Taman Nirwana, Ampang, serving the Klang Valley.</span></li>
		</ol>
	</div>
</section>

<!-- ============================ PHILOSOPHY ============================ -->
<section class="band band-cream" id="philosophy">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>Our philosophy</p>
				<h2>What guides our care</h2>
			</div>
		</header>
		<div class="vm" data-group>
			<article class="vm-card vm-card--vision">
				<p class="pillar">Vision</p>
				<p class="vm-lead">To be a trusted, high-quality surgical centre that pairs skilled surgeons and strong management with fair prices, so excellent healthcare is within reach for everyone in Malaysia.</p>
			</article>
			<article class="vm-card">
				<p class="pillar">Mission</p>
				<ul class="ticks ticks--dark">
					<li><b>Trusted</b>A healthcare provider patients in Malaysia can rely on.</li>
					<li><b>One-stop</b>Day-care surgery and everyday healthcare under one roof.</li>
					<li><b>Accessible</b>Holistic, accessible care for the communities we serve.</li>
					<li><b>Affordable</b>High-quality surgical care at a cost families can manage.</li>
				</ul>
			</article>
		</div>
		<ul class="values" data-group>
			<li><h3>Patients first</h3><p>We put our patients' needs first.</p></li>
			<li><h3>Integrity</h3><p>We do the right thing.</p></li>
			<li><h3>Empathy</h3><p>We listen with our heart.</p></li>
			<li><h3>Teamwork</h3><p>We are better together.</p></li>
			<li><h3>Excellence</h3><p>We champion improvement and innovation.</p></li>
		</ul>
		<div class="philosophy" data-reveal>
			<p>We are a one-stop destination for day-care surgical procedures and comprehensive healthcare. We prioritise halal medications, distinctive minor surgeries, personalised care and exceptional customer service, so that care stays holistic and affordable.</p>
			<p>We aim to help people thrive in body, mind and spirit through compassionate healthcare, and to uplift our communities and our nation through care that is accessible and friendly.</p>
			<p class="motto">Your Health Journey, Our Commitment</p>
		</div>
	</div>
</section>

<!-- ============================ LEADERSHIP ============================ -->
<section class="band band-white" id="leadership">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>Leadership</p>
				<h2>The doctors who lead our care</h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( $u['doctors'] ); ?>">Our doctors <svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-arrow"/></svg></a>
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
				<p>MMC-registered resident doctors run each clinic day to day, with our surgeons visiting the minor surgery centres. Ask us who is on duty at the clinic nearest you.</p>
				<a class="pill pill-wa pill-sm" href="https://wa.me/60142521684?text=Hi%2C%20which%20doctor%20is%20on%20duty%20at%20my%20nearest%20branch%3F" target="_blank" rel="noopener"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-wa"/></svg><span>Ask who is on duty</span></a>
			</article>
		</div>
	</div>
</section>

<!-- ============================ WALID STANDARD ============================ -->
<section class="band band-cool" id="standard">
	<div class="container">
		<header class="sec-head" data-reveal>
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

<!-- ============================ NETWORK ============================ -->
<section class="band band-white" id="network">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>Our network</p>
				<h2>Six clinics in four states</h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( $u['contact'] . '#branches' ); ?>">Find a branch <svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-arrow"/></svg></a>
		</header>
		<div class="regions" data-group>
			<?php foreach ( walid_v2_region_labels() as $walid_g => $walid_label ) : ?>
				<?php
				$walid_in = array_filter( walid_v2_branches(), static function ( $b ) use ( $walid_g ) { return $b['group'] === $walid_g; } );
				if ( ! $walid_in ) {
					continue;
				}
				?>
				<article class="region-card">
					<h3><?php echo esc_html( $walid_label ); ?></h3>
					<ul>
						<?php foreach ( $walid_in as $b ) : ?>
							<li><a href="<?php echo esc_url( $u['contact'] . '#br-' . $b['slug'] ); ?>"><?php echo esc_html( $b['name'] ); ?></a><?php echo $b['hq'] ? '<span class="badge badge--gold">HQ</span>' : ''; ?><?php echo walid_v2_branch_badges( $b ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
						<?php endforeach; ?>
					</ul>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="about-proof" data-reveal>
			<?php walid_v2_proof(); ?>
		</div>
	</div>
</section>

<!-- ============================ COMMUNITY ============================ -->
<section class="band band-cream" id="community">
	<div class="container">
		<header class="sec-head" data-reveal>
			<div>
				<p class="kicker"><i></i>In the community</p>
				<h2>Doing good beyond the clinic</h2>
			</div>
			<p class="sec-note">Free screenings, donations and community events run by our doctors and staff.</p>
		</header>
		<div class="community-grid">
			<ol class="timeline" data-group>
				<li><time datetime="2025-02">Feb 2025</time><h3>Jelajah Walid 5.0</h3><p>Free basic health screening at Kompleks Muhibah, Taman Nirwana, Ampang.</p></li>
				<li><time datetime="2024-03">Mar 2024</time><h3>Iftar with orphans</h3><p>Iftar for 20 orphans and asnaf children at Rumah Permata Kasih, with basic necessities and gifts.</p></li>
				<li><time datetime="2023-12">Dec 2023</time><h3>Sunathon Mega Walid</h3><p>A community circumcision day at Masjid Jamek Tasek Gelugor: 126 participants, 10 doctors and 9 staff.</p></li>
				<li><time datetime="2023-10">Oct 2023</time><h3>Jelajah Walid 4.0</h3><p>Basic health screening over three days at Karnival UDA.</p></li>
				<li><time datetime="2023-06">Jun and Aug 2023</time><h3>Screening at the mosque</h3><p>Health screening alongside public talks at Masjid Andalusia, Laguna Merbok.</p></li>
				<li><time datetime="2023-04">Apr 2023</time><h3>Kongsi Rezeki Bersama Walid</h3><p>Food giveaways at the Seberang Jaya and Masjid Daerah Perda Ramadan bazaars.</p></li>
				<li><time datetime="2023-03">Mar 2023</time><h3>Walid Prihatin</h3><p>School supplies for asnaf children in Penang, and basic necessities delivered to asnaf families in Kampung Jawa, Perai.</p></li>
				<li><time datetime="2022-12">Dec 2022</time><h3>Jelajah Sihat Bersama Walid</h3><p>Ultrasound scans, health screening, ear checks and physiotherapy at Aeon Mall Alma.</p></li>
				<li><time datetime="2022-04">Apr 2022</time><h3>Ramadan bazaar</h3><p>500 packs of kuih and 10 cartons of milk shared at the Masjid Daerah Perda bazaar.</p></li>
			</ol>
			<div class="community-photos" data-group>
				<figure><img src="<?php echo esc_url( walid_v2_img( 'ev-1.webp' ) ); ?>" alt="Our health screening booth at Kompleks Muhibah, Taman Nirwana, February 2025" width="640" height="640" loading="lazy" /><figcaption>Jelajah Walid 5.0 booth</figcaption></figure>
				<figure><img src="<?php echo esc_url( walid_v2_img( 'ev-4.webp' ) ); ?>" alt="A team member talking with a visitor at the free health products table" width="640" height="640" loading="lazy" /><figcaption>Free health products</figcaption></figure>
			</div>
		</div>
	</div>
</section>

<!-- ============================ GOVERNANCE ============================ -->
<section class="band band-white" id="governance">
	<div class="container">
		<div class="gov" data-reveal>
			<p class="kicker"><i></i>Governance</p>
			<h2>Governance and patient information</h2>
			<p>Our doctors are registered with the Malaysian Medical Council (MMC). Patient records are kept confidential in line with the Personal Data Protection Act 2010 (PDPA), and patient information is not shared without prior written consent or as the law requires.</p>
			<p class="gov-reg">Walid Healthcare Group Sdn. Bhd. (1466692-A)</p>
		</div>
	</div>
</section>

<?php
walid_v2_close( array( 'cta_title' => __( 'Want to know more about us? Message us.', 'walid' ), 'cta_text' => __( 'Ask about a service, a branch or a doctor. Our team replies on WhatsApp.', 'walid' ) ) );
