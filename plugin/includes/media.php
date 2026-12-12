<?php
/**
 * Media: slider engine, lightbox, Gallery layouts and the Query Loop carousel.
 *
 * - Gallery gets grid / masonry / carousel / slider layouts, columns per
 *   device, hover effects and a lightbox.
 * - Query Loop gets a "show as carousel" option (posts, portfolio etc.).
 *
 * Both are applied at render time; saved content stays plain core markup.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the shared slider and lightbox assets. Runs early so block.json
 * files can refer to these handles.
 */
function featherlite_blocks_media_register_assets() {
	foreach ( array( 'slider', 'lightbox', 'gallery' ) as $name ) {
		wp_register_style( 'featherlite-' . $name, FEATHERLITE_BLOCKS_URL . 'assets/css/' . $name . '.css', array(), FEATHERLITE_BLOCKS_VERSION );
		wp_style_add_data( 'featherlite-' . $name, 'path', FEATHERLITE_BLOCKS_DIR . 'assets/css/' . $name . '.css' );
	}
	if ( function_exists( 'wp_register_script_module' ) ) {
		wp_register_script_module( 'featherlite-slider', FEATHERLITE_BLOCKS_URL . 'assets/js/slider.js', array(), FEATHERLITE_BLOCKS_VERSION );
		wp_register_script_module( 'featherlite-lightbox', FEATHERLITE_BLOCKS_URL . 'assets/js/lightbox.js', array(), FEATHERLITE_BLOCKS_VERSION );
	}
}
add_action( 'init', 'featherlite_blocks_media_register_assets', 5 );

/**
 * Enqueue the slider engine.
 */
function featherlite_blocks_enqueue_slider() {
	wp_enqueue_style( 'featherlite-slider' );
	if ( function_exists( 'wp_enqueue_script_module' ) ) {
		wp_enqueue_script_module( 'featherlite-slider' );
	}
}

/**
 * Enqueue the lightbox.
 */
function featherlite_blocks_enqueue_lightbox() {
	wp_enqueue_style( 'featherlite-lightbox' );
	if ( function_exists( 'wp_enqueue_script_module' ) ) {
		wp_enqueue_script_module( 'featherlite-lightbox' );
	}
}

/**
 * Translated labels for the slider script.
 *
 * @return array<string, string>
 */
function featherlite_blocks_slider_l10n() {
	return array(
		'prev'     => __( 'Previous slide', 'featherlite-blocks' ),
		'next'     => __( 'Next slide', 'featherlite-blocks' ),
		/* translators: %d: slide number */
		'goTo'     => __( 'Go to slide %d', 'featherlite-blocks' ),
		/* translators: 1: slide number, 2: number of slides */
		'slide'    => __( '%1$d of %2$d', 'featherlite-blocks' ),
		'pause'    => __( 'Pause slideshow', 'featherlite-blocks' ),
		'play'     => __( 'Play slideshow', 'featherlite-blocks' ),
		'carousel' => __( 'Carousel', 'featherlite-blocks' ),
	);
}

/**
 * Translated labels for the lightbox script.
 *
 * @return array<string, string>
 */
function featherlite_blocks_lightbox_l10n() {
	return array(
		'label' => __( 'Image viewer', 'featherlite-blocks' ),
		'close' => __( 'Close', 'featherlite-blocks' ),
		'prev'  => __( 'Previous image', 'featherlite-blocks' ),
		'next'  => __( 'Next image', 'featherlite-blocks' ),
		/* translators: %d: image number */
		'open'  => __( 'Open image %d', 'featherlite-blocks' ),
	);
}

/**
 * Normalise slider settings from block attributes.
 *
 * @param array $o       Raw options.
 * @param int   $desktop Default slides per view on desktop.
 * @return array{class:string,style:string,data:string}
 */
function featherlite_blocks_slider_settings( $o, $desktop = 3 ) {
	$o    = is_array( $o ) ? $o : array();
	$d    = featherlite_blocks_ext_clamp( $o['perView'] ?? $desktop, 1, 8, $desktop );
	$t    = featherlite_blocks_ext_clamp( $o['perViewTablet'] ?? min( $d, 2 ), 1, 6, min( $d, 2 ) );
	$m    = featherlite_blocks_ext_clamp( $o['perViewMobile'] ?? 1, 1, 4, 1 );
	$fade = 'fade' === ( $o['effect'] ?? '' ) && 1 === $d;
	if ( $fade ) {
		$t = 1;
		$m = 1;
	}

	$config = array(
		'arrows'   => ! isset( $o['arrows'] ) || ! empty( $o['arrows'] ),
		'dots'     => ! isset( $o['dots'] ) || ! empty( $o['dots'] ),
		'autoplay' => ! empty( $o['autoplay'] ),
		'interval' => featherlite_blocks_ext_clamp( $o['interval'] ?? 5, 2, 30, 5 ) * 1000,
		'loop'     => ! empty( $o['loop'] ),
		'l10n'     => featherlite_blocks_slider_l10n(),
	);

	featherlite_blocks_enqueue_slider();

	return array(
		'class' => 'fl-slider' . ( $fade ? ' is-fade' : '' ) . ( ! empty( $o['arrowsOutside'] ) ? ' has-outside-arrows' : '' ),
		'style' => '--fl-pv-d:' . $d . ';--fl-pv-t:' . $t . ';--fl-pv-m:' . $m . ';',
		'data'  => wp_json_encode( $config ),
	);
}

