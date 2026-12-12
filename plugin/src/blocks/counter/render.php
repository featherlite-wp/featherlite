<?php
/**
 * Server render for featherlite/counter.
 *
 * The final number is printed in the HTML, so the counter reads correctly
 * with JavaScript off and for search engines. view.js then animates it from
 * the start value when it scrolls into view.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_start    = (float) ( $attributes['start'] ?? 0 );
$featherlite_end      = (float) ( $attributes['end'] ?? 100 );
$featherlite_decimals = max( 0, min( 4, (int) ( $attributes['decimals'] ?? 0 ) ) );
$featherlite_duration = max( 300, min( 8000, (int) ( $attributes['duration'] ?? 2000 ) ) );
$featherlite_sep      = (string) ( $attributes['separator'] ?? ',' );
$featherlite_point    = (string) ( $attributes['decimalPoint'] ?? '.' );
$featherlite_prefix   = (string) ( $attributes['prefix'] ?? '' );
$featherlite_suffix   = (string) ( $attributes['suffix'] ?? '' );
$featherlite_label    = (string) ( $attributes['label'] ?? '' );
$featherlite_align    = $attributes['textAlign'] ?? '';

$featherlite_wrapper = get_block_wrapper_attributes(
	array(
		'class' => $featherlite_align ? 'has-text-align-' . sanitize_html_class( $featherlite_align ) : '',
	)
);
?>
<div <?php echo $featherlite_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core. ?>>
	<p class="wp-block-featherlite-counter__number">
		<?php echo esc_html( $featherlite_prefix ); ?><span
			class="wp-block-featherlite-counter__value"
			data-start="<?php echo esc_attr( $featherlite_start ); ?>"
			data-end="<?php echo esc_attr( $featherlite_end ); ?>"
			data-decimals="<?php echo esc_attr( $featherlite_decimals ); ?>"
			data-duration="<?php echo esc_attr( $featherlite_duration ); ?>"
			data-separator="<?php echo esc_attr( $featherlite_sep ); ?>"
			data-point="<?php echo esc_attr( $featherlite_point ); ?>"
		><?php echo esc_html( number_format( $featherlite_end, $featherlite_decimals, $featherlite_point, $featherlite_sep ) ); ?></span><?php echo esc_html( $featherlite_suffix ); ?>
	</p>
	<?php if ( '' !== $featherlite_label ) : ?>
		<p class="wp-block-featherlite-counter__label"><?php echo wp_kses_post( $featherlite_label ); ?></p>
	<?php endif; ?>
</div>
