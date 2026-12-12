<?php
/**
 * Server render for featherlite/back-to-top.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_wrapper = get_block_wrapper_attributes(
	array(
		'class'          => 'is-shape-' . ( 'square' === ( $attributes['shape'] ?? '' ) ? 'square' : 'circle' ) . ' is-' . ( 'left' === ( $attributes['position'] ?? '' ) ? 'left' : 'right' ),
		'data-show-after' => (string) featherlite_blocks_ext_clamp( $attributes['showAfter'] ?? 600, 100, 3000, 600 ),
	)
);

// Rendered as a link to the top, so it works before JavaScript loads.
printf(
	'<a href="#" %1$s aria-label="%2$s"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 19V5M5 12l7-7 7 7"/></svg></a>',
	$featherlite_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	esc_attr__( 'Back to top', 'featherlite-blocks' )
);
