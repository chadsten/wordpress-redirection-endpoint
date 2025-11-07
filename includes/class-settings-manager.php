<?php
/**
 * Settings Management
 *
 * Handles all settings-related operations including:
 * - Saving and validating settings
 * - Preparing data for the settings view
 * - Checking if endpoint is enabled
 *
 * @package Redirection_Endpoint
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings Manager Class
 *
 * All methods are static as this is a utility class with no state.
 */
class Redirection_Endpoint_Settings_Manager {

	/**
	 * Redirection plugin main file path (for checking if active)
	 */
	const REDIRECTION_PLUGIN_PATH = 'redirection/redirection.php';

	/**
	 * WordPress option names
	 */
	const OPTION_ENABLED = 'redirection_endpoint_enabled';
	const OPTION_OBSCURE_FILENAME = 'redirection_endpoint_obscure_filename';
	const OPTION_OBSCURED_FILENAME = 'redirection_endpoint_obscured_filename';
	const OPTION_FIELDS = 'redirection_endpoint_fields';

	/**
	 * Check if endpoint is enabled
	 *
	 * @return bool True if enabled, false otherwise
	 */
	public static function is_endpoint_enabled() {
		return (bool) get_option( self::OPTION_ENABLED, true );
	}

	/**
	 * Check if Redirection plugin is active
	 *
	 * @return bool True if active, false otherwise
	 */
	public static function is_redirection_active() {
		return is_plugin_active( self::REDIRECTION_PLUGIN_PATH ) ||
		       class_exists( 'Red_FileIO' );
	}

	/**
	 * Handle settings form submission
	 *
	 * Processes the settings form POST data:
	 * - Verifies nonce and permissions
	 * - Saves enabled/disabled state
	 * - Saves obscure filename setting
	 * - Generates obscured filename when toggling on
	 * - Saves field selection
	 */
	public static function handle_settings_save() {
		// Verify nonce
		if ( ! isset( $_POST['redirection_endpoint_nonce'] ) ||
		     ! wp_verify_nonce( $_POST['redirection_endpoint_nonce'], Redirection_Endpoint_Admin_UI::NONCE_SETTINGS ) ) {
			wp_die( esc_html__( 'Invalid request', 'redirection-endpoint' ) );
		}

		// Check permissions
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'redirection-endpoint' ) );
		}

		// Get OLD obscure checkbox state BEFORE processing
		$old_obscure = get_option( self::OPTION_OBSCURE_FILENAME, false );

		// Process enabled checkbox
		$enabled = isset( $_POST['redirection_endpoint_enabled'] ) ? true : false;
		update_option( self::OPTION_ENABLED, $enabled );

		// Process obscure checkbox
		$new_obscure = isset( $_POST['redirection_endpoint_obscure_filename'] ) ? true : false;
		update_option( self::OPTION_OBSCURE_FILENAME, $new_obscure );

		// ONLY generate filename if toggling from OFF to ON
		if ( ! $old_obscure && $new_obscure ) {
			$filename = Redirection_Endpoint_Filename_Manager::generate_obscured_filename();
			update_option( self::OPTION_OBSCURED_FILENAME, $filename );
		}

		// Process field selection
		$fields = self::sanitize_field_selection( $_POST );
		update_option( self::OPTION_FIELDS, $fields );

		// Redirect back with success message
		wp_redirect( add_query_arg( 'settings-updated', 'true', wp_get_referer() ) );
		exit;
	}

	/**
	 * Sanitize field selection from POST data
	 *
	 * Validates that selected fields are from the allowed list.
	 * If no fields are selected, defaults to all fields.
	 *
	 * @param array $post_data POST data
	 * @return array Sanitized field array
	 */
	public static function sanitize_field_selection( $post_data ) {
		$fields = isset( $post_data['redirection_endpoint_fields'] ) ? $post_data['redirection_endpoint_fields'] : array();

		// Validate that fields are from allowed list
		$fields = array_intersect( $fields, REDIRECTION_ENDPOINT_ALLOWED_FIELDS );

		// If no fields selected, default to all fields
		if ( empty( $fields ) ) {
			$fields = REDIRECTION_ENDPOINT_DEFAULT_FIELDS;
		}

		return $fields;
	}

	/**
	 * Prepare data for settings view
	 *
	 * Gathers all necessary data for rendering the settings page.
	 *
	 * @return array Settings view data
	 */
	public static function prepare_settings_view_data() {
		return array(
			'enabled'        => get_option( self::OPTION_ENABLED, true ),
			'obscure'        => get_option( self::OPTION_OBSCURE_FILENAME, false ),
			'filename'       => Redirection_Endpoint_Filename_Manager::get_csv_filename(),
			'endpoint_url'   => Redirection_Endpoint_Filename_Manager::get_endpoint_url(),
			'enabled_fields' => get_option( self::OPTION_FIELDS, REDIRECTION_ENDPOINT_DEFAULT_FIELDS ),
		);
	}
}
