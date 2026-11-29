<?php
foreach ( get_posts( array( 'post_type' => 'branch', 'numberposts' => -1 ) ) as $b ) {
	$t = wp_get_post_terms( $b->ID, 'region', array( 'fields' => 'names' ) );
	echo 'BRANCH ', $b->post_name, ' | ', $b->post_title, ' | ', implode( ',', $t ), ' | ms=', (int) get_field( 'branch_provides_minor_surgery', $b->ID ), ' | addr=', substr( (string) get_field( 'branch_address', $b->ID ), 0, 90 ), "\n";
}
foreach ( get_posts( array( 'post_type' => 'review', 'numberposts' => -1 ) ) as $r ) {
	echo 'REVIEW ', $r->post_name, ' | ', get_field( 'review_author', $r->ID ), ' | perm=', (int) get_field( 'review_permission', $r->ID ), ' | ', get_field( 'review_source', $r->ID ), ' | pillar=', get_post_meta( $r->ID, 'review_pillar', true ), ' | ', substr( (string) get_field( 'review_quote', $r->ID ), 0, 50 ), "\n";
}
