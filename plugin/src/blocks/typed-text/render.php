<?php
/**
 * Server render for featherlite/typed-text.
 *
 * The first word is in the HTML, and the full list is given to screen
 * readers as plain text, so the content makes sense without JavaScript.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_words = array_values( array_filter( array_map( 'trim', array_map( 'strval', (array) ( $attributes['words'] ?? array() ) ) ) ) );
if ( ! $featherlite_words ) {
	return;
}

$featherlite_tag    = in_array( $attributes['tagName'] ?? 'h2', array( 'h1', 'h2', 'h3', 'h4', 'p' ), true ) ? $attributes['tagName'] : 'h2';
$featherlite_inline = array(
	'strong' => array(),
	'em'     => array(),
	'b'      => array(),
	'i'      => array(),
);
$featherlite_before = wp_kses( (string) ( $attributes['before'] ?? '' ), $featherlite_inline );
$featherlite_after  = wp_kses( (string) ( $attributes['after'] ?? '' ), $featherlite_inline );
$featherlite_color  = featherlite_blocks_ext_color( $attributes['highlightColor'] ?? '' );
$featherlite_align  = in_array( $attributes['textAlign'] ?? '', array( 'left', 'center', 'right' ), true ) ? 'has-text-align-' . $attributes['textAlign'] : '';

$featherlite_config = array(
	'words' => $featherlite_words,
	'speed' => max( 20, min( 300, (int) ( $attributes['typeSpeed'] ?? 80 ) ) ),
	'pause' => max( 300, min( 6000, (int) ( $attributes['pause'] ?? 1800 ) ) ),
	'loop'  => ! empty( $attributes['loop'] ),
);

/* translators: used between typed words for screen readers, e.g. "websites, brands, stores". */
$featherlite_sr = implode( _x( ', ', 'list separator', 'featherlite-blocks' ), $featherlite_words );

printf(
	'<%1$s %2$s><span class="screen-reader-text">%3$s</span><span aria-hidden="true">%4$s <span class="wp-block-featherlite-typed-text__words"%5$s data-typed="%6$s">%7$s</span>%8$s %9$s</span></%1$s>',
	tag_escape( $featherlite_tag ),
	get_block_wrapper_attributes( array( 'class' => $featherlite_align ) ), // phpcs:ignore WordPress.Security.EscapeOutput
	esc_html( trim( wp_strip_all_tags( $featherlite_before ) . ' ' . $featherlite_sr . ' ' . wp_strip_all_tags( $featherlite_after ) ) ),
	$featherlite_before, // phpcs:ignore WordPress.Security.EscapeOutput -- kses above.
	$featherlite_color ? ' style="color:' . esc_attr( $featherlite_color ) . '"' : '',
	esc_attr( wp_json_encode( $featherlite_config ) ),
	esc_html( $featherlite_words[0] ),
	! empty( $attributes['cursor'] ) ? '<span class="wp-block-featherlite-typed-text__cursor"></span>' : '',
	$featherlite_after // phpcs:ignore WordPress.Security.EscapeOutput -- kses above.
);
