<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="wrap nsol-cookies-admin">
	<h1><?php esc_html_e( 'Import / Export', 'nsol-cookies-solution' ); ?></h1>

	<?php if ( isset( $_GET['imported'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['imported'] ) ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
	<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings imported successfully.', 'nsol-cookies-solution' ); ?></p></div>
	<?php endif; ?>

	<div class="nsol-admin-row">
		<div class="nsol-admin-col-6">
			<div class="nsol-card">
				<h2><?php esc_html_e( 'Export Settings', 'nsol-cookies-solution' ); ?></h2>
				<p><?php esc_html_e( 'Export your cookie categories, cookies, and all settings as a JSON file. Use this to backup or transfer your configuration.', 'nsol-cookies-solution' ); ?></p>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'nsol_cookies_export' ); ?>
					<input type="hidden" name="action" value="nsol_cookies_export">
					<button type="submit" class="button button-primary button-hero">
						<?php esc_html_e( 'Export Settings', 'nsol-cookies-solution' ); ?>
					</button>
				</form>
			</div>
		</div>

		<div class="nsol-admin-col-6">
			<div class="nsol-card">
				<h2><?php esc_html_e( 'Import Settings', 'nsol-cookies-solution' ); ?></h2>
				<p><?php esc_html_e( 'Import previously exported settings. This will overwrite your current categories, cookies, and settings.', 'nsol-cookies-solution' ); ?></p>

				<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'nsol_cookies_import' ); ?>
					<input type="hidden" name="action" value="nsol_cookies_import">
					<div class="nsol-form-group">
						<label for="import-file"><?php esc_html_e( 'Select JSON file', 'nsol-cookies-solution' ); ?></label>
						<input type="file" id="import-file" name="import_file" accept=".json" required>
					</div>
					<button type="submit" class="button button-primary button-hero" onclick="return confirm('<?php esc_attr_e( 'This will overwrite all current settings, categories, and cookies. Continue?', 'nsol-cookies-solution' ); ?>')">
						<?php esc_html_e( 'Import Settings', 'nsol-cookies-solution' ); ?>
					</button>
				</form>
			</div>
		</div>
	</div>
</div>
