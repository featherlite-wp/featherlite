<?php
/**
 * Server render for featherlite/mega-menu.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_ref   = (int) ( $attributes['ref'] ?? 0 );
$featherlite_label = wp_strip_all_tags( (string) ( $attributes['label'] ?? '' ) );
$featherlite_post  = $featherlite_ref ? get_post( $featherlite_ref ) : null;

if ( '' === $featherlite_label || ! $featherlite_post || 'wp_block' !== $featherlite_post->post_type || 'publish' !== $featherlite_post->post_status || ! empty( $GLOBALS['featherlite_blocks_mega_rendering'][ $featherlite_ref ] ) || post_password_required( $featherlite_post ) ) {
	return;
}

// Guard against a pattern that contains this mega menu.
$GLOBALS['featherlite_blocks_mega_rendering'][ $featherlite_ref ] = true;
$featherlite_panel = do_blocks( $featherlite_post->post_content );
unset( $GLOBALS['featherlite_blocks_mega_rendering'][ $featherlite_ref ] );

$featherlite_id    = wp_unique_id( 'fl-mega-' );
$featherlite_width = in_array( $attributes['width'] ?? 'wide', array( 'wide', 'full', 'custom' ), true ) ? $attributes['width'] : 'wide';
$featherlite_open  = 'click' === ( $attributes['openOn'] ?? '' ) ? 'click' : 'hover';
$featherlite_url   = trim( (string) ( $attributes['url'] ?? '' ) );
$featherlite_icon  = '<svg class="fl-mega-menu__icon" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M1.5 4L6 8l4.5-4" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>';

if ( $featherlite_url ) {
	$featherlite_toggle = sprintf(
		'<a class="wp-block-navigation-item__content fl-mega-menu__link" href="%1$s">%2$s</a><button type="button" class="fl-mega-menu__toggle is-icon-only" aria-expanded="false" aria-controls="%3$s" aria-label="%4$s">%5$s</button>',
		esc_url( $featherlite_url ),
		esc_html( $featherlite_label ),
		esc_attr( $featherlite_id ),
		/* translators: %s: menu item label */
		esc_attr( sprintf( __( '%s submenu', 'featherlite-blocks' ), $featherlite_label ) ),
		$featherlite_icon
	);
} else {
	$featherlite_toggle = sprintf(
		'<button type="button" class="wp-block-navigation-item__content fl-mega-menu__toggle" aria-expanded="false" aria-controls="%1$s">%2$s%3$s</button>',
		esc_attr( $featherlite_id ),
		esc_html( $featherlite_label ),
		$featherlite_icon
	);
}

$featherlite_style = 'custom' === $featherlite_width ? '--fl-mega-width:' . featherlite_blocks_ext_clamp( $attributes['customWidth'] ?? 720, 280, 1400, 720 ) . 'px;' : '';

$featherlite_wrapper = get_block_wrapper_attributes(
	array(
		// No "has-child": core would attach its own submenu behaviour.
		'class'         => 'wp-block-navigation-item fl-mega-menu is-width-' . $featherlite_width . ' open-on-' . $featherlite_open,
		'data-fl-width' => $featherlite_width,
	)
);

printf(
	'<li %1$s>%2$s<div class="fl-mega-menu__panel" id="%3$s"%4$s>%5$s</div></li>',
	$featherlite_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	$featherlite_toggle, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	esc_attr( $featherlite_id ),
	$featherlite_style ? ' style="' . esc_attr( $featherlite_style ) . '"' : '',
	$featherlite_panel // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks.
);
