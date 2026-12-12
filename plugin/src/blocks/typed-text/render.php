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

$fl_words = array_values( array_filter( array_map( 'trim', array_map( 'strval', (array) ( $attributes['words'] ?? array() ) ) ) ) );
if ( ! $fl_words ) {
	return;
}

$fl_tag    = in_array( $attributes['tagName'] ?? 'h2', array( 'h1', 'h2', 'h3', 'h4', 'p' ), true ) ? $attributes['tagName'] : 'h2';
$fl_inline = array(
	'strong' => array(),
	'em'     => array(),
	'b'      => array(),
	'i'      => array(),
);
$fl_before = wp_kses( (string) ( $attributes['before'] ?? '' ), $fl_inline );
$fl_after  = wp_kses( (string) ( $attributes['after'] ?? '' ), $fl_inline );
$fl_color  = featherlite_blocks_ext_color( $attributes['highlightColor'] ?? '' );
$fl_align  = in_array( $attributes['textAlign'] ?? '', array( 'left', 'center', 'right' ), true ) ? 'has-text-align-' . $attributes['textAlign'] : '';

$fl_config = array(
	'words' => $fl_words,
	'speed' => max( 20, min( 300, (int) ( $attributes['typeSpeed'] ?? 80 ) ) ),
	'pause' => max( 300, min( 6000, (int) ( $attributes['pause'] ?? 1800 ) ) ),
	'loop'  => ! empty( $attributes['loop'] ),
);

/* translators: used between typed words for screen readers, e.g. "websites, brands, stores". */
$fl_sr = implode( _x( ', ', 'list separator', 'featherlite-blocks' ), $fl_words );

printf(
	'<%1$s %2$s><span class="screen-reader-text">%3$s</span><span aria-hidden="true">%4$s <span class="wp-block-featherlite-typed-text__words"%5$s data-typed="%6$s">%7$s</span>%8$s %9$s</span></%1$s>',
	tag_escape( $fl_tag ),
	get_block_wrapper_attributes( array( 'class' => $fl_align ) ), // phpcs:ignore WordPress.Security.EscapeOutput
	esc_html( trim( wp_strip_all_tags( $fl_before ) . ' ' . $fl_sr . ' ' . wp_strip_all_tags( $fl_after ) ) ),
	$fl_before, // phpcs:ignore WordPress.Security.EscapeOutput -- kses above.
	$fl_color ? ' style="color:' . esc_attr( $fl_color ) . '"' : '',
	esc_attr( wp_json_encode( $fl_config ) ),
	esc_html( $fl_words[0] ),
	! empty( $attributes['cursor'] ) ? '<span class="wp-block-featherlite-typed-text__cursor"></span>' : '',
	$fl_after // phpcs:ignore WordPress.Security.EscapeOutput -- kses above.
);
