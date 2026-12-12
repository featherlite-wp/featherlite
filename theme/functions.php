<?php
/**
 * Featherlite theme functions.
 *
 * Kept deliberately small: design lives in theme.json and templates, custom
 * blocks live in the Featherlite Blocks plugin.
 *
 * @package Featherlite
 */

defined( 'ABSPATH' ) || exit;

define( 'FEATHERLITE_VERSION', wp_get_theme( 'featherlite' )->get( 'Version' ) );
define( 'FEATHERLITE_DIR', get_template_directory() );
define( 'FEATHERLITE_URI', get_template_directory_uri() );

/**
 * Theme setup.
 */
function featherlite_setup() {
	load_theme_textdomain( 'featherlite', FEATHERLITE_DIR . '/languages' );

	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );

	// Core block patterns are not needed: Featherlite ships its own.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'featherlite_setup' );

/**
 * Front-end stylesheet: only the tiny global rules in style.css.
 */
function featherlite_enqueue_styles() {
	// The parent theme's own style.css, even when a child theme is active
	// (the child theme enqueues its own stylesheet).
	wp_enqueue_style(
		'featherlite',
		FEATHERLITE_URI . '/style.css',
		array(),
		FEATHERLITE_VERSION
	);
	wp_style_add_data( 'featherlite', 'path', FEATHERLITE_DIR . '/style.css' );
}
add_action( 'wp_enqueue_scripts', 'featherlite_enqueue_styles' );

/**
 * Drop the emoji detection script and styles: every modern browser and OS
 * renders emoji natively, so this saves a script and a style block per page.
 */
function featherlite_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'featherlite_disable_emoji' );

/**
 * Pattern category for the theme's patterns (in patterns/).
 */
function featherlite_pattern_categories() {
	register_block_pattern_category(
		'featherlite',
		array(
			'label'       => __( 'Featherlite', 'featherlite' ),
			'description' => __( 'Ready-made sections from the Featherlite theme.', 'featherlite' ),
		)
	);
}
add_action( 'init', 'featherlite_pattern_categories' );

require FEATHERLITE_DIR . '/inc/block-styles.php';
