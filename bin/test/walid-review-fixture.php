<?php
/**
 * LOCAL TEST ONLY (never deploy). Copied into wp-content/mu-plugins for the fixture test, then removed.
 * Gives the Ampang branch a fake Place ID and a fixture Places API body with 5 cases.
 */
add_filter( 'acf/load_value/name=branch_place_id', function ( $value, $post_id ) {
	return ( 'ampang' === get_post_field( 'post_name', $post_id ) ) ? 'FIXTURE_PLACE' : $value;
}, 10, 2 );
add_filter( 'walid_google_place_fixture', function ( $body, $place_id ) {
	if ( 'FIXTURE_PLACE' !== $place_id ) {
		return $body;
	}
	$long = trim( str_repeat( 'Very good care and clear explanation from the doctor. ', 10 ) ); // 90 words
	return array(
		'rating' => 4.9, 'userRatingCount' => 1130, 'googleMapsUri' => 'https://maps.google.com/?cid=1',
		'reviews' => array(
			array( 'rating' => 5, 'text' => array( 'text' => 'Case one with photo.', 'languageCode' => 'en' ), 'originalText' => array( 'text' => 'Case one with photo.', 'languageCode' => 'en' ), 'relativePublishTimeDescription' => '2 months ago', 'googleMapsUri' => 'https://www.google.com/maps/reviews/one', 'authorAttribution' => array( 'displayName' => 'Aina Rahman', 'uri' => 'https://www.google.com/maps/contrib/1', 'photoUri' => 'https://lh3.googleusercontent.com/a/fixture-photo=s128' ) ),
			array( 'rating' => 4, 'text' => array( 'text' => 'Case two without photo.', 'languageCode' => 'en' ), 'relativePublishTimeDescription' => 'a week ago', 'googleMapsUri' => 'https://www.google.com/maps/reviews/two', 'authorAttribution' => array( 'displayName' => 'Ben Lee', 'uri' => 'https://www.google.com/maps/contrib/2' ) ),
			array( 'rating' => 5, 'text' => array( 'text' => 'Case three insecure links.', 'languageCode' => 'en' ), 'relativePublishTimeDescription' => '3 weeks ago', 'googleMapsUri' => 'http://insecure.example/review', 'authorAttribution' => array( 'displayName' => 'Chen <b>Wei</b>', 'uri' => 'javascript:alert(1)', 'photoUri' => 'http://insecure.example/p.jpg' ) ),
			array( 'rating' => 5, 'text' => array( 'text' => 'Case four translated text.', 'languageCode' => 'en' ), 'originalText' => array( 'text' => 'Kes empat.', 'languageCode' => 'ms' ), 'relativePublishTimeDescription' => 'a month ago', 'googleMapsUri' => 'https://www.google.com/maps/reviews/four', 'authorAttribution' => array( 'displayName' => 'Dewi', 'uri' => 'https://www.google.com/maps/contrib/4', 'photoUri' => 'https://lh3.googleusercontent.com/a/broken-404' ) ),
			array( 'rating' => 5, 'text' => array( 'text' => $long, 'languageCode' => 'en' ), 'relativePublishTimeDescription' => '5 months ago', 'googleMapsUri' => 'https://www.google.com/maps/reviews/five', 'authorAttribution' => array( 'displayName' => 'Eva Long' ) ),
		),
	);
}, 10, 2 );
