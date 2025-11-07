<?php
/**
 * CSV Processing Utilities
 *
 * Handles all CSV data manipulation including:
 * - Filtering columns based on enabled fields
 * - Parsing and processing CSV rows
 * - Escaping CSV values
 *
 * @package Redirection_Endpoint
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * CSV Processor Class
 *
 * All methods are static as this is a utility class with no state.
 */
class Redirection_Endpoint_CSV_Processor {

	/**
	 * Filter CSV columns based on enabled fields
	 *
	 * Takes raw CSV data and returns filtered CSV with only selected columns.
	 *
	 * @param string $csv_data The raw CSV data
	 * @param array  $enabled_fields Array of field names to include
	 * @return string Filtered CSV data
	 */
	public static function filter_csv_columns( $csv_data, $enabled_fields ) {
		// Parse CSV
		$lines = explode( "\n", $csv_data );
		if ( empty( $lines ) ) {
			return $csv_data;
		}

		// Get header row
		$header = str_getcsv( $lines[0] );

		// Find indices of enabled fields
		$indices = self::get_field_indices( $header, $enabled_fields );

		// If no valid indices found, return original data
		if ( empty( $indices ) ) {
			return $csv_data;
		}

		// Filter each row
		$filtered_lines = array();
		foreach ( $lines as $line ) {
			if ( empty( trim( $line ) ) ) {
				continue;
			}
			$row = str_getcsv( $line );
			$filtered_row = self::extract_fields_from_row( $row, $indices );
			$escaped_row = self::escape_csv_row( $filtered_row );
			$filtered_lines[] = implode( ',', $escaped_row );
		}

		return implode( "\n", $filtered_lines );
	}

	/**
	 * Get field indices from header
	 *
	 * Maps field names to their column positions in the CSV header.
	 *
	 * @param array $header Header row from CSV
	 * @param array $enabled_fields Enabled field names
	 * @return array Array of field indices (column positions)
	 */
	public static function get_field_indices( $header, $enabled_fields ) {
		$indices = array();
		foreach ( $enabled_fields as $field ) {
			$index = array_search( $field, $header, true );
			if ( $index !== false ) {
				$indices[] = $index;
			}
		}
		return $indices;
	}

	/**
	 * Extract fields from row based on indices
	 *
	 * Pulls specific columns from a CSV row based on their positions.
	 *
	 * @param array $row Row data from CSV
	 * @param array $indices Field indices to extract
	 * @return array Filtered row data with only selected fields
	 */
	public static function extract_fields_from_row( $row, $indices ) {
		$filtered_row = array();
		foreach ( $indices as $index ) {
			$filtered_row[] = isset( $row[ $index ] ) ? $row[ $index ] : '';
		}
		return $filtered_row;
	}

	/**
	 * Escape CSV row values
	 *
	 * Properly escapes values for CSV format:
	 * - Doubles internal quotes
	 * - Wraps in quotes if contains comma, quote, or newline
	 *
	 * @param array $row Row data to escape
	 * @return array Escaped row data ready for CSV output
	 */
	public static function escape_csv_row( $row ) {
		return array_map(
			function( $value ) {
				// Escape quotes by doubling them
				$value = str_replace( '"', '""', $value );
				// Wrap in quotes if contains comma, quote, or newline
				if ( strpos( $value, ',' ) !== false || strpos( $value, '"' ) !== false || strpos( $value, "\n" ) !== false ) {
					return '"' . $value . '"';
				}
				return $value;
			},
			$row
		);
	}
}
