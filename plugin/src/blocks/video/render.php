<?php
/**
 * Server render for featherlite/video.
 *
 * Shows a cover image and play button. The player (iframe or <video>) is
 * only created when the visitor presses play, so no request goes to YouTube
 * or Vimeo before that.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_video = featherlite_blocks_parse_video( $attributes['url'] ?? '', array( 'autoplay' => 1 ) );
if ( ! $featherlite_video ) {
	return;
}

$featherlite_mode   = 'popup' === ( $attributes['mode'] ?? '' ) ? 'popup' : 'inline';
$featherlite_button = 'popup' === $featherlite_mode && 'button' === ( $attributes['trigger'] ?? '' );
$featherlite_title  = trim( (string) ( $attributes['title'] ?? '' ) );
$featherlite_ratio  = in_array( $attributes['aspectRatio'] ?? '16/9', array( '16/9', '4/3', '21/9', '1/1', '9/16' ), true ) ? $attributes['aspectRatio'] : '16/9';

/* translators: %s: video title */
$featherlite_label = $featherlite_title ? sprintf( __( 'Play video: %s', 'featherlite-blocks' ), $featherlite_title ) : __( 'Play video', 'featherlite-blocks' );

$featherlite_play = '<span class="wp-block-featherlite-video__play" aria-hidden="true"><svg viewBox="0 0 24 24" width="28" height="28" focusable="false"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></span>';

if ( $featherlite_button ) {
	$featherlite_inner = $featherlite_play . '<span>' . esc_html( wp_strip_all_tags( (string) ( $attributes['buttonText'] ?? '' ) ) ) . '</span>';
} else {
	$featherlite_poster = '';
	if ( ! empty( $attributes['posterId'] ) ) {
		$featherlite_poster = wp_get_attachment_image(
			(int) $attributes['posterId'],
			'large',
			false,
			array(
				'class'   => 'wp-block-featherlite-video__poster',
				'alt'     => '',
				'loading' => 'lazy',
			)
		);
	}
	if ( ! $featherlite_poster && ! empty( $attributes['posterUrl'] ) ) {
		$featherlite_poster = '<img class="wp-block-featherlite-video__poster" src="' . esc_url( $attributes['posterUrl'] ) . '" alt="" loading="lazy">';
	}
	if ( ! $featherlite_poster && $featherlite_video['thumb'] && ! empty( $attributes['remoteThumb'] ) ) {
		$featherlite_poster = '<img class="wp-block-featherlite-video__poster" src="' . esc_url( $featherlite_video['thumb'] ) . '" alt="" loading="lazy" referrerpolicy="no-referrer">';
	}
	$featherlite_inner = $featherlite_poster . $featherlite_play;
}

$featherlite_classes = 'is-mode-' . $featherlite_mode . ( $featherlite_button ? ' is-trigger-button' : '' );

$featherlite_wrapper = get_block_wrapper_attributes(
	array(
		'class' => $featherlite_classes,
		'style' => $featherlite_button ? '' : 'aspect-ratio:' . $featherlite_ratio . ';',
	)
);

printf(
	'<div %1$s data-provider="%2$s" data-src="%3$s" data-title="%4$s"><button type="button" class="wp-block-featherlite-video__%5$s" aria-label="%6$s"%7$s>%8$s</button></div>',
	$featherlite_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput
	esc_attr( $featherlite_video['provider'] ),
	esc_url( $featherlite_video['embed'] ),
	esc_attr( $featherlite_title ),
	$featherlite_button ? 'button' : 'facade',
	esc_attr( $featherlite_label ),
	'popup' === $featherlite_mode ? ' aria-haspopup="dialog"' : '',
	$featherlite_inner // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
