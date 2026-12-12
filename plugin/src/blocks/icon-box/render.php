<?php
/**
 * Server render for featherlite/icon-box.
 *
 * @package FeatherliteBlocks
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks.
 */

defined( 'ABSPATH' ) || exit;

$fl_layout  = in_array( $attributes['layout'] ?? 'top', array( 'top', 'start', 'end' ), true ) ? $attributes['layout'] : 'top';
$fl_size    = max( 16, min( 160, (int) ( $attributes['iconSize'] ?? 40 ) ) );
$fl_classes = array( 'is-layout-' . $fl_layout );

if ( 'top' !== $fl_layout && 'center' === ( $attributes['verticalAlign'] ?? '' ) ) {
	$fl_classes[] = 'is-vertically-centered';
}
if ( in_array( $attributes['textAlign'] ?? '', array( 'left', 'center', 'right' ), true ) ) {
	$fl_classes[] = 'has-text-align-' . $attributes['textAlign'];
}
if ( in_array( $attributes['hover'] ?? '', array( 'lift', 'shadow', 'fill' ), true ) ) {
	$fl_classes[] = 'has-hover-' . $attributes['hover'];
}

// Icon.
$fl_icon = '';
$fl_svg  = featherlite_blocks_kses_svg( $attributes['icon'] ?? '' );
if ( $fl_svg ) {
	$fl_shape = in_array( $attributes['iconShape'] ?? '', array( 'circle', 'rounded', 'square' ), true ) ? ' is-shape-' . $attributes['iconShape'] : '';
	$fl_style = '';
	$fl_color = featherlite_blocks_ext_color( $attributes['iconColor'] ?? '' );
	$fl_bg    = $fl_shape ? featherlite_blocks_ext_color( $attributes['iconBackground'] ?? '' ) : '';
	if ( $fl_color ) {
		$fl_style .= 'color:' . $fl_color . ';';
	}
	if ( $fl_bg ) {
		$fl_style .= 'background-color:' . $fl_bg . ';';
	}
	$fl_icon = sprintf(
		'<span class="wp-block-featherlite-icon-box__icon%1$s"%2$s>%3$s</span>',
		esc_attr( $fl_shape ),
		$fl_style ? ' style="' . esc_attr( $fl_style ) . '"' : '',
		$fl_svg
	);
}

// Whole-box link.
$fl_link = '';
$fl_url  = esc_url( $attributes['url'] ?? '' );
if ( $fl_url ) {
	$fl_classes[] = 'has-link';
	$fl_label     = trim( (string) ( $attributes['linkLabel'] ?? '' ) );
	if ( ! $fl_label && preg_match( '/<h[1-6][^>]*>(.*?)<\/h[1-6]>/is', $content, $fl_m ) ) {
		$fl_label = wp_strip_all_tags( $fl_m[1] );
	}
	$fl_link = sprintf(
		'<a class="wp-block-featherlite-icon-box__link" href="%1$s"%2$s><span class="screen-reader-text">%3$s</span></a>',
		$fl_url,
		! empty( $attributes['newTab'] ) ? ' target="_blank" rel="noopener"' : '',
		esc_html( $fl_label ? $fl_label : __( 'Read more', 'featherlite-blocks' ) )
	);
}

$fl_wrapper = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $fl_classes ),
		'style' => '--fl-icon-size:' . $fl_size . 'px;',
	)
);

printf(
	'<div %1$s>%2$s<div class="wp-block-featherlite-icon-box__content">%3$s</div>%4$s</div>',
	$fl_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	$fl_icon, // phpcs:ignore WordPress.Security.EscapeOutput -- sanitized SVG.
	$content, // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks.
	$fl_link // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
