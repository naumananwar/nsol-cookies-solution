<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template variables passed via include scope
?>
<div class="wrap nsol-cookies-admin">
	<h1><?php esc_html_e( 'NSOL Cookie Solution', 'nsol-cookies-solution' ); ?></h1>

	<div class="nsol-stats-grid">
		<div class="nsol-stat-card">
			<span class="nsol-stat-value"><?php echo esc_html( $total_cookies ); ?></span>
			<span class="nsol-stat-label"><?php esc_html_e( 'Cookies Tracked', 'nsol-cookies-solution' ); ?></span>
		</div>
		<div class="nsol-stat-card">
			<span class="nsol-stat-value"><?php echo esc_html( $total_categories ); ?></span>
			<span class="nsol-stat-label"><?php esc_html_e( 'Categories', 'nsol-cookies-solution' ); ?></span>
		</div>
		<div class="nsol-stat-card">
			<span class="nsol-stat-value"><?php echo esc_html( $total_logs ); ?></span>
			<span class="nsol-stat-label"><?php esc_html_e( 'Consent Records', 'nsol-cookies-solution' ); ?></span>
		</div>
		<div class="nsol-stat-card" id="nsol-today-consents">
			<span class="nsol-stat-value">-</span>
			<span class="nsol-stat-label"><?php esc_html_e( "Today's Consents", 'nsol-cookies-solution' ); ?></span>
		</div>
	</div>

	<div class="nsol-admin-row">
		<div class="nsol-admin-col-7">
			<div class="nsol-card">
				<h2><?php esc_html_e( 'Consent Overview', 'nsol-cookies-solution' ); ?></h2>
				<div class="nsol-consent-chart-container">
					<canvas id="nsol-consent-chart" width="400" height="200"></canvas>
				</div>
				<?php if ( ! empty( $consent_stats ) ) : ?>
				<div class="nsol-consent-breakdown">
					<?php foreach ( $consent_stats as $stat ) : ?>
						<div class="nsol-breakdown-item">
							<span class="nsol-breakdown-label"><?php echo esc_html( ucfirst( str_replace( '_', ' ', $stat->action_taken ) ) ); ?></span>
							<span class="nsol-breakdown-value"><?php echo esc_html( $stat->count ); ?></span>
						</div>

					<?php endforeach; ?>
				</div>
				<?php else : ?>
				<p class="nsol-empty-state"><?php esc_html_e( 'No consent data yet. Consents will appear here as users interact with the cookie banner.', 'nsol-cookies-solution' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<div class="nsol-admin-col-5">
			<div class="nsol-card">
				<h2><?php esc_html_e( 'Recent Consents', 'nsol-cookies-solution' ); ?></h2>
				<?php if ( ! empty( $recent_logs ) ) : ?>
				<table class="nsol-recent-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Action', 'nsol-cookies-solution' ); ?></th>
							<th><?php esc_html_e( 'Time', 'nsol-cookies-solution' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $recent_logs as $log ) : ?>
						<tr>
							<td><span class="nsol-badge nsol-badge-<?php echo esc_attr( $log->action_taken ); ?>"><?php echo esc_html( ucfirst( str_replace( '_', ' ', $log->action_taken ) ) ); ?></span></td>
							<td><?php echo esc_html( human_time_diff( strtotime( $log->consented_at ), current_time( 'timestamp' ) ) . ' ' . __( 'ago', 'nsol-cookies-solution' ) ); ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<?php else : ?>
				<p class="nsol-empty-state"><?php esc_html_e( 'No recent consent records.', 'nsol-cookies-solution' ); ?></p>
				<?php endif; ?>
			</div>
			<div class="nsol-card">
				<h2><?php esc_html_e( 'Quick Links', 'nsol-cookies-solution' ); ?></h2>
				<ul class="nsol-quick-links">
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=nsol-cookies-categories' ) ); ?>"><?php esc_html_e( 'Manage Cookie Categories', 'nsol-cookies-solution' ); ?></a></li>
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=nsol-cookies-design' ) ); ?>"><?php esc_html_e( 'Customize Banner Design', 'nsol-cookies-solution' ); ?></a></li>
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=nsol-cookies-scanner' ) ); ?>"><?php esc_html_e( 'Run Cookie Scanner', 'nsol-cookies-solution' ); ?></a></li>
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=nsol-cookies-settings' ) ); ?>"><?php esc_html_e( 'Configure Settings', 'nsol-cookies-solution' ); ?></a></li>
				</ul>
			</div>
		</div>
	</div>
</div>
