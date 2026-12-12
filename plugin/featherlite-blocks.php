<?php
/**
 * Plugin Name:       Featherlite Blocks
 * Plugin URI:        https://github.com/featherlite-wp/featherlite
 * Description:       Lightweight custom blocks for the Featherlite theme. Each block loads its CSS and JavaScript only on pages that use it.
 * Version:           0.1.1
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Author:            Featherlite contributors
 * Author URI:        https://github.com/featherlite-wp
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       featherlite-blocks
 * Domain Path:       /languages
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

define( 'FEATHERLITE_BLOCKS_VERSION', '0.1.1' );
define( 'FEATHERLITE_BLOCKS_DIR', plugin_dir_path( __FILE__ ) );
define( 'FEATHERLITE_BLOCKS_URL', plugin_dir_url( __FILE__ ) );


/**
 * Register every block found in build/blocks/.
 *
 * Each block's block.json declares its own style and view script, so WordPress
 * enqueues them only on pages where the block is rendered.
 */
function featherlite_blocks_register() {
	$build    = FEATHERLITE_BLOCKS_DIR . 'build/blocks';
	$manifest = FEATHERLITE_BLOCKS_DIR . 'build/blocks/blocks-manifest.php';

	if ( ! is_dir( $build ) ) {
		return;
	}

	// WordPress 6.8+: register all blocks from one cached manifest.
	if ( function_exists( 'wp_register_block_types_from_metadata_collection' ) && file_exists( $manifest ) ) {
		wp_register_block_types_from_metadata_collection( $build, $manifest );
		return;
	}

	// WordPress 6.6–6.7.
	foreach ( (array) glob( $build . '/*/block.json' ) as $file ) {
		register_block_type( dirname( $file ) );
	}
}
add_action( 'init', 'featherlite_blocks_register' );

/**
 * Put Featherlite blocks in their own inserter category.
 *
 * @param array $categories Existing block categories.
 * @return array
 */
function featherlite_blocks_category( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'featherlite',
			'title' => __( 'Featherlite', 'featherlite-blocks' ),
		)
	);
	return $categories;
}
add_filter( 'block_categories_all', 'featherlite_blocks_category' );

require FEATHERLITE_BLOCKS_DIR . 'includes/helpers.php';
require FEATHERLITE_BLOCKS_DIR . 'includes/extensions.php';
require FEATHERLITE_BLOCKS_DIR . 'includes/integrations.php';
require FEATHERLITE_BLOCKS_DIR . 'includes/patterns.php';
require FEATHERLITE_BLOCKS_DIR . 'includes/media.php';
require FEATHERLITE_BLOCKS_DIR . 'includes/content-types.php';
require FEATHERLITE_BLOCKS_DIR . 'includes/query.php';
require FEATHERLITE_BLOCKS_DIR . 'includes/templates.php';
require FEATHERLITE_BLOCKS_DIR . 'includes/header.php';
require FEATHERLITE_BLOCKS_DIR . 'includes/navigation.php';
require FEATHERLITE_BLOCKS_DIR . 'includes/settings.php';
require FEATHERLITE_BLOCKS_DIR . 'includes/page-settings.php';
require FEATHERLITE_BLOCKS_DIR . 'includes/site-tools.php';

register_activation_hook( __FILE__, 'featherlite_blocks_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

// Updates from GitHub releases (left out of the WordPress.org package).
if ( is_readable( FEATHERLITE_BLOCKS_DIR . 'includes/updater.php' ) ) {
	require FEATHERLITE_BLOCKS_DIR . 'includes/updater.php';
	new Featherlite_GitHub_Updater(
		array(
			'type'     => 'plugin',
			'slug'     => 'featherlite-blocks',
			'basename' => plugin_basename( __FILE__ ),
			'version'  => FEATHERLITE_BLOCKS_VERSION,
			'asset'    => 'featherlite-blocks.zip',
			'name'     => 'Featherlite Blocks',
		)
	);
}
