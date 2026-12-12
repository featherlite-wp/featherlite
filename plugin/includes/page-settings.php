<?php
/**
 * Page settings: per-page header, title, footer, layout and sidebar
 * choices, stored in one `_fl_page` meta field and applied while the
 * page's templates render. Site-wide defaults live in Settings › Featherlite.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * The page setting keys and their allowed shape.
 *
 * @return array
 */
function featherlite_blocks_page_schema() {
	$str = array( 'type' => 'string' );
	$int = array( 'type' => 'integer' );
	$bol = array( 'type' => 'boolean' );
	return array(
		'header'        => $str, // '' | 'hide' | header template part slug.
		'headerOverlay' => $str, // '' | 'light' | 'dark'.
		'menu'          => $int, // wp_navigation id for the header menu.
		'hideTopBar'    => $bol,
		'title'         => $str, // '' | 'hide' | title template part slug.
		'breadcrumbs'   => $str, // '' | 'hide'.
		'footer'        => $str, // '' | 'hide' | footer template part slug.
		'bottomBar'     => $int, // 0 site default, -1 none, or wp_block id.
		'layout'        => $str, // '' | 'stretched' | 'boxed' | 'framed'.
		'contentWidth'  => $str, // '' | 'narrow' | 'wide'.
		'sidebar'       => $str, // '' | template part slug for the sidebar.
	);
}

/**
 * Register the meta on every public post type.
 */
