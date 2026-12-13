<?php
/**
 * The query
 *
 * @package Recent Posts Extended
 */

/**
 * The posts query.
 *
 * @param array $args        The query arguments.
 * @param bool  $public_only Whether to show only publicly accessible posts.
 * @return WP_Query
 */
function rpwe_get_posts( $args = array(), $public_only = false ) {

	// Query arguments.
	$query = array(
		'offset'              => $args['offset'],
		'posts_per_page'      => $args['limit'],
		'orderby'             => $args['orderby'],
		'order'               => $args['order'],
		'post_type'           => $args['post_type'],
		'post_status'         => $args['post_status'],
		'ignore_sticky_posts' => $args['ignore_sticky'],
	);

	// Exclude current post.
	if ( $args['exclude_current'] ) {
		$query['post__not_in'] = array( get_the_ID() );
	}

	// Limit posts based on category.
	if ( ! empty( $args['cat'] ) ) {
		$query['category__in'] = $args['cat'];
	}

	// Limit posts based on post tag.
	if ( ! empty( $args['tag'] ) ) {
		$query['tag__in'] = $args['tag'];
	}

	/**
	 * Taxonomy query.
	 * Prop Miniloop plugin by Kailey Lampert.
	 */
	if ( ! empty( $args['taxonomy'] ) ) {

		parse_str( $args['taxonomy'], $taxes );

		$tax_query = array();
		foreach ( $taxes as $slug => $terms ) {
			if ( ! is_string( $terms ) ) {
				return new WP_Query();
			}

			$ids      = explode( ',', $terms );
			$operator = 'IN';
			if ( count( $ids ) === 1 && $ids['0'] < 0 ) {
				// If there is only one id given, and it's negative
				// Let's treat it as 'posts not in'.
				$ids['0'] = $ids['0'] * -1;
				$operator = 'NOT IN';
			}
			$tax_query[] = array(
				'taxonomy' => $slug,
				'field'    => 'id',
				'terms'    => $ids,
				'operator' => $operator,
			);
		}

		$query['tax_query'] = $tax_query; // phpcs:ignore Standard.Category.SniffName.ErrorCode: slow query ok.
	}

	// Allow plugins/themes developer to filter the default query.
	$query = apply_filters( 'rpwe_default_query_arguments', $query );

	if ( $public_only ) {
		$post_types = wp_parse_list( $query['post_type'] ?? 'post' );
		if ( array( 'any' ) === $post_types ) {
			$post_types = get_post_types( array( 'exclude_from_search' => false ), 'names' );
		}
		$query['post_type'] = array_values( array_filter( $post_types, 'is_post_type_viewable' ) );
		if ( empty( $query['post_type'] ) ) {
			return new WP_Query();
		}

		$query['post_status'] = 'publish';
		unset( $query['post_password'] );
		$query['has_password'] = false;
	}

	// Perform the query.
	$posts = new WP_Query( $query );

	return $posts;
}
