<?php
/**
 * Search functionality
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post types for site search (without products).
 *
 * @return array
 */
function kaokakao_get_site_search_post_types() {
	return apply_filters( 'kaokakao_site_search_post_types', array( 'page', 'blog' ) );
}

/**
 * Extend search query post types.
 *
 * @param WP_Query $query Query.
 */
function kaokakao_extend_search( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
		return;
	}

	if ( 'product' === kaokakao_get_request_post_type() ) {
		$query->set( 'post_type', 'product' );
		return;
	}

	$query->set( 'post_type', kaokakao_get_site_search_post_types() );
}
add_action( 'pre_get_posts', 'kaokakao_extend_search' );

/**
 * Search in title, excerpt and content.
 *
 * @param string   $where    WHERE clause.
 * @param WP_Query $wp_query Query.
 * @return string
 */
function kaokakao_search_excerpt( $where, $wp_query ) {
	global $wpdb;

	if ( ! $wp_query->is_search() || is_admin() ) {
		return $where;
	}

	$search_term = $wp_query->get( 's' );
	if ( empty( $search_term ) ) {
		return $where;
	}

	return preg_replace(
		"/\(({$wpdb->posts}.post_title)\s+LIKE\s*('[^']+')\)/",
		"($1 LIKE $2) OR ({$wpdb->posts}.post_excerpt LIKE $2) OR ({$wpdb->posts}.post_content LIKE $2)",
		$where
	);
}
add_filter( 'posts_where', 'kaokakao_search_excerpt', 10, 2 );

/**
 * Post type label for search results.
 *
 * @param string $post_type Post type.
 * @return string
 */
function kaokakao_get_search_post_type_label( $post_type ) {
	$labels = array(
		'page'    => __( 'Страница', 'kaokakao' ),
		'blog'    => __( 'Новость', 'kaokakao' ),
		'product' => __( 'Товар', 'kaokakao' ),
	);

	return isset( $labels[ $post_type ] ) ? $labels[ $post_type ] : '';
}

/**
 * AJAX search autocomplete.
 */
function kaokakao_ajax_search() {
	check_ajax_referer( 'kaokakao_search_nonce', 'nonce' );

	$search_term = isset( $_POST['s'] ) ? sanitize_text_field( wp_unslash( $_POST['s'] ) ) : '';
	$context     = isset( $_POST['context'] ) ? sanitize_key( wp_unslash( $_POST['context'] ) ) : 'site';

	if ( empty( $search_term ) || strlen( $search_term ) < 2 ) {
		wp_send_json_error( array( 'message' => __( 'Минимум 2 символа', 'kaokakao' ) ) );
	}

	$post_types = ( 'product' === $context ) ? array( 'product' ) : kaokakao_get_site_search_post_types();

	$query = new WP_Query(
		array(
			'post_type'      => $post_types,
			'post_status'    => 'publish',
			's'              => $search_term,
			'posts_per_page' => 5,
			'orderby'        => 'relevance',
		)
	);

	$results = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();

			$post_type = get_post_type();
			$thumbnail = '';

			if ( 'product' === $post_type && function_exists( 'wc_get_product' ) ) {
				$product = wc_get_product( get_the_ID() );
				if ( $product ) {
					$image_id = $product->get_image_id();
					if ( $image_id ) {
						$thumbnail = wp_get_attachment_image_url( $image_id, 'thumbnail' );
					}
				}
			} elseif ( has_post_thumbnail() ) {
				$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' );
			}

			$excerpt = get_the_excerpt();
			if ( empty( $excerpt ) ) {
				$excerpt = wp_trim_words( wp_strip_all_tags( get_the_content() ), 20, '...' );
			}

			$results[] = array(
				'id'        => get_the_ID(),
				'title'     => get_the_title(),
				'url'       => get_permalink(),
				'excerpt'   => $excerpt,
				'type'      => kaokakao_get_search_post_type_label( $post_type ),
				'thumbnail' => $thumbnail ? $thumbnail : '',
			);
		}
		wp_reset_postdata();
	}

	wp_send_json_success(
		array(
			'results' => $results,
			'count'   => (int) $query->found_posts,
		)
	);
}
add_action( 'wp_ajax_kaokakao_search', 'kaokakao_ajax_search' );
add_action( 'wp_ajax_nopriv_kaokakao_search', 'kaokakao_ajax_search' );
