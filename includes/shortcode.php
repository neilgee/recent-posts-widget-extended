<?php
/**
 * Shortcode helper
 *
 * @package Recent Posts Extended
 */

/**
 * Recent posts shortcode.
 *
 * @param array $atts The shortcode attributes.
 * @return string The HTML for the posts.
 */
function rpwe_shortcode( $atts ) {

	// Breaking changes from version 1.x.x to 2.0.
	if ( isset( $atts['cssid'] ) ) {
		$atts['css_id'] = $atts['cssid'];
	} elseif ( isset( $atts['cssID'] ) ) {
		$atts['css_id'] = $atts['cssID'];
	}

	// Convert string to boolean.
	$attr_strings = array( 'excerpt', 'thumb', 'date', 'date_relative', 'date_modified', 'readmore', 'comment_count', 'post_title', 'link_target', 'styles_default', 'ignore_sticky', 'exclude_current' );
	foreach ( $attr_strings as $attr ) {
		if ( isset( $atts[ $attr ] ) ) {
			$atts[ $attr ] = rpwe_string_to_boolean( $atts[ $attr ] );
		}
	}

	// Merge the default arguments with the shortcode attributes.
	$atts = shortcode_atts( rpwe_get_default_args(), $atts );
	$atts['cat'] = wp_parse_id_list( $atts['cat'] );
	$atts['tag'] = wp_parse_id_list( $atts['tag'] );
	foreach ( array( 'thumb_width', 'thumb_height', 'length' ) as $attribute ) {
		$atts[ $attribute ] = max( 0, (int) $atts[ $attribute ] );
	}

	// load default style.
	if ( $atts['styles_default'] ) {
		wp_enqueue_style( 'rpwe-style' );
	}

	return wp_kses_post( rpwe_get_recent_posts( $atts, true ) );
}
add_shortcode( 'rpwe', 'rpwe_shortcode' );
