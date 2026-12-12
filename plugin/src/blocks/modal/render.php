<?php
/**
 * Server render for featherlite/modal.
 *
 * Uses the native <dialog> element, which handles focus trapping, the Escape
 * key and returning focus to the trigger.
 *
 * @package FeatherliteBlocks
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks.
 */

defined( 'ABSPATH' ) || exit;

$fl_trigger = in_array( $attributes['trigger'] ?? 'button', array( 'button', 'link', 'auto', 'floating' ), true ) ? $attributes['trigger'] : 'button';
$fl_display = in_array( $attributes['display'] ?? 'center', array( 'center', 'left', 'right' ), true ) ? $attributes['display'] : 'center';
$fl_width   = max( 320, min( 1200, (int) ( $attributes['width'] ?? 640 ) ) );
$fl_dialog  = wp_unique_id( 'fl-modal-' );
$fl_title   = trim( (string) ( $attributes['title'] ?? '' ) );

if ( ! $fl_title && preg_match( '/<h[1-6][^>]*>(.*?)<\/h[1-6]>/is', $content, $fl_m ) ) {
	$fl_title = wp_strip_all_tags( $fl_m[1] );
}

$fl_button = '';
if ( 'button' === $fl_trigger ) {
	$fl_button = sprintf(
		'<div class="wp-block-button"><button type="button" class="wp-block-button__link wp-element-button" aria-haspopup="dialog" aria-controls="%1$s" data-fl-modal-open>%2$s</button></div>',
		esc_attr( $fl_dialog ),
		esc_html( wp_strip_all_tags( (string) ( $attributes['buttonText'] ?? '' ) ) )
	);
}

if ( 'floating' === $fl_trigger ) {
	$fl_icons  = array(
		'plus' => '<path d="M12 5v14M5 12h14"/>',
		'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'chat' => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
		'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>',
		'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
	);
	$fl_icon   = $fl_icons[ $attributes['floatIcon'] ?? 'plus' ] ?? $fl_icons['plus'];
	$fl_label  = trim( wp_strip_all_tags( (string) ( $attributes['floatLabel'] ?? '' ) ) );
	$fl_button = sprintf(
		'<button type="button" class="wp-block-featherlite-modal__float is-%1$s" aria-haspopup="dialog" aria-controls="%2$s" aria-label="%3$s" data-fl-modal-open><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%4$s</svg></button>',
		'left' === ( $attributes['floatPosition'] ?? '' ) ? 'left' : 'right',
		esc_attr( $fl_dialog ),
		esc_attr( $fl_label ? $fl_label : __( 'More information', 'featherlite-blocks' ) ),
		$fl_icon
	);
}

$fl_data = array( 'class' => 'is-trigger-' . $fl_trigger . ' is-display-' . $fl_display );
if ( 'auto' === $fl_trigger ) {
	$fl_data['data-delay'] = (string) max( 0, min( 120, (int) ( $attributes['delay'] ?? 5 ) ) );
	if ( ! empty( $attributes['once'] ) ) {
		$fl_data['data-once'] = '1';
	}
}

// Colours, padding and radius from block supports belong on the dialog box,
// not on the wrapper (which only holds the trigger button).
$fl_wrapper = new WP_HTML_Tag_Processor( '<div ' . get_block_wrapper_attributes() . '>' );
$fl_wrapper->next_tag();
$fl_box_class = '';
$fl_box_style = (string) $fl_wrapper->get_attribute( 'style' );
foreach ( explode( ' ', (string) $fl_wrapper->get_attribute( 'class' ) ) as $fl_class ) {
	if ( preg_match( '/^has-/', $fl_class ) ) {
		$fl_box_class .= ' ' . $fl_class;
	}
}
$fl_id = (string) $fl_wrapper->get_attribute( 'id' );

$fl_outer = get_block_wrapper_attributes( $fl_data );
$fl_outer = preg_replace( '/\sstyle="[^"]*"/', '', $fl_outer );
$fl_outer = preg_replace_callback(
	'/class="([^"]*)"/',
	static function ( $m ) {
		return 'class="' . esc_attr( trim( preg_replace( '/(^|\s)has-\S+/', '', $m[1] ) ) ) . '"';
	},
	$fl_outer
);

printf(
	'<div %1$s>%2$s<dialog id="%3$s" class="wp-block-featherlite-modal__dialog%4$s" style="%5$s"%6$s><button type="button" class="wp-block-featherlite-modal__close" data-fl-modal-close aria-label="%7$s"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button><div class="wp-block-featherlite-modal__body">%8$s</div></dialog></div>',
	$fl_outer, // phpcs:ignore WordPress.Security.EscapeOutput -- from core, filtered above.
	$fl_button, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	esc_attr( $fl_dialog ),
	esc_attr( $fl_box_class ),
	esc_attr( '--fl-modal-width:' . $fl_width . 'px;' . $fl_box_style ),
	$fl_title ? ' aria-label="' . esc_attr( $fl_title ) . '"' : '',
	esc_attr__( 'Close', 'featherlite-blocks' ),
	$content // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks.
);
