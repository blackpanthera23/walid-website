<?php
/**
 * Procedures archive — Minor Surgery treatment pages index.
 *
 * @package walid
 */

get_header();

$procedures = get_posts(
	array(
		'post_type'      => 'procedure',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);
?>
<main class="walid-archive walid-minor" id="primary">
	<div class="container">

		<div class="archive-head">
			<p class="eyebrow"><?php esc_html_e( 'Minor surgery', 'walid' ); ?></p>
			<h1><?php esc_html_e( 'Procedures', 'walid' ); ?></h1>
			<p class="lede"><?php esc_html_e( 'Day-care minor surgery procedures, explained: what each one is, how it is done, what to expect and the questions worth asking at your consultation.', 'walid' ); ?></p>
		</div>

		<?php if ( $procedures ) : ?>
			<div class="card-grid reveal-group">
				<?php foreach ( $procedures as $p ) : ?>
					<?php
					$summary = get_field( 'proc_summary', $p->ID );
					$parent  = get_field( 'proc_parent_service', $p->ID );
					$link    = get_permalink( $p );
					?>
					<article class="card">
						<?php if ( $parent && get_the_title( $parent ) ) : ?><p class="eyebrow" style="margin-top:0;"><?php echo esc_html( get_the_title( $parent ) ); ?></p><?php endif; ?>
						<h3><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
						<?php if ( $summary ) : ?><p><?php echo esc_html( $summary ); ?></p><?php endif; ?>
						<div class="card-foot">
							<a class="btn btn-ghost" href="<?php echo esc_url( $link ); ?>"><?php esc_html_e( 'View procedure', 'walid' ); ?></a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="muted"><?php esc_html_e( 'Procedure pages will appear here once added in the CMS.', 'walid' ); ?></p>
		<?php endif; ?>

	</div>
</main>
<?php
get_footer();
