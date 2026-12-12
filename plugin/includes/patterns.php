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

	featherlite_blocks_content_patterns();
}
add_action( 'init', 'featherlite_blocks_patterns', 20 );

/**
 * Query markup used by the posts and portfolio patterns.
 *
 * @param array  $query    Query attributes.
 * @param array  $fl       Featherlite query settings.
 * @param string $template Post template inner blocks.
 * @param array  $extra    Extra core/query attributes.
 * @param int    $columns  Grid columns (1 for a list).
 * @return string
 */
function featherlite_blocks_pattern_query( $query, $fl, $template, $extra = array(), $columns = 3 ) {
	$attrs  = array_merge(
		array(
			'queryId' => 10,
			'query'   => array_merge(
				array(
					'perPage'  => 6,
					'pages'    => 0,
					'offset'   => 0,
					'postType' => 'post',
					'order'    => 'desc',
					'orderBy'  => 'date',
					'inherit'  => false,
				),
				$query
			),
			'align'   => 'wide',
			'flQuery' => $fl,
		),
		$extra
	);
	$layout = $columns > 1 ? '{"layout":{"type":"grid","columnCount":' . $columns . '}}' : '';
	$pages  = empty( $fl['loadMore'] ) ? '' : '
<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->';
	return '<!-- wp:query ' . wp_json_encode( $attrs ) . ' -->
<div class="wp-block-query alignwide"><!-- wp:post-template ' . $layout . ' -->
' . $template . '
<!-- /wp:post-template -->' . $pages . '</div>
<!-- /wp:query -->';
}

/**
 * Section title used by the patterns.
 *
 * @param string $title Heading.
 * @return string
 */
function featherlite_blocks_pattern_heading( $title ) {
	return '<!-- wp:heading {"textAlign":"center","align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h2 class="wp-block-heading alignwide has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--40)">' . esc_html( $title ) . '</h2>
<!-- /wp:heading -->

';
}

/**
 * Posts, portfolio and testimonial patterns.
 */
