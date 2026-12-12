<?php
/**
 * Server render for featherlite/progress-bar.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$fl_value  = max( 0, min( 100, (int) ( $attributes['value'] ?? 75 ) ) );
$fl_height = max( 2, min( 40, (int) ( $attributes['height'] ?? 8 ) ) );
$fl_label  = wp_strip_all_tags( (string) ( $attributes['label'] ?? '' ) );
$fl_bar    = featherlite_blocks_ext_color( $attributes['barColor'] ?? '' );
$fl_track  = featherlite_blocks_ext_color( $attributes['trackColor'] ?? '' );

$fl_style = '--fl-value:' . $fl_value . '%;--fl-height:' . $fl_height . 'px;';
if ( $fl_bar ) {
	$fl_style .= '--fl-bar:' . $fl_bar . ';';
}
if ( $fl_track ) {
	$fl_style .= '--fl-track:' . $fl_track . ';';
}

$fl_classes = array();
if ( ! empty( $attributes['rounded'] ) ) {
	$fl_classes[] = 'is-rounded';
}
if ( ! empty( $attributes['striped'] ) ) {
	$fl_classes[] = 'is-striped';
}

// Bars start empty and fill in view; the flag keeps them full without JS.
featherlite_blocks_ext_needs_anim( true );

$fl_wrapper = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $fl_classes ),
		'style' => $fl_style,
	)
);
?>
<div <?php echo $fl_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="wp-block-featherlite-progress-bar__header">
		<span class="wp-block-featherlite-progress-bar__label"><?php echo esc_html( $fl_label ); ?></span>
		<?php if ( ! empty( $attributes['showValue'] ) ) : ?>
			<span class="wp-block-featherlite-progress-bar__value" aria-hidden="true"><?php echo esc_html( $fl_value ); ?>%</span>
		<?php endif; ?>
	</div>
	<div class="wp-block-featherlite-progress-bar__track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr( $fl_value ); ?>"<?php echo $fl_label ? ' aria-label="' . esc_attr( $fl_label ) . '"' : ''; ?>>
		<div class="wp-block-featherlite-progress-bar__fill"></div>
	</div>
</div>
