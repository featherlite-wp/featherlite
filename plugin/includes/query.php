<?php
/**
 * Query Loop add-ons: load more / infinite scroll, category filter,
 * related posts, card styles, hover effects, masonry and columns per device.
 *
 * Settings live in one `flQuery` attribute on core/query and reach the
 * post template through block context. Filters and "load more" are plain
 * links that work without JavaScript; query.js swaps the results in place.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register query assets.
 */
function featherlite_blocks_query_register_assets() {
	wp_register_style( 'featherlite-query', FEATHERLITE_BLOCKS_URL . 'assets/css/query.css', array(), FEATHERLITE_BLOCKS_VERSION );
	wp_style_add_data( 'featherlite-query', 'path', FEATHERLITE_BLOCKS_DIR . 'assets/css/query.css' );
	if ( function_exists( 'wp_register_script_module' ) ) {
		wp_register_script_module( 'featherlite-query', FEATHERLITE_BLOCKS_URL . 'assets/js/query.js', array(), FEATHERLITE_BLOCKS_VERSION );
	}
}
add_action( 'init', 'featherlite_blocks_query_register_assets', 5 );

/**
 * Card styles also preview in the editor canvas.
 */
function featherlite_blocks_query_editor_style() {
	if ( is_admin() ) {
		wp_enqueue_style( 'featherlite-query' );
	}
}
add_action( 'enqueue_block_assets', 'featherlite_blocks_query_editor_style' );

/**
 * Attribute and context wiring.
 *
 * @param array  $args Block type args.
 * @param string $name Block name.
 * @return array
 */
function featherlite_blocks_query_block_args( $args, $name ) {
	if ( 'core/query' === $name ) {
		$args['attributes']['flQuery']             = array( 'type' => 'object' );
		$args['provides_context']                  = (array) ( $args['provides_context'] ?? array() );
		$args['provides_context']['featherlite/query'] = 'flQuery';
	} elseif ( 'core/post-template' === $name ) {
		$args['uses_context']   = (array) ( $args['uses_context'] ?? array() );
		$args['uses_context'][] = 'featherlite/query';
	}
	return $args;
}
add_filter( 'register_block_type_args', 'featherlite_blocks_query_block_args', 10, 2 );

/**
 * URL parameter that carries the chosen filter term.
 *
 * @param int|string $query_id Query block ID.
 * @return string
 */
function featherlite_blocks_query_filter_param( $query_id ) {
	return 'fl-filter-' . (int) $query_id;
}

/**
 * The taxonomy used by the filter and related posts.
 *
 * @param array  $fl        Featherlite query settings.
 * @param string $post_type Post type of the query.
 * @return string Taxonomy name, or '' if none.
 */
function featherlite_blocks_query_taxonomy( $fl, $post_type ) {
	$tax = isset( $fl['filterTax'] ) ? sanitize_key( $fl['filterTax'] ) : '';
	if ( $tax && taxonomy_exists( $tax ) && is_object_in_taxonomy( $post_type, $tax ) ) {
		return $tax;
	}
	$defaults = array(
		'post'         => 'category',
		'fl_portfolio' => 'fl_portfolio_category',
	);
	if ( isset( $defaults[ $post_type ] ) ) {
		return $defaults[ $post_type ];
	}
	foreach ( get_object_taxonomies( $post_type, 'objects' ) as $t ) {
		if ( $t->hierarchical && $t->public ) {
			return $t->name;
		}
	}
	return '';
}

/**
 * Apply the filter and related-posts settings to the query.
 *
 * @param array    $query Query vars.
 * @param WP_Block $block Post template block.
 * @return array
 */
