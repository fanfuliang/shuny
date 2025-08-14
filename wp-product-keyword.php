<?php
require( dirname( __FILE__ ) . '/wp-load.php' );
if ( $_SERVER['REQUEST_METHOD'] == 'POST' ) {
	$param_json = file_get_contents( 'php://input' );
	if ( empty( $param_json ) ) {
		wp_send_json_error( "请传入参数！" );
		exit();
	}
	$param_data = json_decode( $param_json );
	$type       = isset( $param_data->type ) ? $param_data->type : "";
	if ( empty( $type ) ) {
		wp_send_json_error( "参数不完整，请重试！" );
		exit();
	}

	$post_type     = "";
	$category_type = "";
	$tag_type      = "";
	if ( $type == "adwebpro" ) {
		$post_type     = 'products';
		$category_type = 'adweb_product_cat';
		$tag_type      = 'adweb_product_tag';
	}

	if ( $type == "woocommerce" ) {
		$post_type     = 'product';
		$category_type = 'product_cat';
		$tag_type      = 'product_tag';
	}

	if ( empty( $post_type ) || empty( $category_type ) || empty( $tag_type ) ) {
		wp_send_json_error( "参数值不正确，请重试！" );
		exit();
	}


	$args           = array(
		'post_type'      => $post_type,
		'posts_per_page' => - 1,
	);
	$data           = [];
	$products_query = new WP_Query( $args );
	if ( $products_query->have_posts() ) {
		$products = $products_query->posts;
		foreach ( $products as $v ) {
			$data[] = get_post_field( 'post_title', $v->ID );
		}
	}

	$category_args = array(
		'type'       => $post_type,
		'taxonomy'   => $category_type,
		'hide_empty' => false,
	);
	$data1         = [];
	$categories    = get_categories( $category_args );
	if ( ! empty( $categories ) ) {
		foreach ( $categories as $v ) {
			$data1[] = $v->name;
		}
	}

	$tag_args = array(
		'type'       => $post_type,
		'taxonomy'   => $tag_type,
		'hide_empty' => false,
	);
	$data2    = [];
	$tags     = get_tags( $tag_args );
	if ( ! empty( $tags ) ) {
		foreach ( $tags as $v ) {
			$data2[] = $v->name;
		}
	}

	$data_all = [ 'name' => $data, 'category_name' => $data1, 'tag_name' => $data2, ];
	wp_send_json_success( $data_all );
	exit();
}