function featherlite_blocks_content_patterns() {
	$post_card = '<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2"} /-->
<!-- wp:post-terms {"term":"category","fontSize":"small"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large"} /-->
<!-- wp:post-excerpt {"excerptLength":18} /-->
<!-- wp:post-date {"fontSize":"small"} /-->';

	$project = '<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large"} /-->
<!-- wp:post-terms {"term":"fl_portfolio_category","fontSize":"small"} /-->';

	$patterns = array(
		'posts-grid'          => array(
			__( 'Posts grid with filter and "load more"', 'featherlite-blocks' ),
			array( 'posts' ),
			featherlite_blocks_pattern_heading( __( 'Latest articles', 'featherlite-blocks' ) ) . featherlite_blocks_pattern_query(
				array(),
				array( 'card' => 'card', 'hover' => 'zoom', 'filter' => true, 'loadMore' => 'button', 'colsTablet' => 2, 'colsMobile' => 1 ),
				$post_card
			),
		),
		'posts-list'          => array(
			__( 'Posts list, image beside text', 'featherlite-blocks' ),
			array( 'posts' ),
			featherlite_blocks_pattern_query(
				array( 'perPage' => 4 ),
				array( 'card' => 'list', 'hover' => 'zoom' ),
				$post_card,
				array( 'align' => 'wide' ),
				1
			),
		),
		'posts-masonry'       => array(
			__( 'Posts masonry with infinite scroll', 'featherlite-blocks' ),
			array( 'posts' ),
			featherlite_blocks_pattern_query(
				array( 'perPage' => 9 ),
				array( 'card' => 'card', 'masonry' => true, 'loadMore' => 'scroll', 'colsTablet' => 2, 'colsMobile' => 1 ),
				str_replace( '{"isLink":true,"aspectRatio":"3/2"}', '{"isLink":true}', $post_card )
			),
		),
		'posts-carousel'      => array(
			__( 'Posts carousel', 'featherlite-blocks' ),
			array( 'posts' ),
			featherlite_blocks_pattern_heading( __( 'From the blog', 'featherlite-blocks' ) ) . featherlite_blocks_pattern_query(
				array( 'perPage' => 8 ),
				array( 'card' => 'card', 'hover' => 'zoom' ),
				$post_card,
				array( 'flCarousel' => array( 'enabled' => true, 'perView' => 3 ) )
			),
		),
		'portfolio-grid'      => array(
			__( 'Portfolio grid with filter', 'featherlite-blocks' ),
			array( 'portfolio', 'gallery' ),
			featherlite_blocks_pattern_heading( __( 'Selected work', 'featherlite-blocks' ) ) . featherlite_blocks_pattern_query(
				array( 'postType' => 'fl_portfolio', 'perPage' => 9, 'orderBy' => 'menu_order', 'order' => 'asc' ),
				array( 'card' => 'overlay-hover', 'hover' => 'zoom', 'filter' => true, 'filterStyle' => 'underline', 'loadMore' => 'button', 'colsTablet' => 2, 'colsMobile' => 1 ),
				$project
			),
		),
		'portfolio-masonry'   => array(
			__( 'Portfolio masonry', 'featherlite-blocks' ),
			array( 'portfolio', 'gallery' ),
			featherlite_blocks_pattern_query(
				array( 'postType' => 'fl_portfolio', 'perPage' => 9 ),
				array( 'hover' => 'zoom', 'masonry' => true, 'colsTablet' => 2, 'colsMobile' => 1 ),
				str_replace( '{"isLink":true,"aspectRatio":"4/3"}', '{"isLink":true}', $project )
			),
		),
		'portfolio-carousel'  => array(
			__( 'Portfolio carousel', 'featherlite-blocks' ),
			array( 'portfolio', 'gallery' ),
			featherlite_blocks_pattern_heading( __( 'Recent projects', 'featherlite-blocks' ) ) . featherlite_blocks_pattern_query(
				array( 'postType' => 'fl_portfolio', 'perPage' => 8 ),
				array( 'card' => 'overlay', 'hover' => 'zoom' ),
				$project,
				array( 'flCarousel' => array( 'enabled' => true, 'perView' => 3, 'arrowsOutside' => true ) )
			),
		),
		'testimonials'        => array(
			__( 'Testimonials grid', 'featherlite-blocks' ),
			array( 'testimonials' ),
			featherlite_blocks_pattern_heading( __( 'What our clients say', 'featherlite-blocks' ) ) . '<!-- wp:featherlite/testimonials {"align":"wide","design":"card"} /-->',
		),
		'testimonial-carousel' => array(
			__( 'Testimonial carousel', 'featherlite-blocks' ),
			array( 'testimonials' ),
			'<!-- wp:group {"align":"full","className":"is-style-section-soft","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-soft" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . featherlite_blocks_pattern_heading( __( 'Kind words', 'featherlite-blocks' ) ) . '<!-- wp:featherlite/testimonials {"layout":"carousel","design":"centered","columns":1,"columnsTablet":1,"autoplay":true} /--></div>
<!-- /wp:group -->',
		),
		'mega-menu'           => array(
			__( 'Mega menu: link columns', 'featherlite-blocks' ),
			array(),
			'<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.06em"}}} -->
<h3 class="wp-block-heading has-small-font-size" style="letter-spacing:0.06em;text-transform:uppercase">' . esc_html__( 'Services', 'featherlite-blocks' ) . '</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-plain"} -->
<ul class="wp-block-list is-style-plain"><!-- wp:list-item --><li><a href="#">' . esc_html__( 'Branding', 'featherlite-blocks' ) . '</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#">' . esc_html__( 'Web design', 'featherlite-blocks' ) . '</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#">' . esc_html__( 'Photography', 'featherlite-blocks' ) . '</a></li><!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.06em"}}} -->
<h3 class="wp-block-heading has-small-font-size" style="letter-spacing:0.06em;text-transform:uppercase">' . esc_html__( 'Company', 'featherlite-blocks' ) . '</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-plain"} -->
<ul class="wp-block-list is-style-plain"><!-- wp:list-item --><li><a href="#">' . esc_html__( 'About us', 'featherlite-blocks' ) . '</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#">' . esc_html__( 'Team', 'featherlite-blocks' ) . '</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#">' . esc_html__( 'Careers', 'featherlite-blocks' ) . '</a></li><!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:group {"className":"is-style-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">' . esc_html__( 'Start a project', 'featherlite-blocks' ) . '</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>' . esc_html__( 'Tell us about your idea and we will get back within a day.', 'featherlite-blocks' ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact">' . esc_html__( 'Get in touch', 'featherlite-blocks' ) . '</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->',
		),
		'hero-slider'         => array(
			__( 'Hero: full-screen slider', 'featherlite-blocks' ),
			array( 'banner' ),
			'<!-- wp:featherlite/carousel {"perView":1,"perViewTablet":1,"perViewMobile":1,"gap":0,"effect":"fade","loop":true,"autoplay":true,"interval":6,"label":"Highlights","align":"full"} -->
<!-- wp:cover {"dimRatio":100,"overlayColor":"contrast","isUserOverlayColor":true,"minHeight":80,"minHeightUnit":"vh","flHeaderSkin":"light","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"860px"}} -->
<div class="wp-block-cover" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50);min-height:80vh"><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","fontSize":"huge"} -->
<h2 class="wp-block-heading has-text-align-center has-huge-font-size">' . esc_html__( 'Design that works', 'featherlite-blocks' ) . '</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"is-style-lead"} -->
<p class="has-text-align-center is-style-lead">' . esc_html__( 'Swap the colour for an image in each slide’s Cover settings.', 'featherlite-blocks' ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">' . esc_html__( 'Learn more', 'featherlite-blocks' ) . '</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"dimRatio":100,"overlayColor":"primary-dark","isUserOverlayColor":true,"minHeight":80,"minHeightUnit":"vh","flHeaderSkin":"light","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"860px"}} -->
<div class="wp-block-cover" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50);min-height:80vh"><span aria-hidden="true" class="wp-block-cover__background has-primary-dark-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","fontSize":"huge"} -->
<h2 class="wp-block-heading has-text-align-center has-huge-font-size">' . esc_html__( 'Built to be fast', 'featherlite-blocks' ) . '</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"is-style-lead"} -->
<p class="has-text-align-center is-style-lead">' . esc_html__( 'Every page loads only the code it uses.', 'featherlite-blocks' ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">' . esc_html__( 'Learn more', 'featherlite-blocks' ) . '</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"dimRatio":100,"overlayColor":"contrast","isUserOverlayColor":true,"minHeight":80,"minHeightUnit":"vh","flHeaderSkin":"light","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"860px"}} -->
<div class="wp-block-cover" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50);min-height:80vh"><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","fontSize":"huge"} -->
<h2 class="wp-block-heading has-text-align-center has-huge-font-size">' . esc_html__( 'Made to last', 'featherlite-blocks' ) . '</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"is-style-lead"} -->
<p class="has-text-align-center is-style-lead">' . esc_html__( 'Clean blocks that are easy to update for years.', 'featherlite-blocks' ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">' . esc_html__( 'Learn more', 'featherlite-blocks' ) . '</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
<!-- /wp:featherlite/carousel -->',
		),
		'hero-video'          => array(
			__( 'Hero: heading with a video popup', 'featherlite-blocks' ),
			array( 'banner', 'video' ),
			'<!-- wp:cover {"dimRatio":100,"overlayColor":"contrast","isUserOverlayColor":true,"minHeight":75,"minHeightUnit":"vh","align":"full","flHeaderSkin":"light","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"860px"}} -->
<div class="wp-block-cover alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40);min-height:75vh"><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":1,"fontSize":"huge"} -->
<h1 class="wp-block-heading has-text-align-center has-huge-font-size">' . esc_html__( 'See how we work', 'featherlite-blocks' ) . '</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"is-style-lead"} -->
<p class="has-text-align-center is-style-lead">' . esc_html__( 'A two-minute look behind the scenes of a project.', 'featherlite-blocks' ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:featherlite/video {"url":"https://www.youtube.com/watch?v=aqz-KE-bpKQ","mode":"popup","trigger":"button","buttonText":"Play the video"} /--></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->',
		),
		'widget-projects'     => array(
			__( 'Widget: latest projects', 'featherlite-blocks' ),
			array( 'featherlite-widgets', 'portfolio' ),
			'<!-- wp:group {"className":"fl-widget","layout":{"type":"default"}} -->
<div class="wp-block-group fl-widget"><!-- wp:heading {"level":2,"className":"fl-widget-title","fontSize":"small"} -->
<h2 class="wp-block-heading fl-widget-title has-small-font-size">' . esc_html__( 'Latest projects', 'featherlite-blocks' ) . '</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":41,"query":{"perPage":4,"pages":0,"offset":0,"postType":"fl_portfolio","order":"desc","orderBy":"date","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":2},"style":{"spacing":{"blockGap":"0.5rem"}}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","style":{"border":{"radius":"6px"}}} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->',
		),
		'list-title'          => array(
			__( 'Project list with hover images', 'featherlite-blocks' ),
			array( 'portfolio' ),
			'<!-- wp:featherlite/list-title {"postType":"fl_portfolio","align":"wide"} /-->',
		),
	);

	foreach ( $patterns as $slug => $pattern ) {
		$categories = array_merge( array( 'featherlite' ), $pattern[1] );
		foreach ( $pattern[1] as $cat ) {
			if ( ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( $cat ) ) {
				register_block_pattern_category( $cat, array( 'label' => 'featherlite-widgets' === $cat ? __( 'Sidebar and footer widgets', 'featherlite-blocks' ) : ucfirst( $cat ) ) );
			}
		}
		register_block_pattern(
			'featherlite-blocks/' . $slug,
			array(
				'title'         => $pattern[0],
				'categories'    => $categories,
				'viewportWidth' => 1400,
				'content'       => $pattern[2],
			)
		);
	}
}
