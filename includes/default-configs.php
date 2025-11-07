<?php
/**
 * Default Configuration Constants
 *
 * I don't feel like digging around code to edit stuff like this :)
 *
 * @package Redirection_Endpoint
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ============================================================================
 * PLUGIN METADATA
 * ============================================================================
 */

/**
 * Plugin version
 */
define( 'REDIRECTION_ENDPOINT_VERSION', '1.0.0' );

/**
 * ============================================================================
 * REST API CONFIGURATION
 * ============================================================================
 */

/**
 * REST API namespace
 */
define( 'REDIRECTION_ENDPOINT_API_NAMESPACE', 'redirection-endpoint/v1' );

/**
 * REST API route pattern (dynamic filename)
 * Pattern matches alphanumeric filenames with .csv extension
 */
define( 'REDIRECTION_ENDPOINT_API_ROUTE', '/(?P<filename>[a-zA-Z0-9]+\.csv)' );

/**
 * ============================================================================
 * CSV FIELD CONFIGURATION
 * ============================================================================
 */

/**
 * Default CSV fields to export
 *
 * These field names match Redirection's CSV export format.
 * If Redirection changes these fields in a future version, this plugin will need updating.
 *
 * Fields: source, target, regex, code, type, hits, title, status
 */
define( 'REDIRECTION_ENDPOINT_DEFAULT_FIELDS', array(
	'source',
	'target',
	'code',
) );

/**
 * Allowed CSV fields (validation list)
 *
 * Only fields in this array can be selected for export.
 */
define( 'REDIRECTION_ENDPOINT_ALLOWED_FIELDS', array(
	'source',
	'target',
	'regex',
	'code',
	'type',
	'hits',
	'title',
	'status',
) );