/**
 * Extra attributes for Gallery and Query Loop.
 *
 * @param array  $args Block type args.
 * @param string $name Block name.
 * @return array
 */
function featherlite_blocks_media_attributes( $args, $name ) {
	if ( 'core/gallery' === $name ) {
		$args['attributes']['flGallery'] = array( 'type' => 'object' );
	} elseif ( 'core/query' === $name ) {
		$args['attributes']['flCarousel'] = array( 'type' => 'object' );
	}
	return $args;
}
add_filter( 'register_block_type_args', 'featherlite_blocks_media_attributes', 10, 2 );

/**
 * Gallery: layouts, responsive columns, hover effects and lightbox.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function featherlite_blocks_render_gallery( $html, $block ) {
	$g = $block['attrs']['flGallery'] ?? null;
	if ( ! is_array( $g ) || ! $g ) {
		return $html;
	}

	$layout  = in_array( $g['layout'] ?? '', array( 'grid', 'masonry', 'carousel', 'slider' ), true ) ? $g['layout'] : '';
	$count   = count( $block['innerBlocks'] ?? array() );
	$columns = (int) ( $block['attrs']['columns'] ?? min( 3, max( 1, $count ) ) );
	$classes = array( 'fl-gallery' );
	$styles  = array();
	$ratios  = array( '1/1', '4/3', '3/2', '16/9', '21/9', '3/4', '2/3' );

	if ( in_array( $g['hover'] ?? '', array( 'zoom', 'grayscale', 'lift', 'caption' ), true ) ) {
		$classes[] = 'fl-hover-' . $g['hover'];
	}

	if ( in_array( $layout, array( 'grid', 'masonry' ), true ) ) {
		$classes[]             = 'fl-gallery--' . $layout;
		$styles['--fl-cols-d'] = (string) max( 1, min( 8, $columns ) );
		$styles['--fl-cols-t'] = (string) featherlite_blocks_ext_clamp( $g['colsTablet'] ?? min( $columns, 2 ), 1, 6, 2 );
		$styles['--fl-cols-m'] = (string) featherlite_blocks_ext_clamp( $g['colsMobile'] ?? 1, 1, 4, 1 );
	}

	if ( empty( $g['lightbox'] ) && ! $layout && array( 'fl-gallery' ) === $classes ) {
		return $html;
	}

	wp_enqueue_style( 'featherlite-gallery' );

	$p = new WP_HTML_Tag_Processor( $html );
	if ( ! $p->next_tag( array( 'class_name' => 'wp-block-gallery' ) ) ) {
		return $html;
	}
	foreach ( $classes as $class ) {
		$p->add_class( $class );
	}
	if ( $styles ) {
		$css = '';
		foreach ( $styles as $k => $v ) {
			$css .= $k . ':' . $v . ';';
		}
		featherlite_blocks_append_style( $p, $css );
	}

	$lightbox = ! empty( $g['lightbox'] );
	if ( $lightbox ) {
		featherlite_blocks_enqueue_lightbox();
	}

	if ( ! in_array( $layout, array( 'carousel', 'slider' ), true ) ) {
		if ( $lightbox ) {
			$p->set_attribute( 'data-fl-lightbox', wp_json_encode( featherlite_blocks_lightbox_l10n() ) );
		}
		$html = $p->get_updated_html();
		return 'masonry' === $layout ? featherlite_blocks_natural_ratios( $html ) : $html;
	}

	// Carousel / slider: the gallery becomes the slider track inside a wrapper
	// that takes over the alignment and the gallery caption.
	$align = '';
	foreach ( array( 'alignwide', 'alignfull', 'aligncenter' ) as $a ) {
		if ( $p->has_class( $a ) ) {
			$p->remove_class( $a );
			$align .= ' ' . $a;
		}
	}
	$p->add_class( 'fl-slider__track' );
	$html = $p->get_updated_html();

	$caption = '';
	if ( preg_match( '#<figcaption class="blocks-gallery-caption[^"]*"[^>]*>.*?</figcaption>\s*(?=</figure>\s*$)#s', $html, $m ) ) {
		$caption = $m[0];
		$html    = str_replace( $m[0], '', $html );
	}

	$is_slider = 'slider' === $layout;
	$opts      = $g;
	if ( $is_slider ) {
		$opts['perView']       = 1;
		$opts['perViewTablet'] = 1;
		$opts['perViewMobile'] = 1;
	} else {
		$opts['perView']       = $columns;
		$opts['perViewTablet'] = $g['colsTablet'] ?? min( $columns, 2 );
		$opts['perViewMobile'] = $g['colsMobile'] ?? 1;
		unset( $opts['effect'] );
	}
	$s     = featherlite_blocks_slider_settings( $opts, $is_slider ? 1 : $columns );
	$ratio = $g['ratio'] ?? ( $is_slider ? '16/9' : '4/3' );
	$ratio = 'auto' === $ratio ? 'auto' : ( in_array( $ratio, $ratios, true ) ? $ratio : '4/3' );
	if ( 'auto' === $ratio ) {
		$html = featherlite_blocks_natural_ratios( $html );
	}

	return sprintf(
		'<div class="%1$s fl-gallery-slider fl-gallery-slider--%2$s%3$s" style="%4$s" data-fl-slider="%5$s"%6$s>%7$s%8$s</div>',
		esc_attr( $s['class'] ),
		esc_attr( $layout ),
		esc_attr( $align . ( 'auto' === $ratio ? ' fl-gallery-slider--natural' : '' ) ),
		esc_attr( $s['style'] . ( 'auto' === $ratio ? '' : '--fl-ratio:' . $ratio . ';' ) ),
		esc_attr( $s['data'] ),
		$lightbox ? ' data-fl-lightbox="' . esc_attr( wp_json_encode( featherlite_blocks_lightbox_l10n() ) ) . '"' : '',
		$html,
		$caption ? '<div class="fl-gallery-slider__caption">' . $caption . '</div>' : ''
	);
}
add_filter( 'render_block_core/gallery', 'featherlite_blocks_render_gallery', 10, 2 );

/**
 * Give each gallery image its own shape as an inline aspect-ratio.
 *
 * Images that keep their natural shape (masonry, carousels set to "auto")
 * cannot rely on CSS `aspect-ratio: auto`: lazy images with sizes="auto"
 * get size containment from the browser, so without a ratio they fall back
 * to WordPress's 3000x1500 placeholder size. The width and height
 * attributes are only added later (the_content), so read the shape from
 * the attachment instead.
 *
 * @param string $html Gallery markup.
 * @return string
 */
