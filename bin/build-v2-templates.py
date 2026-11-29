#!/usr/bin/env python3
"""Generate the v2 WordPress templates from the approved /prototype-v5/ pages.

Static sections are carried over as-is (image paths and links rewritten for WordPress); sections that
have WordPress data (proof figures, branches, reviews, promotions, flags) are replaced with PHP.
Run from the repo root:  python3 bin/build-v2-templates.py
The prototype stays the design source; re-run after changing it, then re-check the templates.
"""
import re
from pathlib import Path

P = Path('prototype-v5')
T = Path('wp-content/themes/walid-child')


def main_html(name):
    s = (P / name).read_text(encoding='utf-8')
    return s[s.index('<main id="main">') + len('<main id="main">'):s.index('</main>')]


def cut(s, start, end, repl, include_end=True):
    i = s.index(start)
    j = s.index(end, i) + (len(end) if include_end else 0)
    return s[:i] + repl + s[j:]


def rewrite(s):
    s = re.sub(r'src="assets/([^"]+)"', lambda m: f'src="<?php echo esc_url( walid_v2_img( \'{m.group(1)}\' ) ); ?>"', s)
    s = re.sub(r'href="assets/([^"]+)"', lambda m: f'href="<?php echo esc_url( walid_v2_img( \'{m.group(1)}\' ) ); ?>"', s)
    s = re.sub(r'src="\.\./wp-content/themes/walid-child/assets/img/flags/([a-z]+)\.png"',
               lambda m: f'src="<?php echo esc_url( get_stylesheet_directory_uri() . \'/assets/img/flags/{m.group(1)}.png\' ); ?>"', s)
    links = {
        'http://localhost:8080/services/': "$u['services']", 'http://localhost:8080/doctors/': "$u['doctors']",
        'http://localhost:8080/branches/': "$u['branches']", 'index.html#services': "$u['services']",
        'index.html#doctors': "$u['doctors']", 'index.html#branches': "$u['branches']",
        'index.html#reviews': "$u['home'] . '#reviews'", 'index.html#promotions': "$u['home'] . '#promotions'",
        'index.html': "$u['home']", 'about.html': "$u['about']", 'international.html': "$u['international']",
        'contact.html#branches': "$u['contact'] . '#branches'", 'contact.html': "$u['contact']",
    }
    s = re.sub(r'href="contact\.html#(br-[a-z-]+)"', lambda m: f'href="<?php echo esc_url( $u[\'contact\'] . \'#{m.group(1)}\' ); ?>"', s)
    for k in sorted(links, key=len, reverse=True):
        s = s.replace(f'href="{k}"', f'href="<?php echo esc_url( {links[k]} ); ?>"')
    return s


HEAD = """<?php
/**
 * {title}
 *
 * v2 design, generated from prototype-v5/{src} by bin/build-v2-templates.py, then wired to WordPress data.
 *
 * @package walid
 */
{tpl}
$u = walid_v2_urls();
walid_v2_open( array( 'current' => '{current}', 'theme_color' => '{color}' ) );
?>
"""
FOOT = """<?php
walid_v2_close( array( 'cta_title' => __( '{t}', 'walid' ), 'cta_text' => __( '{p}', 'walid' ) ) );
"""

PROOF = "<?php walid_v2_proof(); ?>"

BRANCH_LIST = """<div class="net-list">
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
			</div>"""

FLAG_STRIP = """<ul class="strip-track">
			<?php foreach ( walid_international_countries() as $c ) : ?>
				<?php $walid_iso = strtolower( $c['iso'] ); ?>
				<li><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/flags/' . $walid_iso . '.png' ); ?>" alt="" width="80" height="53" loading="lazy" /><span><?php echo esc_html( $c['name'] ); ?></span></li>
			<?php endforeach; ?>
		</ul>"""

