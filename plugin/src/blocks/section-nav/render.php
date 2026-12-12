<?php
/**
 * Server render for featherlite/section-nav.
 *
 * @package FeatherliteBlocks
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'featherlite_blocks_section_nav_heading' ) ) {
	/**
	 * Text of the first heading inside some blocks, from their saved markup.
	 *
	 * @param array $blocks Parsed blocks.
	 * @return string
	 */
	function featherlite_blocks_section_nav_heading( $blocks ) {
		foreach ( $blocks as $b ) {
			if ( 'core/heading' === $b['blockName'] ) {
				return trim( wp_strip_all_tags( (string) $b['innerHTML'] ) );
			}
			$found = featherlite_blocks_section_nav_heading( $b['innerBlocks'] ?? array() );
			if ( '' !== $found ) {
				return $found;
			}
		}
		return '';
	}
}

if ( ! function_exists( 'featherlite_blocks_section_nav_collect' ) ) {
	/**
	 * Sections with an anchor, in page order.
	 *
	 * @param array $blocks Parsed blocks.
	 * @param array $found  Collected items.
	 * @return array
	 */
	function featherlite_blocks_section_nav_collect( $blocks, $found = array() ) {
		$sections = array( 'core/group', 'core/cover', 'core/columns', 'core/media-text', 'featherlite/tabs' );
		foreach ( $blocks as $b ) {
			if ( in_array( $b['blockName'], $sections, true ) && ! empty( $b['innerHTML'] ) ) {
				$p = new WP_HTML_Tag_Processor( $b['innerHTML'] );
				$id = $p->next_tag() ? (string) $p->get_attribute( 'id' ) : '';
				if ( '' !== $id ) {
					$label = trim( (string) ( $b['attrs']['metadata']['name'] ?? '' ) );
					if ( '' === $label ) {
						$label = featherlite_blocks_section_nav_heading( $b['innerBlocks'] ?? array() );
					}
					if ( '' === $label ) {
						$label = ucwords( str_replace( array( '-', '_' ), ' ', $id ) );
					}
					$found[] = array(
						'label'  => $label,
						'anchor' => $id,
					);
					continue;
				}
			}
			if ( ! empty( $b['innerBlocks'] ) ) {
				$found = featherlite_blocks_section_nav_collect( $b['innerBlocks'], $found );
			}
		}
		return $found;
	}
}

$fl_items = array();
if ( 'manual' === ( $attributes['source'] ?? 'auto' ) ) {
	foreach ( (array) ( $attributes['items'] ?? array() ) as $fl_item ) {
		$fl_anchor = sanitize_title( (string) ( $fl_item['anchor'] ?? '' ) );
		$fl_label  = trim( wp_strip_all_tags( (string) ( $fl_item['label'] ?? '' ) ) );
		if ( $fl_anchor && $fl_label ) {
			$fl_items[] = array(
				'label'  => $fl_label,
				'anchor' => $fl_anchor,
			);
		}
	}
} else {
	$fl_post_id = (int) ( $block->context['postId'] ?? 0 );
	if ( ! $fl_post_id ) {
		$fl_post_id = is_singular() ? get_queried_object_id() : (int) get_the_ID();
	}
	$fl_post = $fl_post_id ? get_post( $fl_post_id ) : null;
	if ( $fl_post ) {
		$fl_items = featherlite_blocks_section_nav_collect( parse_blocks( $fl_post->post_content ) );
	}
}

if ( ! $fl_items ) {
	return;
}

$fl_display = 'dots' === ( $attributes['display'] ?? '' ) ? 'dots' : 'bar';
$fl_links   = '';
foreach ( $fl_items as $fl_item ) {
	$fl_links .= sprintf(
		'<li><a href="#%1$s"><span class="fl-section-nav__label">%2$s</span></a></li>',
		esc_attr( $fl_item['anchor'] ),
		esc_html( $fl_item['label'] )
	);
}

$fl_name = trim( (string) ( $attributes['label'] ?? '' ) );

printf(
	'<nav %1$s aria-label="%2$s"><ul class="fl-section-nav__list">%3$s</ul></nav>',
	get_block_wrapper_attributes( array( 'class' => 'is-display-' . $fl_display . ( 'dots' === $fl_display ? ' is-side-' . ( 'left' === ( $attributes['side'] ?? '' ) ? 'left' : 'right' ) : '' ) ) ), // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	esc_attr( $fl_name ? $fl_name : __( 'On this page', 'featherlite-blocks' ) ),
	$fl_links // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
