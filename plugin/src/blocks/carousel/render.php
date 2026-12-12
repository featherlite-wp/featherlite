<?php
/**
 * Server render for featherlite/carousel.
 *
 * @package FeatherliteBlocks
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks (one per slide).
 */

defined( 'ABSPATH' ) || exit;

if ( '' === trim( $content ) ) {
	return;
}

$featherlite_s = featherlite_blocks_slider_settings( $attributes, (int) ( $attributes['perView'] ?? 3 ) );

$featherlite_wrapper = get_block_wrapper_attributes(
	array(
		'class'          => $featherlite_s['class'],
		'style'          => $featherlite_s['style'] . '--fl-gap:' . featherlite_blocks_ext_clamp( $attributes['gap'] ?? 24, 0, 80, 24 ) . 'px;',
		'data-fl-slider' => $featherlite_s['data'],
		'aria-label'     => trim( (string) ( $attributes['label'] ?? '' ) ) ? $attributes['label'] : __( 'Carousel', 'featherlite-blocks' ),
	)
);

printf(
	'<div %1$s><div class="fl-slider__track">%2$s</div></div>',
	$featherlite_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	$content // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks.
);
