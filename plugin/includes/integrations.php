<?php
/**
 * Integrations: Contact Form 7 loading and styling, and small shortcodes.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/*
 * Contact Form 7 normally loads its CSS and JS on every page. Load them only
 * on pages that show a form. Block themes render the page before <head> is
 * printed, so enqueueing while the form renders still puts the CSS in <head>.
 */
add_filter( 'wpcf7_load_js', '__return_false' );
add_filter( 'wpcf7_load_css', '__return_false' );

/**
 * Enqueue Contact Form 7's own assets plus Featherlite's form styles.
 * CF7 registers its scripts on wp_enqueue_scripts, so this must run after.
 */
function featherlite_blocks_cf7_enqueue() {
	if ( function_exists( 'wpcf7_enqueue_scripts' ) ) {
		wpcf7_enqueue_scripts();
	}
	if ( function_exists( 'wpcf7_enqueue_styles' ) ) {
		wpcf7_enqueue_styles();
	}
	wp_enqueue_style( 'featherlite-cf7', FEATHERLITE_BLOCKS_URL . 'assets/css/cf7.css', array(), FEATHERLITE_BLOCKS_VERSION );
	wp_style_add_data( 'featherlite-cf7', 'path', FEATHERLITE_BLOCKS_DIR . 'assets/css/cf7.css' );
}

/**
 * When a Contact Form 7 form is rendered, load its assets: straight away if
 * scripts are already being enqueued (classic themes), otherwise as soon as
 * they are (block themes render the page first).
 *
 * @param string $output Shortcode output.
 * @param string $tag    Shortcode name.
 * @return string
 */
function featherlite_blocks_cf7_assets( $output, $tag ) {
	static $done = false;
	if ( $done || ! in_array( $tag, array( 'contact-form-7', 'contact-form' ), true ) ) {
		return $output;
	}
	$done = true;

	if ( did_action( 'wp_enqueue_scripts' ) ) {
		featherlite_blocks_cf7_enqueue();
	} else {
		add_action( 'wp_enqueue_scripts', 'featherlite_blocks_cf7_enqueue', 20 );
	}

	return $output;
}
add_filter( 'do_shortcode_tag', 'featherlite_blocks_cf7_assets', 10, 2 );

/*
 * Shortcodes for text that changes or should be protected:
 * [year], [email]address[/email], [tel number="+44 20 1234 5678"]call us[/tel].
 */

/**
 * [year] — the current year, e.g. for "© [year] Company".
 *
 * @return string
 */
function featherlite_blocks_sc_year() {
	return esc_html( wp_date( 'Y' ) );
}
add_shortcode( 'year', 'featherlite_blocks_sc_year' );

/**
 * [email]hello@example.com[/email] or [email address="…" subject="…"]text[/email].
 * The address is encoded to make it harder for spam bots to collect.
 *
 * @param array|string $atts    Attributes.
 * @param string|null  $content Link text.
 * @return string
 */
function featherlite_blocks_sc_email( $atts, $content = null ) {
	$atts    = shortcode_atts(
		array(
			'address' => '',
			'subject' => '',
		),
		$atts,
		'email'
	);
	$content = trim( wp_strip_all_tags( (string) $content ) );
	$address = sanitize_email( $atts['address'] ? $atts['address'] : $content );
	if ( ! $address ) {
		return esc_html( $content );
	}
	$href = 'mailto:' . antispambot( $address ) . ( $atts['subject'] ? '?subject=' . rawurlencode( $atts['subject'] ) : '' );
	$text = ( ! $content || $content === $address ) ? antispambot( $address ) : esc_html( $content );
	return '<a href="' . esc_attr( $href ) . '">' . $text . '</a>';
}
add_shortcode( 'email', 'featherlite_blocks_sc_email' );

/**
 * [tel number="+44 20 1234 5678"]Call us[/tel] or [tel]+44 20 1234 5678[/tel].
 *
 * @param array|string $atts    Attributes.
 * @param string|null  $content Link text.
 * @return string
 */
function featherlite_blocks_sc_tel( $atts, $content = null ) {
	$atts    = shortcode_atts( array( 'number' => '' ), $atts, 'tel' );
	$content = trim( wp_strip_all_tags( (string) $content ) );
	$number  = $atts['number'] ? $atts['number'] : $content;
	$digits  = preg_replace( '/[^\d+]/', '', $number );
	if ( '' === $digits ) {
		return esc_html( $content );
	}
	return '<a href="tel:' . esc_attr( $digits ) . '">' . esc_html( $content ? $content : $number ) . '</a>';
}
add_shortcode( 'tel', 'featherlite_blocks_sc_tel' );

/**
 * Make these shortcodes work in text blocks everywhere, including template
 * parts like the footer, which are not run through the post content filters.
 * Only these three shortcodes are processed here.
 *
 * @param string $html Block HTML.
 * @return string
 */
function featherlite_blocks_text_shortcodes( $html ) {
	if ( false === strpos( $html, '[' ) ) {
		return $html;
	}
	$pattern = get_shortcode_regex( array( 'year', 'email', 'tel' ) );
	return preg_replace_callback( "/$pattern/", 'do_shortcode_tag', $html );
}
foreach ( array( 'core/paragraph', 'core/heading', 'core/list-item', 'core/button', 'core/verse', 'core/site-tagline' ) as $featherlite_block_name ) {
	add_filter( 'render_block_' . $featherlite_block_name, 'featherlite_blocks_text_shortcodes' );
}
unset( $featherlite_block_name );
