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

$featherlite_layout  = in_array( $attributes['layout'] ?? 'top', array( 'top', 'start', 'end' ), true ) ? $attributes['layout'] : 'top';
$featherlite_size    = max( 16, min( 160, (int) ( $attributes['iconSize'] ?? 40 ) ) );
$featherlite_classes = array( 'is-layout-' . $featherlite_layout );

if ( 'top' !== $featherlite_layout && 'center' === ( $attributes['verticalAlign'] ?? '' ) ) {
	$featherlite_classes[] = 'is-vertically-centered';
}
if ( in_array( $attributes['textAlign'] ?? '', array( 'left', 'center', 'right' ), true ) ) {
	$featherlite_classes[] = 'has-text-align-' . $attributes['textAlign'];
}
if ( in_array( $attributes['hover'] ?? '', array( 'lift', 'shadow', 'fill' ), true ) ) {
	$featherlite_classes[] = 'has-hover-' . $attributes['hover'];
}

// Icon.
$featherlite_icon = '';
$featherlite_svg  = featherlite_blocks_kses_svg( $attributes['icon'] ?? '' );
if ( $featherlite_svg ) {
	$featherlite_shape = in_array( $attributes['iconShape'] ?? '', array( 'circle', 'rounded', 'square' ), true ) ? ' is-shape-' . $attributes['iconShape'] : '';
	$featherlite_style = '';
	$featherlite_color = featherlite_blocks_ext_color( $attributes['iconColor'] ?? '' );
	$featherlite_bg    = $featherlite_shape ? featherlite_blocks_ext_color( $attributes['iconBackground'] ?? '' ) : '';
	if ( $featherlite_color ) {
		$featherlite_style .= 'color:' . $featherlite_color . ';';
	}
	if ( $featherlite_bg ) {
		$featherlite_style .= 'background-color:' . $featherlite_bg . ';';
	}
	$featherlite_icon = sprintf(
		'<span class="wp-block-featherlite-icon-box__icon%1$s"%2$s>%3$s</span>',
		esc_attr( $featherlite_shape ),
		$featherlite_style ? ' style="' . esc_attr( $featherlite_style ) . '"' : '',
		$featherlite_svg
	);
}

// Whole-box link.
$featherlite_link = '';
$featherlite_url  = esc_url( $attributes['url'] ?? '' );
if ( $featherlite_url ) {
	$featherlite_classes[] = 'has-link';
	$featherlite_label     = trim( (string) ( $attributes['linkLabel'] ?? '' ) );
	if ( ! $featherlite_label && preg_match( '/<h[1-6][^>]*>(.*?)<\/h[1-6]>/is', $content, $featherlite_m ) ) {
		$featherlite_label = wp_strip_all_tags( $featherlite_m[1] );
	}
	$featherlite_link = sprintf(
		'<a class="wp-block-featherlite-icon-box__link" href="%1$s"%2$s><span class="screen-reader-text">%3$s</span></a>',
		$featherlite_url,
		! empty( $attributes['newTab'] ) ? ' target="_blank" rel="noopener"' : '',
		esc_html( $featherlite_label ? $featherlite_label : __( 'Read more', 'featherlite-blocks' ) )
	);
}

$featherlite_wrapper = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $featherlite_classes ),
		'style' => '--fl-icon-size:' . $featherlite_size . 'px;',
	)
);

printf(
	'<div %1$s>%2$s<div class="wp-block-featherlite-icon-box__content">%3$s</div>%4$s</div>',
	$featherlite_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	$featherlite_icon, // phpcs:ignore WordPress.Security.EscapeOutput -- sanitized SVG.
	$content, // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks.
	$featherlite_link // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
