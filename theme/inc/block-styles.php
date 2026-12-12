<?php
/**
 * Block styles for core blocks.
 *
 * 1. Style options (the "Styles" panel in the editor) are registered here.
 * 2. Their CSS lives in assets/css/blocks/<namespace>-<block>.css, e.g.
 *    `core-button.css` for core/button. Each file is registered with
 *    wp_enqueue_block_style(), so WordPress prints it only on pages that
 *    contain that block, and inlines it when it is small.
 *
 * Section colour styles (dark, soft, primary) are theme.json style
 * variations in styles/blocks/; WordPress prints those only when used.
 *
 * @package Featherlite
 */

defined( 'ABSPATH' ) || exit;

/**
 * Style options per block: block name => [ style slug => label ].
 *
 * @return array<string, array<string, string>>
 */
function featherlite_block_style_options() {
	return array(
		'core/paragraph' => array(
			'lead'           => __( 'Lead', 'featherlite' ),
			'subtitle'       => __( 'Subtitle', 'featherlite' ),
			'small'          => __( 'Small print', 'featherlite' ),
			'dropcap-boxed'  => __( 'Boxed drop cap', 'featherlite' ),
		),
		'core/heading'   => array(
			'line-before' => __( 'Line before', 'featherlite' ),
			'line-under'  => __( 'Line under', 'featherlite' ),
		),
		'core/group'     => array(
			'callout'       => __( 'Callout', 'featherlite' ),
			'card'          => __( 'Card', 'featherlite' ),
			'footer-reveal' => __( 'Reveal footer', 'featherlite' ),
		),
		'core/list'      => array(
			'checks' => __( 'Check marks', 'featherlite' ),
			'arrows' => __( 'Arrows', 'featherlite' ),
			'plain'  => __( 'No bullets', 'featherlite' ),
		),
		'core/quote'     => array(
			'large' => __( 'Large', 'featherlite' ),
		),
		'core/button'    => array(
			'line'        => __( 'Underline', 'featherlite' ),
			'arrow'       => __( 'Text with arrow', 'featherlite' ),
			'scroll-down' => __( 'Scroll-down arrow', 'featherlite' ),
		),
		'core/separator' => array(
			'double' => __( 'Double', 'featherlite' ),
			'dashed' => __( 'Dashed', 'featherlite' ),
			'accent' => __( 'Short accent', 'featherlite' ),
		),
		'core/details'   => array(
			'accordion' => __( 'Accordion', 'featherlite' ),
			'card'      => __( 'Card', 'featherlite' ),
		),
		'core/image'     => array(
			'zoom'      => __( 'Zoom on hover', 'featherlite' ),
			'grayscale' => __( 'Grayscale to colour', 'featherlite' ),
			'caption-overlay' => __( 'Caption on image', 'featherlite' ),
		),
		'core/media-text' => array(
			'overlap' => __( 'Overlapping card', 'featherlite' ),
		),
		'core/categories' => array(
			'pills' => __( 'Pills', 'featherlite' ),
		),
		'core/navigation' => array(
			'underline' => __( 'Underline on hover', 'featherlite' ),
			'strike'    => __( 'Line through on hover', 'featherlite' ),
			'pill'      => __( 'Pill on hover', 'featherlite' ),
		),
		'core/post-author' => array(
			'box' => __( 'Author box', 'featherlite' ),
		),
	);
}

/**
 * Register style options.
 */
function featherlite_register_block_style_options() {
	foreach ( featherlite_block_style_options() as $block => $styles ) {
		foreach ( $styles as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'featherlite_register_block_style_options' );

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