FLAG_GRID = """<ul class="flag-grid" data-group>
			<?php foreach ( walid_international_countries() as $c ) : ?>
				<li><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/flags/' . strtolower( $c['iso'] ) . '.png' ); ?>" alt="" width="80" height="53" loading="lazy" /><?php echo esc_html( $c['name'] ); ?></li>
			<?php endforeach; ?>
		</ul>"""

REVIEWS = """<div class="rev-grid" data-group>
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
		</div>"""

PROMOS = """<?php $walid_promos = walid_v2_promotions(); ?>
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
"""

DIR_LIST = """<div class="dir">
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
		</div>"""

REGIONS = """<div class="regions" data-group>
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
		</div>"""

CENTRES = """<div class="centres" data-group>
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
		</div>"""

COUNTS = """<?php
$walid_b     = walid_v2_branches();
$walid_nb    = count( $walid_b );
$walid_nms   = count( array_filter( $walid_b, static function ( $b ) { return $b['minor']; } ) );
$walid_stats = walid_stats();
?>
"""


def build_home():
    s = main_html('index.html')
    s = cut(s, '<ul class="proof" data-group>', '</ul>', PROOF)
    s = cut(s, '<ul class="facts">', '</ul>', """<ul class="facts">
					<?php if ( $walid_nb ) : ?><li><b><?php echo esc_html( $walid_nb ); ?></b><span><?php esc_html_e( 'branches', 'walid' ); ?></span></li><?php endif; ?>
					<?php if ( $walid_nms ) : ?><li><b><?php echo esc_html( $walid_nms ); ?></b><span><?php esc_html_e( 'minor surgery centres', 'walid' ); ?></span></li><?php endif; ?>
					<li><b>2021</b><span><?php esc_html_e( 'founded', 'walid' ); ?></span></li>
				</ul>""")
    s = cut(s, '<p class="team-num">18</p>', 'Ask us who is on duty at the clinic nearest you.</p>',
            '<h3>Resident doctors at every branch</h3>\n\t\t\t\t<p>MMC-registered resident doctors run each clinic day to day. Ask us who is on duty at the clinic nearest you.</p>')
    s = s.replace('<h3>Dr Walid Utagha</h3>', "<h3><a href=\"<?php echo esc_url( walid_v2_doctor_url( 'dr-walid' ) ); ?>\">Dr Walid Utagha</a></h3>")
    s = s.replace('<h3>Dr Anis</h3>', "<h3><a href=\"<?php echo esc_url( walid_v2_doctor_url( 'dr-anis' ) ); ?>\">Dr Anis</a></h3>")
    s = cut(s, '<div class="rev-grid" data-group>', '</figure>\n\t\t</div>', REVIEWS)
    s = cut(s, '<div class="net-list">', '</article>\n\t\t\t</div>', BRANCH_LIST)
    s = cut(s, '<ul class="strip-track">', '</ul>', FLAG_STRIP)
    s = cut(s, '<!-- ============================ PROMOTIONS', '<!-- ============================ COMMUNITY', PROMOS + '\n', include_end=False)
    s = s.replace('<p class="intl-lead">Patients from 32 countries', "<p class=\"intl-lead\">Patients from <?php echo esc_html( count( walid_international_countries() ) ); ?> countries")
    s = s.replace('<div class="intl-badge"><b>32</b>', "<div class=\"intl-badge\"><b><?php echo esc_html( count( walid_international_countries() ) ); ?></b>")
    s = rewrite(s)
    head = HEAD.format(title='Front page (v2 homepage).', src='index.html', tpl='', current='', color='#232B8F')
    out = head + COUNTS + s + FOOT.format(t='Questions before you visit? Message us.', p='Tell us what you need. Our team replies with the right branch, doctor and time for you.')
    (T / 'front-page.php').write_text(out, encoding='utf-8')


