<?php
/**
 * Server render for featherlite/testimonials.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$fl_args = array(
	'post_type'           => 'fl_testimonial',
	'post_status'         => 'publish',
	'posts_per_page'      => featherlite_blocks_ext_clamp( $attributes['count'] ?? 6, 1, 30, 6 ),
	'no_found_rows'       => true,
	'ignore_sticky_posts' => true,
);
switch ( $attributes['orderBy'] ?? 'menu_order' ) {
	case 'date':
		$fl_args['orderby'] = 'date';
		$fl_args['order']   = 'DESC';
		break;
	case 'rand':
		$fl_args['orderby'] = 'rand';
		break;
	default:
		$fl_args['orderby'] = array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		);
}
if ( ! empty( $attributes['category'] ) ) {
	$fl_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
		array(
			'taxonomy' => 'fl_testimonial_category',
			'terms'    => (int) $attributes['category'],
		),
	);
}

$fl_query = new WP_Query( $fl_args );
if ( ! $fl_query->have_posts() ) {
	return;
}

$fl_layout = in_array( $attributes['layout'] ?? '', array( 'grid', 'masonry', 'carousel' ), true ) ? $attributes['layout'] : 'grid';
$fl_design = in_array( $attributes['design'] ?? '', array( 'card', 'quote', 'bubble', 'centered', 'minimal' ), true ) ? $attributes['design'] : 'card';
$fl_cols   = featherlite_blocks_ext_clamp( $attributes['columns'] ?? 3, 1, 6, 3 );
$fl_cols_t = featherlite_blocks_ext_clamp( $attributes['columnsTablet'] ?? 2, 1, 4, 2 );
$fl_cols_m = featherlite_blocks_ext_clamp( $attributes['columnsMobile'] ?? 1, 1, 2, 1 );

$fl_wrapper = array(
	'class' => 'is-design-' . $fl_design . ' is-layout-' . $fl_layout,
	'style' => '--fl-cols-d:' . $fl_cols . ';--fl-cols-t:' . $fl_cols_t . ';--fl-cols-m:' . $fl_cols_m . ';',
);

if ( 'carousel' === $fl_layout ) {
	$fl_slider                    = featherlite_blocks_slider_settings(
		array_merge(
			$attributes,
			array(
				'perView'       => $fl_cols,
				'perViewTablet' => $fl_cols_t,
				'perViewMobile' => $fl_cols_m,
			)
		),
		$fl_cols
	);
	$fl_wrapper['class']         .= ' ' . $fl_slider['class'];
	$fl_wrapper['style']         .= $fl_slider['style'];
	$fl_wrapper['data-fl-slider'] = $fl_slider['data'];
	$fl_wrapper['aria-label']     = __( 'Testimonials', 'featherlite-blocks' );
}

$fl_items = '';
while ( $fl_query->have_posts() ) {
	$fl_query->the_post();
	$fl_id     = get_the_ID();
	$fl_role   = array_filter( array( get_post_meta( $fl_id, 'fl_role', true ), get_post_meta( $fl_id, 'fl_company', true ) ) );
	$fl_rating = (int) get_post_meta( $fl_id, 'fl_rating', true );

	$fl_stars = '';
	if ( ! empty( $attributes['showRating'] ) && $fl_rating > 0 ) {
		$fl_stars = sprintf(
			'<div class="fl-testimonial__rating" role="img" aria-label="%1$s"><span aria-hidden="true">%2$s<span class="is-empty">%3$s</span></span></div>',
			/* translators: %d: star rating out of 5 */
			esc_attr( sprintf( __( 'Rated %d out of 5', 'featherlite-blocks' ), $fl_rating ) ),
			str_repeat( '★', min( 5, $fl_rating ) ),
			str_repeat( '★', 5 - min( 5, $fl_rating ) )
		);
	}

	$fl_photo = ! empty( $attributes['showImage'] ) && has_post_thumbnail()
		? get_the_post_thumbnail( $fl_id, 'thumbnail', array( 'class' => 'fl-testimonial__photo', 'alt' => '', 'loading' => 'lazy' ) )
		: '';

	$fl_items .= sprintf(
		'<li class="fl-testimonial"><figure class="fl-testimonial__inner">%1$s<blockquote class="fl-testimonial__quote">%2$s</blockquote><figcaption class="fl-testimonial__author">%3$s<span class="fl-testimonial__who"><cite class="fl-testimonial__name">%4$s</cite>%5$s</span></figcaption></figure></li>',
		$fl_stars,
		wp_kses_post( do_blocks( get_the_content() ) ),
		$fl_photo,
		esc_html( get_the_title() ),
		! empty( $attributes['showRole'] ) && $fl_role ? '<span class="fl-testimonial__role">' . esc_html( implode( ', ', $fl_role ) ) . '</span>' : ''
	);
}
wp_reset_postdata();

printf(
	'<div %1$s><ul class="fl-testimonials__list%2$s">%3$s</ul></div>',
	get_block_wrapper_attributes( $fl_wrapper ), // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	'carousel' === $fl_layout ? ' fl-slider__track' : '',
	$fl_items // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
