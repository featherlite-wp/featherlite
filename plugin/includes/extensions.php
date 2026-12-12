<?php
/**
 * Block extensions: extra options added to existing blocks.
 *
 * - Every block: hide on mobile / tablet / desktop, animate on scroll.
 * - Group and Cover: shape dividers (top and bottom), animated colour
 *   background. Cover only: scroll parallax.
 * - Column: sticky, whole-column link, mobile order, background bleed.
 * - Columns: reverse order when stacked on mobile.
 *
 * Settings are saved only in the block comment, never in the saved HTML.
 * Classes and markup are added at render time, so content stays valid if
 * the plugin is switched off. Each feature's CSS/JS is enqueued only when a
 * block on the current page uses it.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Extra attributes per block. '*' applies to every block.
 *
 * @return array<string, array<string, array>>
 */
function featherlite_blocks_ext_attributes() {
	return array(
		'*'            => array(
			'flHide' => array( 'type' => 'object' ),
			'flAnim' => array( 'type' => 'object' ),
		),
		'core/group'   => array(
			'flShapeTop'    => array( 'type' => 'object' ),
			'flShapeBottom' => array( 'type' => 'object' ),
			'flAnimatedBg'  => array( 'type' => 'object' ),
			'flVideoBg'     => array( 'type' => 'object' ),
		),
		'core/cover'   => array(
			'flShapeTop'    => array( 'type' => 'object' ),
			'flShapeBottom' => array( 'type' => 'object' ),
			'flAnimatedBg'  => array( 'type' => 'object' ),
			'flParallax'    => array( 'type' => 'object' ),
			'flVideoBg'     => array( 'type' => 'object' ),
		),
		'core/column'  => array(
			'flColumn' => array( 'type' => 'object' ),
		),
		'core/columns' => array(
			'flReverseMobile' => array( 'type' => 'boolean' ),
		),
	);
}

/**
 * Register the extra attributes on the server too, so dynamic blocks and the
 * REST block renderer accept them.
 *
 * @param array  $args Block type args.
 * @param string $name Block name.
 * @return array
 */
function featherlite_blocks_ext_register_attributes( $args, $name ) {
	$all = featherlite_blocks_ext_attributes();
	$add = $all['*'] + ( $all[ $name ] ?? array() );

	$args['attributes'] = array_merge( $args['attributes'] ?? array(), $add );
	return $args;
}
add_filter( 'register_block_type_args', 'featherlite_blocks_ext_register_attributes', 10, 2 );

/**
 * Front-end assets for the extensions. Registered here, enqueued on demand.
 */
function featherlite_blocks_ext_register_assets() {
	$css = array( 'visibility', 'animate', 'shapes', 'parallax', 'animated-bg', 'columns', 'video-bg' );

	foreach ( $css as $file ) {
		$path = FEATHERLITE_BLOCKS_DIR . 'assets/css/' . $file . '.css';
		wp_register_style(
			'featherlite-ext-' . $file,
			FEATHERLITE_BLOCKS_URL . 'assets/css/' . $file . '.css',
			array(),
			FEATHERLITE_BLOCKS_VERSION
		);
		// Lets WordPress inline these small files instead of a request each.
		wp_style_add_data( 'featherlite-ext-' . $file, 'path', $path );
	}

	if ( function_exists( 'wp_register_script_module' ) ) {
		wp_register_script_module(
			'featherlite-animate',
			FEATHERLITE_BLOCKS_URL . 'assets/js/animate.js',
			array(),
			FEATHERLITE_BLOCKS_VERSION
		);
		wp_register_script_module(
			'featherlite-video-bg',
			FEATHERLITE_BLOCKS_URL . 'assets/js/video-bg.js',
			array(),
			FEATHERLITE_BLOCKS_VERSION
		);
	}
}
add_action( 'init', 'featherlite_blocks_ext_register_assets' );

/**
 * Editor script for the extension controls.
 */
