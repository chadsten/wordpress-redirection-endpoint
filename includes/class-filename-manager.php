<?php
/**
 * Filename Management
 *
 * Handles all filename-related operations including:
 * - Getting the current CSV filename based on settings
 * - Generating obscured filenames
 * - Validating filename requests
 * - Building endpoint URLs
 *
 * @package Redirection_Endpoint
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Filename Manager Class
 *
 * All methods are static as this is a utility class with no state.
 */
class Redirection_Endpoint_Filename_Manager {

	/**
	 * Default CSV filename when obscure mode is disabled
	 */
	const DEFAULT_FILENAME = 'redirects.csv';

	/**
	 * Get CSV filename based on settings
	 *
	 * Returns either the default filename or an obscured filename
	 * depending on the obscure setting.
	 *
	 * @return string The filename to use for CSV export
	 */
	public static function get_csv_filename() {
		$obscure = get_option( Redirection_Endpoint_Settings_Manager::OPTION_OBSCURE_FILENAME, false );

		if ( $obscure ) {
			$filename = get_option( Redirection_Endpoint_Settings_Manager::OPTION_OBSCURED_FILENAME, '' );
			if ( empty( $filename ) ) {
				// Generate if not exists
				$filename = self::generate_obscured_filename();
				update_option( Redirection_Endpoint_Settings_Manager::OPTION_OBSCURED_FILENAME, $filename );
			}
			return $filename;
		}

		return self::DEFAULT_FILENAME;
	}

	/**
	 * Generate a random obscured filename
	 *
	 * Creates a 12-character lowercase alphanumeric filename with .csv extension.
	 * This provides security through obscurity for the endpoint.
	 *
	 * @return string Random filename with .csv extension
	 */
	public static function generate_obscured_filename() {
		// Generate 12 character alphanumeric string
		$random = wp_generate_password( 12, false );
		return strtolower( $random ) . '.csv';
	}

	/**
	 * Get current endpoint URL based on filename settings
	 *
	 * Builds the full REST API endpoint URL using the current filename.
	 *
	 * @return string The full REST API endpoint URL
	 */
	public static function get_endpoint_url() {
		$filename = self::get_csv_filename();
		return rest_url( REDIRECTION_ENDPOINT_API_NAMESPACE . '/' . $filename );
	}

	/**
	 * Validate filename in request
	 *
	 * Checks if the filename in the URL matches the expected filename
	 * from settings. This prevents unauthorized access when obscure mode is enabled.
	 *
	 * @param WP_REST_Request $request The REST request object
	 * @return bool True if valid, false otherwise
	 */
	public static function validate_filename( $request ) {
		$url_filename = $request->get_param( 'filename' );
		$expected_filename = self::get_csv_filename();

		return $url_filename === $expected_filename;
	}
}
