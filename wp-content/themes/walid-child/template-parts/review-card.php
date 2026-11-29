<?php
/**
 * One review card on a branch page.
 *
 * Args (get_template_part third parameter):
 *   source     'google' (from the Places API) or 'curated' (Review CPT, shown with permission).
 *   author     Reviewer name.
 *   author_uri Reviewer's Google profile (google only, optional).
 *   photo      Reviewer photo URL from Google (google only, optional; never stored by us).
 *   rating     1-5.
 *   text       Review text.
 *   time       Relative publish time, e.g. "2 months ago" (google) or the source label (curated).
 *   url        Link to this review on Google Maps (google only, optional).
 *   translated True when Google translated the text.
 *
 * Google's Places API policy: show the author's photo, name and profile link with each review,
 * and link to the individual review on Google Maps.
 *
 * @package walid
 */

$r = wp_parse_args(
	isset( $args ) ? (array) $args : array(),
	array(
		'source'     => 'curated',
		'author'     => '',
		'author_uri' => '',
		'photo'      => '',
		'rating'     => 5,
		'text'       => '',
		'time'       => '',
		'url'        => '',
		'translated' => false,
	)
);

$is_google = ( 'google' === $r['source'] );
$rating    = max( 1, min( 5, (int) $r['rating'] ) );
$text      = $is_google ? wp_trim_words( wp_strip_all_tags( (string) $r['text'] ), 45, '…' ) : (string) $r['text'];
?>
<article class="card review-card">
	<header class="rc-head">
		<span class="rc-avatar">
			<?php echo walid_avatar_html( $r['author'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			<?php if ( $is_google && $r['photo'] ) : ?>
				<img src="<?php echo esc_url( $r['photo'] ); ?>" alt="" width="40" height="40" loading="lazy" referrerpolicy="no-referrer" onerror="this.remove()" />
			<?php endif; ?>
		</span>
		<span class="rc-who">
			<?php if ( $is_google && $r['author_uri'] ) : ?>
				<a class="rc-name" href="<?php echo esc_url( $r['author_uri'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $r['author'] ); ?></a>
			<?php else : ?>
				<span class="rc-name"><?php echo esc_html( $r['author'] ); ?></span>
			<?php endif; ?>
			<?php if ( $r['time'] ) : ?><span class="rc-time"><?php echo esc_html( $r['time'] ); ?></span><?php endif; ?>
		</span>
	</header>
	<div class="stars" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: rating */ __( 'Rated %d out of 5', 'walid' ), $rating ) ); ?>"><?php echo esc_html( str_repeat( '★', $rating ) ); ?></div>
	<p class="rc-text"><?php echo esc_html( $text ); ?></p>
	<?php if ( $is_google && ( $r['translated'] || $r['url'] ) ) : ?>
		<p class="rc-foot">
			<?php if ( $r['translated'] ) : ?><span class="rc-translated"><?php esc_html_e( 'Translated by Google', 'walid' ); ?></span><?php endif; ?>
			<?php if ( $r['url'] ) : ?><a href="<?php echo esc_url( $r['url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Read on Google Maps', 'walid' ); ?></a><?php endif; ?>
		</p>
	<?php endif; ?>
</article>
