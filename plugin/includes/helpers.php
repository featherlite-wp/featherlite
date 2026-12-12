<?php
/**
 * Shared helpers for Featherlite blocks.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Strip an SVG string down to safe drawing elements.
 *
 * @param string $svg Raw SVG markup.
 * @return string Safe SVG, or '' if nothing usable is left.
 */
function featherlite_blocks_kses_svg( $svg ) {
	if ( ! is_string( $svg ) || false === stripos( $svg, '<svg' ) ) {
		return '';
	}

	$shape = array(
		'd'                 => true,
		'fill'              => true,
		'fill-rule'         => true,
		'clip-rule'         => true,
		'fill-opacity'      => true,
		'stroke'            => true,
		'stroke-width'      => true,
		'stroke-linecap'    => true,
		'stroke-linejoin'   => true,
		'stroke-miterlimit' => true,
		'stroke-dasharray'  => true,
		'stroke-opacity'    => true,
		'opacity'           => true,
		'transform'         => true,
		'cx'                => true,
		'cy'                => true,
		'r'                 => true,
		'rx'                => true,
		'ry'                => true,
		'x'                 => true,
		'y'                 => true,
		'x1'                => true,
		'y1'                => true,
		'x2'                => true,
		'y2'                => true,
		'width'             => true,
		'height'            => true,
		'points'            => true,
		'class'             => true,
	);

	$allowed = array(
		'svg'      => array(
			'xmlns'           => true,
			'viewbox'         => true,
			'width'           => true,
			'height'          => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'class'           => true,
			'aria-hidden'     => true,
			'focusable'       => true,
			'role'            => true,
		),
		'g'        => $shape,
		'path'     => $shape,
		'circle'   => $shape,
		'ellipse'  => $shape,
		'rect'     => $shape,
		'line'     => $shape,
		'polyline' => $shape,
		'polygon'  => $shape,
		'title'    => array(),
	);

	// Drop script and style blocks with their contents, not just the tags.
	$svg  = preg_replace( '#<(script|style)\b[^>]*>.*?</\1\s*>#is', '', $svg );
	$safe = wp_kses( $svg, $allowed );
	return false === stripos( $safe, '<svg' ) ? '' : trim( $safe );
}

/**
 * Settings the editor scripts need, available as window.featherliteBlocks.
 */
function featherlite_blocks_editor_settings() {
	$settings = array(
		'iconsUrl' => FEATHERLITE_BLOCKS_URL . 'build/icons/icons.json?ver=' . FEATHERLITE_BLOCKS_VERSION,
	);
	wp_add_inline_script(
		'wp-blocks',
		'window.featherliteBlocks = ' . wp_json_encode( $settings ) . ';',
		'after'
	);
}
add_action( 'enqueue_block_editor_assets', 'featherlite_blocks_editor_settings' );

/**
 * Work out the provider and embed address of a video link.
 *
 * @param string $url    YouTube, Vimeo or direct video file URL.
 * @param array  $params Extra player parameters for the embed URL.
 * @return array{provider:string,id:string,embed:string,thumb:string,start:int}|null
 */
function featherlite_blocks_parse_video( $url, $params = array() ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return null;
	}

	$start = 0;
	if ( preg_match( '/[?&#]t=(?:(\d+)h)?(?:(\d+)m)?(\d+)s?/', $url, $t ) ) {
		$start = (int) $t[1] * 3600 + (int) $t[2] * 60 + (int) $t[3];
	}

	if ( preg_match( '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([\w-]{11})~i', $url, $m ) ) {
		$query = array_merge( array( 'rel' => 0 ), $start ? array( 'start' => $start ) : array(), $params );
		return array(
			'provider' => 'youtube',
			'id'       => $m[1],
			'embed'    => add_query_arg( $query, 'https://www.youtube-nocookie.com/embed/' . $m[1] ),
			'thumb'    => 'https://i.ytimg.com/vi/' . $m[1] . '/hqdefault.jpg',
			'start'    => $start,
		);
	}

	if ( preg_match( '~vimeo\.com/(?:video/|channels/[\w-]+/|groups/[\w-]+/videos/)?(\d+)(?:/(\w+))?~i', $url, $m ) ) {
		$query = array_merge( array( 'dnt' => 1 ), empty( $m[2] ) ? array() : array( 'h' => $m[2] ), $params );
		$embed = add_query_arg( $query, 'https://player.vimeo.com/video/' . $m[1] );
		if ( $start ) {
			$embed .= '#t=' . $start . 's';
		}
		return array(
			'provider' => 'vimeo',
			'id'       => $m[1],
			'embed'    => $embed,
			'thumb'    => '',
			'start'    => $start,
		);
	}

	if ( preg_match( '~\.(mp4|webm|ogv|mov)(\?.*)?$~i', $url ) ) {
		return array(
			'provider' => 'file',
			'id'       => '',
			'embed'    => esc_url_raw( $url ),
			'thumb'    => '',
			'start'    => $start,
		);
	}

	return null;
}
