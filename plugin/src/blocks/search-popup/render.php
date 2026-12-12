<?php
/**
 * Server render for featherlite/search-popup.
 *
 * @package FeatherliteBlocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$featherlite_id    = wp_unique_id( 'fl-search-' );
$featherlite_type  = sanitize_key( (string) ( $attributes['postType'] ?? '' ) );
$featherlite_place = trim( (string) ( $attributes['placeholder'] ?? '' ) );
$featherlite_place = $featherlite_place ? $featherlite_place : __( 'Type and press Enter…', 'featherlite-blocks' );

printf(
	'<div %1$s><button type="button" class="fl-search-popup__toggle" aria-haspopup="dialog" aria-controls="%2$s" aria-label="%3$s"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button><dialog id="%2$s" class="fl-search-popup__dialog" aria-label="%3$s"><button type="button" class="fl-search-popup__close" aria-label="%4$s"><svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button><form role="search" method="get" class="fl-search-popup__form" action="%5$s"><label class="screen-reader-text" for="%2$s-input">%3$s</label><input id="%2$s-input" class="fl-search-popup__input" type="search" name="s" placeholder="%6$s" autocomplete="off" required>%7$s<button type="submit" class="fl-search-popup__submit" aria-label="%3$s"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button></form></dialog></div>',
	get_block_wrapper_attributes(), // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
	esc_attr( $featherlite_id ),
	esc_attr__( 'Search', 'featherlite-blocks' ),
	esc_attr__( 'Close search', 'featherlite-blocks' ),
	esc_url( home_url( '/' ) ),
	esc_attr( $featherlite_place ),
	$featherlite_type && post_type_exists( $featherlite_type ) ? '<input type="hidden" name="post_type" value="' . esc_attr( $featherlite_type ) . '">' : ''
);