def build_intl():
    s = main_html('international.html')
    s = cut(s, '<ul class="hero-stats" data-rise>', '</ul>', """<ul class="hero-stats" data-rise>
				<li><b><?php echo esc_html( count( walid_international_countries() ) ); ?></b><span><?php esc_html_e( 'countries', 'walid' ); ?></span></li>
				<li><b><?php echo esc_html( $walid_stats['rating'] ); ?></b><span><?php esc_html_e( 'Google rating', 'walid' ); ?></span></li>
				<li><b><?php echo esc_html( $walid_stats['tiktok'] ); ?></b><span><?php esc_html_e( 'on TikTok', 'walid' ); ?></span></li>
			</ul>""")
    s = cut(s, '<ul class="flag-grid" data-group>', '</ul>', FLAG_GRID)
    s = cut(s, '<div class="centres" data-group>', '</article>\n\t\t</div>', CENTRES)
    s = rewrite(s)
    head = HEAD.format(title='Template Name: International Patients', src='international.html', tpl='', current='international', color='#161C66')
    head = head.replace(' * Template Name: International Patients\n', ' * Template Name: International Patients\n')
    out = head + COUNTS + s + FOOT.format(t='Planning a trip for treatment? Message us.', p='Tell us what you need and when you arrive. Our team replies with the right branch, doctor and time for you.')
    (T / 'page-international.php').write_text(out, encoding='utf-8')


def build_about():
    s = main_html('about.html')
    s = cut(s, '<ul class="hero-stats" data-rise>', '</ul>', """<ul class="hero-stats" data-rise>
				<li><b>2021</b><span><?php esc_html_e( 'founded', 'walid' ); ?></span></li>
				<?php if ( $walid_nb ) : ?><li><b><?php echo esc_html( $walid_nb ); ?></b><span><?php esc_html_e( 'branches', 'walid' ); ?></span></li><?php endif; ?>
				<?php if ( $walid_nms ) : ?><li><b><?php echo esc_html( $walid_nms ); ?></b><span><?php esc_html_e( 'minor surgery centres', 'walid' ); ?></span></li><?php endif; ?>
			</ul>""")
    s = cut(s, '<div class="regions" data-group>', '</article>\n\t\t</div>', REGIONS)
    s = cut(s, '<ul class="proof" data-group>', '</ul>', PROOF)
    s = s.replace('<h3>Dr Walid Utagha</h3>', "<h3><a href=\"<?php echo esc_url( walid_v2_doctor_url( 'dr-walid' ) ); ?>\">Dr Walid Utagha</a></h3>")
    s = s.replace('<h3>Dr Anis</h3>', "<h3><a href=\"<?php echo esc_url( walid_v2_doctor_url( 'dr-anis' ) ); ?>\">Dr Anis</a></h3>")
    s = rewrite(s)
    head = HEAD.format(title='Template Name: About / Governance', src='about.html', tpl='', current='about', color='#161C66')
    out = head + COUNTS + s + FOOT.format(t='Want to know more about us? Message us.', p='Ask about a service, a branch or a doctor. Our team replies on WhatsApp.')
    (T / 'page-governance.php').write_text(out, encoding='utf-8')


def build_contact():
    s = main_html('contact.html')
    s = cut(s, '<div class="dir">', '</article>\n\t\t\t</div>\n\t\t</div>', DIR_LIST)
    s = s.replace('<h2>Six clinics, one WhatsApp away</h2>', "<h2><?php echo esc_html( $walid_nb ? sprintf( /* translators: %s: number word */ __( '%s clinics, one WhatsApp away', 'walid' ), ucfirst( walid_number_word( $walid_nb ) ) ) : __( 'Our clinics, one WhatsApp away', 'walid' ) ); ?></h2>")
    s = rewrite(s)
    head = HEAD.format(title='Template Name: Contact', src='contact.html', tpl='', current='contact', color='#161C66')
    out = head + COUNTS + s + FOOT.format(t='Ready when you are. Message us.', p='Tell us what you need. Our team replies with the right branch, doctor and time for you.')
    (T / 'page-contact.php').write_text(out, encoding='utf-8')


build_home()
build_intl()
build_about()
build_contact()
print('templates written')
