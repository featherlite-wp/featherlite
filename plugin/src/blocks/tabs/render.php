<?php
/**
 * Server render for featherlite/tabs.
 *
 * Builds the tab list from the inner Tab blocks' titles, then connects each
 * panel to its tab. Hidden panels use hidden="until-found", so find in page
 * still reaches their text and opens the right tab.
 *
 * @package FeatherliteBlocks
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_titles = array();
foreach ( $block->inner_blocks as $featherlite_inner ) {
	if ( 'featherlite/tab' === $featherlite_inner->name ) {
		$featherlite_titles[] = wp_strip_all_tags( (string) ( $featherlite_inner->attributes['title'] ?? '' ) );
	}
}
if ( ! $featherlite_titles ) {
	return;
}

$featherlite_id       = wp_unique_id( 'fl-tabs-' );
$featherlite_vertical = 'vertical' === ( $attributes['orientation'] ?? '' );

// Connect panels. Only unprocessed panels (data-fl-tab) belong to this block.
$featherlite_p = new WP_HTML_Tag_Processor( $content );
$featherlite_i = 0;
while ( $featherlite_p->next_tag( array( 'class_name' => 'wp-block-featherlite-tab' ) ) ) {
	if ( null === $featherlite_p->get_attribute( 'data-fl-tab' ) ) {
		continue;
	}
	$featherlite_p->remove_attribute( 'data-fl-tab' );
	$featherlite_p->set_attribute( 'id', $featherlite_id . '-panel-' . $featherlite_i );
	$featherlite_p->set_attribute( 'aria-labelledby', $featherlite_id . '-tab-' . $featherlite_i );
	$featherlite_p->set_attribute( 'tabindex', '0' );
	if ( $featherlite_i > 0 ) {
		$featherlite_p->set_attribute( 'hidden', 'until-found' );
	}
	++$featherlite_i;
}
$featherlite_panels = $featherlite_p->get_updated_html();

$featherlite_buttons = '';
foreach ( $featherlite_titles as $featherlite_n => $featherlite_title ) {
	$featherlite_buttons .= sprintf(
		'<button type="button" role="tab" class="wp-block-featherlite-tabs__tab" id="%1$s-tab-%2$d" aria-controls="%1$s-panel-%2$d" aria-selected="%3$s"%4$s>%5$s</button>',
		esc_attr( $featherlite_id ),
		$featherlite_n,
		0 === $featherlite_n ? 'true' : 'false',
		0 === $featherlite_n ? '' : ' tabindex="-1"',
		esc_html( '' !== $featherlite_title ? $featherlite_title : sprintf( /* translators: %d: tab number */ __( 'Tab %d', 'featherlite-blocks' ), $featherlite_n + 1 ) )
	);
}

$featherlite_style   = in_array( $attributes['tabStyle'] ?? '', array( 'underline', 'pills', 'boxed' ), true ) ? $attributes['tabStyle'] : 'underline';
$featherlite_justify = in_array( $attributes['justify'] ?? '', array( 'left', 'center', 'right', 'space-between' ), true ) ? $attributes['justify'] : 'left';

$featherlite_wrapper = get_block_wrapper_attributes(
	array(
		'class' => ( $featherlite_vertical ? 'is-vertical' : 'is-horizontal' ) . ' is-style-tabs-' . $featherlite_style . ' is-justify-' . $featherlite_justify,
	)
);

printf(
	'<div %1$s><div class="wp-block-featherlite-tabs__list" role="tablist"%2$s>%3$s</div><div class="wp-block-featherlite-tabs__panels">%4$s</div></div>',
	$featherlite_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput
	$featherlite_vertical ? ' aria-orientation="vertical"' : '',
	$featherlite_buttons, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	$featherlite_panels // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks.
);
