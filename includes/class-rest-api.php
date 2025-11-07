<?php
/**
 * REST API Handler
 *
 * Handles all REST API operations including:
 * - Registering REST routes
 * - Exporting CSV data
 * - Loading Redirection plugin classes
 * - Validating dependencies
 *
 * @package Redirection_Endpoint
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST API Class
 *
 * All methods are static as this is a utility class with no state.
 */
class Redirection_Endpoint_REST_API {

	/**
	 * Redirection plugin file I/O class path
	 */
	const REDIRECTION_FILEIO_PATH = '/redirection/models/file-io.php';

	/**
	 * Initialize REST API hooks
	 */
	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	/**
	 * Register REST API routes
	 */
	public static function register_routes() {
		register_rest_route(
			REDIRECTION_ENDPOINT_API_NAMESPACE,
			REDIRECTION_ENDPOINT_API_ROUTE,
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'export_csv' ),
				'permission_callback' => '__return_true', // Public endpoint - no authentication required
			)
		);
	}

	/**
	 * Export redirects as CSV
	 *
	 * Main endpoint handler that:
	 * 1. Validates the filename
	 * 2. Checks if endpoint is enabled
	 * 3. Checks if Redirection plugin is active
	 * 4. Loads Redirection classes
	 * 5. Gets CSV data
	 * 6. Outputs CSV and exits
	 *
	 * @param WP_REST_Request $request The REST request object
	 * @return WP_REST_Response|WP_Error Response object or error
	 */
	public static function export_csv( $request ) {
		// Validate the filename in the URL matches expected filename
		if ( ! Redirection_Endpoint_Filename_Manager::validate_filename( $request ) ) {
			return new WP_Error(
				'invalid_filename',
				'Invalid filename. Please use the correct endpoint URL.',
				array( 'status' => 404 )
			);
		}

		// Check if endpoint is enabled
		if ( ! Redirection_Endpoint_Settings_Manager::is_endpoint_enabled() ) {
			return new WP_Error(
				'endpoint_disabled',
				'CSV export endpoint is currently disabled.',
				array( 'status' => 404 )
			);
		}

		// Check if Redirection plugin is active
		if ( ! Redirection_Endpoint_Settings_Manager::is_redirection_active() ) {
			return new WP_Error(
				'redirection_not_active',
				'Redirection plugin is not active. Please install and activate it first.',
				array( 'status' => 503 )
			);
		}

		// Load Redirection classes if needed
		$load_result = self::load_redirection_classes();
		if ( is_wp_error( $load_result ) ) {
			return $load_result;
		}

		// Get CSV data
		$csv_data = self::get_csv_data();
		if ( is_wp_error( $csv_data ) ) {
			return $csv_data;
		}

		// Output CSV and exit
		self::output_csv( $csv_data );
	}

	/**
	 * Load Redirection plugin classes
	 *
	 * Loads the Redirection file I/O class if not already loaded.
	 *
	 * @return true|WP_Error True on success, WP_Error on failure
	 */
	private static function load_redirection_classes() {
		if ( ! class_exists( 'Red_FileIO' ) ) {
			$redirection_path = WP_PLUGIN_DIR . self::REDIRECTION_FILEIO_PATH;
			if ( file_exists( $redirection_path ) ) {
				require_once $redirection_path;
			} else {
				return new WP_Error(
					'redirection_class_not_found',
					'Redirection plugin file I/O class not found.',
					array( 'status' => 500 )
				);
			}
		}

		return true;
	}

	/**
	 * Get CSV data from Redirection plugin
	 *
	 * Calls Redirection's export function and filters the data
	 * based on enabled fields.
	 *
	 * @return string|WP_Error CSV data or WP_Error on failure
	 */
	private static function get_csv_data() {
		try {
			// Get CSV data from Redirection plugin
			$export_result = Red_FileIO::export( 'all', 'csv' );

			if ( empty( $export_result ) || ! is_array( $export_result ) || ! isset( $export_result['data'] ) ) {
				return new WP_Error(
					'export_failed',
					'Failed to export redirects or no redirects found.',
					array( 'status' => 500 )
				);
			}

			// Extract the raw CSV data from the result array
			$csv_data = $export_result['data'];

			if ( empty( $csv_data ) ) {
				return new WP_Error(
					'export_empty',
					'No redirect data available to export.',
					array( 'status' => 404 )
				);
			}

			// Get enabled fields and filter CSV
			$enabled_fields = get_option( Redirection_Endpoint_Settings_Manager::OPTION_FIELDS, REDIRECTION_ENDPOINT_DEFAULT_FIELDS );
			return Redirection_Endpoint_CSV_Processor::filter_csv_columns( $csv_data, $enabled_fields );

		} catch ( Exception $e ) {
			return new WP_Error(
				'export_exception',
				sprintf( 'Export failed with error: %s', $e->getMessage() ),
				array( 'status' => 500 )
			);
		}
	}

	/**
	 * Output CSV data with proper headers and exit
	 *
	 * Sets HTTP headers for CSV download and outputs the data.
	 * This function exits after output.
	 *
	 * @param string $csv_data The CSV data to output
	 */
	private static function output_csv( $csv_data ) {
		// Clear any previous output
		if ( ob_get_level() > 0 ) {
			ob_end_clean();
		}

		// Get filename from settings
		$filename = Redirection_Endpoint_Filename_Manager::get_csv_filename();

		// Set proper headers for CSV output
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: inline; filename="' . $filename . '"' );
		header( 'Cache-Control: no-cache, must-revalidate' );
		header( 'Expires: 0' );
		header( 'Pragma: public' );

		// Output the raw CSV data and exit
		echo $csv_data;
		exit;
	}
}
