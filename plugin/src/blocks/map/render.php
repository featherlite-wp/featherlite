<?php
/**
 * Server render for featherlite/map.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_provider = 'google' === ( $attributes['provider'] ?? '' ) ? 'google' : 'osm';
$featherlite_address  = trim( (string) ( $attributes['address'] ?? '' ) );
$featherlite_zoom     = max( 3, min( 19, (int) ( $attributes['zoom'] ?? 15 ) ) );
$featherlite_lat      = isset( $attributes['lat'] ) && is_numeric( $attributes['lat'] ) ? max( -85, min( 85, (float) $attributes['lat'] ) ) : null;
$featherlite_lng      = isset( $attributes['lng'] ) && is_numeric( $attributes['lng'] ) ? max( -180, min( 180, (float) $attributes['lng'] ) ) : null;
$featherlite_src      = '';

if ( 'google' === $featherlite_provider ) {
	$featherlite_query = $featherlite_address ? $featherlite_address : ( null !== $featherlite_lat && null !== $featherlite_lng ? $featherlite_lat . ',' . $featherlite_lng : '' );
	if ( $featherlite_query ) {
		$featherlite_src = 'https://maps.google.com/maps?q=' . rawurlencode( $featherlite_query ) . '&z=' . $featherlite_zoom . '&output=embed';
	}
} elseif ( null !== $featherlite_lat && null !== $featherlite_lng ) {
	$featherlite_dlng = 360 / pow( 2, $featherlite_zoom ) * 1.2;
	$featherlite_dlat = $featherlite_dlng * cos( deg2rad( $featherlite_lat ) ) * 0.6;
	$featherlite_bbox = array_map(
		static function ( $n ) {
			return number_format( $n, 6, '.', '' );
		},
		array( $featherlite_lng - $featherlite_dlng / 2, $featherlite_lat - $featherlite_dlat / 2, $featherlite_lng + $featherlite_dlng / 2, $featherlite_lat + $featherlite_dlat / 2 )
	);
	$featherlite_src  = 'https://www.openstreetmap.org/export/embed.html?bbox=' . implode( '%2C', $featherlite_bbox ) . '&layer=mapnik&marker=' . number_format( $featherlite_lat, 6, '.', '' ) . '%2C' . number_format( $featherlite_lng, 6, '.', '' );
}

if ( ! $featherlite_src ) {
	return;
}

$featherlite_height  = max( 200, min( 900, (int) ( $attributes['height'] ?? 420 ) ) );
$featherlite_title   = $featherlite_address ? $featherlite_address : __( 'Map', 'featherlite-blocks' );
$featherlite_service = 'google' === $featherlite_provider ? 'Google Maps' : 'OpenStreetMap';

$featherlite_wrapper = get_block_wrapper_attributes(
	array(
		'class' => ! empty( $attributes['grayscale'] ) ? 'is-grayscale' : '',
		'style' => 'height:' . $featherlite_height . 'px;',
	)
);

if ( ! empty( $attributes['clickToLoad'] ) ) {
	printf(
		'<div %1$s data-src="%2$s" data-title="%3$s"><div class="wp-block-featherlite-map__consent"><p>%4$s</p><button type="button" class="wp-element-button">%5$s</button></div></div>',
		$featherlite_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput
		esc_url( $featherlite_src ),
		esc_attr( $featherlite_title ),
		/* translators: %s: map service name */
		esc_html( sprintf( __( 'This map is provided by %s. Loading it sends your IP address to them.', 'featherlite-blocks' ), $featherlite_service ) ),
		esc_html__( 'Load map', 'featherlite-blocks' )
	);
	return;
}

printf(
	'<div %1$s><iframe src="%2$s" title="%3$s" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>',
	$featherlite_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput
	esc_url( $featherlite_src ),
	esc_attr( $featherlite_title )
);
