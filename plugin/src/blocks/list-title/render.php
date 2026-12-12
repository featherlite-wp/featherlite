<?php
/**
 * Server render for featherlite/list-title.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$fl_type = in_array( $attributes['postType'] ?? 'post', array( 'post', 'page', 'fl_portfolio' ), true ) ? $attributes['postType'] : 'post';
if ( ! post_type_exists( $fl_type ) ) {
	return;
}
$fl_tax = array(
	'post'         => 'category',
	'fl_portfolio' => 'fl_portfolio_category',
);
$fl_tax = $fl_tax[ $fl_type ] ?? '';

$fl_args = array(
	'post_type'           => $fl_type,
	'post_status'         => 'publish',
	'posts_per_page'      => featherlite_blocks_ext_clamp( $attributes['count'] ?? 6, 1, 20, 6 ),
	'no_found_rows'       => true,
	'ignore_sticky_posts' => true,
);
$fl_order = $attributes['orderBy'] ?? 'date';
if ( 'menu_order' === $fl_order ) {
	$fl_args['orderby'] = array(
		'menu_order' => 'ASC',
		'date'       => 'DESC',
	);
} elseif ( 'title' === $fl_order ) {
	$fl_args['orderby'] = 'title';
	$fl_args['order']   = 'ASC';
} elseif ( 'rand' === $fl_order ) {
	$fl_args['orderby'] = 'rand';
}
if ( $fl_tax && ! empty( $attributes['category'] ) ) {
	$fl_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
		array(
			'taxonomy' => $fl_tax,
			'terms'    => (int) $attributes['category'],
		),
	);
}

$fl_query = new WP_Query( $fl_args );
if ( ! $fl_query->have_posts() ) {
	return;
}

$fl_image = in_array( $attributes['image'] ?? 'follow', array( 'follow', 'side', 'none' ), true ) ? $attributes['image'] : 'follow';
$fl_meta  = $attributes['meta'] ?? 'category';
$fl_items = '';
$fl_n     = 0;

while ( $fl_query->have_posts() ) {
	$fl_query->the_post();
	++$fl_n;
	$fl_extra = '';
	if ( 'date' === $fl_meta ) {
		$fl_extra = get_the_date();
	} elseif ( 'category' === $fl_meta && $fl_tax ) {
		$fl_terms = get_the_terms( get_the_ID(), $fl_tax );
		$fl_extra = $fl_terms && ! is_wp_error( $fl_terms ) ? implode( ', ', wp_list_pluck( $fl_terms, 'name' ) ) : '';
	}
	$fl_img = 'none' !== $fl_image && has_post_thumbnail()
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

	$fl_items .= sprintf(
		'<li class="fl-list-title__item"><a class="fl-list-title__link" href="%1$s">%2$s<span class="fl-list-title__title">%3$s</span>%4$s</a>%5$s</li>',
		esc_url( get_permalink() ),
		! empty( $attributes['showNumber'] ) ? '<span class="fl-list-title__num" aria-hidden="true">' . esc_html( sprintf( '%02d', $fl_n ) ) . '</span>' : '',
		esc_html( get_the_title() ),
		$fl_extra ? '<span class="fl-list-title__meta">' . esc_html( $fl_extra ) . '</span>' : '',
		$fl_img
	);
}
wp_reset_postdata();

printf(
	'<div %1$s><ul class="fl-list-title__list">%2$s</ul></div>',
	get_block_wrapper_attributes( array( 'class' => 'is-image-' . $fl_image ) ), // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	$fl_items // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
