<?php
/**
 * Featherlite Child functions.
 *
 * Brand colours, fonts and sizes live in theme.json. Templates, parts and
 * patterns in this theme's folders replace the parent's files of the same name.
 *
 * @package featherlite-child
 */

defined( 'ABSPATH' ) || exit;

define( 'FEATHERLITE_CHILD_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * This theme's style.css, after the parent's. Skipped while it holds no rules.
 */
function featherlite_child_enqueue_styles() {
	$path = get_stylesheet_directory() . '/style.css';
	$css  = (string) file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
	if ( '' === trim( preg_replace( '#/\*.*?\*/#s', '', $css ) ) ) {
		return;
	}
	wp_enqueue_style( 'featherlite-child', get_stylesheet_uri(), array( 'featherlite' ), FEATHERLITE_CHILD_VERSION );
	wp_style_add_data( 'featherlite-child', 'path', $path );
}
add_action( 'wp_enqueue_scripts', 'featherlite_child_enqueue_styles', 20 );

/**
 * Per-block CSS: assets/css/blocks/core-button.css loads only on pages with
 * a Button block, after the parent's CSS for that block. Works for any block,
 * e.g. featherlite-counter.css for the Featherlite Blocks counter.
 */
function featherlite_child_block_styles() {
	foreach ( (array) glob( get_stylesheet_directory() . '/assets/css/blocks/*.css' ) as $path ) {
		$slug = basename( $path, '.css' );
		$deps = file_exists( get_template_directory() . '/assets/css/blocks/' . $slug . '.css' ) ? array( 'featherlite-' . $slug ) : array();
		wp_enqueue_block_style(
			preg_replace( '/-/', '/', $slug, 1 ),
			array(
				'handle' => 'featherlite-child-' . $slug,
				'src'    => get_stylesheet_directory_uri() . '/assets/css/blocks/' . $slug . '.css',
				'path'   => $path,
				'deps'   => $deps,
				'ver'    => FEATHERLITE_CHILD_VERSION,
			)
		);
	}
}
add_action( 'init', 'featherlite_child_block_styles', 20 );

/**
 * Pattern category for this site's own patterns (patterns/*.php with
 * "Categories: featherlite-child").
 */
function featherlite_child_pattern_category() {
	register_block_pattern_category( 'featherlite-child', array( 'label' => wp_get_theme()->get( 'Name' ) ) );
}
add_action( 'init', 'featherlite_child_pattern_category' );
