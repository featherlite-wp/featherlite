<?php
/**
 * Block patterns that use Featherlite blocks. Theme patterns that only use
 * core blocks live in the theme.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the plugin's patterns.
 */
function featherlite_blocks_patterns() {
	if ( ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( 'featherlite' ) ) {
		register_block_pattern_category( 'featherlite', array( 'label' => __( 'Featherlite', 'featherlite-blocks' ) ) );
	}

	register_block_pattern(
		'featherlite-blocks/feature-grid',
		array(
			'title'         => __( 'Feature grid with icons', 'featherlite-blocks' ),
			'categories'    => array( 'featherlite', 'services' ),
			'keywords'      => array( 'features', 'services', 'icons' ),
			'viewportWidth' => 1400,
			'content'       => '<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:featherlite/icon-box {"icon": "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\"><path d=\"M15.914 4a1.5 1.5 0 0 0-2.474-1.561l-9 9A1.5 1.5 0 0 0 5.5 14h4.002a.5.5 0 0 1 .471.666L8.086 20a1.5 1.5 0 0 0 2.475 1.56l9-9A1.5 1.5 0 0 0 18.5 10h-3.997a.5.5 0 0 1-.472-.667z\"/></svg>", "iconName": "lucide/zap", "iconShape": "rounded"} -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">' . esc_html__( 'Fast', 'featherlite-blocks' ) . '</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>' . esc_html__( 'Pages load only the code they use.', 'featherlite-blocks' ) . '</p>
<!-- /wp:paragraph -->
<!-- /wp:featherlite/icon-box --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:featherlite/icon-box {"icon": "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\"><path d=\"M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z\"/><path d=\"m9 12 2 2 4-4\"/></svg>", "iconName": "lucide/shield-check", "iconShape": "rounded"} -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">' . esc_html__( 'Reliable', 'featherlite-blocks' ) . '</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>' . esc_html__( 'Built on WordPress core blocks and standards.', 'featherlite-blocks' ) . '</p>
<!-- /wp:paragraph -->
<!-- /wp:featherlite/icon-box --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:featherlite/icon-box {"icon": "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\"><path d=\"M15 10V9\"/><path d=\"M16.472 15a6 6 0 0 1-8.943 0\"/><path d=\"M9 10V9\"/><circle cx=\"12\" cy=\"12\" r=\"10\"/></svg>", "iconName": "lucide/smile", "iconShape": "rounded"} -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">' . esc_html__( 'Easy to edit', 'featherlite-blocks' ) . '</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>' . esc_html__( 'Change any text or image right in the editor.', 'featherlite-blocks' ) . '</p>
<!-- /wp:paragraph -->
<!-- /wp:featherlite/icon-box --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->',
		)
	);

	register_block_pattern(
		'featherlite-blocks/stats',
		array(
			'title'         => __( 'Statistics row', 'featherlite-blocks' ),
			'categories'    => array( 'featherlite' ),
			'keywords'      => array( 'numbers', 'counter', 'stats', 'facts' ),
			'viewportWidth' => 1400,
			'content'       => '<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:featherlite/counter {"end":250,"suffix":"+","label":"' . esc_attr__( 'Projects delivered', 'featherlite-blocks' ) . '","textAlign":"center"} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:featherlite/counter {"end":98,"suffix":"%","label":"' . esc_attr__( 'Happy clients', 'featherlite-blocks' ) . '","textAlign":"center"} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:featherlite/counter {"end":12,"suffix":"","label":"' . esc_attr__( 'Years of experience', 'featherlite-blocks' ) . '","textAlign":"center"} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:featherlite/counter {"end":24,"suffix":"/7","label":"' . esc_attr__( 'Support', 'featherlite-blocks' ) . '","textAlign":"center"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->',
		)
	);
}
add_action( 'init', 'featherlite_blocks_patterns', 20 );
