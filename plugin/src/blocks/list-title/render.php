<?php
/**
 * Server render for featherlite/list-title.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_type = in_array( $attributes['postType'] ?? 'post', array( 'post', 'page', 'fl_portfolio' ), true ) ? $attributes['postType'] : 'post';
if ( ! post_type_exists( $featherlite_type ) ) {
	return;
}
$featherlite_tax = array(
	'post'         => 'category',
	'fl_portfolio' => 'fl_portfolio_category',
);
$featherlite_tax = $featherlite_tax[ $featherlite_type ] ?? '';

$featherlite_args = array(
	'post_type'           => $featherlite_type,
	'post_status'         => 'publish',
	'posts_per_page'      => featherlite_blocks_ext_clamp( $attributes['count'] ?? 6, 1, 20, 6 ),
	'no_found_rows'       => true,
	'ignore_sticky_posts' => true,
);
$featherlite_order = $attributes['orderBy'] ?? 'date';
if ( 'menu_order' === $featherlite_order ) {
	$featherlite_args['orderby'] = array(
		'menu_order' => 'ASC',
		'date'       => 'DESC',
	);
} elseif ( 'title' === $featherlite_order ) {
	$featherlite_args['orderby'] = 'title';
	$featherlite_args['order']   = 'ASC';
} elseif ( 'rand' === $featherlite_order ) {
	$featherlite_args['orderby'] = 'rand';
}
if ( $featherlite_tax && ! empty( $attributes['category'] ) ) {
	$featherlite_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
		array(
			'taxonomy' => $featherlite_tax,
			'terms'    => (int) $attributes['category'],
		),
	);
}

$featherlite_query = new WP_Query( $featherlite_args );
if ( ! $featherlite_query->have_posts() ) {
	return;
}

$featherlite_image = in_array( $attributes['image'] ?? 'follow', array( 'follow', 'side', 'none' ), true ) ? $attributes['image'] : 'follow';
$featherlite_meta  = $attributes['meta'] ?? 'category';
$featherlite_items = '';
$featherlite_n     = 0;

while ( $featherlite_query->have_posts() ) {
	$featherlite_query->the_post();
	++$featherlite_n;
	$featherlite_extra = '';
	if ( 'date' === $featherlite_meta ) {
		$featherlite_extra = get_the_date();
	} elseif ( 'category' === $featherlite_meta && $featherlite_tax ) {
		$featherlite_terms = get_the_terms( get_the_ID(), $featherlite_tax );
		$featherlite_extra = $featherlite_terms && ! is_wp_error( $featherlite_terms ) ? implode( ', ', wp_list_pluck( $featherlite_terms, 'name' ) ) : '';
	}
	$featherlite_img = 'none' !== $featherlite_image && has_post_thumbnail()
		? get_the_post_thumbnail(
			null,
			'medium_large',
			array(
				'class'       => 'fl-list-title__img',
				'alt'         => '',
				'loading'     => 'lazy',
				'aria-hidden' => 'true',
			)
		)
		: '';

	$featherlite_items .= sprintf(
		'<li class="fl-list-title__item"><a class="fl-list-title__link" href="%1$s">%2$s<span class="fl-list-title__title">%3$s</span>%4$s</a>%5$s</li>',
		esc_url( get_permalink() ),
		! empty( $attributes['showNumber'] ) ? '<span class="fl-list-title__num" aria-hidden="true">' . esc_html( sprintf( '%02d', $featherlite_n ) ) . '</span>' : '',
		esc_html( get_the_title() ),
		$featherlite_extra ? '<span class="fl-list-title__meta">' . esc_html( $featherlite_extra ) . '</span>' : '',
		$featherlite_img
	);
}
wp_reset_postdata();

printf(
	'<div %1$s><ul class="fl-list-title__list">%2$s</ul></div>',
	get_block_wrapper_attributes( array( 'class' => 'is-image-' . $featherlite_image ) ), // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	$featherlite_items // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
