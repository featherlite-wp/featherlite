<?php
/**
 * Per-block stylesheets for core blocks.
 *
 * Any file in assets/css/blocks/ named after a block, for example
 * `core-button.css` for core/button, is registered with
 * wp_enqueue_block_style(). WordPress then prints it only on pages that
 * contain that block, and inlines it when it is small.
 *
 * @package Featherlite
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register a stylesheet for each core block that has one.
 */
function featherlite_register_block_stylesheets() {
	$files = glob( FEATHERLITE_DIR . '/assets/css/blocks/*.css' );

	if ( ! $files ) {
		return;
	}

	foreach ( $files as $path ) {
		$slug = basename( $path, '.css' );           // e.g. core-button
		$name = preg_replace( '/-/', '/', $slug, 1 ); // e.g. core/button

		wp_enqueue_block_style(
			$name,
			array(
				'handle' => 'featherlite-' . $slug,
				'src'    => FEATHERLITE_URI . '/assets/css/blocks/' . $slug . '.css',
				'path'   => $path,
				'ver'    => FEATHERLITE_VERSION,
			)
		);
	}
}
add_action( 'init', 'featherlite_register_block_stylesheets' );
