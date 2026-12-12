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

$fl_id = (int) ( $block->context['postId'] ?? get_the_ID() );
if ( ! $fl_id || 'fl_portfolio' !== get_post_type( $fl_id ) ) {
	return;
}

$fl_rows = array();
$fl_val  = get_post_meta( $fl_id, 'fl_client', true );
if ( $fl_val ) {
	$fl_rows[] = array( __( 'Client', 'featherlite-blocks' ), esc_html( $fl_val ) );
}
$fl_val = get_post_meta( $fl_id, 'fl_project_date', true );
if ( $fl_val ) {
	$fl_rows[] = array( __( 'Date', 'featherlite-blocks' ), esc_html( $fl_val ) );
}
$fl_val = get_post_meta( $fl_id, 'fl_project_url', true );
if ( $fl_val ) {
	$fl_rows[] = array(
		__( 'Link', 'featherlite-blocks' ),
		sprintf(
			'<a href="%1$s" rel="noopener" target="_blank">%2$s<span class="screen-reader-text"> %3$s</span></a>',
			esc_url( $fl_val ),
			esc_html( untrailingslashit( preg_replace( '#^https?://(www\.)?#', '', $fl_val ) ) ),
			esc_html__( '(opens in a new tab)', 'featherlite-blocks' )
		),
	);
}
foreach ( array(
	'showCategories' => array( 'fl_portfolio_category', __( 'Category', 'featherlite-blocks' ) ),
	'showFields'     => array( 'fl_portfolio_field', __( 'Fields', 'featherlite-blocks' ) ),
) as $fl_key => $fl_tax ) {
	if ( empty( $attributes[ $fl_key ] ) ) {
		continue;
	}
	$fl_list = get_the_term_list( $fl_id, $fl_tax[0], '', ', ' );
	if ( $fl_list && ! is_wp_error( $fl_list ) ) {
		$fl_rows[] = array( $fl_tax[1], $fl_list );
	}
}

if ( ! $fl_rows ) {
	return;
}

$fl_html = '';
foreach ( $fl_rows as $fl_row ) {
	$fl_html .= '<div class="fl-project-details__row"><dt>' . esc_html( $fl_row[0] ) . '</dt><dd>' . $fl_row[1] . '</dd></div>';
}

printf(
	'<dl %1$s>%2$s</dl>',
	get_block_wrapper_attributes( array( 'class' => 'is-layout-' . ( 'row' === ( $attributes['layout'] ?? '' ) ? 'row' : 'list' ) ) ), // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	$fl_html // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
