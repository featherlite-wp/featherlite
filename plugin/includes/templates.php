<?php
/**
 * Block templates for portfolio projects, registered by the plugin so they
 * work with any block theme. A theme template with the same name (for
 * example templates/single-fl_portfolio.html) takes precedence.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Markup for a grid of projects.
 *
 * @param array $query Query attributes.
 * @param array $fl    Featherlite query settings.
 * @param int   $id    Query ID.
 * @return string
 */
function featherlite_blocks_project_grid( $query, $fl, $id ) {
	$attrs = array(
		'queryId' => $id,
		'query'   => array_merge(
			array(
				'perPage'  => 12,
				'pages'    => 0,
				'offset'   => 0,
				'postType' => 'fl_portfolio',
				'order'    => 'desc',
				'orderBy'  => 'date',
				'inherit'  => false,
			),
			$query
		),
		'align'   => 'wide',
		'flQuery' => $fl,
	);
	return '<!-- wp:query ' . wp_json_encode( $attrs ) . ' -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large"} /-->
<!-- wp:post-terms {"term":"fl_portfolio_category","fontSize":"small"} /-->
<!-- /wp:post-template -->';
}

/**
 * Register the templates.
 */
function featherlite_blocks_register_templates() {
	if ( ! function_exists( 'register_block_template' ) ) {
		return;
	}

	$archive_url = get_post_type_archive_link( 'fl_portfolio' );
	$header      = '<!-- wp:template-part {"slug":"header","area":"header"} /-->';
	$footer      = '<!-- wp:template-part {"slug":"footer","area":"footer"} /-->';
	$cards       = array(
		'card'       => 'overlay-hover',
		'hover'      => 'zoom',
		'colsTablet' => 2,
		'colsMobile' => 1,
	);

	$single = $header . '

<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} -->
<main class="wp-block-group"><!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"780px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:breadcrumbs {"fontSize":"small"} /-->

<!-- wp:post-title {"level":1} /-->

<!-- wp:post-excerpt {"fontSize":"large"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"align":"wide","style":{"border":{"radius":"12px"}}} /-->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:post-content {"layout":{"type":"default"}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","flColumn":{"sticky":true,"stickyOffset":32}} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:featherlite/project-details /-->

<!-- wp:featherlite/social-share {"label":"' . esc_attr__( 'Share', 'featherlite-blocks' ) . '","size":36,"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"}}}} -->
<hr class="wp-block-separator alignwide has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--40)"/>
<!-- /wp:separator -->

<!-- wp:group {"align":"wide","className":"fl-post-nav","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide fl-post-nav"><!-- wp:post-navigation-link {"type":"previous","label":"' . esc_attr__( 'Previous project', 'featherlite-blocks' ) . '","showTitle":true,"linkLabel":true,"arrow":"arrow"} /-->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><a href="' . esc_url( $archive_url ) . '">' . esc_html__( 'All projects', 'featherlite-blocks' ) . '</a></p>
<!-- /wp:paragraph -->

<!-- wp:post-navigation-link {"label":"' . esc_attr__( 'Next project', 'featherlite-blocks' ) . '","showTitle":true,"linkLabel":true,"arrow":"arrow"} /--></div>
<!-- /wp:group -->

<!-- wp:heading {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<h2 class="wp-block-heading alignwide" style="margin-top:var(--wp--preset--spacing--60)">' . esc_html__( 'More projects', 'featherlite-blocks' ) . '</h2>
<!-- /wp:heading -->

' . featherlite_blocks_project_grid( array( 'perPage' => 3 ), array_merge( $cards, array( 'related' => true ) ), 41 ) . '</div>
<!-- /wp:query --></main>
<!-- /wp:group -->

' . $footer;

	$archive = $header . '

<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} -->
<main class="wp-block-group"><!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:breadcrumbs {"fontSize":"small"} /-->

<!-- wp:query-title {"type":"archive","showPrefix":false} /-->

<!-- wp:term-description /-->

<!-- wp:categories {"taxonomy":"fl_portfolio_category","className":"is-style-pills"} /--></div>
<!-- /wp:group -->

' . featherlite_blocks_project_grid( array( 'inherit' => true ), $cards, 42 ) . '

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>' . esc_html__( 'No projects yet.', 'featherlite-blocks' ) . '</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></main>
<!-- /wp:group -->

' . $footer;

	register_block_template(
		'featherlite-blocks//single-fl_portfolio',
		array(
			'title'       => __( 'Single project', 'featherlite-blocks' ),
			'description' => __( 'A portfolio project: details, sharing, previous/next and related projects.', 'featherlite-blocks' ),
			'content'     => $single,
		)
	);
	register_block_template(
		'featherlite-blocks//archive-fl_portfolio',
		array(
			'title'       => __( 'Portfolio', 'featherlite-blocks' ),
			'description' => __( 'All portfolio projects.', 'featherlite-blocks' ),
			'content'     => $archive,
		)
	);
	foreach ( array(
		'fl_portfolio_category' => __( 'Project category', 'featherlite-blocks' ),
		'fl_portfolio_field'    => __( 'Project field', 'featherlite-blocks' ),
	) as $taxonomy => $title ) {
		register_block_template(
			'featherlite-blocks//taxonomy-' . $taxonomy,
			array(
				'title'       => $title,
				'description' => __( 'Projects in one category or field.', 'featherlite-blocks' ),
				'content'     => $archive,
			)
		);
	}
}
add_action( 'init', 'featherlite_blocks_register_templates', 20 );

/**
 * 12 projects per portfolio archive page (filterable).
 *
 * @param WP_Query $query Main query.
 */
function featherlite_blocks_portfolio_per_page( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_post_type_archive( 'fl_portfolio' ) || $query->is_tax( array( 'fl_portfolio_category', 'fl_portfolio_field' ) ) ) ) {
		$query->set( 'posts_per_page', (int) apply_filters( 'featherlite_portfolio_per_page', 12 ) );
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
}
add_action( 'pre_get_posts', 'featherlite_blocks_portfolio_per_page' );
