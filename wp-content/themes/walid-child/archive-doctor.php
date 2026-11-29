<?php
/**
 * Doctors archive — "our team" index. Expertise-first: role under each name.
 *
 * @package walid
 */

get_header();

$doctors = get_posts(
	array(
		'post_type'      => 'doctor',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);

// Lead the list with Dr Walid (the founding minor-surgery specialist), then the rest.
usort(
	$doctors,
	static function ( $a, $b ) {
		$a_lead = ( false !== stripos( get_the_title( $a ), 'walid' ) ) ? 0 : 1;
		$b_lead = ( false !== stripos( get_the_title( $b ), 'walid' ) ) ? 0 : 1;
		if ( $a_lead !== $b_lead ) {
			return $a_lead <=> $b_lead;
		}
		return strcasecmp( get_the_title( $a ), get_the_title( $b ) );
	}
);
?>
<main class="walid-archive" id="primary">
	<div class="container">

		<div class="archive-head">
			<p class="eyebrow"><?php esc_html_e( 'Our team', 'walid' ); ?></p>
			<h1><?php esc_html_e( 'Our doctors', 'walid' ); ?></h1>
			<p class="lede"><?php esc_html_e( 'MMC-registered doctors across our network, including the specialists who lead our focused areas of care.', 'walid' ); ?></p>
		</div>

		<?php if ( $doctors ) : ?>
			<div class="doc-photo-grid reveal-group">
				<?php foreach ( $doctors as $d ) : ?>
					<?php
					$role   = get_field( 'doctor_role', $d->ID );
					$pillar = walid_doctor_pillar( $d->ID );
					$photo  = walid_doctor_photo( $d, 'large' );
					$link   = get_permalink( $d );
					?>
					<article class="card doc-photo-card<?php echo $pillar ? ' ' . esc_attr( $pillar['accent'] ) : ''; ?> is-<?php echo esc_attr( $photo['type'] ); ?>">
						<a class="doc-photo-panel" href="<?php echo esc_url( $link ); ?>" tabindex="-1" aria-hidden="true">
							<?php echo $photo['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in walid_doctor_photo(). ?>
						</a>
						<div class="doc-photo-body">
							<?php if ( $pillar ) : ?><p class="doc-area"><?php echo esc_html( $pillar['name'] ); ?></p><?php endif; ?>
							<h3><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( get_the_title( $d ) ); ?></a></h3>
							<?php if ( $role ) : ?><p class="role"><?php echo esc_html( $role ); ?></p><?php endif; ?>
							<div class="card-foot">
								<a class="btn btn-ghost" href="<?php echo esc_url( $link ); ?>"><?php esc_html_e( 'View profile', 'walid' ); ?></a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="muted"><?php esc_html_e( 'Doctor profiles will appear here once added in the CMS.', 'walid' ); ?></p>
		<?php endif; ?>

	</div>
</main>
<?php
get_footer();
