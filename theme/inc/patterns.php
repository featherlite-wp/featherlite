<?php
/**
 * Pattern helpers for this theme and its child themes.
 *
 * @package featherlite
 */

defined( 'ABSPATH' ) || exit;

/**
 * Refresh WordPress's cached list of theme patterns when the pattern files
 * change.
 *
 * WordPress keeps the list of files in /patterns (and their headers) in a
 * site transient that only clears when the theme's version changes. A
 * pattern added to a child theme, renamed or given a new header would not
 * show until then. The list's fingerprint (file names and modified times)
 * is checked for people who can edit the site's look and on WP-CLI, so
 * visitors pay nothing; the first such page load after a change refreshes
 * the list for everyone.
 */
function featherlite_refresh_pattern_cache() {
	$allowed = ( defined( 'WP_CLI' ) && WP_CLI ) || current_user_can( 'edit_theme_options' );
	if ( ! $allowed ) {
		return;
	}

	$themes = array( wp_get_theme() );
	if ( $themes[0]->parent() ) {
		$themes[] = $themes[0]->parent();
	}

	$parts = array();
	foreach ( $themes as $theme ) {
		$files = glob( $theme->get_stylesheet_directory() . '/patterns/*.php' );
		foreach ( (array) $files as $file ) {
			$parts[] = $file . ':' . (int) filemtime( $file );
		}
	}
	$signature = md5( implode( '|', $parts ) );

	if ( get_option( 'featherlite_pattern_signature' ) === $signature ) {
		return;
	}
	foreach ( $themes as $theme ) {
		$theme->delete_pattern_cache();
	}
	update_option( 'featherlite_pattern_signature', $signature, true );
}
// Before WordPress registers the theme's patterns (init, priority 10).
add_action( 'init', 'featherlite_refresh_pattern_cache', 1 );

/**
 * Run shortcodes in Shortcode blocks that sit outside post content.
 *
 * A template part runs shortcodes on its own markup, but not on patterns it
 * includes: those are rendered later, so a Shortcode block in a header or
 * footer pattern would print its shortcode as text. Post content (the_content)
 * and block widgets (widget_block_content) already run shortcodes, so they
 * are left alone.
 *
 * @param string $html Rendered block.
 * @return string
 */
function featherlite_shortcode_block_outside_content( $html ) {
	if ( doing_filter( 'the_content' ) || doing_filter( 'widget_block_content' ) || false === strpos( $html, '[' ) ) {
		return $html;
	}
	return do_shortcode( $html );
}
add_filter( 'render_block_core/shortcode', 'featherlite_shortcode_block_outside_content' );
