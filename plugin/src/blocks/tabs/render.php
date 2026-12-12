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

$fl_titles = array();
foreach ( $block->inner_blocks as $fl_inner ) {
	if ( 'featherlite/tab' === $fl_inner->name ) {
		$fl_titles[] = wp_strip_all_tags( (string) ( $fl_inner->attributes['title'] ?? '' ) );
	}
}
if ( ! $fl_titles ) {
	return;
}

$fl_id       = wp_unique_id( 'fl-tabs-' );
$fl_vertical = 'vertical' === ( $attributes['orientation'] ?? '' );

// Connect panels. Only unprocessed panels (data-fl-tab) belong to this block.
$fl_p = new WP_HTML_Tag_Processor( $content );
$fl_i = 0;
while ( $fl_p->next_tag( array( 'class_name' => 'wp-block-featherlite-tab' ) ) ) {
	if ( null === $fl_p->get_attribute( 'data-fl-tab' ) ) {
		continue;
	}
	$fl_p->remove_attribute( 'data-fl-tab' );
	$fl_p->set_attribute( 'id', $fl_id . '-panel-' . $fl_i );
	$fl_p->set_attribute( 'aria-labelledby', $fl_id . '-tab-' . $fl_i );
	$fl_p->set_attribute( 'tabindex', '0' );
	if ( $fl_i > 0 ) {
		$fl_p->set_attribute( 'hidden', 'until-found' );
	}
	++$fl_i;
}
$content = $fl_p->get_updated_html();

$fl_buttons = '';
foreach ( $fl_titles as $fl_n => $fl_title ) {
	$fl_buttons .= sprintf(
		'<button type="button" role="tab" class="wp-block-featherlite-tabs__tab" id="%1$s-tab-%2$d" aria-controls="%1$s-panel-%2$d" aria-selected="%3$s"%4$s>%5$s</button>',
		esc_attr( $fl_id ),
		$fl_n,
		0 === $fl_n ? 'true' : 'false',
		0 === $fl_n ? '' : ' tabindex="-1"',
		esc_html( '' !== $fl_title ? $fl_title : sprintf( /* translators: %d: tab number */ __( 'Tab %d', 'featherlite-blocks' ), $fl_n + 1 ) )
	);
}

$fl_style   = in_array( $attributes['tabStyle'] ?? '', array( 'underline', 'pills', 'boxed' ), true ) ? $attributes['tabStyle'] : 'underline';
$fl_justify = in_array( $attributes['justify'] ?? '', array( 'left', 'center', 'right', 'space-between' ), true ) ? $attributes['justify'] : 'left';

$fl_wrapper = get_block_wrapper_attributes(
	array(
		'class' => ( $fl_vertical ? 'is-vertical' : 'is-horizontal' ) . ' is-style-tabs-' . $fl_style . ' is-justify-' . $fl_justify,
	)
);

printf(
	'<div %1$s><div class="wp-block-featherlite-tabs__list" role="tablist"%2$s>%3$s</div><div class="wp-block-featherlite-tabs__panels">%4$s</div></div>',
	$fl_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput
	$fl_vertical ? ' aria-orientation="vertical"' : '',
	$fl_buttons, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	$content // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks.
);
