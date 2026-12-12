<?php
/**
 * Server render for featherlite/progress-bar.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_value  = max( 0, min( 100, (int) ( $attributes['value'] ?? 75 ) ) );
$featherlite_height = max( 2, min( 40, (int) ( $attributes['height'] ?? 8 ) ) );
$featherlite_label  = wp_strip_all_tags( (string) ( $attributes['label'] ?? '' ) );
$featherlite_bar    = featherlite_blocks_ext_color( $attributes['barColor'] ?? '' );
$featherlite_track  = featherlite_blocks_ext_color( $attributes['trackColor'] ?? '' );

$featherlite_style = '--fl-value:' . $featherlite_value . '%;--fl-height:' . $featherlite_height . 'px;';
if ( $featherlite_bar ) {
	$featherlite_style .= '--fl-bar:' . $featherlite_bar . ';';
}
if ( $featherlite_track ) {
	$featherlite_style .= '--fl-track:' . $featherlite_track . ';';
}

$featherlite_classes = array();
if ( ! empty( $attributes['rounded'] ) ) {
	$featherlite_classes[] = 'is-rounded';
}
if ( ! empty( $attributes['striped'] ) ) {
	$featherlite_classes[] = 'is-striped';
}

// Bars start empty and fill in view; the flag keeps them full without JS.
featherlite_blocks_ext_needs_anim( true );

$featherlite_wrapper = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $featherlite_classes ),
		'style' => $featherlite_style,
	)
);
?>
<div <?php echo $featherlite_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="wp-block-featherlite-progress-bar__header">
		<span class="wp-block-featherlite-progress-bar__label"><?php echo esc_html( $featherlite_label ); ?></span>
		<?php if ( ! empty( $attributes['showValue'] ) ) : ?>
			<span class="wp-block-featherlite-progress-bar__value" aria-hidden="true"><?php echo esc_html( $featherlite_value ); ?>%</span>
		<?php endif; ?>
	</div>
	<div class="wp-block-featherlite-progress-bar__track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr( $featherlite_value ); ?>"<?php echo $featherlite_label ? ' aria-label="' . esc_attr( $featherlite_label ) . '"' : ''; ?>>
		<div class="wp-block-featherlite-progress-bar__fill"></div>
	</div>
</div>
