<?php
/**
 * Server render for featherlite/testimonials.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_args = array(
	'post_type'           => 'fl_testimonial',
	'post_status'         => 'publish',
	'posts_per_page'      => featherlite_blocks_ext_clamp( $attributes['count'] ?? 6, 1, 30, 6 ),
	'no_found_rows'       => true,
	'ignore_sticky_posts' => true,
);
switch ( $attributes['orderBy'] ?? 'menu_order' ) {
	case 'date':
		$featherlite_args['orderby'] = 'date';
		$featherlite_args['order']   = 'DESC';
		break;
	case 'rand':
		$featherlite_args['orderby'] = 'rand';
		break;
	default:
		$featherlite_args['orderby'] = array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		);
}
if ( ! empty( $attributes['category'] ) ) {
	$featherlite_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
		array(
			'taxonomy' => 'fl_testimonial_category',
			'terms'    => (int) $attributes['category'],
		),
	);
}

$featherlite_query = new WP_Query( $featherlite_args );
if ( ! $featherlite_query->have_posts() ) {
	return;
}

$featherlite_layout = in_array( $attributes['layout'] ?? '', array( 'grid', 'masonry', 'carousel' ), true ) ? $attributes['layout'] : 'grid';
$featherlite_design = in_array( $attributes['design'] ?? '', array( 'card', 'quote', 'bubble', 'centered', 'minimal' ), true ) ? $attributes['design'] : 'card';
$featherlite_cols   = featherlite_blocks_ext_clamp( $attributes['columns'] ?? 3, 1, 6, 3 );
$featherlite_cols_t = featherlite_blocks_ext_clamp( $attributes['columnsTablet'] ?? 2, 1, 4, 2 );
$featherlite_cols_m = featherlite_blocks_ext_clamp( $attributes['columnsMobile'] ?? 1, 1, 2, 1 );

$featherlite_wrapper = array(
	'class' => 'is-design-' . $featherlite_design . ' is-layout-' . $featherlite_layout,
	'style' => '--fl-cols-d:' . $featherlite_cols . ';--fl-cols-t:' . $featherlite_cols_t . ';--fl-cols-m:' . $featherlite_cols_m . ';',
);

if ( 'carousel' === $featherlite_layout ) {
	$featherlite_slider                    = featherlite_blocks_slider_settings(
		array_merge(
			$attributes,
			array(
				'perView'       => $featherlite_cols,
				'perViewTablet' => $featherlite_cols_t,
				'perViewMobile' => $featherlite_cols_m,
			)
		),
		$featherlite_cols
	);
	$featherlite_wrapper['class']         .= ' ' . $featherlite_slider['class'];
	$featherlite_wrapper['style']         .= $featherlite_slider['style'];
	$featherlite_wrapper['data-fl-slider'] = $featherlite_slider['data'];
	$featherlite_wrapper['aria-label']     = __( 'Testimonials', 'featherlite-blocks' );
}

$featherlite_items = '';
while ( $featherlite_query->have_posts() ) {
	$featherlite_query->the_post();
	$featherlite_id     = get_the_ID();
	$featherlite_role   = array_filter( array( get_post_meta( $featherlite_id, 'fl_role', true ), get_post_meta( $featherlite_id, 'fl_company', true ) ) );
	$featherlite_rating = (int) get_post_meta( $featherlite_id, 'fl_rating', true );

	$featherlite_stars = '';
	if ( ! empty( $attributes['showRating'] ) && $featherlite_rating > 0 ) {
		$featherlite_stars = sprintf(
			'<div class="fl-testimonial__rating" role="img" aria-label="%1$s"><span aria-hidden="true">%2$s<span class="is-empty">%3$s</span></span></div>',
			/* translators: %d: star rating out of 5 */
			esc_attr( sprintf( __( 'Rated %d out of 5', 'featherlite-blocks' ), $featherlite_rating ) ),
			str_repeat( '★', min( 5, $featherlite_rating ) ),
			str_repeat( '★', 5 - min( 5, $featherlite_rating ) )
		);
	}

	$featherlite_photo = ! empty( $attributes['showImage'] ) && has_post_thumbnail()
		? get_the_post_thumbnail( $featherlite_id, 'thumbnail', array( 'class' => 'fl-testimonial__photo', 'alt' => '', 'loading' => 'lazy' ) )
		: '';

	$featherlite_items .= sprintf(
		'<li class="fl-testimonial"><figure class="fl-testimonial__inner">%1$s<blockquote class="fl-testimonial__quote">%2$s</blockquote><figcaption class="fl-testimonial__author">%3$s<span class="fl-testimonial__who"><cite class="fl-testimonial__name">%4$s</cite>%5$s</span></figcaption></figure></li>',
		$featherlite_stars,
		wp_kses_post( do_blocks( get_the_content() ) ),
		$featherlite_photo,
		esc_html( get_the_title() ),
		! empty( $attributes['showRole'] ) && $featherlite_role ? '<span class="fl-testimonial__role">' . esc_html( implode( ', ', $featherlite_role ) ) . '</span>' : ''
	);
}
wp_reset_postdata();

printf(
	'<div %1$s><ul class="fl-testimonials__list%2$s">%3$s</ul></div>',
	get_block_wrapper_attributes( $featherlite_wrapper ), // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	'carousel' === $featherlite_layout ? ' fl-slider__track' : '',
	$featherlite_items // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
