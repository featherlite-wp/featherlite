<?php
/**
 * Server render for featherlite/map.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$fl_provider = 'google' === ( $attributes['provider'] ?? '' ) ? 'google' : 'osm';
$fl_address  = trim( (string) ( $attributes['address'] ?? '' ) );
$fl_zoom     = max( 3, min( 19, (int) ( $attributes['zoom'] ?? 15 ) ) );
$fl_lat      = isset( $attributes['lat'] ) && is_numeric( $attributes['lat'] ) ? max( -85, min( 85, (float) $attributes['lat'] ) ) : null;
$fl_lng      = isset( $attributes['lng'] ) && is_numeric( $attributes['lng'] ) ? max( -180, min( 180, (float) $attributes['lng'] ) ) : null;
$fl_src      = '';

if ( 'google' === $fl_provider ) {
	$fl_query = $fl_address ? $fl_address : ( null !== $fl_lat && null !== $fl_lng ? $fl_lat . ',' . $fl_lng : '' );
	if ( $fl_query ) {
		$fl_src = 'https://maps.google.com/maps?q=' . rawurlencode( $fl_query ) . '&z=' . $fl_zoom . '&output=embed';
	}
} elseif ( null !== $fl_lat && null !== $fl_lng ) {
	$fl_dlng = 360 / pow( 2, $fl_zoom ) * 1.2;
	$fl_dlat = $fl_dlng * cos( deg2rad( $fl_lat ) ) * 0.6;
	$fl_bbox = array_map(
		static function ( $n ) {
			return number_format( $n, 6, '.', '' );
		},
		array( $fl_lng - $fl_dlng / 2, $fl_lat - $fl_dlat / 2, $fl_lng + $fl_dlng / 2, $fl_lat + $fl_dlat / 2 )
	);
	$fl_src  = 'https://www.openstreetmap.org/export/embed.html?bbox=' . implode( '%2C', $fl_bbox ) . '&layer=mapnik&marker=' . number_format( $fl_lat, 6, '.', '' ) . '%2C' . number_format( $fl_lng, 6, '.', '' );
}

if ( ! $fl_src ) {
	return;
}

$fl_height  = max( 200, min( 900, (int) ( $attributes['height'] ?? 420 ) ) );
$fl_title   = $fl_address ? $fl_address : __( 'Map', 'featherlite-blocks' );
$fl_service = 'google' === $fl_provider ? 'Google Maps' : 'OpenStreetMap';

$fl_wrapper = get_block_wrapper_attributes(
	array(
		'class' => ! empty( $attributes['grayscale'] ) ? 'is-grayscale' : '',
		'style' => 'height:' . $fl_height . 'px;',
	)
);

if ( ! empty( $attributes['clickToLoad'] ) ) {
	printf(
		'<div %1$s data-src="%2$s" data-title="%3$s"><div class="wp-block-featherlite-map__consent"><p>%4$s</p><button type="button" class="wp-element-button">%5$s</button></div></div>',
		$fl_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput
		esc_url( $fl_src ),
		esc_attr( $fl_title ),
		/* translators: %s: map service name */
		esc_html( sprintf( __( 'This map is provided by %s. Loading it sends your IP address to them.', 'featherlite-blocks' ), $fl_service ) ),
		esc_html__( 'Load map', 'featherlite-blocks' )
	);
	return;
}

printf(
	'<div %1$s><iframe src="%2$s" title="%3$s" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>',
	$fl_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput
	esc_url( $fl_src ),
	esc_attr( $fl_title )
);
