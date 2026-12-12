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

$fl_date = (string) ( $attributes['date'] ?? '' );
if ( '' === $fl_date ) {
	return;
}

try {
	// Ignore any offset the picker added; the date means site-local time.
	$fl_local = preg_replace( '/(Z|[+-]\d{2}:?\d{2})$/', '', $fl_date );
	$fl_end   = ( new DateTimeImmutable( $fl_local, wp_timezone() ) )->getTimestamp();
} catch ( Exception $e ) {
	return;
}

$fl_units = array(
	'd' => array( 'showDays', 86400, __( 'Days', 'featherlite-blocks' ) ),
	'h' => array( 'showHours', 3600, __( 'Hours', 'featherlite-blocks' ) ),
	'm' => array( 'showMinutes', 60, __( 'Minutes', 'featherlite-blocks' ) ),
	's' => array( 'showSeconds', 1, __( 'Seconds', 'featherlite-blocks' ) ),
);

$fl_left    = max( 0, $fl_end - time() );
$fl_message = trim( (string) ( $attributes['expiredMessage'] ?? '' ) );
$fl_justify = in_array( $attributes['justify'] ?? 'left', array( 'left', 'center', 'right' ), true ) ? $attributes['justify'] : 'left';
$fl_classes = array( 'is-justify-' . $fl_justify );
if ( ! empty( $attributes['boxed'] ) ) {
	$fl_classes[] = 'is-boxed';
}

$fl_html = '';
$fl_done = $fl_message && $fl_end <= time();
foreach ( $fl_done ? array() : $fl_units as $fl_unit => $fl_def ) {
	if ( empty( $attributes[ $fl_def[0] ] ) ) {
		continue;
	}
	$fl_num   = (int) floor( $fl_left / $fl_def[1] );
	$fl_left %= $fl_def[1];
	$fl_html .= sprintf(
		'<div class="wp-block-featherlite-countdown__unit"><span class="wp-block-featherlite-countdown__number" data-unit="%1$s">%2$s</span>%3$s</div>',
		esc_attr( $fl_unit ),
		esc_html( str_pad( (string) $fl_num, 2, '0', STR_PAD_LEFT ) ),
		! empty( $attributes['showLabels'] ) ? '<span class="wp-block-featherlite-countdown__label">' . esc_html( $fl_def[2] ) . '</span>' : ''
	);
}

$fl_wrapper = get_block_wrapper_attributes(
	array(
		'class'    => implode( ' ', $fl_classes ),
		'role'     => 'timer',
		'data-end' => (string) ( $fl_end * 1000 ),
	)
);

printf(
	'<div %1$s>%2$s%3$s</div>',
	$fl_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput
	$fl_html, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	$fl_message ? '<p class="wp-block-featherlite-countdown__message"' . ( $fl_end > time() ? ' hidden' : '' ) . '>' . esc_html( $fl_message ) . '</p>' : ''
);
