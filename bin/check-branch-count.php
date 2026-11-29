<?php
/**
 * LOCAL ONLY. Lists database text that states a branch or clinic count of 10 / ten.
 * Run: docker compose run --rm wpcli wp eval-file bin/check-branch-count.php
 */
global $wpdb;
$re   = '/\b(10|ten)\b[^.\n]{0,40}\b(branch|branches|clinic|clinics|cawangan)\b|\b(branch|branches|clinic|clinics)\b[^.\n]{0,20}\b(10|ten)\b|10-branch|ten-branch/i';
$hits = 0;
$rows = $wpdb->get_results( "SELECT ID, post_type, post_status, post_title, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_status NOT IN ('auto-draft','inherit') AND post_type NOT IN ('revision')" );
foreach ( $rows as $r ) {
	foreach ( array( 'post_title', 'post_content', 'post_excerpt' ) as $f ) {
		if ( preg_match( $re, wp_strip_all_tags( $r->$f ), $m ) ) {
			$hits++;
			echo "POST {$r->ID} [{$r->post_type}/{$r->post_status}] {$f}: \"{$r->post_title}\" -> {$m[0]}\n";
		}
	}
}
$meta = $wpdb->get_results( "SELECT post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_key NOT LIKE '\\_%'" );
foreach ( $meta as $r ) {
	if ( is_string( $r->meta_value ) && preg_match( $re, wp_strip_all_tags( $r->meta_value ), $m ) ) {
		$hits++;
		echo "META post {$r->post_id} {$r->meta_key}: \"" . get_the_title( $r->post_id ) . "\" -> {$m[0]}\n";
	}
}
$opts = $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name NOT LIKE '\\_transient%' AND option_name NOT LIKE '\\_site\\_transient%'" );
foreach ( $opts as $r ) {
	if ( preg_match( $re, wp_strip_all_tags( $r->option_value ), $m ) ) {
		$hits++;
		echo "OPTION {$r->option_name} -> {$m[0]}\n";
	}
}
echo "Total matches: {$hits}\n";
