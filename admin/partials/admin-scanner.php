<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template variables passed via include scope
?>
<div class="wrap nsol-cookies-admin">
	<h1><?php esc_html_e( 'Cookie Scanner', 'nsol-cookies-solution' ); ?></h1>

	<div class="nsol-notice-area"></div>

	<div class="nsol-admin-row">
		<div class="nsol-admin-col-6">
			<div class="nsol-card">
				<h2><?php esc_html_e( 'Scan Your Website', 'nsol-cookies-solution' ); ?></h2>
				<p><?php esc_html_e( 'The cookie scanner will analyze your website pages to detect cookies, third-party scripts, and embedded content. Detected cookies will be added to your cookie list for review.', 'nsol-cookies-solution' ); ?></p>

				<button type="button" id="nsol-run-scanner" class="button button-primary button-hero">
					<?php esc_html_e( 'Start Scan', 'nsol-cookies-solution' ); ?>
				</button>

				<div id="nsol-scanner-progress" style="display:none;margin-top:20px;">
					<div class="nsol-progress-bar">
						<div class="nsol-progress-fill" style="width:0%"></div>
					</div>
					<p id="nsol-scanner-status"><?php esc_html_e( 'Initializing scan...', 'nsol-cookies-solution' ); ?></p>
				</div>
			</div>
		</div>

		<div class="nsol-admin-col-6">
			<div class="nsol-card">
				<h2><?php esc_html_e( 'Last Scan Results', 'nsol-cookies-solution' ); ?></h2>
				<?php if ( $last_scan ) : ?>
				<div class="nsol-scan-info">
					<div class="nsol-scan-info-item">
						<span class="nsol-scan-info-label"><?php esc_html_e( 'Status', 'nsol-cookies-solution' ); ?></span>
						<span class="nsol-scan-info-value <?php echo esc_attr( $last_scan->status ); ?>"><?php echo esc_html( ucfirst( $last_scan->status ) ); ?></span>
					</div>
					<div class="nsol-scan-info-item">
						<span class="nsol-scan-info-label"><?php esc_html_e( 'Type', 'nsol-cookies-solution' ); ?></span>
						<span class="nsol-scan-info-value"><?php echo esc_html( ucfirst( $last_scan->scan_type ) ); ?></span>
					</div>
					<div class="nsol-scan-info-item">
						<span class="nsol-scan-info-label"><?php esc_html_e( 'Cookies Found', 'nsol-cookies-solution' ); ?></span>
						<span class="nsol-scan-info-value"><?php echo esc_html( $last_scan->cookies_found ); ?></span>
					</div>
					<div class="nsol-scan-info-item">
						<span class="nsol-scan-info-label"><?php esc_html_e( 'Started', 'nsol-cookies-solution' ); ?></span>
						<span class="nsol-scan-info-value"><?php echo esc_html( $last_scan->started_at ); ?></span>
					</div>
					<?php if ( $last_scan->completed_at ) : ?>
					<div class="nsol-scan-info-item">
						<span class="nsol-scan-info-label"><?php esc_html_e( 'Completed', 'nsol-cookies-solution' ); ?></span>
						<span class="nsol-scan-info-value"><?php echo esc_html( $last_scan->completed_at ); ?></span>
					</div>
					<?php endif; ?>
				</div>
				<?php else : ?>
				<p class="nsol-empty-state"><?php esc_html_e( 'No scans have been run yet. Click "Start Scan" to begin.', 'nsol-cookies-solution' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
