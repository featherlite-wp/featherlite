<?php
/**
 * Site tools: coming soon / maintenance mode, code injection and login
 * branding. Settings are in Settings › Featherlite.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the current visitor sees the maintenance / coming soon page.
 *
 * @return bool
 */
function featherlite_blocks_maintenance_active() {
	if ( 'off' === featherlite_blocks_option( 'maintenance' ) ) {
		return false;
	}
	if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
		return false;
	}
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return false;
	}
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH );
	return ! preg_match( '#/(wp-login\.php|wp-admin|wp-json|robots\.txt|favicon\.ico)#', (string) $path );
}

/**
 * Show the chosen page (or a built-in message) instead of the site.
 */
function featherlite_blocks_maintenance() {
	if ( ! featherlite_blocks_maintenance_active() ) {
		return;
	}
	$is_503 = 'maintenance' === featherlite_blocks_option( 'maintenance' );
	if ( $is_503 ) {
		status_header( 503 );
		header( 'Retry-After: 3600' );
	} else {
		// Every address shows the coming soon page, so none is "not found".
		status_header( 200 );
	}
	nocache_headers();

	$page_id = (int) featherlite_blocks_option( 'maintenancePg' );
	// get_post( 0 ) would return the page being visited.
	$page = $page_id > 0 ? get_post( $page_id ) : null;
	if ( $page && 'page' === $page->post_type && 'publish' === $page->post_status ) {
		// Render that page with the blank template (no header or footer).
		$GLOBALS['wp_query']     = new WP_Query( array( 'page_id' => $page->ID ) ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		$GLOBALS['wp_the_query'] = $GLOBALS['wp_query']; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		$GLOBALS['post']         = $page; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		setup_postdata( $page );
		if ( $is_503 ) {
			// Keep the 503 status: the new query found a page, but the
			// visitor did not ask for it.
			add_filter( 'status_header', static fn( $header, $code ) => 503 === $code ? $header : 'HTTP/1.1 503 Service Unavailable', 10, 2 );
		}
		add_filter( 'page_template_hierarchy', static fn( $templates ) => array_merge( array( 'page-blank.php' ), $templates ) );
		return;
	}

	$title = $is_503 ? __( 'Back soon', 'featherlite-blocks' ) : __( 'Coming soon', 'featherlite-blocks' );
	$text  = $is_503 ? __( 'We are doing some maintenance. Please check back shortly.', 'featherlite-blocks' ) : __( 'Something new is on its way. Please check back soon.', 'featherlite-blocks' );
	wp_die(
		'<h1>' . esc_html( get_bloginfo( 'name' ) ) . '</h1><p><strong>' . esc_html( $title ) . '.</strong> ' . esc_html( $text ) . '</p>',
		esc_html( $title . ' – ' . get_bloginfo( 'name' ) ),
		array( 'response' => $is_503 ? 503 : 200 )
	);
}
add_action( 'template_redirect', 'featherlite_blocks_maintenance', 1 );

/**
 * Admin bar reminder that visitors cannot see the site.
 *
 * @param WP_Admin_Bar $bar Admin bar.
 */
function featherlite_blocks_maintenance_notice( $bar ) {
	$mode = featherlite_blocks_option( 'maintenance' );
	if ( 'off' === $mode || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$bar->add_node(
		array(
			'id'    => 'featherlite-maintenance',
			'title' => 'maintenance' === $mode ? __( 'Maintenance mode is on', 'featherlite-blocks' ) : __( 'Coming soon mode is on', 'featherlite-blocks' ),
			'href'  => admin_url( 'options-general.php?page=featherlite' ),
			'meta'  => array( 'class' => 'fl-maintenance-node' ),
		)
	);
}
add_action( 'admin_bar_menu', 'featherlite_blocks_maintenance_notice', 100 );

/**
 * Colour for the admin bar reminder.
 */
function featherlite_blocks_maintenance_notice_style() {
	if ( 'off' !== featherlite_blocks_option( 'maintenance' ) && is_admin_bar_showing() ) {
		echo '<style>#wpadminbar .fl-maintenance-node>.ab-item{background:#b32d2e;color:#fff}</style>';
	}
}
add_action( 'wp_head', 'featherlite_blocks_maintenance_notice_style' );
add_action( 'admin_head', 'featherlite_blocks_maintenance_notice_style' );

/**
 * Code injection. Saved only by users with unfiltered_html.
 */
function featherlite_blocks_code_head() {
	echo featherlite_blocks_option( 'codeHead' ) ? "\n" . featherlite_blocks_option( 'codeHead' ) . "\n" : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- trusted admin code.
}
add_action( 'wp_head', 'featherlite_blocks_code_head', 99 );

/**
 * Code right after <body>.
 */
function featherlite_blocks_code_body() {
	echo featherlite_blocks_option( 'codeBody' ) ? "\n" . featherlite_blocks_option( 'codeBody' ) . "\n" : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- trusted admin code.
}
add_action( 'wp_body_open', 'featherlite_blocks_code_body', 1 );

/**
 * Code before </body>.
 */
function featherlite_blocks_code_footer() {
	echo featherlite_blocks_option( 'codeFooter' ) ? "\n" . featherlite_blocks_option( 'codeFooter' ) . "\n" : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- trusted admin code.
}
add_action( 'wp_footer', 'featherlite_blocks_code_footer', 99 );

/**
 * Login page: site logo (or icon), link and theme colours.
 */
function featherlite_blocks_login_style() {
	if ( ! featherlite_blocks_option( 'loginBrand' ) ) {
		return;
	}
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( ! $logo_id ) {
		$logo_id = (int) get_option( 'site_logo' );
	}
	$logo = $logo_id ? wp_get_attachment_image_src( $logo_id, 'medium' ) : false;
	if ( ! $logo && has_site_icon() ) {
		$logo = array( get_site_icon_url( 192 ), 96, 96 );
	}
	$colors  = function_exists( 'wp_get_global_settings' ) ? (array) wp_get_global_settings( array( 'color', 'palette', 'theme' ) ) : array();
	$primary = '';
	foreach ( $colors as $c ) {
		if ( 'primary' === ( $c['slug'] ?? '' ) ) {
			$primary = sanitize_hex_color( $c['color'] ?? '' );
		}
	}
	$css = '';
	if ( $logo ) {
		$w    = min( 280, (int) $logo[1] );
		$h    = $logo[1] ? (int) round( $w * $logo[2] / $logo[1] ) : 84;
		$css .= sprintf( '#login h1 a{background-image:url(%1$s);background-size:contain;width:%2$dpx;height:%3$dpx}', esc_url( $logo[0] ), $w, $h );
	}
	if ( $primary ) {
		$css .= sprintf( '.wp-core-ui .button-primary{background:%1$s;border-color:%1$s}.wp-core-ui .button-primary:hover,.wp-core-ui .button-primary:focus{background:%1$s;border-color:%1$s;filter:brightness(.9)}#login a:focus,.wp-core-ui input:focus{border-color:%1$s;box-shadow:0 0 0 1px %1$s}', $primary );
	}
	if ( $css ) {
		echo '<style id="featherlite-login">' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	}
}
add_action( 'login_head', 'featherlite_blocks_login_style' );

/**
 * Login logo links to the site.
 *
 * @param string $url URL.
 * @return string
 */
function featherlite_blocks_login_url( $url ) {
	return featherlite_blocks_option( 'loginBrand' ) ? home_url( '/' ) : $url;
}
add_filter( 'login_headerurl', 'featherlite_blocks_login_url' );

/**
 * Login logo text is the site name.
 *
 * @param string $text Text.
 * @return string
 */
function featherlite_blocks_login_text( $text ) {
	return featherlite_blocks_option( 'loginBrand' ) ? get_bloginfo( 'name' ) : $text;
}
add_filter( 'login_headertext', 'featherlite_blocks_login_text' );
