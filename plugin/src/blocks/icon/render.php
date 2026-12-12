<?php
/**
 * Server render for featherlite/icon.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$fl_svg = featherlite_blocks_kses_svg( $attributes['icon'] ?? '' );
if ( ! $fl_svg ) {
	return;
}

$fl_size    = max( 12, min( 240, (int) ( $attributes['size'] ?? 48 ) ) );
$fl_label   = trim( (string) ( $attributes['label'] ?? '' ) );
$fl_url     = esc_url( $attributes['url'] ?? '' );
$fl_classes = array();

foreach ( array(
	'shape'   => array( 'is-shape-', array( 'circle', 'rounded', 'square' ) ),
	'justify' => array( 'is-justify-', array( 'left', 'center', 'right' ) ),
	'hover'   => array( 'has-hover-', array( 'grow', 'lift', 'spin' ) ),
) as $fl_key => $fl_rule ) {
	if ( in_array( $attributes[ $fl_key ] ?? '', $fl_rule[1], true ) ) {
		$fl_classes[] = $fl_rule[0] . $attributes[ $fl_key ];
	}
}

$fl_inner = '<span class="wp-block-featherlite-icon__icon"' . ( $fl_label && ! $fl_url ? ' role="img" aria-label="' . esc_attr( $fl_label ) . '"' : '' ) . '>' . $fl_svg . '</span>';

if ( $fl_url ) {
	$fl_inner = sprintf(
		'<a class="wp-block-featherlite-icon__link" href="%1$s"%2$s%3$s>%4$s</a>',
		$fl_url,
		! empty( $attributes['newTab'] ) ? ' target="_blank" rel="noopener"' : '',
		$fl_label ? ' aria-label="' . esc_attr( $fl_label ) . '"' : '',
		$fl_inner
	);
}

$fl_wrapper = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $fl_classes ),
		'style' => '--fl-icon-size:' . $fl_size . 'px;',
	)
);

printf( '<div %1$s>%2$s</div>', $fl_wrapper, $fl_inner ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
