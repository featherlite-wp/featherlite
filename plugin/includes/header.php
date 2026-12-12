<?php
/**
 * Header behaviour: sticky / shrink / show on scroll up, and how the header
 * looks over a hero ("Transparent header" page template).
 *
 * Settings live in a `flHeader` attribute on the Group whose HTML element is
 * <header> (the site header inside the header template part), so they are
 * set once for the whole site.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the header assets.
 */
function featherlite_blocks_header_register_assets() {
	wp_register_style( 'featherlite-header', FEATHERLITE_BLOCKS_URL . 'assets/css/header.css', array(), FEATHERLITE_BLOCKS_VERSION );
	wp_style_add_data( 'featherlite-header', 'path', FEATHERLITE_BLOCKS_DIR . 'assets/css/header.css' );
	if ( function_exists( 'wp_register_script_module' ) ) {
		wp_register_script_module( 'featherlite-header', FEATHERLITE_BLOCKS_URL . 'assets/js/header.js', array(), FEATHERLITE_BLOCKS_VERSION );
	}
}
add_action( 'init', 'featherlite_blocks_header_register_assets', 5 );

/**
 * Attribute on core/group.
 *
 * @param array  $args Block type args.
 * @param string $name Block name.
 * @return array
 */
function featherlite_blocks_header_attribute( $args, $name ) {
	if ( 'core/group' === $name ) {
		$args['attributes']['flHeader'] = array( 'type' => 'object' );
	}
	// Header colour while this section is under a sticky header.
	if ( in_array( $name, array( 'core/group', 'core/cover' ), true ) ) {
		$args['attributes']['flHeaderSkin'] = array( 'type' => 'string' );
	}
	return $args;
}
add_filter( 'register_block_type_args', 'featherlite_blocks_header_attribute', 10, 2 );

/**
 * Extra logos and the logo link, remembered while the header renders:
 * light (transparent header), sticky (once scrolled), mobile, link.
 *
 * @param array|null $set Logos to remember, or null to read.
 * @return array
 */
function featherlite_blocks_header_light_logo( $set = null ) {
	static $logo = array();
	if ( null !== $set ) {
		$logo = $set;
	}
	return $logo;
}

/**
 * Before the header renders: remember a custom light logo for the Site
 * Logo block inside it.
 *
 * @param string|null $pre   Short-circuit value.
 * @param array       $block Parsed block.
 * @return string|null
 */
function featherlite_blocks_header_pre_render( $pre, $block ) {
	if ( 'core/group' === $block['blockName'] && 'header' === ( $block['attrs']['tagName'] ?? '' ) ) {
		$h     = is_array( $block['attrs']['flHeader'] ?? null ) ? $block['attrs']['flHeader'] : array();
		$logos = array();
		if ( 'custom' === ( $h['overlayLogo'] ?? '' ) && ! empty( $h['lightLogo'] ) ) {
			$logos['light'] = (int) $h['lightLogo'];
		}
		foreach ( array( 'sticky', 'mobile' ) as $kind ) {
			if ( ! empty( $h[ $kind . 'Logo' ] ) ) {
				$logos[ $kind ] = (int) $h[ $kind . 'Logo' ];
			}
		}
		if ( ! empty( $h['logoLink'] ) ) {
			$logos['link'] = (string) $h['logoLink'];
		}
		featherlite_blocks_header_light_logo( $logos );
	}
	return $pre;
}
add_filter( 'pre_render_block', 'featherlite_blocks_header_pre_render', 10, 2 );

/**
 * Site Logo in the header: add the light, sticky and mobile versions, and
 * the custom link.
 *
 * @param string $html  Rendered block.
 * @return string
 */
