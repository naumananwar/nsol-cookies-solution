<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template variables passed via include scope
?>
<div class="wrap nsol-cookies-admin">
	<h1><?php esc_html_e( 'Consent Logs', 'nsol-cookies-solution' ); ?></h1>

	<div class="nsol-notice-area"></div>

	<div class="nsol-card">
		<div class="nsol-card-header">
			<h2><?php esc_html_e( 'Consent Records', 'nsol-cookies-solution' ); ?></h2>
			<button type="button" id="nsol-clear-logs" class="button button-secondary"><?php esc_html_e( 'Clear All Logs', 'nsol-cookies-solution' ); ?></button>
		</div>

		<?php if ( ! empty( $logs ) ) : ?>
		<table class="wp-list-table widefat fixed striped nsol-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'ID', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Visitor', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'IP', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Country', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Action', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Consent Data', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Date', 'nsol-cookies-solution' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $logs as $log ) : ?>
				<tr>
					<td><?php echo esc_html( $log->id ); ?></td>
					<td><code><?php echo esc_html( substr( $log->visitor_id, 0, 12 ) ) . '...'; ?></code></td>
					<td><?php echo esc_html( $log->ip_address ?: '-' ); ?></td>
					<td><?php echo esc_html( $log->country ?: '-' ); ?></td>
					<td><span class="nsol-badge nsol-badge-<?php echo esc_attr( $log->action_taken ); ?>"><?php echo esc_html( ucfirst( str_replace( '_', ' ', $log->action_taken ) ) ); ?></span></td>
					<td><button class="button nsol-view-consent-data" data-consent='<?php echo esc_attr( $log->consent_data ); ?>'><?php esc_html_e( 'View', 'nsol-cookies-solution' ); ?></button></td>
					<td><?php echo esc_html( $log->consented_at ); ?></td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<?php if ( $pages > 1 ) : ?>
		<div class="nsol-pagination">
			<?php
			echo paginate_links( array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				'base'      => add_query_arg( 'paged', '%#%' ),
				'format'    => '',
				'prev_text' => '&laquo;',
				'next_text' => '&raquo;',
				'total'     => $pages,
				'current'   => $paged,
			) );
			?>
		</div>
		<?php endif; ?>

		<?php else : ?>
		<p class="nsol-empty-state"><?php esc_html_e( 'No consent logs recorded yet. Logs will appear here when users interact with the cookie banner.', 'nsol-cookies-solution' ); ?></p>
		<?php endif; ?>
	</div>

	<div id="nsol-consent-data-modal" class="nsol-modal" style="display:none;">
		<div class="nsol-modal-content">
			<div class="nsol-modal-header">
				<h3><?php esc_html_e( 'Consent Data', 'nsol-cookies-solution' ); ?></h3>
				<button class="nsol-modal-close">&times;</button>
			</div>
			<div class="nsol-modal-body">
				<pre id="nsol-consent-data-display"></pre>
			</div>
		</div>
	</div>
</div>