function featherlite_blocks_natural_ratios( $html ) {
	$p = new WP_HTML_Tag_Processor( $html );
	while ( $p->next_tag( 'img' ) ) {
		$w = (int) $p->get_attribute( 'width' );
		$h = (int) $p->get_attribute( 'height' );
		if ( ( ! $w || ! $h ) && preg_match( '/\bwp-image-(\d+)\b/', (string) $p->get_attribute( 'class' ), $m ) ) {
			$size = wp_image_src_get_dimensions( (string) $p->get_attribute( 'src' ), wp_get_attachment_metadata( (int) $m[1] ), (int) $m[1] );
			if ( $size ) {
				list( $w, $h ) = $size;
			}
		}
		if ( $w > 0 && $h > 0 ) {
			$style = preg_replace( '/(^|;)\s*aspect-ratio\s*:[^;]*/i', '$1', (string) $p->get_attribute( 'style' ) );
			$style = trim( (string) $style, "; \t" );
			$p->set_attribute( 'style', ( $style ? $style . ';' : '' ) . 'aspect-ratio:' . $w . '/' . $h );
		}
	}
	return $p->get_updated_html();
}

/**
 * Query Loop: show the posts as a carousel.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function featherlite_blocks_render_query_carousel( $html, $block ) {
	$c = $block['attrs']['flCarousel'] ?? null;
	if ( ! is_array( $c ) || empty( $c['enabled'] ) ) {
		return $html;
	}

	$s = featherlite_blocks_slider_settings( $c, 3 );
	$p = new WP_HTML_Tag_Processor( $html );
	if ( ! $p->next_tag() ) {
		return $html;
	}
	foreach ( explode( ' ', $s['class'] . ' fl-query-carousel' ) as $class ) {
		$p->add_class( $class );
	}
	featherlite_blocks_append_style( $p, $s['style'] );
	$p->set_attribute( 'data-fl-slider', $s['data'] );

	if ( $p->next_tag( array( 'class_name' => 'wp-block-post-template' ) ) ) {
		$p->add_class( 'fl-slider__track' );
	}
	return $p->get_updated_html();
}
add_filter( 'render_block_core/query', 'featherlite_blocks_render_query_carousel', 10, 2 );
