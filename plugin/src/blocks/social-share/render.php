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

$fl_post_id = $block->context['postId'] ?? get_queried_object_id();
$fl_url     = $fl_post_id ? get_permalink( $fl_post_id ) : '';
$fl_title   = $fl_post_id ? get_the_title( $fl_post_id ) : '';
if ( ! $fl_url ) {
	$fl_url   = home_url( add_query_arg( array() ) );
	$fl_title = wp_get_document_title();
}
$fl_title = html_entity_decode( wp_strip_all_tags( $fl_title ), ENT_QUOTES, 'UTF-8' );
$fl_u     = rawurlencode( $fl_url );
$fl_t     = rawurlencode( $fl_title );

$fl_brand_file = FEATHERLITE_BLOCKS_DIR . 'build/icons/share-icons.php';
$fl_brand      = file_exists( $fl_brand_file ) ? require $fl_brand_file : array();
$fl_lucide     = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>';

$fl_networks = array(
	'facebook'  => array( 'Facebook', '#1877f2', 'https://www.facebook.com/sharer/sharer.php?u=' . $fl_u ),
	'x'         => array( 'X', '#000000', 'https://x.com/intent/post?url=' . $fl_u . '&text=' . $fl_t ),
	'linkedin'  => array( 'LinkedIn', '#0a66c2', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $fl_u ),
	'whatsapp'  => array( 'WhatsApp', '#25d366', 'https://wa.me/?text=' . rawurlencode( $fl_title . ' ' . $fl_url ) ),
	'telegram'  => array( 'Telegram', '#229ed9', 'https://t.me/share/url?url=' . $fl_u . '&text=' . $fl_t ),
	'pinterest' => array( 'Pinterest', '#e60023', 'https://pinterest.com/pin/create/button/?url=' . $fl_u . '&description=' . $fl_t ),
	'reddit'    => array( 'Reddit', '#ff4500', 'https://www.reddit.com/submit?url=' . $fl_u . '&title=' . $fl_t ),
	'bluesky'   => array( 'Bluesky', '#1185fe', 'https://bsky.app/intent/compose?text=' . rawurlencode( $fl_title . ' ' . $fl_url ) ),
	'threads'   => array( 'Threads', '#000000', 'https://www.threads.net/intent/post?text=' . rawurlencode( $fl_title . ' ' . $fl_url ) ),
	'email'     => array( __( 'Email', 'featherlite-blocks' ), '#4b5361', 'mailto:?subject=' . $fl_t . '&body=' . $fl_u ),
	'copy'      => array( __( 'Copy link', 'featherlite-blocks' ), '#4b5361', '' ),
	'native'    => array( __( 'More options', 'featherlite-blocks' ), '#4b5361', '' ),
);

$fl_icons = array(
	'email'  => sprintf( $fl_lucide, '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>' ),
	'copy'   => sprintf( $fl_lucide, '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>' ),
	'native' => sprintf( $fl_lucide, '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/>' ),
);
foreach ( $fl_brand as $fl_key => $fl_svg ) {
	$fl_icons[ $fl_key ] = '<svg viewBox="' . esc_attr( $fl_svg[0] ) . '" fill="currentColor" aria-hidden="true" focusable="false">' . $fl_svg[1] . '</svg>';
}

$fl_show_names = ! empty( $attributes['showNames'] );
$fl_items      = '';
foreach ( (array) ( $attributes['networks'] ?? array() ) as $fl_key ) {
	if ( ! isset( $fl_networks[ $fl_key ], $fl_icons[ $fl_key ] ) ) {
		continue;
	}
	list( $fl_name, $fl_color, $fl_href ) = $fl_networks[ $fl_key ];

	$fl_inner = '<span class="wp-block-featherlite-social-share__icon">' . $fl_icons[ $fl_key ] . '</span>';
	$fl_inner .= $fl_show_names ? '<span class="wp-block-featherlite-social-share__name">' . esc_html( $fl_name ) . '</span>' : '';
	$fl_attrs  = 'class="wp-block-featherlite-social-share__item is-' . esc_attr( $fl_key ) . '" style="--fl-brand:' . esc_attr( $fl_color ) . '"';
	if ( ! $fl_show_names ) {
		/* translators: %s: network name */
		$fl_attrs .= ' aria-label="' . esc_attr( 'copy' === $fl_key || 'native' === $fl_key ? $fl_name : sprintf( __( 'Share on %s', 'featherlite-blocks' ), $fl_name ) ) . '"';
	}

	if ( 'copy' === $fl_key ) {
		$fl_item = '<button type="button" ' . $fl_attrs . ' data-fl-copy="' . esc_url( $fl_url ) . '" data-copied="' . esc_attr__( 'Link copied', 'featherlite-blocks' ) . '">' . $fl_inner . '</button>';
	} elseif ( 'native' === $fl_key ) {
		$fl_item = '<button type="button" ' . $fl_attrs . ' data-fl-share="' . esc_url( $fl_url ) . '" data-title="' . esc_attr( $fl_title ) . '" hidden>' . $fl_inner . '</button>';
	} else {
		$fl_item = '<a ' . $fl_attrs . ' href="' . esc_url( $fl_href ) . '"' . ( 'email' === $fl_key ? '' : ' target="_blank" rel="noopener nofollow"' ) . '>' . $fl_inner . '</a>';
	}
	$fl_items .= '<li>' . $fl_item . '</li>';
}

if ( ! $fl_items ) {
	return;
}

$fl_shape   = in_array( $attributes['shape'] ?? 'circle', array( 'circle', 'rounded', 'square', 'none' ), true ) ? $attributes['shape'] : 'circle';
$fl_justify = in_array( $attributes['justify'] ?? 'left', array( 'left', 'center', 'right' ), true ) ? $attributes['justify'] : 'left';
$fl_size    = max( 24, min( 72, (int) ( $attributes['size'] ?? 40 ) ) );
$fl_classes = array( 'is-shape-' . $fl_shape, 'is-justify-' . $fl_justify );
if ( ! empty( $attributes['brandColors'] ) ) {
	$fl_classes[] = 'has-brand-colors';
}
if ( $fl_show_names ) {
	$fl_classes[] = 'has-names';
}

$fl_label = trim( (string) ( $attributes['label'] ?? '' ) );

printf(
	'<div %1$s>%2$s<ul class="wp-block-featherlite-social-share__list">%3$s</ul><span class="wp-block-featherlite-social-share__status" role="status"></span></div>',
	get_block_wrapper_attributes( // phpcs:ignore WordPress.Security.EscapeOutput
		array(
			'class' => implode( ' ', $fl_classes ),
			'style' => '--fl-share-size:' . $fl_size . 'px;',
		)
	),
	$fl_label ? '<span class="wp-block-featherlite-social-share__label">' . esc_html( $fl_label ) . '</span>' : '',
	$fl_items // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
);
