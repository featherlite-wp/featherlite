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

$featherlite_trigger = in_array( $attributes['trigger'] ?? 'button', array( 'button', 'link', 'auto', 'floating' ), true ) ? $attributes['trigger'] : 'button';
$featherlite_display = in_array( $attributes['display'] ?? 'center', array( 'center', 'left', 'right' ), true ) ? $attributes['display'] : 'center';
$featherlite_width   = max( 320, min( 1200, (int) ( $attributes['width'] ?? 640 ) ) );
$featherlite_dialog  = wp_unique_id( 'fl-modal-' );
$featherlite_title   = trim( (string) ( $attributes['title'] ?? '' ) );

if ( ! $featherlite_title && preg_match( '/<h[1-6][^>]*>(.*?)<\/h[1-6]>/is', $content, $featherlite_m ) ) {
	$featherlite_title = wp_strip_all_tags( $featherlite_m[1] );
}

$featherlite_button = '';
if ( 'button' === $featherlite_trigger ) {
	$featherlite_button = sprintf(
		'<div class="wp-block-button"><button type="button" class="wp-block-button__link wp-element-button" aria-haspopup="dialog" aria-controls="%1$s" data-fl-modal-open>%2$s</button></div>',
		esc_attr( $featherlite_dialog ),
		esc_html( wp_strip_all_tags( (string) ( $attributes['buttonText'] ?? '' ) ) )
	);
}

if ( 'floating' === $featherlite_trigger ) {
	$featherlite_icons  = array(
		'plus' => '<path d="M12 5v14M5 12h14"/>',
		'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'chat' => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
		'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>',
		'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
	);
	$featherlite_icon   = $featherlite_icons[ $attributes['floatIcon'] ?? 'plus' ] ?? $featherlite_icons['plus'];
	$featherlite_label  = trim( wp_strip_all_tags( (string) ( $attributes['floatLabel'] ?? '' ) ) );
	$featherlite_button = sprintf(
		'<button type="button" class="wp-block-featherlite-modal__float is-%1$s" aria-haspopup="dialog" aria-controls="%2$s" aria-label="%3$s" data-fl-modal-open><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%4$s</svg></button>',
		'left' === ( $attributes['floatPosition'] ?? '' ) ? 'left' : 'right',
		esc_attr( $featherlite_dialog ),
		esc_attr( $featherlite_label ? $featherlite_label : __( 'More information', 'featherlite-blocks' ) ),
		$featherlite_icon
	);
}

$featherlite_data = array( 'class' => 'is-trigger-' . $featherlite_trigger . ' is-display-' . $featherlite_display );
if ( 'auto' === $featherlite_trigger ) {
	$featherlite_data['data-delay'] = (string) max( 0, min( 120, (int) ( $attributes['delay'] ?? 5 ) ) );
	if ( ! empty( $attributes['once'] ) ) {
		$featherlite_data['data-once'] = '1';
	}
}

// Colours, padding and radius from block supports belong on the dialog box,
// not on the wrapper (which only holds the trigger button).
$featherlite_wrapper = new WP_HTML_Tag_Processor( '<div ' . get_block_wrapper_attributes() . '>' );
$featherlite_wrapper->next_tag();
$featherlite_box_class = '';
$featherlite_box_style = (string) $featherlite_wrapper->get_attribute( 'style' );
foreach ( explode( ' ', (string) $featherlite_wrapper->get_attribute( 'class' ) ) as $featherlite_class ) {
	if ( preg_match( '/^has-/', $featherlite_class ) ) {
		$featherlite_box_class .= ' ' . $featherlite_class;
	}
}
$featherlite_id = (string) $featherlite_wrapper->get_attribute( 'id' );

$featherlite_outer = get_block_wrapper_attributes( $featherlite_data );
$featherlite_outer = preg_replace( '/\sstyle="[^"]*"/', '', $featherlite_outer );
$featherlite_outer = preg_replace_callback(
	'/class="([^"]*)"/',
	static function ( $m ) {
		return 'class="' . esc_attr( trim( preg_replace( '/(^|\s)has-\S+/', '', $m[1] ) ) ) . '"';
	},
	$featherlite_outer
);

printf(
	'<div %1$s>%2$s<dialog id="%3$s" class="wp-block-featherlite-modal__dialog%4$s" style="%5$s"%6$s><button type="button" class="wp-block-featherlite-modal__close" data-fl-modal-close aria-label="%7$s"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button><div class="wp-block-featherlite-modal__body">%8$s</div></dialog></div>',
	$featherlite_outer, // phpcs:ignore WordPress.Security.EscapeOutput -- from core, filtered above.
	$featherlite_button, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	esc_attr( $featherlite_dialog ),
	esc_attr( $featherlite_box_class ),
	esc_attr( '--fl-modal-width:' . $featherlite_width . 'px;' . $featherlite_box_style ),
	$featherlite_title ? ' aria-label="' . esc_attr( $featherlite_title ) . '"' : '',
	esc_attr__( 'Close', 'featherlite-blocks' ),
	$content // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks.
);
