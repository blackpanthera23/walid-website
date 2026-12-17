<?php
/**
 * Single Branch template.
 *
 * Renders branch CPT fields. Flagged/empty fields (address, hours, photos) degrade gracefully
 * so an unfinished branch still produces a clean page. Minor-surgery branches route WhatsApp to
 * the surgery line.
 *
 * @package walid
 */

get_header();

while ( have_posts() ) :
	the_post();
	$id         = get_the_ID();
	$address    = get_field( 'branch_address' );
	$phone      = get_field( 'branch_phone' );
	$hours      = get_field( 'branch_hours' );
	$map        = get_field( 'branch_map_embed' );
	$minor      = (bool) get_field( 'branch_provides_minor_surgery' );
	$flagship   = (bool) get_field( 'branch_is_flagship' );
	$services   = get_field( 'branch_services' );
	$wa_context = $minor ? 'minor_surgery' : 'general';
	$wa         = walid_whatsapp_url( $wa_context, sprintf( /* translators: %s: branch */ __( 'Hi, I would like to ask about %s.', 'walid' ), get_the_title() ) );
	?>
	<?php
	// Per-branch accent: surgical branches keep navy (our specialty), others use teal to
	// match the General region tone on the locations archive.
	$branch_accent = $minor ? 'walid-minor' : 'walid-general';
	$photos        = get_field( 'branch_photos' );
	$hero_photo    = ( $photos && is_array( $photos ) ) ? $photos[0] : 0;
	$hero_photo_id = $hero_photo ? ( is_array( $hero_photo ) ? $hero_photo['ID'] : $hero_photo ) : 0;
	// Fallback: the neutral clinic still, not the placeholder SVG (its label showed through the hero).
	$hero_bg       = $hero_photo_id ? wp_get_attachment_image_url( $hero_photo_id, 'large' ) : walid_clinic_interior( get_the_ID() );
	?>
	<main class="walid-single <?php echo esc_attr( $branch_accent ); ?>" id="primary">

		<!-- Branch hero: photo as a full-width background, consistent with service pages. -->
		<header class="service-hero reveal" style="--svc-bg:url('<?php echo esc_url( $hero_bg ); ?>');">
			<div class="service-hero-overlay"></div>
			<div class="container">
				<div class="service-hero-inner">
					<p class="eyebrow">
						<?php esc_html_e( 'Branch', 'walid' ); ?>
						<?php if ( $flagship ) : ?><span class="pin"><?php esc_html_e( 'FLAGSHIP', 'walid' ); ?></span><?php endif; ?>
					</p>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?><p class="lede"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
					<p style="margin-top:18px;"><a class="btn btn-wa" href="<?php echo $wa; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ask our team about this branch', 'walid' ); ?></a></p>
				</div>
			</div>
		</header>

		<div class="container">

			<div class="meta-grid">
				<div>
					<?php if ( get_the_content() ) : ?>
						<div class="entry"><?php the_content(); ?></div>
					<?php endif; ?>

					<?php if ( $minor ) : ?>
						<p class="flag-note"><?php esc_html_e( 'This branch performs day-care minor surgery.', 'walid' ); ?></p>
					<?php endif; ?>

					<?php if ( $services ) : ?>
						<div class="related">
							<h3><?php esc_html_e( 'Services offered here', 'walid' ); ?></h3>
							<div class="tag-row">
								<?php foreach ( $services as $sid ) : ?>
									<a class="tag" href="<?php echo esc_url( get_permalink( $sid ) ); ?>"><?php echo esc_html( get_the_title( $sid ) ); ?></a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<aside class="card">
					<h3><?php esc_html_e( 'Visit us', 'walid' ); ?></h3>
					<dl class="kv">
						<?php if ( $address ) : ?>
							<dt><?php esc_html_e( 'Address', 'walid' ); ?></dt>
							<dd><?php echo nl2br( esc_html( $address ) ); ?></dd>
						<?php else : ?>
							<dt><?php esc_html_e( 'Address', 'walid' ); ?></dt>
							<dd class="muted"><?php esc_html_e( 'To be confirmed.', 'walid' ); ?></dd>
						<?php endif; ?>

						<?php if ( $phone ) : ?>
							<dt><?php esc_html_e( 'Phone', 'walid' ); ?></dt>
							<dd><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></dd>
						<?php endif; ?>

						<?php if ( $hours ) : ?>
							<dt><?php esc_html_e( 'Opening hours', 'walid' ); ?></dt>
							<dd>
								<?php foreach ( $hours as $row ) : ?>
									<div><?php echo esc_html( $row['day'] ); ?>: <?php echo esc_html( $row['time'] ); ?></div>
								<?php endforeach; ?>
							</dd>
						<?php endif; ?>
					</dl>
					<?php
					// Map: if the field holds a full <iframe> embed, render it; if it is a URL,
					// render a Maps search embed + a link. Falls back to a search link for the
					// branch title.
					$map_query = $map ? $map : get_the_title();
					if ( $map && false !== stripos( $map, '<iframe' ) ) :
						// Allow a pasted Google Maps iframe embed.
						echo '<div class="branch-map">' . wp_kses( $map, array( 'iframe' => array( 'src' => array(), 'width' => array(), 'height' => array(), 'style' => array(), 'loading' => array(), 'allowfullscreen' => array(), 'referrerpolicy' => array(), 'title' => array() ) ) ) . '</div>';
					else :
						?>
						<div class="branch-map">
							<iframe
								title="<?php echo esc_attr( sprintf( /* translators: %s: branch name */ __( 'Map of %s', 'walid' ), get_the_title() ) ); ?>"
								width="100%" height="220" style="border:0;" loading="lazy"
								referrerpolicy="no-referrer-when-downgrade"
								src="https://www.google.com/maps?q=<?php echo rawurlencode( wp_strip_all_tags( $map_query ) ); ?>&output=embed"></iframe>
						</div>
						<p style="margin-top:12px;"><a class="btn btn-ghost" href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode( wp_strip_all_tags( $map_query ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open in Google Maps', 'walid' ); ?></a></p>
					<?php endif; ?>
				</aside>
			</div>

			<?php
			// Reviews for THIS branch. Priority: live Google (if Place ID + API key) ->
			// curated CPT reviews -> clean "read on Google" state. No cross-branch borrowing.
			$place_id   = get_field( 'branch_place_id' );
			$google     = $place_id ? walid_google_reviews( $place_id ) : null;
			$cpt_reviews = walid_branch_reviews( $id, 6 );
			$maps_link  = ( $google && ! empty( $google['url'] ) )
				? $google['url']
				: 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( wp_strip_all_tags( $map_query ) );
			$snapshot     = walid_branch_google( $id );
			$rating_label = ( $google && $google['rating'] )
				? number_format( $google['rating'], 1 ) . ' ★'
				: ( $snapshot ? $snapshot['rating'] . ' ★' : '' );
			if ( ! $google && $snapshot ) {
				$maps_link = $snapshot['url'];
			}
			?>
			<section class="branch-reviews">
				<div class="group-head">
					<?php if ( $rating_label ) : ?><span class="pin"><?php echo esc_html( $rating_label ); ?></span><?php endif; ?>
					<h2><?php esc_html_e( 'What patients say', 'walid' ); ?></h2>
					<?php if ( $google && $google['total'] ) : ?>
						<span class="muted" style="font-size:.9rem;"><?php echo esc_html( sprintf( /* translators: %s: count */ __( 'from %s Google reviews', 'walid' ), number_format_i18n( $google['total'] ) ) ); ?></span>
					<?php elseif ( $snapshot && $snapshot['count'] ) : ?>
						<span class="muted" style="font-size:.9rem;"><?php echo esc_html( sprintf( /* translators: %s: count */ __( 'from %s Google reviews', 'walid' ), $snapshot['count'] ) ); ?></span>
					<?php endif; ?>
				</div>

				<?php if ( $google && ! empty( $google['reviews'] ) ) : ?>
					<div class="g-reviews">
						<div class="card-grid reveal-group">
							<?php
							foreach ( $google['reviews'] as $gr ) {
								get_template_part( 'template-parts/review-card', null, array_merge( (array) $gr, array( 'source' => 'google' ) ) );
							}
							?>
						</div>
						<div class="g-reviews-foot">
							<p class="gmaps-attr" translate="no">Google Maps</p>
							<p class="g-notice">
								<?php esc_html_e( 'Reviews from Google Maps, in the order Google returns them (most relevant first). Google provides up to 5 reviews; we do not filter them by rating.', 'walid' ); ?>
								<?php
								printf(
									/* translators: %s: link to Google's contribution policy */
									esc_html__( 'Google does not verify reviews, but checks for and removes fake content (%s).', 'walid' ),
									'<a href="https://support.google.com/contributionpolicy/answer/7422880" target="_blank" rel="noopener">' . esc_html__( 'Google\'s review policy', 'walid' ) . '</a>'
								);
								?>
								<a href="<?php echo esc_url( $maps_link ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'See all on Google', 'walid' ); ?></a>
							</p>
						</div>
					</div>

				<?php elseif ( $cpt_reviews ) : ?>
					<div class="card-grid reveal-group">
						<?php
						foreach ( $cpt_reviews as $rv ) {
							$rv_source = get_field( 'review_source', $rv->ID );
							get_template_part(
								'template-parts/review-card',
								null,
								array(
									'source' => 'curated',
									'author' => (string) get_field( 'review_author', $rv->ID ),
									'rating' => (int) ( get_field( 'review_rating', $rv->ID ) ? get_field( 'review_rating', $rv->ID ) : 5 ),
									'text'   => (string) get_field( 'review_quote', $rv->ID ),
									'time'   => $rv_source ? $rv_source : __( 'Google review', 'walid' ),
								)
							);
						}
						?>
					</div>
					<p class="muted" style="font-size:.85rem;margin-top:12px;"><?php esc_html_e( 'Reviews shown with permission. Source: Google.', 'walid' ); ?></p>

				<?php else : ?>
					<p class="muted"><?php esc_html_e( 'Google reviews for this branch will appear here. In the meantime, see this branch on Google.', 'walid' ); ?></p>
					<p style="margin-top:10px;"><a class="btn btn-ghost" href="<?php echo esc_url( $maps_link ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Read reviews on Google', 'walid' ); ?></a></p>
				<?php endif; ?>
			</section>

		</div>
	</main>
	<?php
endwhile;

get_footer();
