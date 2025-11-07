<?php
/**
 * Admin UI Handler
 *
 * Handles all WordPress admin interface operations including:
 * - Adding settings page to admin menu
 * - Rendering the settings page
 * - Enqueuing admin scripts
 * - Checking plugin dependencies
 * - Adding plugin action links
 *
 * @package Redirection_Endpoint
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin UI Class
 *
 * All methods are static as this is a utility class with no state.
 */
class Redirection_Endpoint_Admin_UI {

	/**
	 * Admin UI configuration constants
	 */
	const ADMIN_PAGE_SLUG = 'redirection-endpoint';
	const NONCE_SETTINGS = 'redirection_endpoint_settings';
	const POST_ACTION_SAVE = 'redirection_endpoint_save';

	/**
	 * Initialize admin UI hooks
	 */
	public static function init() {
		add_action( 'admin_notices', array( __CLASS__, 'check_dependencies' ) );
		add_action( 'admin_menu', array( __CLASS__, 'add_settings_page' ), 20 );
		add_action( 'admin_post_' . self::POST_ACTION_SAVE, array( 'Redirection_Endpoint_Settings_Manager', 'handle_settings_save' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_scripts' ) );
	}

	/**
	 * Add settings link to plugins page
	 *
	 * @param array $links Existing plugin action links
	 * @return array Modified plugin action links
	 */
	public static function add_plugin_action_links( $links ) {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			admin_url( 'admin.php?page=' . self::ADMIN_PAGE_SLUG ),
			__( 'Settings', 'redirection-endpoint' )
		);

		array_unshift( $links, $settings_link );
		return $links;
	}

	/**
	 * Add settings page to WordPress admin menu
	 *
	 * Adds the settings page under Tools menu.
	 */
	public static function add_settings_page() {
		add_management_page(
			__( 'Redirection Endpoint Settings', 'redirection-endpoint' ),
			__( 'Redirection Endpoint', 'redirection-endpoint' ),
			'manage_options',
			self::ADMIN_PAGE_SLUG,
			array( __CLASS__, 'render_settings_page' )
		);
	}

	/**
	 * Enqueue admin scripts for settings page
	 *
	 * Loads JavaScript and localized strings for the settings page.
	 *
	 * @param string $hook The current admin page hook
	 */
	public static function enqueue_admin_scripts( $hook ) {
		// Only load on our settings page
		if ( $hook !== 'tools_page_' . self::ADMIN_PAGE_SLUG ) {
			return;
		}

		// Get plugin directory URL
		$plugin_dir = plugin_dir_url( dirname( __FILE__ ) );

		// Enqueue external JavaScript file
		wp_enqueue_script(
			'redirection-endpoint-admin',
			$plugin_dir . 'assets/js/admin-settings.js',
			array(),
			REDIRECTION_ENDPOINT_VERSION,
			true
		);

		// Localize script with translatable strings
		wp_localize_script(
			'redirection-endpoint-admin',
			'redirectionEndpointAdmin',
			array(
				'copyText'       => __( 'Copy URL', 'redirection-endpoint' ),
				'copiedText'     => __( 'Copied!', 'redirection-endpoint' ),
				'copyFailedText' => __( 'Failed to copy URL. Please copy manually.', 'redirection-endpoint' ),
			)
		);
	}

	/**
	 * Render settings page
	 *
	 * Loads the settings page template with prepared view data.
	 */
	public static function render_settings_page() {
		// Check user capabilities
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'redirection-endpoint' ) );
		}

		// Prepare view data
		$view_data = Redirection_Endpoint_Settings_Manager::prepare_settings_view_data();
		extract( $view_data );

		// Include template
		include plugin_dir_path( dirname( __FILE__ ) ) . 'admin/views/settings-page.php';
	}

	/**
	 * Display admin notice if Redirection plugin is not active
	 *
	 * Shows a warning notice in the admin if the required Redirection
	 * plugin is not installed or activated.
	 */
	public static function check_dependencies() {
		if ( ! Redirection_Endpoint_Settings_Manager::is_redirection_active() ) {
			printf(
				'<div class="notice notice-warning"><p>%s</p></div>',
				esc_html__(
					'Redirection Endpoint requires the Redirection plugin to be installed and active.',
					'redirection-endpoint'
				)
			);
		}
	}

}