function featherlite_blocks_page_meta() {
	foreach ( get_post_types( array( 'public' => true ) ) as $type ) {
		if ( 'attachment' === $type ) {
			continue;
		}
		register_post_meta(
			$type,
			'_fl_page',
			array(
				'type'          => 'object',
				'single'        => true,
				'default'       => array(),
				'show_in_rest'  => array(
					'schema' => array(
						'type'                 => 'object',
						'properties'           => featherlite_blocks_page_schema(),
						'additionalProperties' => false,
					),
				),
				'auth_callback' => static function ( $allowed, $key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', 'featherlite_blocks_page_meta', 20 );

/**
 * One page setting for the page being viewed.
 *
 * @param string $key Setting key.
 * @return mixed '' when not set.
 */
function featherlite_blocks_page_setting( $key ) {
	static $settings = null;
	if ( null === $settings ) {
		$settings = array();
		if ( did_action( 'wp' ) && is_singular() ) {
			$meta     = get_post_meta( get_queried_object_id(), '_fl_page', true );
			$settings = is_array( $meta ) ? $meta : array();
		}
	}
	return $settings[ $key ] ?? '';
}

/**
 * A template part slug from a setting, if such a part exists.
 *
 * @param string $slug Slug.
 * @return bool
 */
function featherlite_blocks_part_exists( $slug ) {
	return $slug && preg_match( '/^[a-z0-9-]+$/', $slug ) && get_block_template( get_stylesheet() . '//' . $slug, 'wp_template_part' );
}

/**
 * Which area a template part block belongs to, from its slug.
 *
 * @param array $attrs Block attributes.
 * @return string header | footer | title | sidebar | ''
 */
function featherlite_blocks_part_area( $attrs ) {
	$slug = (string) ( $attrs['slug'] ?? '' );
	foreach ( array( 'header', 'footer', 'title', 'sidebar' ) as $area ) {
		if ( $slug === $area || 0 === strpos( $slug, $area . '-' ) ) {
			return $area;
		}
	}
	return '';
}

/**
 * Swap template parts and add the transparent header before they render.
 *
 * @param array $block Parsed block.
 * @return array
 */
function featherlite_blocks_page_block_data( $block ) {
	if ( 'core/template-part' === $block['blockName'] && is_singular() ) {
		$area = featherlite_blocks_part_area( $block['attrs'] );
		$swap = in_array( $area, array( 'header', 'footer', 'title', 'sidebar' ), true ) ? featherlite_blocks_page_setting( $area ) : '';
		if ( $swap && 'hide' !== $swap && featherlite_blocks_part_exists( $swap ) ) {
			$block['attrs']['slug'] = $swap;
		}
		if ( 'header' === $area ) {
			$overlay = featherlite_blocks_page_setting( 'headerOverlay' );
			if ( in_array( $overlay, array( 'light', 'dark' ), true ) ) {
				$class                       = trim( ( $block['attrs']['className'] ?? '' ) . ' fl-header-overlay fl-header-overlay--' . $overlay );
				$block['attrs']['className'] = $class;
			}
		}
	}

	// A different menu in the header on this page.
	if ( 'core/navigation' === $block['blockName'] && featherlite_blocks_in_header() ) {
		$menu = (int) featherlite_blocks_page_setting( 'menu' );
		if ( $menu > 0 && 'wp_navigation' === get_post_type( $menu ) ) {
			$block['attrs']['ref'] = $menu;
		}
	}
	return $block;
}
add_filter( 'render_block_data', 'featherlite_blocks_page_block_data' );

/**
 * Whether the header template part is rendering right now.
 *
 * @param bool|null $set True on entering, false on leaving.
 * @return bool
 */
function featherlite_blocks_in_header( $set = null ) {
	static $depth = 0;
	if ( true === $set ) {
		++$depth;
	} elseif ( false === $set ) {
		$depth = max( 0, $depth - 1 );
	}
	return $depth > 0;
}

/**
 * The bottom bar (a synced pattern shown above the footer) for this page.
 *
 * @return string
 */
function featherlite_blocks_bottom_bar() {
	$id = (int) featherlite_blocks_page_setting( 'bottomBar' );
	if ( 0 === $id ) {
		$id = (int) featherlite_blocks_option( 'bottomBar' );
	}
	$post = $id > 0 ? get_post( $id ) : null;
	if ( ! $post || 'wp_block' !== $post->post_type || 'publish' !== $post->post_status ) {
		return '';
	}
	// Constrained like the main content, so wide and full-width blocks work.
	return '<div class="fl-bottom-bar has-global-padding is-layout-constrained">' . do_blocks( $post->post_content ) . '</div>';
}

/**
 * Hide parts of the page before they render.
 *
 * @param string|null $pre   Short-circuit value.
 * @param array       $block Parsed block.
 * @return string|null
 */
function featherlite_blocks_page_pre_render( $pre, $block ) {
	$name = $block['blockName'];
	if ( 'core/template-part' === $name ) {
		$area = featherlite_blocks_part_area( $block['attrs'] );
		if ( 'header' === $area ) {
			if ( 'hide' === featherlite_blocks_page_setting( 'header' ) ) {
				return '';
			}
			featherlite_blocks_in_header( true );
		} elseif ( 'footer' === $area && 'hide' === featherlite_blocks_page_setting( 'footer' ) ) {
			return featherlite_blocks_bottom_bar();
		} elseif ( in_array( $area, array( 'title', 'sidebar' ), true ) && 'hide' === featherlite_blocks_page_setting( $area ) ) {
			return '';
		}
	}
	if ( 'core/group' === $name && featherlite_blocks_page_setting( 'hideTopBar' ) && false !== strpos( (string) ( $block['attrs']['className'] ?? '' ), 'fl-top-bar' ) ) {
		return '';
	}
	if ( 'core/breadcrumbs' === $name && 'hide' === featherlite_blocks_page_setting( 'breadcrumbs' ) ) {
		return '';
	}
	return $pre;
}
add_filter( 'pre_render_block', 'featherlite_blocks_page_pre_render', 10, 2 );

/**
 * After template parts render: leave the header, add the bottom bar.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function featherlite_blocks_page_part_render( $html, $block ) {
	$area = featherlite_blocks_part_area( $block['attrs'] );
	if ( 'header' === $area ) {
		featherlite_blocks_in_header( false );
	} elseif ( 'footer' === $area ) {
		$html = featherlite_blocks_bottom_bar() . $html;
	}
	return $html;
}
add_filter( 'render_block_core/template-part', 'featherlite_blocks_page_part_render', 10, 2 );

/**
 * Hide the page's own title, and its featured image when the title area
 * already shows it. Titles inside query loops are left alone.
 *
 * @param string   $html     Rendered block.
 * @param array    $block    Parsed block.
 * @param WP_Block $instance Block instance.
 * @return string
 */
function featherlite_blocks_page_title_render( $html, $block, $instance ) {
	if ( ! is_singular() || isset( $instance->context['queryId'] ) || (int) ( $instance->context['postId'] ?? 0 ) !== get_queried_object_id() ) {
		return $html;
	}
	$title = featherlite_blocks_page_setting( 'title' );
	if ( 'core/post-title' === $block['blockName'] && 'hide' === $title ) {
		return '';
	}
	// The hero title area uses the featured image as its background.
	if ( 'core/post-featured-image' === $block['blockName'] && 'title-hero' === $title && empty( $block['attrs']['flInTitle'] ) ) {
		return '';
	}
	return $html;
}
add_filter( 'render_block_core/post-title', 'featherlite_blocks_page_title_render', 10, 3 );
add_filter( 'render_block_core/post-featured-image', 'featherlite_blocks_page_title_render', 10, 3 );

/**
 * Body classes for this page's layout mode and content width.
 *
 * @return string[]
 */
function featherlite_blocks_page_layout_classes() {
	$classes = array();
	$layout  = featherlite_blocks_page_setting( 'layout' );
	if ( ! $layout ) {
		$layout = featherlite_blocks_option( 'layout' );
	}
	if ( in_array( $layout, array( 'boxed', 'framed' ), true ) ) {
		$classes[] = 'fl-layout-' . $layout;
	}
	$width = featherlite_blocks_page_setting( 'contentWidth' );
	if ( in_array( $width, array( 'narrow', 'wide' ), true ) ) {
		$classes[] = 'fl-content-' . $width;
	}
	return $classes;
}

/**
 * Add the classes to <body>.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function featherlite_blocks_page_body_class( $classes ) {
	return array_merge( $classes, featherlite_blocks_page_layout_classes() );
}
add_filter( 'body_class', 'featherlite_blocks_page_body_class' );

/**
 * Load the layout stylesheet in <head> when this page needs it.
 */
function featherlite_blocks_page_layout_enqueue() {
	if ( featherlite_blocks_page_layout_classes() || featherlite_blocks_bottom_bar_used() ) {
		wp_enqueue_style( 'featherlite-layout' );
	}
}
add_action( 'wp_enqueue_scripts', 'featherlite_blocks_page_layout_enqueue' );

/**
 * Whether a bottom bar may show on this page.
 *
 * @return bool
 */
function featherlite_blocks_bottom_bar_used() {
	$id = (int) featherlite_blocks_page_setting( 'bottomBar' );
	return $id > 0 || ( 0 === $id && (int) featherlite_blocks_option( 'bottomBar' ) > 0 );
}

/**
 * Layout stylesheet (boxed, framed, content width, bottom bar).
 */
function featherlite_blocks_layout_assets() {
	wp_register_style( 'featherlite-layout', FEATHERLITE_BLOCKS_URL . 'assets/css/layout.css', array(), FEATHERLITE_BLOCKS_VERSION );
	wp_style_add_data( 'featherlite-layout', 'path', FEATHERLITE_BLOCKS_DIR . 'assets/css/layout.css' );
	$box = featherlite_blocks_ext_clamp( featherlite_blocks_option( 'boxWidth' ), 960, 1920, 1320 );
	$frame = sanitize_key( (string) featherlite_blocks_option( 'frameColor' ) );
	wp_add_inline_style( 'featherlite-layout', 'body{--fl-box-width:' . $box . 'px;--fl-frame-color:var(--wp--preset--color--' . ( $frame ? $frame : 'base' ) . ')}' );
}
add_action( 'init', 'featherlite_blocks_layout_assets', 5 );

/**
 * Template parts of one area, for the editor's choices.
 *
 * @return array
 */
function featherlite_blocks_page_part_choices() {
	$out = array(
		'header'  => array(),
		'footer'  => array(),
		'title'   => array(),
		'sidebar' => array(),
	);
	foreach ( get_block_templates( array(), 'wp_template_part' ) as $part ) {
		$area = featherlite_blocks_part_area( array( 'slug' => $part->slug ) );
		if ( $area ) {
			$out[ $area ][] = array(
				'value' => $part->slug,
				'label' => $part->title ? $part->title : $part->slug,
			);
		}
	}
	return $out;
}

/**
 * Give the editor the template part choices.
 */
function featherlite_blocks_page_editor_data() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! $screen->is_block_editor() || 'site-editor' === $screen->id ) {
		return;
	}
	wp_add_inline_script(
		'featherlite-extensions',
		'window.featherlitePageParts=' . wp_json_encode( featherlite_blocks_page_part_choices() ) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'featherlite_blocks_page_editor_data', 20 );
