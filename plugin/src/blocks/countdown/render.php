<?php
/**
 * Server render for featherlite/countdown.
 *
 * The date is read in the site's time zone and passed to the browser as a
 * UTC timestamp, so every visitor counts down to the same moment.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_date = (string) ( $attributes['date'] ?? '' );
if ( '' === $featherlite_date ) {
	return;
}

try {
	// Ignore any offset the picker added; the date means site-local time.
	$featherlite_local = preg_replace( '/(Z|[+-]\d{2}:?\d{2})$/', '', $featherlite_date );
	$featherlite_end   = ( new DateTimeImmutable( $featherlite_local, wp_timezone() ) )->getTimestamp();
} catch ( Exception $e ) {
	return;
}

$featherlite_units = array(
	'd' => array( 'showDays', 86400, __( 'Days', 'featherlite-blocks' ) ),
	'h' => array( 'showHours', 3600, __( 'Hours', 'featherlite-blocks' ) ),
	'm' => array( 'showMinutes', 60, __( 'Minutes', 'featherlite-blocks' ) ),
	's' => array( 'showSeconds', 1, __( 'Seconds', 'featherlite-blocks' ) ),
);

$featherlite_left    = max( 0, $featherlite_end - time() );
$featherlite_message = trim( (string) ( $attributes['expiredMessage'] ?? '' ) );
$featherlite_justify = in_array( $attributes['justify'] ?? 'left', array( 'left', 'center', 'right' ), true ) ? $attributes['justify'] : 'left';
$featherlite_classes = array( 'is-justify-' . $featherlite_justify );
if ( ! empty( $attributes['boxed'] ) ) {
	$featherlite_classes[] = 'is-boxed';
}

$featherlite_html = '';
$featherlite_done = $featherlite_message && $featherlite_end <= time();
foreach ( $featherlite_done ? array() : $featherlite_units as $featherlite_unit => $featherlite_def ) {
	if ( empty( $attributes[ $featherlite_def[0] ] ) ) {
		continue;
	}
	$featherlite_num   = (int) floor( $featherlite_left / $featherlite_def[1] );
	$featherlite_left %= $featherlite_def[1];
	$featherlite_html .= sprintf(
		'<div class="wp-block-featherlite-countdown__unit"><span class="wp-block-featherlite-countdown__number" data-unit="%1$s">%2$s</span>%3$s</div>',
		esc_attr( $featherlite_unit ),
		esc_html( str_pad( (string) $featherlite_num, 2, '0', STR_PAD_LEFT ) ),
		! empty( $attributes['showLabels'] ) ? '<span class="wp-block-featherlite-countdown__label">' . esc_html( $featherlite_def[2] ) . '</span>' : ''
	);
}

$featherlite_wrapper = get_block_wrapper_attributes(
	array(
		'class'    => implode( ' ', $featherlite_classes ),
		'role'     => 'timer',
		'data-end' => (string) ( $featherlite_end * 1000 ),
	)
);

printf(
	'<div %1$s>%2$s%3$s</div>',
	$featherlite_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput
	$featherlite_html, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	$featherlite_message ? '<p class="wp-block-featherlite-countdown__message"' . ( $featherlite_end > time() ? ' hidden' : '' ) . '>' . esc_html( $featherlite_message ) . '</p>' : ''
);
