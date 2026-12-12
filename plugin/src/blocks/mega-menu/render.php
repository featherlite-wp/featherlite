<?php
/**
 * Server render for featherlite/mega-menu.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$fl_ref   = (int) ( $attributes['ref'] ?? 0 );
$fl_label = wp_strip_all_tags( (string) ( $attributes['label'] ?? '' ) );
$fl_post  = $fl_ref ? get_post( $fl_ref ) : null;

if ( '' === $fl_label || ! $fl_post || 'wp_block' !== $fl_post->post_type || 'publish' !== $fl_post->post_status || ! empty( $GLOBALS['featherlite_blocks_mega_rendering'][ $fl_ref ] ) || post_password_required( $fl_post ) ) {
	return;
}

// Guard against a pattern that contains this mega menu.
$GLOBALS['featherlite_blocks_mega_rendering'][ $fl_ref ] = true;
$fl_panel = do_blocks( $fl_post->post_content );
unset( $GLOBALS['featherlite_blocks_mega_rendering'][ $fl_ref ] );

$fl_id    = wp_unique_id( 'fl-mega-' );
$fl_width = in_array( $attributes['width'] ?? 'wide', array( 'wide', 'full', 'custom' ), true ) ? $attributes['width'] : 'wide';
$fl_open  = 'click' === ( $attributes['openOn'] ?? '' ) ? 'click' : 'hover';
$fl_url   = trim( (string) ( $attributes['url'] ?? '' ) );
$fl_icon  = '<svg class="fl-mega-menu__icon" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M1.5 4L6 8l4.5-4" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>';

if ( $fl_url ) {
	$fl_toggle = sprintf(
		'<a class="wp-block-navigation-item__content fl-mega-menu__link" href="%1$s">%2$s</a><button type="button" class="fl-mega-menu__toggle is-icon-only" aria-expanded="false" aria-controls="%3$s" aria-label="%4$s">%5$s</button>',
		esc_url( $fl_url ),
		esc_html( $fl_label ),
		esc_attr( $fl_id ),
		/* translators: %s: menu item label */
		esc_attr( sprintf( __( '%s submenu', 'featherlite-blocks' ), $fl_label ) ),
		$fl_icon
	);
} else {
	$fl_toggle = sprintf(
		'<button type="button" class="wp-block-navigation-item__content fl-mega-menu__toggle" aria-expanded="false" aria-controls="%1$s">%2$s%3$s</button>',
		esc_attr( $fl_id ),
		esc_html( $fl_label ),
		$fl_icon
	);
}

$fl_style = 'custom' === $fl_width ? '--fl-mega-width:' . featherlite_blocks_ext_clamp( $attributes['customWidth'] ?? 720, 280, 1400, 720 ) . 'px;' : '';

printf(
	'<li %1$s>%2$s<div class="fl-mega-menu__panel" id="%3$s"%4$s>%5$s</div></li>',
	get_block_wrapper_attributes(
		array(
			// No "has-child": core would attach its own submenu behaviour.
			'class'         => 'wp-block-navigation-item fl-mega-menu is-width-' . $fl_width . ' open-on-' . $fl_open,
			'data-fl-width' => $fl_width,
		)
	), // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	$fl_toggle, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	esc_attr( $fl_id ),
	$fl_style ? ' style="' . esc_attr( $fl_style ) . '"' : '',
	$fl_panel // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks.
);