function featherlite_blocks_query_vars( $query, $block ) {
	$fl = $block->context['featherlite/query'] ?? null;
	if ( ! is_array( $fl ) ) {
		return $query;
	}
	$post_type = is_array( $query['post_type'] ?? '' ) ? reset( $query['post_type'] ) : ( $query['post_type'] ?? 'post' );
	$tax       = featherlite_blocks_query_taxonomy( $fl, (string) $post_type );

	// Related: posts sharing a term with the post being viewed.
	if ( ! empty( $fl['related'] ) && is_singular() ) {
		$current               = get_queried_object_id();
		$query['post__not_in'] = array_merge( (array) ( $query['post__not_in'] ?? array() ), array( $current ) );
		$related_tax           = featherlite_blocks_query_taxonomy( $fl, get_post_type( $current ) );
		$terms                 = $related_tax ? wp_get_post_terms( $current, $related_tax, array( 'fields' => 'ids' ) ) : array();
		if ( $terms && ! is_wp_error( $terms ) ) {
			$query['tax_query']   = (array) ( $query['tax_query'] ?? array() ); // phpcs:ignore WordPress.DB.SlowDBQuery
			$query['tax_query'][] = array(
				'taxonomy' => $related_tax,
				'terms'    => $terms,
			);
		}
		$query['ignore_sticky_posts'] = true;
	}

	// Filter: only the chosen term.
	$param = featherlite_blocks_query_filter_param( $block->context['queryId'] ?? 0 );
	if ( ! empty( $fl['filter'] ) && $tax && ! empty( $_GET[ $param ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- public, read-only filter.
		$slug = sanitize_title( wp_unslash( $_GET[ $param ] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( term_exists( $slug, $tax ) ) {
			$query['tax_query']   = (array) ( $query['tax_query'] ?? array() ); // phpcs:ignore WordPress.DB.SlowDBQuery
			$query['tax_query'][] = array(
				'taxonomy' => $tax,
				'field'    => 'slug',
				'terms'    => $slug,
			);
		}
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'featherlite_blocks_query_vars', 10, 2 );

/**
 * Filter links shown above the posts.
 *
 * @param array $fl    Featherlite query settings.
 * @param array $block Parsed core/query block.
 * @return string
 */
function featherlite_blocks_query_filter_nav( $fl, $block ) {
	$attrs     = $block['attrs'] ?? array();
	$query     = $attrs['query'] ?? array();
	$post_type = $query['postType'] ?? 'post';
	$tax       = featherlite_blocks_query_taxonomy( $fl, $post_type );
	if ( ! $tax ) {
		return '';
	}

	$args = array(
		'taxonomy'   => $tax,
		'hide_empty' => true,
		'orderby'    => 'name',
	);
	// A query limited to some terms only offers those.
	if ( ! empty( $query['taxQuery'][ $tax ] ) ) {
		$args['include'] = array_map( 'intval', (array) $query['taxQuery'][ $tax ] );
	}
	$terms = get_terms( $args );
	if ( is_wp_error( $terms ) || count( $terms ) < 2 ) {
		return '';
	}

	$param   = featherlite_blocks_query_filter_param( $attrs['queryId'] ?? 0 );
	$page    = 'query-' . (int) ( $attrs['queryId'] ?? 0 ) . '-page';
	$current = isset( $_GET[ $param ] ) ? sanitize_title( wp_unslash( $_GET[ $param ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$base    = remove_query_arg( array( $param, $page, 'paged' ) );
	$style   = in_array( $fl['filterStyle'] ?? '', array( 'underline', 'pills' ), true ) ? $fl['filterStyle'] : 'buttons';
	$all     = trim( (string) ( $fl['filterAll'] ?? '' ) ) ? $fl['filterAll'] : __( 'All', 'featherlite-blocks' );

	$items = sprintf(
		'<li><a href="%1$s" data-fl-term=""%2$s>%3$s</a></li>',
		esc_url( $base ),
		'' === $current ? ' aria-current="true"' : '',
		esc_html( $all )
	);
	foreach ( $terms as $term ) {
		$items .= sprintf(
			'<li><a href="%1$s" data-fl-term="%2$s"%3$s>%4$s</a></li>',
			esc_url( add_query_arg( $param, $term->slug, $base ) ),
			esc_attr( $term->slug ),
			$current === $term->slug ? ' aria-current="true"' : '',
			esc_html( $term->name )
		);
	}

	return sprintf(
		'<nav class="fl-query-filter is-style-%1$s" aria-label="%2$s"><ul>%3$s</ul></nav>',
		esc_attr( $style ),
		esc_attr__( 'Filter', 'featherlite-blocks' ),
		$items
	);
}

/**
 * Columns of the query's post template, from its grid layout.
 *
 * @param array $block Parsed core/query block.
 * @return int
 */
function featherlite_blocks_query_columns( $block ) {
	foreach ( $block['innerBlocks'] ?? array() as $inner ) {
		if ( 'core/post-template' === $inner['blockName'] ) {
			$layout = $inner['attrs']['layout'] ?? array();
			return 'grid' === ( $layout['type'] ?? '' ) ? (int) ( $layout['columnCount'] ?? 3 ) : 1;
		}
		$found = featherlite_blocks_query_columns( $inner );
		if ( $found ) {
			return $found;
		}
	}
	return 0;
}

/**
 * Aspect ratio of the Featured Image block inside the post template.
 *
 * @param array $block Parsed block.
 * @return string Ratio such as "4/3", or ''.
 */
function featherlite_blocks_query_image_ratio( $block ) {
	foreach ( $block['innerBlocks'] ?? array() as $inner ) {
		if ( 'core/post-featured-image' === $inner['blockName'] ) {
			$ratio = (string) ( $inner['attrs']['aspectRatio'] ?? '' );
			return preg_match( '#^\d+(\.\d+)?/\d+(\.\d+)?$#', $ratio ) ? $ratio : '';
		}
		$found = featherlite_blocks_query_image_ratio( $inner );
		if ( $found ) {
			return $found;
		}
	}
	return '';
}

/**
 * Apply the add-ons to the rendered query.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function featherlite_blocks_render_query( $html, $block ) {
	static $index = 0;
	$fl = $block['attrs']['flQuery'] ?? null;
	if ( ! is_array( $fl ) || ! $fl ) {
		return $html;
	}
	++$index;

	$classes = array( 'fl-query' );
	$style   = '';
	$card    = $fl['card'] ?? '';
	if ( in_array( $card, array( 'card', 'overlay', 'overlay-hover', 'list' ), true ) ) {
		$classes[] = 'fl-cards--' . $card;
		// Overlay cards take the shape of their image.
		$ratio = 0 === strpos( $card, 'overlay' ) ? featherlite_blocks_query_image_ratio( $block ) : '';
		if ( $ratio ) {
			$classes[] = 'has-fl-card-ratio';
			$style    .= '--fl-card-ratio:' . $ratio . ';';
		}
	}
	if ( in_array( $fl['hover'] ?? '', array( 'zoom', 'lift', 'grayscale' ), true ) ) {
		$classes[] = 'fl-query-hover-' . $fl['hover'];
	}

	$carousel = ! empty( $block['attrs']['flCarousel']['enabled'] );
	$cols     = featherlite_blocks_query_columns( $block );
	if ( ! $carousel && $cols > 1 && ( ! empty( $fl['masonry'] ) || ! empty( $fl['colsTablet'] ) || ! empty( $fl['colsMobile'] ) ) ) {
		$classes[] = ! empty( $fl['masonry'] ) ? 'fl-query--masonry' : 'fl-query--cols';
		$style    .= '--fl-cols-d:' . $cols . ';--fl-cols-t:' . featherlite_blocks_ext_clamp( $fl['colsTablet'] ?? min( 2, $cols ), 1, 6, 2 ) . ';--fl-cols-m:' . featherlite_blocks_ext_clamp( $fl['colsMobile'] ?? 1, 1, 4, 1 ) . ';';
	}

	$load_more = in_array( $fl['loadMore'] ?? '', array( 'button', 'scroll' ), true ) && ! $carousel ? $fl['loadMore'] : '';
	$filter    = ! empty( $fl['filter'] ) && ! $carousel && empty( $block['attrs']['query']['inherit'] );
	$needs_js  = $load_more || $filter;

	wp_enqueue_style( 'featherlite-query' );
	if ( $needs_js && function_exists( 'wp_enqueue_script_module' ) ) {
		wp_enqueue_script_module( 'featherlite-query' );
	}

	$p = new WP_HTML_Tag_Processor( $html );
	if ( ! $p->next_tag() ) {
		return $html;
	}
	foreach ( $classes as $class ) {
		$p->add_class( $class );
	}
	if ( $style ) {
		featherlite_blocks_append_style( $p, $style );
	}
	if ( $needs_js ) {
		$p->set_attribute( 'data-fl-query', (string) $index );
		$p->set_attribute(
			'data-fl-query-config',
			wp_json_encode(
				array(
					'loadMore' => $load_more,
					'label'    => trim( (string) ( $fl['loadMoreLabel'] ?? '' ) ) ? $fl['loadMoreLabel'] : __( 'Load more', 'featherlite-blocks' ),
					'loading'  => __( 'Loading…', 'featherlite-blocks' ),
					/* translators: %d: number of items */
					'loaded'   => __( '%d more items loaded', 'featherlite-blocks' ),
					/* translators: %d: number of items */
					'results'  => __( '%d items shown', 'featherlite-blocks' ),
				)
			)
		);
		if ( $load_more ) {
			$p->add_class( 'has-fl-load-more' );
		}
	}
	$html = $p->get_updated_html();

	if ( $filter ) {
		$nav = featherlite_blocks_query_filter_nav( $fl, $block );
		if ( $nav ) {
			$html = preg_replace( '/^(\s*<[^>]+>)/', '$1' . $nav, $html, 1 );
		}
	}
	return $html;
}
add_filter( 'render_block_core/query', 'featherlite_blocks_render_query', 9, 2 );
