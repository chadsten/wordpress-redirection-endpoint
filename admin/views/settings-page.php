<?php
/**
 * Admin Settings Page Template
 *
 * @package Redirection_Endpoint
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

	<?php if ( isset( $_GET['settings-updated'] ) ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Settings saved.', 'redirection-endpoint' ); ?></p>
		</div>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="redirection_endpoint_save">
		<?php wp_nonce_field( 'redirection_endpoint_settings', 'redirection_endpoint_nonce' ); ?>

		<table class="form-table">
			<tr>
				<th scope="row"><?php esc_html_e( 'Enable Public Endpoint', 'redirection-endpoint' ); ?></th>
				<td>
					<label>
						<input type="checkbox" name="redirection_endpoint_enabled" value="1" <?php checked( $enabled ); ?>>
						<?php esc_html_e( 'Enable the public CSV endpoint for all Redirection redirects', 'redirection-endpoint' ); ?>
					</label>
					<p class="description">
						<?php esc_html_e( 'When disabled, the endpoint will return a 404 error.', 'redirection-endpoint' ); ?>
					</p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Obscure Filename', 'redirection-endpoint' ); ?></th>
				<td>
					<label>
						<input type="checkbox" name="redirection_endpoint_obscure_filename" value="1" <?php checked( $obscure ); ?>>
						<?php esc_html_e( 'Use a random filename instead of "redirects.csv"', 'redirection-endpoint' ); ?>
					</label>
					<p class="description">
						<?php esc_html_e( 'Current filename:', 'redirection-endpoint' ); ?>
						<code><?php echo esc_html( $filename ); ?></code>
					</p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'CSV Fields', 'redirection-endpoint' ); ?></th>
				<td>
					<fieldset>
						<legend class="screen-reader-text"><?php esc_html_e( 'Select CSV fields to include', 'redirection-endpoint' ); ?></legend>
						<label>
							<input type="checkbox" name="redirection_endpoint_fields[]" value="source" <?php checked( in_array( 'source', $enabled_fields ) ); ?>>
							<?php esc_html_e( 'Source URL', 'redirection-endpoint' ); ?>
						</label><br>
						<label>
							<input type="checkbox" name="redirection_endpoint_fields[]" value="target" <?php checked( in_array( 'target', $enabled_fields ) ); ?>>
							<?php esc_html_e( 'Target URL', 'redirection-endpoint' ); ?>
						</label><br>
						<label>
							<input type="checkbox" name="redirection_endpoint_fields[]" value="regex" <?php checked( in_array( 'regex', $enabled_fields ) ); ?>>
							<?php esc_html_e( 'Regex', 'redirection-endpoint' ); ?>
						</label><br>
						<label>
							<input type="checkbox" name="redirection_endpoint_fields[]" value="code" <?php checked( in_array( 'code', $enabled_fields ) ); ?>>
							<?php esc_html_e( 'HTTP Code', 'redirection-endpoint' ); ?>
						</label><br>
						<label>
							<input type="checkbox" name="redirection_endpoint_fields[]" value="type" <?php checked( in_array( 'type', $enabled_fields ) ); ?>>
							<?php esc_html_e( 'Type', 'redirection-endpoint' ); ?>
						</label><br>
						<label>
							<input type="checkbox" name="redirection_endpoint_fields[]" value="hits" <?php checked( in_array( 'hits', $enabled_fields ) ); ?>>
							<?php esc_html_e( 'Hits', 'redirection-endpoint' ); ?>
						</label><br>
						<label>
							<input type="checkbox" name="redirection_endpoint_fields[]" value="title" <?php checked( in_array( 'title', $enabled_fields ) ); ?>>
							<?php esc_html_e( 'Title', 'redirection-endpoint' ); ?>
						</label><br>
						<label>
							<input type="checkbox" name="redirection_endpoint_fields[]" value="status" <?php checked( in_array( 'status', $enabled_fields ) ); ?>>
							<?php esc_html_e( 'Status', 'redirection-endpoint' ); ?>
						</label><br>
					</fieldset>
					<p class="description">
						<?php esc_html_e( 'Select which fields to include in the CSV content accessible via the endpoint.', 'redirection-endpoint' ); ?>
					</p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Download CSV', 'redirection-endpoint' ); ?></th>
				<td>
					<p>
						<button type="button" class="button button-secondary" id="copy-endpoint-url"><?php esc_html_e( 'Copy URL', 'redirection-endpoint' ); ?></button>
						<a href="<?php echo esc_url( $endpoint_url ); ?>" class="button button-primary" target="_blank" style="margin-left: 10px;">
							<?php esc_html_e( 'Download CSV', 'redirection-endpoint' ); ?>
						</a>
						<span id="copy-feedback" style="display:none; color: green; margin-left: 10px;">✓ <?php esc_html_e( 'Copied!', 'redirection-endpoint' ); ?></span>
					</p>
					<p class="description">
						<?php esc_html_e( 'Endpoint:', 'redirection-endpoint' ); ?>
						<code id="redirection-endpoint-url"><?php echo esc_html( $endpoint_url ); ?></code>
					</p>
				</td>
			</tr>
		</table>

		<?php submit_button(); ?>
	</form>
</div>
