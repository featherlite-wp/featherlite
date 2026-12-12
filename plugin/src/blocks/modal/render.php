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

$fl_trigger = in_array( $attributes['trigger'] ?? 'button', array( 'button', 'link', 'auto' ), true ) ? $attributes['trigger'] : 'button';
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

$fl_data = array( 'class' => 'is-trigger-' . $fl_trigger );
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
