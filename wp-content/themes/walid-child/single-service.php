<?php
/**
 * Single Service template.
 *
 * Renders service CPT fields, the lead specialist (expertise-first), and offered-at branches.
 * WhatsApp routes per the service's routing field.
 *
 * @package walid
 */

get_header();

while ( have_posts() ) :
	the_post();
	$id        = get_the_ID();
	$short     = get_field( 'service_short_desc' );
	$routing   = get_field( 'service_wa_routing' );
	$lead_id   = get_field( 'service_lead_doctor' );
	$branches  = get_field( 'service_branches' );
	$pillars   = wp_get_post_terms( $id, 'pillar', array( 'fields' => 'names' ) );
	$wa        = walid_whatsapp_url( $routing ? $routing : 'general', sprintf( /* translators: %s: service */ __( 'Hi, I would like to ask about %s.', 'walid' ), get_the_title() ) );
	// Per-pillar accent class so the whole page (hero + accents) follows the pillar theme.
	$pillar_name  = ! empty( $pillars ) ? $pillars[0] : '';
	$is_antenatal = false !== stripos( $pillar_name, 'Antenatal' );
	$accent_class = 'walid-minor'; // default navy (Minor Surgery / unknown)
	if ( $is_antenatal ) {
		$accent_class = 'walid-antenatal';
	} elseif ( false !== stripos( $pillar_name, 'Aesthetic' ) ) {
		$accent_class = 'walid-aesthetic';
	} elseif ( false !== stripos( $pillar_name, 'General' ) ) {
		$accent_class = 'walid-general';
	}
	?>
	<?php
	$svc_img     = get_field( 'service_icon' );
	// Hero background: the Minor Surgery pillar uses the theme's surgeon photo; other services use their
	// own image, then the pillar's navy/gold texture. Never the placeholder SVG (its label showed through).
	$pillar_tex  = array(
		'walid-aesthetic' => 'aesthetics',
		'walid-antenatal' => 'antenatal',
		'walid-general'   => 'injection',
		'walid-minor'     => 'skin',
	);
	$tex_url     = get_stylesheet_directory_uri() . '/assets/img/cards/' . ( isset( $pillar_tex[ $accent_class ] ) ? $pillar_tex[ $accent_class ] : 'skin' ) . '.webp';
	if ( 'walid-minor' === $accent_class && walid_photo( 'surgeon-loupe' ) ) {
		$svc_img_url = walid_photo( 'surgeon-loupe' );
	} elseif ( $svc_img ) {
		$svc_img_url = wp_get_attachment_image_url( $svc_img, 'large' );
	} else {
		$svc_img_url = $tex_url;
	}
	$svc_img_url = apply_filters( 'walid_service_hero_image', $svc_img_url, get_the_ID() );
	?>
	<main class="walid-single <?php echo esc_attr( $accent_class ); ?><?php echo $is_antenatal ? ' walid-antenatal' : ''; ?>" id="primary">

		<!-- Service hero: photo as a full-width background rather than a floating standing image. -->
		<header class="service-hero reveal" style="--svc-bg:url('<?php echo esc_url( $svc_img_url ); ?>');">
			<div class="service-hero-overlay"></div>
			<div class="container">
				<div class="service-hero-inner">
					<p class="eyebrow"><?php echo $pillars ? esc_html( $pillars[0] ) : esc_html__( 'Service', 'walid' ); ?></p>
					<h1><?php the_title(); ?></h1>
					<?php if ( $short ) : ?><p class="lede"><?php echo esc_html( $short ); ?></p><?php endif; ?>
					<p style="margin-top:18px;"><a class="btn btn-wa" href="<?php echo $wa; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp about this', 'walid' ); ?></a></p>
				</div>
			</div>
		</header>

		<div class="container">

			<div class="meta-grid">
				<div>
					<?php if ( get_the_content() ) : ?>
						<div class="entry"><?php the_content(); ?></div>
					<?php else : ?>
						<p class="muted"><?php esc_html_e( 'Detailed information for this service is being prepared.', 'walid' ); ?></p>
					<?php endif; ?>

					<?php
					// Styled "Procedures we perform" grid from the service_procedures field.
					$procedures = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) get_field( 'service_procedures' ) ) ) );
					// Sort A to Z by procedure name (text before the first pipe).
					usort(
						$procedures,
						static function ( $a, $b ) {
							$an = trim( explode( '|', $a, 2 )[0] );
							$bn = trim( explode( '|', $b, 2 )[0] );
							return strcasecmp( $an, $bn );
						}
					);
					if ( $procedures ) :
						$proc_links = array();
						foreach ( get_posts( array( 'post_type' => 'procedure', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'no_found_rows' => true ) ) as $proc_id ) {
							$proc_links[ strtolower( get_the_title( $proc_id ) ) ] = get_permalink( $proc_id );
						}
						?>
						<section class="svc-procedures">
							<h2><?php esc_html_e( 'Procedures we perform', 'walid' ); ?></h2>
							<ul class="proc-cards reveal-group">
								<?php
								foreach ( $procedures as $p ) :
									// Each line may be "Name | short description". Split on the first pipe.
									$parts     = array_map( 'trim', explode( '|', $p, 2 ) );
									$proc_name = $parts[0];
									$proc_desc = isset( $parts[1] ) ? $parts[1] : '';
									?>
									<li class="proc-item"<?php echo $proc_desc ? ' title="' . esc_attr( $proc_desc ) . '"' : ''; ?>>
										<span class="proc-check" aria-hidden="true"></span>
										<?php
										$proc_key = strtolower( $proc_name );
										$proc_url = '';
										foreach ( $proc_links as $proc_title => $proc_link ) {
											if ( $proc_title === $proc_key || 0 === strpos( $proc_title, $proc_key . ' ' ) ) {
												$proc_url = $proc_link;
												break;
											}
										}
										?>
										<span class="proc-name"><?php if ( $proc_url ) : ?><a href="<?php echo esc_url( $proc_url ); ?>"><?php echo esc_html( $proc_name ); ?></a><?php else : ?><?php echo esc_html( $proc_name ); ?><?php endif; ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>

				</div>

				<aside>
					<?php
					// Lead specialist — expertise-first: service context already set above; the
					// doctor validates it.
					if ( $lead_id ) :
						$role  = get_field( 'doctor_role', $lead_id );
						$photo = get_field( 'doctor_photo', $lead_id );
						?>
						<div class="card">
							<h3><?php esc_html_e( 'Led by', 'walid' ); ?></h3>
							<p class="gold-line"><a href="<?php echo esc_url( get_permalink( $lead_id ) ); ?>"><?php echo esc_html( get_the_title( $lead_id ) ); ?></a></p>
							<?php if ( $role ) : ?><p class="muted" style="margin:0;"><?php echo esc_html( $role ); ?></p><?php endif; ?>
						</div>
					<?php endif; ?>

					<div class="card" style="margin-top:20px;">
						<h3><?php esc_html_e( 'Talk to us', 'walid' ); ?></h3>
						<p class="muted" style="margin-top:0;"><?php esc_html_e( 'Questions before you come in? Message us on WhatsApp and we will guide you.', 'walid' ); ?></p>
						<p style="margin:0;"><a class="btn btn-wa" href="<?php echo $wa; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp about this', 'walid' ); ?></a></p>
					</div>
				</aside>
			</div>

			<?php
			// "Where we perform" — full-width section promoting the offered-at branches.
			if ( $branches ) :
				?>
				<section class="svc-where reveal">
					<h2><?php echo esc_html( 'walid-minor' === $accent_class ? sprintf( /* translators: %s: service title */ __( 'Where we perform %s', 'walid' ), strtolower( get_the_title() ) ) : __( 'Where this service is available', 'walid' ) ); ?></h2>
					<p class="muted"><?php esc_html_e( 'This service is available at the branches below. Choose the one nearest you.', 'walid' ); ?></p>
					<div class="where-grid reveal-group">
						<?php foreach ( $branches as $bid ) : ?>
							<a class="where-card" href="<?php echo esc_url( get_permalink( $bid ) ); ?>">
								<span class="where-name"><?php echo esc_html( get_the_title( $bid ) ); ?></span>
								<span class="where-go" aria-hidden="true">&rarr;</span>
							</a>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>

			<?php
			// "Why day-care surgery" — donut stats, only relevant to the Minor Surgery pillar.
			if ( 'walid-minor' === $accent_class && ! empty( $procedures ) ) :
				?>
				<section class="svc-stats reveal">
					<h2><?php esc_html_e( 'Why day-care surgery', 'walid' ); ?></h2>
					<?php $dc = walid_daycare_stats(); ?>
					<div class="stats-row">
						<?php if ( isset( $dc[0], $dc[1] ) ) : ?>
							<figure class="donut" style="--pct:<?php echo (int) $dc[0]; ?>;" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: percent */ __( '%d percent of minor procedures completed same day', 'walid' ), $dc[0] ) ); ?>">
								<div class="donut-center"><b><?php echo (int) $dc[0]; ?>%</b><span><?php esc_html_e( 'same-day', 'walid' ); ?></span></div>
							</figure>
							<figure class="donut donut-alt" style="--pct:<?php echo (int) $dc[1]; ?>;" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: percent */ __( '%d percent under local anaesthetic', 'walid' ), $dc[1] ) ); ?>">
								<div class="donut-center"><b><?php echo (int) $dc[1]; ?>%</b><span><?php esc_html_e( 'local anaesthetic', 'walid' ); ?></span></div>
							</figure>
						<?php endif; ?>
						<div class="stats-note">
							<?php if ( isset( $dc[0] ) && empty( $dc['confirmed'] ) ) : ?>
								<p class="muted"><?php esc_html_e( 'Illustrative figures for the day-care model. [confirm with clinic]', 'walid' ); ?></p>
							<?php endif; ?>
							<p><?php esc_html_e( 'Day-care surgery means shorter waiting times, a faster return to normal routine, and far less time away from work or family. Most patients recover comfortably at home the same day, protecting both their productivity and their quality of life without a lengthy hospital stay.', 'walid' ); ?></p>
						</div>
					</div>
				</section>
			<?php endif; ?>

			<?php
			// Minor Surgery pages get Dr Walid's explainer videos (the channel is about minor surgery).
			if ( 'walid-minor' === $accent_class ) {
				walid_render_video_strip();
			}
			?>

			<?php
			// Short testimonials (3), tailored to THIS pillar. Prefer permitted Review CPT
			// posts whose review_pillar matches this service's pillar; otherwise fall back to
			// pillar-specific sample quotes (flagged pending) so each pillar page reads
			// relevant rather than showing one shared generic set.
			$svc_quotes    = array();
			$pillar_reviews = $pillar_name ? walid_permitted_reviews_for_pillar( $pillar_name, 3 ) : array();
			if ( $pillar_reviews ) {
				foreach ( $pillar_reviews as $rv ) {
					$svc_quotes[] = array(
						'q' => (string) get_field( 'review_quote', $rv->ID ),
						'w' => trim( ( (string) get_field( 'review_author', $rv->ID ) ) . ' · ' . ( get_field( 'review_source', $rv->ID ) ?: __( 'Google review', 'walid' ) ), ' ·' ),
						's' => (int) ( get_field( 'review_rating', $rv->ID ) ?: 5 ),
					);
				}
			} elseif ( walid_show_samples() ) {
				// Local preview only: sample quotes, never on the live site.
				$svc_quotes = walid_pillar_sample_reviews( $pillar_name );
			}
			?>
			<?php if ( $svc_quotes ) : ?>
			<section class="svc-testimonials reveal">
				<h2><?php esc_html_e( 'What patients say', 'walid' ); ?></h2>
				<div class="tst-grid reveal-group">
					<?php foreach ( $svc_quotes as $t ) : ?>
						<figure class="tst-card">
							<div class="stars" aria-hidden="true"><?php echo esc_html( str_repeat( '★', max( 1, min( 5, (int) $t['s'] ) ) ) ); ?></div>
							<blockquote><?php echo esc_html( $t['q'] ); ?></blockquote>
							<figcaption class="muted"><?php echo esc_html( $t['w'] ); ?></figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
			</section>
			<?php endif; ?>

			<?php
			// Brand promise band (one promise), worded for the pillar.
			$promise_lines = array(
				'walid-minor'     => __( 'Assessed, treated and home the same day, by a team you can message anytime.', 'walid' ),
				'walid-antenatal' => __( 'Care through every stage of pregnancy and beyond, by a team you can message anytime.', 'walid' ),
				'walid-aesthetic' => __( 'Doctor-led treatments planned around you, by a team you can message anytime.', 'walid' ),
				'walid-general'   => __( 'Everyday care across our branch network, by a team you can message anytime.', 'walid' ),
			);
			$promise_line = isset( $promise_lines[ $accent_class ] ) ? $promise_lines[ $accent_class ] : $promise_lines['walid-minor'];
			?>
			<section class="svc-promise reveal" aria-label="<?php esc_attr_e( 'Our promise', 'walid' ); ?>">
				<div class="promise-inner">
					<p class="eyebrow"><?php esc_html_e( 'Our promise', 'walid' ); ?></p>
					<p class="promise-line"><?php echo esc_html( $promise_line ); ?></p>
					<p style="margin:0;"><a class="btn btn-wa" href="<?php echo $wa; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp our team', 'walid' ); ?></a></p>
				</div>
			</section>

			<?php
			// FAQ (last section). Accessible native accordion + FAQPage schema, worded for the pillar.
			$faq_booking = array(
				'q' => __( 'How do I book or ask a question?', 'walid' ),
				'a' => __( 'Message us on WhatsApp. Our team will answer your questions, advise on the right branch, and help you plan your visit.', 'walid' ),
			);
			$faq_branch  = array(
				'q' => __( 'Which branch should I visit?', 'walid' ),
				'a' => __( 'This service is available at the branches listed on this page. Message us on WhatsApp if you are unsure which is nearest to you and we will help you choose.', 'walid' ),
			);
			if ( 'walid-antenatal' === $accent_class ) {
				$faqs = array(
					array(
						'q' => __( 'When can I have a pregnancy scan?', 'walid' ),
						'a' => __( 'Pregnancy checks are available from 7 weeks of gestation and above. Message us on WhatsApp and our team will help you plan your visit.', 'walid' ),
					),
					array(
						'q' => __( 'What scans are available?', 'walid' ),
						'a' => __( '2D, 3D, 4D and 5D scans, detailed scan, nuchal translucency (NT) scan and transvaginal (TVS) scan. Your doctor will advise which scan is right for you.', 'walid' ),
					),
					$faq_booking,
					$faq_branch,
				);
			} elseif ( 'walid-aesthetic' === $accent_class ) {
				$faqs = array(
					array(
						'q' => __( 'Who performs the treatments?', 'walid' ),
						'a' => __( 'Our wellness and aesthetic treatments are doctor-led. A doctor assesses you and explains the options before anything is done.', 'walid' ),
					),
					array(
						'q' => __( 'How do I choose a treatment?', 'walid' ),
						'a' => __( 'Message us on WhatsApp with what you would like to address. Our team will guide you, and a doctor will advise on the options after assessing you.', 'walid' ),
					),
					$faq_booking,
					$faq_branch,
				);
			} elseif ( 'walid-general' === $accent_class ) {
				$faqs = array(
					array(
						'q' => __( 'What ages do you treat?', 'walid' ),
						'a' => __( 'We care for patients across a wide age range, from young children through to older adults. Our team assesses each patient individually and advises on the safest approach for their age and health.', 'walid' ),
					),
					array(
						'q' => __( 'Can I confirm availability before I travel?', 'walid' ),
						'a' => __( 'Yes. Message us on WhatsApp before you travel and we will confirm the branch and the service you need.', 'walid' ),
					),
					$faq_booking,
					$faq_branch,
				);
			} else {
				$faqs = array(
					array(
						'q' => __( 'What ages do you treat?', 'walid' ),
						'a' => __( 'We care for patients across a wide age range, from young children through to older adults aged up to 96. Our team assesses each patient individually and advises on the safest approach for their age and health.', 'walid' ),
					),
					array(
						'q' => __( 'Is this really done in a single day?', 'walid' ),
						'a' => __( 'Most day-care procedures are assessed and treated in one visit, with patients going home the same day. Your doctor confirms this during assessment.', 'walid' ),
					),
					array(
						'q' => __( 'Will I be awake during the procedure?', 'walid' ),
						'a' => __( 'Many minor procedures are performed under local anaesthetic, so the area is numbed while you stay awake and comfortable. The team explains exactly what to expect beforehand.', 'walid' ),
					),
					$faq_booking,
				);
			}
			?>
			<section class="svc-faq reveal">
				<h2><?php esc_html_e( 'Frequently asked questions', 'walid' ); ?></h2>
				<div class="faq-list">
					<?php foreach ( $faqs as $i => $f ) : ?>
						<details class="faq-item"<?php echo 0 === $i ? ' open' : ''; ?>>
							<summary><?php echo esc_html( $f['q'] ); ?></summary>
							<div class="faq-answer"><p><?php echo esc_html( $f['a'] ); ?></p></div>
						</details>
					<?php endforeach; ?>
				</div>
			</section>
			<?php
			// FAQPage structured data for this service's questions.
			$faq_schema = array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => array(),
			);
			foreach ( $faqs as $f ) {
				$faq_schema['mainEntity'][] = array(
					'@type'          => 'Question',
					'name'           => $f['q'],
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $f['a'],
					),
				);
			}
			echo '<script type="application/ld+json">' . wp_json_encode( $faq_schema ) . '</script>';
			?>

		</div>
	</main>
	<?php
endwhile;

get_footer();
