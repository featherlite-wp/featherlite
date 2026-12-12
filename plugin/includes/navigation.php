<?php
/**
 * Navigation: mobile menu panel options, the Mega Menu block inside
 * Navigation (it renders its own <li>, so core does not wrap it), and structured data for core Breadcrumbs.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the navigation stylesheet.
 */
function featherlite_blocks_nav_register_assets() {
	wp_register_style( 'featherlite-nav', FEATHERLITE_BLOCKS_URL . 'assets/css/nav.css', array(), FEATHERLITE_BLOCKS_VERSION );
	wp_style_add_data( 'featherlite-nav', 'path', FEATHERLITE_BLOCKS_DIR . 'assets/css/nav.css' );
}
add_action( 'init', 'featherlite_blocks_nav_register_assets', 5 );

/**
 * Navigation: the flNav attribute and the Mega Menu as an allowed child.
 *
 * @param array  $args Block type args.
 * @param string $name Block name.
 * @return array
 */
function featherlite_blocks_nav_block_args( $args, $name ) {
	if ( 'core/navigation' === $name ) {
		$args['attributes']['flNav'] = array( 'type' => 'object' );
		if ( isset( $args['allowed_blocks'] ) && is_array( $args['allowed_blocks'] ) ) {
			$args['allowed_blocks'][] = 'featherlite/mega-menu';
		}
	}
	return $args;
}
add_filter( 'register_block_type_args', 'featherlite_blocks_nav_block_args', 10, 2 );

/**
 * Mobile menu panel: classes and width.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function featherlite_blocks_nav_render( $html, $block ) {
	$n     = $block['attrs']['flNav'] ?? null;
	$panel = is_array( $n ) && in_array( $n['panel'] ?? '', array( 'right', 'left', 'top' ), true ) ? $n['panel'] : '';
	if ( ! $panel ) {
		return $html;
	}
	wp_enqueue_style( 'featherlite-nav' );
	$p = new WP_HTML_Tag_Processor( $html );
	if ( $p->next_tag( 'nav' ) ) {
		$p->add_class( 'fl-nav-panel' );
		$p->add_class( 'fl-nav-panel--' . $panel );
		if ( 'top' !== $panel ) {
			featherlite_blocks_append_style( $p, '--fl-nav-panel-width:' . featherlite_blocks_ext_clamp( $n['width'] ?? 380, 260, 720, 380 ) . 'px;' );
		}
	}
	return $p->get_updated_html();
}
add_filter( 'render_block_core/navigation', 'featherlite_blocks_nav_render', 10, 2 );

/**
 * Breadcrumbs: add schema.org BreadcrumbList data, unless an SEO plugin
 * already prints its own.
 *
 * @param string $html Rendered block.
 * @return string
 */
function featherlite_blocks_breadcrumbs_schema( $html ) {
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || '' === trim( $html ) ) {
		return $html;
	}
	$items = array();
	if ( preg_match_all( '#<li[^>]*>(.*?)</li>#s', $html, $m ) ) {
		foreach ( $m[1] as $li ) {
			$name = trim( html_entity_decode( wp_strip_all_tags( $li ), ENT_QUOTES, 'UTF-8' ) );
			if ( '' === $name ) {
				continue;
			}
			$item = array(
				'@type'    => 'ListItem',
				'position' => count( $items ) + 1,
				'name'     => $name,
			);
			// The current page (last item, no link) needs no URL.
			if ( preg_match( '#href="([^"]+)"#', $li, $href ) ) {
				$item['item'] = esc_url_raw( html_entity_decode( $href[1], ENT_QUOTES, 'UTF-8' ) );
			}
			$items[] = $item;
		}
	}
	if ( count( $items ) < 2 ) {
		return $html;
	}
	$data = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $items,
	);
	return $html . '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>';
}
add_filter( 'render_block_core/breadcrumbs', 'featherlite_blocks_breadcrumbs_schema' );
