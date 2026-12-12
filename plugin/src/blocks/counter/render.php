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

$fl_start    = (float) ( $attributes['start'] ?? 0 );
$fl_end      = (float) ( $attributes['end'] ?? 100 );
$fl_decimals = max( 0, min( 4, (int) ( $attributes['decimals'] ?? 0 ) ) );
$fl_duration = max( 300, min( 8000, (int) ( $attributes['duration'] ?? 2000 ) ) );
$fl_sep      = (string) ( $attributes['separator'] ?? ',' );
$fl_point    = (string) ( $attributes['decimalPoint'] ?? '.' );
$fl_prefix   = (string) ( $attributes['prefix'] ?? '' );
$fl_suffix   = (string) ( $attributes['suffix'] ?? '' );
$fl_label    = (string) ( $attributes['label'] ?? '' );
$fl_align    = $attributes['textAlign'] ?? '';

$fl_wrapper = get_block_wrapper_attributes(
	array(
		'class' => $fl_align ? 'has-text-align-' . sanitize_html_class( $fl_align ) : '',
	)
);
?>
<div <?php echo $fl_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core. ?>>
	<p class="wp-block-featherlite-counter__number">
		<?php echo esc_html( $fl_prefix ); ?><span
			class="wp-block-featherlite-counter__value"
			data-start="<?php echo esc_attr( $fl_start ); ?>"
			data-end="<?php echo esc_attr( $fl_end ); ?>"
			data-decimals="<?php echo esc_attr( $fl_decimals ); ?>"
			data-duration="<?php echo esc_attr( $fl_duration ); ?>"
			data-separator="<?php echo esc_attr( $fl_sep ); ?>"
			data-point="<?php echo esc_attr( $fl_point ); ?>"
		><?php echo esc_html( number_format( $fl_end, $fl_decimals, $fl_point, $fl_sep ) ); ?></span><?php echo esc_html( $fl_suffix ); ?>
	</p>
	<?php if ( '' !== $fl_label ) : ?>
		<p class="wp-block-featherlite-counter__label"><?php echo wp_kses_post( $fl_label ); ?></p>
	<?php endif; ?>
</div>
