<?php
/**
 * Plugin Name: Redirection Endpoint
 * Plugin URI: https://github.com/chadsten/wordpress-redirection-endpoint
 * Description: Provides a public REST API endpoint to export Redirection plugin redirects as CSV
 * Version: 1.0.0
 * Author: Chadsten Lowery
 * Author URI: https://www.chadsten.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: redirection-endpoint
 * Requires PHP: 7.4
 * Requires at least: 5.8
 * Requires Plugins: redirection
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin path constants
 */
define( 'REDIRECTION_ENDPOINT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'REDIRECTION_ENDPOINT_PLUGIN_FILE', __FILE__ );

/**
 * Load required WordPress functions
 */
if ( ! function_exists( 'is_plugin_active' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
}

/**
 * Load configuration and classes
 */
require_once REDIRECTION_ENDPOINT_PLUGIN_DIR . 'includes/default-configs.php';
require_once REDIRECTION_ENDPOINT_PLUGIN_DIR . 'includes/class-csv-processor.php';
require_once REDIRECTION_ENDPOINT_PLUGIN_DIR . 'includes/class-filename-manager.php';
require_once REDIRECTION_ENDPOINT_PLUGIN_DIR . 'includes/class-settings-manager.php';
require_once REDIRECTION_ENDPOINT_PLUGIN_DIR . 'includes/class-rest-api.php';
require_once REDIRECTION_ENDPOINT_PLUGIN_DIR . 'includes/class-admin-ui.php';

/**
 * Initialize the plugin
 *
 * Sets up all WordPress hooks for REST API and admin functionality.
 */
function redirection_endpoint_init() {
	// Initialize REST API
	Redirection_Endpoint_REST_API::init();

	// Initialize Admin UI
	Redirection_Endpoint_Admin_UI::init();

	// Add settings link on plugins page
	add_filter(
		'plugin_action_links_' . plugin_basename( REDIRECTION_ENDPOINT_PLUGIN_FILE ),
		array( 'Redirection_Endpoint_Admin_UI', 'add_plugin_action_links' )
	);
}

// Bootstrap the plugin
add_action( 'plugins_loaded', 'redirection_endpoint_init' );