function featherlite_blocks_ext_editor_assets() {
	$asset_file = FEATHERLITE_BLOCKS_DIR . 'build/extensions/index.asset.php';

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script(
		'featherlite-extensions',
		FEATHERLITE_BLOCKS_URL . 'build/extensions/index.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_set_script_translations( 'featherlite-extensions', 'featherlite-blocks', FEATHERLITE_BLOCKS_DIR . 'languages' );

	if ( file_exists( FEATHERLITE_BLOCKS_DIR . 'build/extensions/index.css' ) ) {
		wp_enqueue_style(
			'featherlite-extensions',
			FEATHERLITE_BLOCKS_URL . 'build/extensions/index.css',
			array(),
			$asset['version']
		);
	}
}
add_action( 'enqueue_block_editor_assets', 'featherlite_blocks_ext_editor_assets' );

/**
 * Whether the animation pre-hide script is needed in <head>.
 *
 * @param bool|null $set Pass true to mark it as needed.
 * @return bool
 */
function featherlite_blocks_ext_needs_anim( $set = null ) {
	static $needed = false;
	if ( true === $set ) {
		$needed = true;
	}
	return $needed;
}

/**
 * Tell CSS that JavaScript is running, so elements waiting to animate can be
 * hidden without flashing. Printed only on pages that animate something.
 * Block themes render the page before wp_head, so this flag is already set.
 */
function featherlite_blocks_ext_head_flag() {
	if ( featherlite_blocks_ext_needs_anim() ) {
		wp_print_inline_script_tag( "document.documentElement.classList.add('fl-js');" );
	}
}
add_action( 'wp_head', 'featherlite_blocks_ext_head_flag', 1 );

/**
 * Clamp a number into a range.
 *
 * @param mixed $value Value.
 * @param int   $min   Minimum.
 * @param int   $max   Maximum.
 * @param int   $def   Default when not numeric.
 * @return int
 */
function featherlite_blocks_ext_clamp( $value, $min, $max, $def ) {
	if ( ! is_numeric( $value ) ) {
		return $def;
	}
	return (int) max( $min, min( $max, (int) $value ) );
}

/**
 * Sanitize a CSS colour value coming from block attributes.
 * Allows hex, rgb()/hsl(), and preset variables.
 *
 * @param mixed $color Raw value.
 * @return string Safe colour or ''.
 */
function featherlite_blocks_ext_color( $color ) {
	$color = is_string( $color ) ? trim( $color ) : '';
	if ( preg_match( '/^(#[0-9a-f]{3,8}|(rgb|rgba|hsl|hsla)\([0-9.,%\s\/]+\)|var\(--wp--preset--color--[a-z0-9-]+\)|transparent|currentColor)$/i', $color ) ) {
		return $color;
	}
	return '';
}

/**
 * Add classes and inline style to the outer element of rendered block HTML.
 *
 * @param string $html    Block HTML.
 * @param array  $classes Classes to add.
 * @param array  $styles  CSS declarations ('prop' => 'value').
 * @return string
 */
function featherlite_blocks_ext_decorate( $html, $classes, $styles = array() ) {
	if ( ! $classes && ! $styles ) {
		return $html;
	}

	$p = new WP_HTML_Tag_Processor( $html );
	if ( ! $p->next_tag() ) {
		return $html;
	}

	foreach ( $classes as $class ) {
		$p->add_class( $class );
	}

	if ( $styles ) {
		$css = '';
		foreach ( $styles as $prop => $value ) {
			$css .= $prop . ':' . $value . ';';
		}
		$existing = (string) $p->get_attribute( 'style' );
		$p->set_attribute( 'style', rtrim( $existing, '; ' ) . ( $existing ? ';' : '' ) . $css );
	}

	return $p->get_updated_html();
}

/**
 * Apply every extension to a block's rendered HTML.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function featherlite_blocks_ext_render( $html, $block ) {
	$attrs = $block['attrs'] ?? array();

	if ( '' === trim( $html ) || ! array_intersect_key( $attrs, array_flip( array( 'flHide', 'flAnim', 'flShapeTop', 'flShapeBottom', 'flAnimatedBg', 'flParallax', 'flColumn', 'flReverseMobile', 'flVideoBg' ) ) ) ) {
		return $html;
	}

	$classes = array();
	$styles  = array();

	// Visibility per device.
	if ( ! empty( $attrs['flHide'] ) && is_array( $attrs['flHide'] ) ) {
		foreach ( array( 'mobile', 'tablet', 'desktop' ) as $device ) {
			if ( ! empty( $attrs['flHide'][ $device ] ) ) {
				$classes[] = 'fl-hide-' . $device;
				wp_enqueue_style( 'featherlite-ext-visibility' );
			}
		}
	}

	// Animate on scroll.
	$anim  = is_array( $attrs['flAnim'] ?? null ) ? $attrs['flAnim'] : array();
	$types = array( 'fade', 'fade-up', 'fade-down', 'fade-left', 'fade-right', 'zoom-in', 'zoom-out', 'words' );
	if ( ! empty( $anim['type'] ) && in_array( $anim['type'], $types, true ) ) {
		$classes[] = 'fl-anim';
		$classes[] = 'fl-anim--' . $anim['type'];
		if ( ! empty( $anim['far'] ) ) {
			$classes[] = 'fl-anim--far';
		}
		if ( ! empty( $anim['delay'] ) ) {
			$styles['--fl-delay'] = featherlite_blocks_ext_clamp( $anim['delay'], 0, 3000, 0 ) . 'ms';
		}
		if ( ! empty( $anim['duration'] ) ) {
			$styles['--fl-dur'] = featherlite_blocks_ext_clamp( $anim['duration'], 100, 3000, 700 ) . 'ms';
		}
		wp_enqueue_style( 'featherlite-ext-animate' );
		if ( function_exists( 'wp_enqueue_script_module' ) ) {
			wp_enqueue_script_module( 'featherlite-animate' );
		}
		featherlite_blocks_ext_needs_anim( true );
	}

	// Animated colour background.
	$bg = is_array( $attrs['flAnimatedBg'] ?? null ) ? $attrs['flAnimatedBg'] : array();
	if ( ! empty( $bg['enabled'] ) ) {
		$c1 = featherlite_blocks_ext_color( $bg['color1'] ?? '' );
		$c2 = featherlite_blocks_ext_color( $bg['color2'] ?? '' );
		if ( $c1 && $c2 ) {
			$classes[]             = 'fl-animated-bg';
			$styles['--fl-bg-1']   = $c1;
			$styles['--fl-bg-2']   = $c2;
			$styles['--fl-bg-speed'] = featherlite_blocks_ext_clamp( $bg['speed'] ?? 12, 3, 120, 12 ) . 's';
			wp_enqueue_style( 'featherlite-ext-animated-bg' );
		}
	}

	// Scroll parallax (Cover).
	$px = is_array( $attrs['flParallax'] ?? null ) ? $attrs['flParallax'] : array();
	if ( ! empty( $px['type'] ) && in_array( $px['type'], array( 'vertical', 'left', 'right' ), true ) ) {
		$classes[]           = 'fl-parallax';
		$classes[]           = 'fl-parallax--' . $px['type'];
		$styles['--fl-px']   = featherlite_blocks_ext_clamp( $px['strength'] ?? 80, 10, 300, 80 ) . 'px';
		wp_enqueue_style( 'featherlite-ext-parallax' );
	}

	// Column options.
	$col  = is_array( $attrs['flColumn'] ?? null ) ? $attrs['flColumn'] : array();
	$link = '';
	if ( $col ) {
		$before = count( $classes );
		if ( ! empty( $col['sticky'] ) ) {
			$classes[]                 = 'fl-sticky';
			$styles['--fl-sticky-top'] = featherlite_blocks_ext_clamp( $col['stickyOffset'] ?? 24, 0, 400, 24 ) . 'px';
		}
		if ( isset( $col['orderMobile'] ) && is_numeric( $col['orderMobile'] ) ) {
			$classes[]                  = 'fl-order-mobile';
			$styles['--fl-order-mobile'] = (string) featherlite_blocks_ext_clamp( $col['orderMobile'], -10, 10, 0 );
		}
		if ( ! empty( $col['expandBg'] ) && in_array( $col['expandBg'], array( 'start', 'end' ), true ) ) {
			$classes[] = 'fl-bleed-' . $col['expandBg'];
		}
		if ( ! empty( $col['link'] ) ) {
			$url = esc_url( $col['link'] );
			if ( $url ) {
				$classes[] = 'fl-has-link';
				$label     = ! empty( $col['linkLabel'] ) ? $col['linkLabel'] : __( 'Read more', 'featherlite-blocks' );
				$target    = ! empty( $col['linkNewTab'] ) ? ' target="_blank" rel="noopener"' : '';
				$link      = '<a class="fl-column-link" href="' . $url . '"' . $target . '><span class="screen-reader-text">' . esc_html( $label ) . '</span></a>';
			}
		}
		if ( count( $classes ) > $before ) {
			wp_enqueue_style( 'featherlite-ext-columns' );
		}
	}

	// Columns: reverse when stacked.
	if ( ! empty( $attrs['flReverseMobile'] ) ) {
		$classes[] = 'fl-reverse-mobile';
		wp_enqueue_style( 'featherlite-ext-columns' );
	}

	// YouTube / Vimeo / file background video, created by JS after load.
	$video_bg = '';
	$vbg      = is_array( $attrs['flVideoBg'] ?? null ) ? $attrs['flVideoBg'] : array();
	if ( ! empty( $vbg['url'] ) ) {
		$video = featherlite_blocks_parse_video(
			$vbg['url'],
			array(
				'autoplay'   => 1,
				'mute'       => 1,
				'muted'      => 1,
				'loop'       => 1,
				'controls'   => 0,
				'playsinline' => 1,
				'background' => 1,
			)
		);
		if ( $video ) {
			if ( 'youtube' === $video['provider'] ) {
				// YouTube only loops a single video when given a playlist.
				$video['embed'] = add_query_arg( 'playlist', $video['id'], $video['embed'] );
			}
			$classes[] = 'fl-has-video-bg';
			$video_bg  = sprintf(
				'<div class="fl-video-bg" aria-hidden="true" data-provider="%1$s" data-src="%2$s"%3$s></div>',
				esc_attr( $video['provider'] ),
				esc_url( $video['embed'] ),
				! empty( $vbg['mobile'] ) ? ' data-mobile="1"' : ''
			);
			wp_enqueue_style( 'featherlite-ext-video-bg' );
			if ( function_exists( 'wp_enqueue_script_module' ) ) {
				wp_enqueue_script_module( 'featherlite-video-bg' );
			}
		}
	}

	// Shape dividers.
	$top    = featherlite_blocks_ext_shape( $attrs['flShapeTop'] ?? null, 'top' );
	$bottom = featherlite_blocks_ext_shape( $attrs['flShapeBottom'] ?? null, 'bottom' );
	if ( $top || $bottom ) {
		$classes[] = 'fl-has-shape';
		wp_enqueue_style( 'featherlite-ext-shapes' );
	}

	$html = featherlite_blocks_ext_decorate( $html, $classes, $styles );

	// Insert markup just inside the outer element.
	$inner_start = $video_bg . $top . $link;
	if ( $inner_start || $bottom ) {
		$html = trim( $html );
		if ( $inner_start ) {
			$html = preg_replace( '/^(<[^>]+>)/', '$1' . str_replace( array( '\\', '$' ), array( '\\\\', '\\$' ), $inner_start ), $html, 1 );
		}
		if ( $bottom ) {
			$pos = strrpos( $html, '</' );
			if ( false !== $pos ) {
				$html = substr( $html, 0, $pos ) . $bottom . substr( $html, $pos );
			}
		}
	}

	return $html;
}
add_filter( 'render_block', 'featherlite_blocks_ext_render', 10, 2 );

/**
 * SVG paths for shape dividers, drawn in a 1200×120 box with the filled
 * area at the bottom. Top dividers are the same shape rotated.
 *
 * @return array<string, string>
 */
function featherlite_blocks_ext_shape_paths() {
	$torn = 'M0,120 L0,70';
	for ( $x = 0, $i = 0; $x <= 1200; $x += 40, $i++ ) {
		$torn .= ' L' . $x . ',' . ( $i % 2 ? 50 : 80 );
	}
	$torn .= ' L1200,120 Z';

	return array(
		'wave'        => 'M0,64 C150,120 350,0 600,48 C850,96 1050,16 1200,56 L1200,120 L0,120 Z',
		'curve'       => 'M0,120 C300,0 900,0 1200,120 Z',
		'curve-in'    => 'M0,0 Q600,240 1200,0 L1200,120 L0,120 Z',
		'curve-asym'  => 'M0,120 C150,-20 600,10 1200,120 Z',
		'tilt'        => 'M0,120 L1200,0 L1200,120 Z',
		'triangle'    => 'M0,120 L600,0 L1200,120 Z',
		'arrow'       => 'M0,0 L560,0 L600,60 L640,0 L1200,0 L1200,120 L0,120 Z',
		'round-split' => 'M0,0 L520,0 Q600,110 680,0 L1200,0 L1200,120 L0,120 Z',
		'torn'        => $torn,
	);
}

/**
 * Markup for one shape divider.
 *
 * @param mixed  $shape    Attribute value: { type, color, height, flip }.
 * @param string $position 'top' or 'bottom'.
 * @return string
 */
function featherlite_blocks_ext_shape( $shape, $position ) {
	if ( ! is_array( $shape ) || empty( $shape['type'] ) ) {
		return '';
	}

	$paths = featherlite_blocks_ext_shape_paths();
	if ( ! isset( $paths[ $shape['type'] ] ) ) {
		return '';
	}

	$color  = featherlite_blocks_ext_color( $shape['color'] ?? '' );
	$height = featherlite_blocks_ext_clamp( $shape['height'] ?? 80, 10, 400, 80 );
	$class  = 'fl-shape fl-shape--' . $position . ( ! empty( $shape['flip'] ) ? ' fl-shape--flip' : '' );
	$style  = '--fl-shape-h:' . $height . 'px;' . ( $color ? 'color:' . $color . ';' : '' );

	return sprintf(
		'<div class="%1$s" style="%2$s" aria-hidden="true"><svg viewBox="0 0 1200 120" preserveAspectRatio="none" focusable="false"><path d="%3$s" fill="currentColor"/></svg></div>',
		esc_attr( $class ),
		esc_attr( $style ),
		esc_attr( $paths[ $shape['type'] ] )
	);
}
