<?php
/**
 * Server render for featherlite/social-share.
 *
 * Plain share links built on the server; no scripts from the networks.
 *
 * @package FeatherliteBlocks
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_post_id = $block->context['postId'] ?? get_queried_object_id();
$featherlite_url     = $featherlite_post_id ? get_permalink( $featherlite_post_id ) : '';
$featherlite_title   = $featherlite_post_id ? get_the_title( $featherlite_post_id ) : '';
if ( ! $featherlite_url ) {
	$featherlite_url   = home_url( add_query_arg( array() ) );
	$featherlite_title = wp_get_document_title();
}
$featherlite_title = html_entity_decode( wp_strip_all_tags( $featherlite_title ), ENT_QUOTES, 'UTF-8' );
$featherlite_u     = rawurlencode( $featherlite_url );
$featherlite_t     = rawurlencode( $featherlite_title );

$featherlite_brand_file = FEATHERLITE_BLOCKS_DIR . 'build/icons/share-icons.php';
$featherlite_brand      = file_exists( $featherlite_brand_file ) ? require $featherlite_brand_file : array();
$featherlite_lucide     = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>';

$featherlite_networks = array(
	'facebook'  => array( 'Facebook', '#1877f2', 'https://www.facebook.com/sharer/sharer.php?u=' . $featherlite_u ),
	'x'         => array( 'X', '#000000', 'https://x.com/intent/post?url=' . $featherlite_u . '&text=' . $featherlite_t ),
	'linkedin'  => array( 'LinkedIn', '#0a66c2', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $featherlite_u ),
	'whatsapp'  => array( 'WhatsApp', '#25d366', 'https://wa.me/?text=' . rawurlencode( $featherlite_title . ' ' . $featherlite_url ) ),
	'telegram'  => array( 'Telegram', '#229ed9', 'https://t.me/share/url?url=' . $featherlite_u . '&text=' . $featherlite_t ),
	'pinterest' => array( 'Pinterest', '#e60023', 'https://pinterest.com/pin/create/button/?url=' . $featherlite_u . '&description=' . $featherlite_t ),
	'reddit'    => array( 'Reddit', '#ff4500', 'https://www.reddit.com/submit?url=' . $featherlite_u . '&title=' . $featherlite_t ),
	'bluesky'   => array( 'Bluesky', '#1185fe', 'https://bsky.app/intent/compose?text=' . rawurlencode( $featherlite_title . ' ' . $featherlite_url ) ),
	'threads'   => array( 'Threads', '#000000', 'https://www.threads.net/intent/post?text=' . rawurlencode( $featherlite_title . ' ' . $featherlite_url ) ),
	'email'     => array( __( 'Email', 'featherlite-blocks' ), '#4b5361', 'mailto:?subject=' . $featherlite_t . '&body=' . $featherlite_u ),
	'copy'      => array( __( 'Copy link', 'featherlite-blocks' ), '#4b5361', '' ),
	'native'    => array( __( 'More options', 'featherlite-blocks' ), '#4b5361', '' ),
);

$featherlite_icons = array(
	'email'  => sprintf( $featherlite_lucide, '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>' ),
	'copy'   => sprintf( $featherlite_lucide, '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>' ),
	'native' => sprintf( $featherlite_lucide, '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/>' ),
);
foreach ( $featherlite_brand as $featherlite_key => $featherlite_svg ) {
	$featherlite_icons[ $featherlite_key ] = '<svg viewBox="' . esc_attr( $featherlite_svg[0] ) . '" fill="currentColor" aria-hidden="true" focusable="false">' . $featherlite_svg[1] . '</svg>';
}

$featherlite_show_names = ! empty( $attributes['showNames'] );
$featherlite_items      = '';
foreach ( (array) ( $attributes['networks'] ?? array() ) as $featherlite_key ) {
	if ( ! isset( $featherlite_networks[ $featherlite_key ], $featherlite_icons[ $featherlite_key ] ) ) {
		continue;
	}
	list( $featherlite_name, $featherlite_color, $featherlite_href ) = $featherlite_networks[ $featherlite_key ];

	$featherlite_inner = '<span class="wp-block-featherlite-social-share__icon">' . $featherlite_icons[ $featherlite_key ] . '</span>';
	$featherlite_inner .= $featherlite_show_names ? '<span class="wp-block-featherlite-social-share__name">' . esc_html( $featherlite_name ) . '</span>' : '';
	$featherlite_attrs  = 'class="wp-block-featherlite-social-share__item is-' . esc_attr( $featherlite_key ) . '" style="--fl-brand:' . esc_attr( $featherlite_color ) . '"';
	if ( ! $featherlite_show_names ) {
		/* translators: %s: network name */
		$featherlite_attrs .= ' aria-label="' . esc_attr( 'copy' === $featherlite_key || 'native' === $featherlite_key ? $featherlite_name : sprintf( __( 'Share on %s', 'featherlite-blocks' ), $featherlite_name ) ) . '"';
	}

	if ( 'copy' === $featherlite_key ) {
		$featherlite_item = '<button type="button" ' . $featherlite_attrs . ' data-fl-copy="' . esc_url( $featherlite_url ) . '" data-copied="' . esc_attr__( 'Link copied', 'featherlite-blocks' ) . '">' . $featherlite_inner . '</button>';
	} elseif ( 'native' === $featherlite_key ) {
		$featherlite_item = '<button type="button" ' . $featherlite_attrs . ' data-fl-share="' . esc_url( $featherlite_url ) . '" data-title="' . esc_attr( $featherlite_title ) . '" hidden>' . $featherlite_inner . '</button>';
	} else {
		$featherlite_item = '<a ' . $featherlite_attrs . ' href="' . esc_url( $featherlite_href ) . '"' . ( 'email' === $featherlite_key ? '' : ' target="_blank" rel="noopener nofollow"' ) . '>' . $featherlite_inner . '</a>';
	}
	$featherlite_items .= '<li>' . $featherlite_item . '</li>';
}

if ( ! $featherlite_items ) {
	return;
}

$featherlite_shape   = in_array( $attributes['shape'] ?? 'circle', array( 'circle', 'rounded', 'square', 'none' ), true ) ? $attributes['shape'] : 'circle';
$featherlite_justify = in_array( $attributes['justify'] ?? 'left', array( 'left', 'center', 'right' ), true ) ? $attributes['justify'] : 'left';
$featherlite_size    = max( 24, min( 72, (int) ( $attributes['size'] ?? 40 ) ) );
$featherlite_classes = array( 'is-shape-' . $featherlite_shape, 'is-justify-' . $featherlite_justify );
if ( ! empty( $attributes['brandColors'] ) ) {
	$featherlite_classes[] = 'has-brand-colors';
}
if ( $featherlite_show_names ) {
	$featherlite_classes[] = 'has-names';
}

$featherlite_label = trim( (string) ( $attributes['label'] ?? '' ) );

printf(
	'<div %1$s>%2$s<ul class="wp-block-featherlite-social-share__list">%3$s</ul><span class="wp-block-featherlite-social-share__status" role="status"></span></div>',
	get_block_wrapper_attributes( // phpcs:ignore WordPress.Security.EscapeOutput
		array(
			'class' => implode( ' ', $featherlite_classes ),
			'style' => '--fl-share-size:' . $featherlite_size . 'px;',
		)
	),
	$featherlite_label ? '<span class="wp-block-featherlite-social-share__label">' . esc_html( $featherlite_label ) . '</span>' : '',
	$featherlite_items // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
