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

$fl_video = featherlite_blocks_parse_video( $attributes['url'] ?? '', array( 'autoplay' => 1 ) );
if ( ! $fl_video ) {
	return;
}

$fl_mode   = 'popup' === ( $attributes['mode'] ?? '' ) ? 'popup' : 'inline';
$fl_button = 'popup' === $fl_mode && 'button' === ( $attributes['trigger'] ?? '' );
$fl_title  = trim( (string) ( $attributes['title'] ?? '' ) );
$fl_ratio  = in_array( $attributes['aspectRatio'] ?? '16/9', array( '16/9', '4/3', '21/9', '1/1', '9/16' ), true ) ? $attributes['aspectRatio'] : '16/9';

/* translators: %s: video title */
$fl_label = $fl_title ? sprintf( __( 'Play video: %s', 'featherlite-blocks' ), $fl_title ) : __( 'Play video', 'featherlite-blocks' );

$fl_play = '<span class="wp-block-featherlite-video__play" aria-hidden="true"><svg viewBox="0 0 24 24" width="28" height="28" focusable="false"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></span>';

if ( $fl_button ) {
	$fl_inner = $fl_play . '<span>' . esc_html( wp_strip_all_tags( (string) ( $attributes['buttonText'] ?? '' ) ) ) . '</span>';
} else {
	$fl_poster = '';
	if ( ! empty( $attributes['posterId'] ) ) {
		$fl_poster = wp_get_attachment_image(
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
	if ( ! $fl_poster && ! empty( $attributes['posterUrl'] ) ) {
		$fl_poster = '<img class="wp-block-featherlite-video__poster" src="' . esc_url( $attributes['posterUrl'] ) . '" alt="" loading="lazy">';
	}
	if ( ! $fl_poster && $fl_video['thumb'] && ! empty( $attributes['remoteThumb'] ) ) {
		$fl_poster = '<img class="wp-block-featherlite-video__poster" src="' . esc_url( $fl_video['thumb'] ) . '" alt="" loading="lazy" referrerpolicy="no-referrer">';
	}
	$fl_inner = $fl_poster . $fl_play;
}

$fl_classes = 'is-mode-' . $fl_mode . ( $fl_button ? ' is-trigger-button' : '' );

$fl_wrapper = get_block_wrapper_attributes(
	array(
		'class' => $fl_classes,
		'style' => $fl_button ? '' : 'aspect-ratio:' . $fl_ratio . ';',
	)
);

printf(
	'<div %1$s data-provider="%2$s" data-src="%3$s" data-title="%4$s"><button type="button" class="wp-block-featherlite-video__%5$s" aria-label="%6$s"%7$s>%8$s</button></div>',
	$fl_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput
	esc_attr( $fl_video['provider'] ),
	esc_url( $fl_video['embed'] ),
	esc_attr( $fl_title ),
	$fl_button ? 'button' : 'facade',
	esc_attr( $fl_label ),
	'popup' === $fl_mode ? ' aria-haspopup="dialog"' : '',
	$fl_inner // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
