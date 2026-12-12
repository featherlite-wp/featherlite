<?php
/**
 * Server render for featherlite/icon.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_svg = featherlite_blocks_kses_svg( $attributes['icon'] ?? '' );
if ( ! $featherlite_svg ) {
	return;
}

$featherlite_size    = max( 12, min( 240, (int) ( $attributes['size'] ?? 48 ) ) );
$featherlite_label   = trim( (string) ( $attributes['label'] ?? '' ) );
$featherlite_url     = esc_url( $attributes['url'] ?? '' );
$featherlite_classes = array();

foreach ( array(
	'shape'   => array( 'is-shape-', array( 'circle', 'rounded', 'square' ) ),
	'justify' => array( 'is-justify-', array( 'left', 'center', 'right' ) ),
	'hover'   => array( 'has-hover-', array( 'grow', 'lift', 'spin' ) ),
) as $featherlite_key => $featherlite_rule ) {
	if ( in_array( $attributes[ $featherlite_key ] ?? '', $featherlite_rule[1], true ) ) {
		$featherlite_classes[] = $featherlite_rule[0] . $attributes[ $featherlite_key ];
	}
}

$featherlite_inner = '<span class="wp-block-featherlite-icon__icon"' . ( $featherlite_label && ! $featherlite_url ? ' role="img" aria-label="' . esc_attr( $featherlite_label ) . '"' : '' ) . '>' . $featherlite_svg . '</span>';

if ( $featherlite_url ) {
	$featherlite_inner = sprintf(
		'<a class="wp-block-featherlite-icon__link" href="%1$s"%2$s%3$s>%4$s</a>',
		$featherlite_url,
		! empty( $attributes['newTab'] ) ? ' target="_blank" rel="noopener"' : '',
		$featherlite_label ? ' aria-label="' . esc_attr( $featherlite_label ) . '"' : '',
		$featherlite_inner
	);
}

$featherlite_wrapper = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $featherlite_classes ),
		'style' => '--fl-icon-size:' . $featherlite_size . 'px;',
	)
);

printf( '<div %1$s>%2$s</div>', $featherlite_wrapper, $featherlite_inner ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
