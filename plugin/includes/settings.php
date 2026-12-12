<?php
/**
 * Settings › Featherlite: site-wide layout, bottom bar, maintenance mode,
 * code injection and login branding. Stored in one option.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Defaults.
 *
 * @return array
 */
function featherlite_blocks_option_defaults() {
	return array(
		'layout'        => 'stretched',
		'boxWidth'      => 1320,
		'frameColor'    => 'base',
		'bottomBar'     => 0,
		'maintenance'   => 'off',
		'maintenancePg' => 0,
		'codeHead'      => '',
		'codeBody'      => '',
		'codeFooter'    => '',
		'loginBrand'    => true,
	);
}

/**
 * One site setting.
 *
 * @param string $key Key.
 * @return mixed
 */
function featherlite_blocks_option( $key ) {
	$opts = get_option( 'featherlite_settings', array() );
	$opts = is_array( $opts ) ? array_merge( featherlite_blocks_option_defaults(), $opts ) : featherlite_blocks_option_defaults();
	return $opts[ $key ] ?? null;
}

/**
 * Register the option and the page.
 */
function featherlite_blocks_settings_init() {
	register_setting(
		'featherlite_settings',
		'featherlite_settings',
		array(
			'type'              => 'object',
			'sanitize_callback' => 'featherlite_blocks_settings_sanitize',
			'default'           => featherlite_blocks_option_defaults(),
		)
	);
}
add_action( 'admin_init', 'featherlite_blocks_settings_init' );

/**
 * Clean the submitted settings.
 *
 * @param mixed $in Submitted values.
 * @return array
 */
function featherlite_blocks_settings_sanitize( $in ) {
	$in  = is_array( $in ) ? $in : array();
	$old = get_option( 'featherlite_settings', array() );
	$old = is_array( $old ) ? $old : array();
	$out = array(
		'layout'        => in_array( $in['layout'] ?? '', array( 'stretched', 'boxed', 'framed' ), true ) ? $in['layout'] : 'stretched',
		'boxWidth'      => featherlite_blocks_ext_clamp( $in['boxWidth'] ?? 1320, 960, 1920, 1320 ),
		'frameColor'    => sanitize_key( $in['frameColor'] ?? 'base' ),
		'bottomBar'     => absint( $in['bottomBar'] ?? 0 ),
		'maintenance'   => in_array( $in['maintenance'] ?? '', array( 'off', 'coming-soon', 'maintenance' ), true ) ? $in['maintenance'] : 'off',
		'maintenancePg' => absint( $in['maintenancePg'] ?? 0 ),
		'loginBrand'    => ! empty( $in['loginBrand'] ),
	);
	// Code is printed as is, so only people who may post unfiltered HTML
	// can change it; for everyone else the saved code stays untouched.
	foreach ( array( 'codeHead', 'codeBody', 'codeFooter' ) as $key ) {
		$out[ $key ] = current_user_can( 'unfiltered_html' ) ? trim( (string) wp_unslash( $in[ $key ] ?? '' ) ) : (string) ( $old[ $key ] ?? '' );
	}
	return $out;
}

/**
 * Menu entry.
 */
function featherlite_blocks_settings_menu() {
	add_options_page(
		__( 'Featherlite', 'featherlite-blocks' ),
		__( 'Featherlite', 'featherlite-blocks' ),
		'manage_options',
		'featherlite',
		'featherlite_blocks_settings_page'
	);
}
add_action( 'admin_menu', 'featherlite_blocks_settings_menu' );

/**
 * Settings link on the Plugins screen.
 *
 * @param string[] $links Links.
 * @return string[]
 */