function featherlite_blocks_header_site_logo( $html ) {
	$logos = featherlite_blocks_header_light_logo();
	if ( ! $logos || false === strpos( $html, '<img' ) ) {
		return $html;
	}
	$p = new WP_HTML_Tag_Processor( $html );
	if ( ! empty( $logos['link'] ) && $p->next_tag( 'a' ) ) {
		$p->set_attribute( 'href', esc_url( $logos['link'] ) );
	}
	if ( ! $p->next_tag( 'img' ) ) {
		return $p->get_updated_html();
	}
	$width = $p->get_attribute( 'width' );
	$p->add_class( 'fl-logo-default' );
	$extra = '';
	foreach ( array( 'light', 'sticky', 'mobile' ) as $kind ) {
		if ( empty( $logos[ $kind ] ) ) {
			continue;
		}
		$extra .= wp_get_attachment_image(
			$logos[ $kind ],
			'medium',
			false,
			array(
				'class'   => 'fl-logo-' . $kind,
				'alt'     => '',
				'loading' => 'eager',
				'style'   => $width ? 'width:' . (int) $width . 'px;height:auto' : '',
			)
		);
	}
	$classes = array_map( static fn( $k ) => 'has-fl-logo-' . $k, array_intersect( array( 'light', 'sticky', 'mobile' ), array_keys( $logos ) ) );
	$html    = $p->get_updated_html();
	if ( $classes ) {
		$q = new WP_HTML_Tag_Processor( $html );
		if ( $q->next_tag() ) {
			foreach ( $classes as $c ) {
				$q->add_class( $c );
			}
		}
		$html = $q->get_updated_html();
	}
	return $extra ? preg_replace( '#(<img[^>]*fl-logo-default[^>]*>)#', '$1' . $extra, $html, 1 ) : $html;
}
add_filter( 'render_block_core/site-logo', 'featherlite_blocks_header_site_logo' );

/**
 * Apply the settings to the header group.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function featherlite_blocks_header_render( $html, $block ) {
	if ( 'header' !== ( $block['attrs']['tagName'] ?? '' ) ) {
		return featherlite_blocks_header_skin( $html, $block );
	}
	featherlite_blocks_header_light_logo( array() );

	$h = $block['attrs']['flHeader'] ?? null;
	if ( ! is_array( $h ) || ! $h ) {
		return $html;
	}

	$mode    = in_array( $h['sticky'] ?? '', array( 'sticky', 'shrink', 'reveal' ), true ) ? $h['sticky'] : '';
	$classes = array( 'fl-header' );
	if ( $mode ) {
		$classes[] = 'fl-header--sticky';
		if ( 'sticky' !== $mode ) {
			$classes[] = 'fl-header--' . $mode;
		}
	}
	$classes[] = 'dark' === ( $h['overlayText'] ?? '' ) ? 'is-overlay-dark' : 'is-overlay-light';
	if ( 'white' === ( $h['overlayLogo'] ?? '' ) ) {
		$classes[] = 'has-white-logo';
	}

	wp_enqueue_style( 'featherlite-header' );
	if ( $mode && function_exists( 'wp_enqueue_script_module' ) ) {
		wp_enqueue_script_module( 'featherlite-header' );
	}

	$p = new WP_HTML_Tag_Processor( $html );
	if ( $p->next_tag() ) {
		foreach ( $classes as $class ) {
			$p->add_class( $class );
		}
	}
	return $p->get_updated_html();
}
add_filter( 'render_block_core/group', 'featherlite_blocks_header_render', 10, 2 );

/**
 * The "Transparent header" template marks its header template part with
 * fl-header-overlay; it needs the header stylesheet.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function featherlite_blocks_header_template_part( $html, $block ) {
	if ( false !== strpos( (string) ( $block['attrs']['className'] ?? '' ), 'fl-header-overlay' ) ) {
		wp_enqueue_style( 'featherlite-header' );
		if ( function_exists( 'wp_enqueue_script_module' ) ) {
			wp_enqueue_script_module( 'featherlite-header' );
		}
	}
	return $html;
}
add_filter( 'render_block_core/template-part', 'featherlite_blocks_header_template_part', 10, 2 );

/**
 * Sections that set the header colour: a data attribute read by header.js.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function featherlite_blocks_header_skin( $html, $block ) {
	$skin = $block['attrs']['flHeaderSkin'] ?? '';
	if ( ! in_array( $skin, array( 'light', 'dark' ), true ) ) {
		return $html;
	}
	$p = new WP_HTML_Tag_Processor( $html );
	if ( $p->next_tag() ) {
		$p->set_attribute( 'data-fl-header-skin', $skin );
	}
	return $p->get_updated_html();
}
add_filter( 'render_block_core/cover', 'featherlite_blocks_header_skin', 10, 2 );
