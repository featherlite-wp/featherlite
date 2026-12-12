<?php
/**
 * Server render for featherlite/project-details.
 *
 * @package FeatherliteBlocks
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_id = (int) ( $block->context['postId'] ?? get_the_ID() );
if ( ! $featherlite_id || 'fl_portfolio' !== get_post_type( $featherlite_id ) ) {
	return;
}

$featherlite_rows = array();
$featherlite_val  = get_post_meta( $featherlite_id, 'fl_client', true );
if ( $featherlite_val ) {
	$featherlite_rows[] = array( __( 'Client', 'featherlite-blocks' ), esc_html( $featherlite_val ) );
}
$featherlite_val = get_post_meta( $featherlite_id, 'fl_project_date', true );
if ( $featherlite_val ) {
	$featherlite_rows[] = array( __( 'Date', 'featherlite-blocks' ), esc_html( $featherlite_val ) );
}
$featherlite_val = get_post_meta( $featherlite_id, 'fl_project_url', true );
if ( $featherlite_val ) {
	$featherlite_rows[] = array(
		__( 'Link', 'featherlite-blocks' ),
		sprintf(
			'<a href="%1$s" rel="noopener" target="_blank">%2$s<span class="screen-reader-text"> %3$s</span></a>',
			esc_url( $featherlite_val ),
			esc_html( untrailingslashit( preg_replace( '#^https?://(www\.)?#', '', $featherlite_val ) ) ),
			esc_html__( '(opens in a new tab)', 'featherlite-blocks' )
		),
	);
}
foreach ( array(
	'showCategories' => array( 'fl_portfolio_category', __( 'Category', 'featherlite-blocks' ) ),
	'showFields'     => array( 'fl_portfolio_field', __( 'Fields', 'featherlite-blocks' ) ),
) as $featherlite_key => $featherlite_tax ) {
	if ( empty( $attributes[ $featherlite_key ] ) ) {
		continue;
	}
	$featherlite_list = get_the_term_list( $featherlite_id, $featherlite_tax[0], '', ', ' );
	if ( $featherlite_list && ! is_wp_error( $featherlite_list ) ) {
		$featherlite_rows[] = array( $featherlite_tax[1], $featherlite_list );
	}
}

if ( ! $featherlite_rows ) {
	return;
}

$featherlite_html = '';
foreach ( $featherlite_rows as $featherlite_row ) {
	$featherlite_html .= '<div class="fl-project-details__row"><dt>' . esc_html( $featherlite_row[0] ) . '</dt><dd>' . $featherlite_row[1] . '</dd></div>';
}

printf(
	'<dl %1$s>%2$s</dl>',
	get_block_wrapper_attributes( array( 'class' => 'is-layout-' . ( 'row' === ( $attributes['layout'] ?? '' ) ? 'row' : 'list' ) ) ), // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	$featherlite_html // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