function featherlite_blocks_settings_link( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=featherlite' ) ) . '">' . esc_html__( 'Settings', 'featherlite-blocks' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( FEATHERLITE_BLOCKS_DIR . 'featherlite-blocks.php' ), 'featherlite_blocks_settings_link' );

/**
 * A <select> of posts.
 *
 * @param string $name     Field name.
 * @param int    $selected Selected id.
 * @param string $type     Post type.
 * @param string $none     Label of the empty choice.
 */
function featherlite_blocks_settings_post_select( $name, $selected, $type, $none ) {
	$posts = get_posts(
		array(
			'post_type'   => $type,
			'post_status' => 'publish',
			'numberposts' => 200,
			'orderby'     => 'title',
			'order'       => 'ASC',
		)
	);
	echo '<select name="' . esc_attr( $name ) . '" id="' . esc_attr( sanitize_key( $name ) ) . '"><option value="0">' . esc_html( $none ) . '</option>';
	foreach ( $posts as $p ) {
		echo '<option value="' . (int) $p->ID . '"' . selected( (int) $selected, $p->ID, false ) . '>' . esc_html( $p->post_title ? $p->post_title : '#' . $p->ID ) . '</option>';
	}
	echo '</select>';
}

/**
 * The settings page.
 */
function featherlite_blocks_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o    = array_merge( featherlite_blocks_option_defaults(), (array) get_option( 'featherlite_settings', array() ) );
	$n    = 'featherlite_settings';
	$code = current_user_can( 'unfiltered_html' );
	$pal  = function_exists( 'wp_get_global_settings' ) ? (array) wp_get_global_settings( array( 'color', 'palette', 'theme' ) ) : array();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Featherlite', 'featherlite-blocks' ); ?></h1>
		<p><?php esc_html_e( 'Site-wide settings. Most of them can be changed for a single page in the editor’s “Page settings” panel.', 'featherlite-blocks' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'featherlite_settings' ); ?>

			<h2 class="title"><?php esc_html_e( 'Layout', 'featherlite-blocks' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Layout mode', 'featherlite-blocks' ); ?></th>
					<td><fieldset>
						<?php
						foreach ( array(
							'stretched' => __( 'Stretched (full width)', 'featherlite-blocks' ),
							'boxed'     => __( 'Boxed (the site sits in a centred box)', 'featherlite-blocks' ),
							'framed'    => __( 'Framed (a border around the screen)', 'featherlite-blocks' ),
						) as $value => $label ) {
							printf( '<label><input type="radio" name="%1$s[layout]" value="%2$s"%3$s> %4$s</label><br>', esc_attr( $n ), esc_attr( $value ), checked( $o['layout'], $value, false ), esc_html( $label ) );
						}
						?>
					</fieldset></td>
				</tr>
				<tr>
					<th scope="row"><label for="fl-box-width"><?php esc_html_e( 'Box width (px)', 'featherlite-blocks' ); ?></label></th>
					<td><input type="number" id="fl-box-width" name="<?php echo esc_attr( $n ); ?>[boxWidth]" value="<?php echo (int) $o['boxWidth']; ?>" min="960" max="1920" step="10" class="small-text"> <span class="description"><?php esc_html_e( 'Boxed mode only.', 'featherlite-blocks' ); ?></span></td>
				</tr>
				<tr>
					<th scope="row"><label for="fl-frame-color"><?php esc_html_e( 'Frame colour', 'featherlite-blocks' ); ?></label></th>
					<td><select id="fl-frame-color" name="<?php echo esc_attr( $n ); ?>[frameColor]">
						<?php
						foreach ( $pal as $c ) {
							if ( isset( $c['slug'], $c['name'] ) ) {
								printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $c['slug'] ), selected( $o['frameColor'], $c['slug'], false ), esc_html( $c['name'] ) );
							}
						}
						?>
					</select> <span class="description"><?php esc_html_e( 'Framed mode only.', 'featherlite-blocks' ); ?></span></td>
				</tr>
				<tr>
					<th scope="row"><label for="featherlite_settingsbottombar"><?php esc_html_e( 'Bottom bar', 'featherlite-blocks' ); ?></label></th>
					<td><?php featherlite_blocks_settings_post_select( $n . '[bottomBar]', $o['bottomBar'], 'wp_block', __( '— None —', 'featherlite-blocks' ) ); ?>
						<p class="description"><?php esc_html_e( 'A synced pattern shown above the footer on every page, for example a call to action or a newsletter sign-up.', 'featherlite-blocks' ); ?></p></td>
				</tr>
			</table>

			<h2 class="title"><?php esc_html_e( 'Coming soon / maintenance', 'featherlite-blocks' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Mode', 'featherlite-blocks' ); ?></th>
					<td><fieldset>
						<?php
						foreach ( array(
							'off'         => __( 'Off: the site is public', 'featherlite-blocks' ),
							'coming-soon' => __( 'Coming soon: visitors see one page; search engines may index it', 'featherlite-blocks' ),
							'maintenance' => __( 'Maintenance: visitors see one page with a “503 Service Unavailable” status, so search engines come back later', 'featherlite-blocks' ),
						) as $value => $label ) {
							printf( '<label><input type="radio" name="%1$s[maintenance]" value="%2$s"%3$s> %4$s</label><br>', esc_attr( $n ), esc_attr( $value ), checked( $o['maintenance'], $value, false ), esc_html( $label ) );
						}
						?>
						<p class="description"><?php esc_html_e( 'Logged-in editors and administrators still see the whole site.', 'featherlite-blocks' ); ?></p>
					</fieldset></td>
				</tr>
				<tr>
					<th scope="row"><label for="featherlite_settingsmaintenancepg"><?php esc_html_e( 'Page to show', 'featherlite-blocks' ); ?></label></th>
					<td><?php featherlite_blocks_settings_post_select( $n . '[maintenancePg]', $o['maintenancePg'], 'page', __( '— A simple built-in message —', 'featherlite-blocks' ) ); ?>
						<p class="description"><?php esc_html_e( 'Shown without header and footer. Start from the “Coming soon” pattern.', 'featherlite-blocks' ); ?></p></td>
				</tr>
			</table>

			<h2 class="title"><?php esc_html_e( 'Code', 'featherlite-blocks' ); ?></h2>
			<?php if ( $code ) : ?>
				<p><?php esc_html_e( 'For analytics, verification tags and similar. The code is added to every page exactly as written. For CSS, use Appearance › Editor › Styles › Additional CSS.', 'featherlite-blocks' ); ?></p>
				<table class="form-table" role="presentation">
					<?php
					foreach ( array(
						'codeHead'   => __( 'Before </head>', 'featherlite-blocks' ),
						'codeBody'   => __( 'After <body>', 'featherlite-blocks' ),
						'codeFooter' => __( 'Before </body>', 'featherlite-blocks' ),
					) as $key => $label ) {
						printf(
							'<tr><th scope="row"><label for="fl-%1$s">%2$s</label></th><td><textarea id="fl-%1$s" name="%3$s[%1$s]" rows="5" class="large-text code" spellcheck="false">%4$s</textarea></td></tr>',
							esc_attr( $key ),
							esc_html( $label ),
							esc_attr( $n ),
							esc_textarea( $o[ $key ] )
						);
					}
					?>
				</table>
			<?php else : ?>
				<p><?php esc_html_e( 'Only administrators who may add unfiltered HTML can change the code fields.', 'featherlite-blocks' ); ?></p>
			<?php endif; ?>

			<h2 class="title"><?php esc_html_e( 'Login page', 'featherlite-blocks' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Branding', 'featherlite-blocks' ); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[loginBrand]" value="1"<?php checked( ! empty( $o['loginBrand'] ) ); ?>> <?php esc_html_e( 'Show the site logo (or site icon) and the theme’s colours on the login page, linking to this site', 'featherlite-blocks' ); ?></label></td>
				</tr>
			</table>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
