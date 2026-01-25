<?php
/**
 * Plugin Name:       WPGenie
 * Description:       온라인서점 알라딘의 OPENAPI를 이용한 도서정보 블럭 플러그인.
 * Version:           0.0.1
 * Requires at least: 6.8
 * Requires PHP:      8.1
 * Author:            StarCube
 * Author URI:        https://starcube.kr/ 
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wpgenie

*
 * @package CreateBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/**
 * Registers the block using a `blocks-manifest.php` file, which improves the performance of block type registration.
 * Behind the scenes, it also registers all assets so they can be enqueued
 * through the block editor in the corresponding context.
 *
 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
 */
function create_block_wpgenie_block_init() {
	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` and registers the block type(s)
	 * based on the registered block metadata.
	 * Added in WordPress 6.8 to simplify the block metadata registration process added in WordPress 6.7.
	 *
	 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
	 */
	if ( function_exists( 'wp_register_block_types_from_metadata_collection' ) ) {
		wp_register_block_types_from_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
		return;
	}

	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` file.
	 * Added to WordPress 6.7 to improve the performance of block type registration.
	 *
	 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
	 */
	if ( function_exists( 'wp_register_block_metadata_collection' ) ) {
		wp_register_block_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
	}
	/**
	 * Registers the block type(s) in the `blocks-manifest.php` file.
	 *
	 * @see https://developer.wordpress.org/reference/functions/register_block_type/
	 */
	$manifest_data = require __DIR__ . '/build/blocks-manifest.php';
	foreach ( array_keys( $manifest_data ) as $block_type ) {
		register_block_type( __DIR__ . "/build/{$block_type}" );
	}
}
add_action( 'init', 'create_block_wpgenie_block_init' );
/**
 * Define plugin constants
 */
define( 'WPGENIE_VERSION', '0.1.0' );
define( 'WPGENIE_PATH', plugin_dir_path( __FILE__ ) );
define( 'WPGENIE_URL', plugin_dir_url( __FILE__ ) );

/**
 * Include required files
 */
require_once WPGENIE_PATH . 'includes/class-wpgenie-db.php';
require_once WPGENIE_PATH . 'includes/class-wpgenie-api.php';
require_once WPGENIE_PATH . 'includes/class-wpgenie-rest.php';

/**
 * Plugin activation hook
 */
function wpgenie_activate() {
	$db = new WPGenie_DB();
	$db->create_table();
}
register_activation_hook( __FILE__, 'wpgenie_activate' );
add_action(	'rest_api_init', array( 'WPGenie_REST', 'register_routes' ) );
require_once WPGENIE_PATH . 'admin/class-wpgenie-admin.php';

if ( is_admin() ) {
	new WPGenie_Admin();
}
