<?php
require( dirname( __FILE__ ) . '/wp-load.php' );
if ( $_SERVER['REQUEST_METHOD'] == 'POST' ) {
	$query_post_str     = "SELECT post_type,count(ID) num FROM $wpdb->posts WHERE post_status='publish' and post_type ='post' GROUP BY post_type";
	$query_post_result  = $wpdb->get_row( $query_post_str );
	$wp_adweb_post_data = array(
		"post_type" => "post",
		"num"       => "0"
	);
	if ( $query_post_result ) {
		$wp_adweb_post_data = $query_post_result;
	}
	echo json_encode( $wp_adweb_post_data );
	exit();
}
