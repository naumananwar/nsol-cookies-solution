<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$settings   = isset( $this ) && isset( $this->settings ) ? $this->settings : get_option( 'nsol_cookies_settings', array() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$texts      = isset( $settings['texts'] ) ? $settings['texts'] : array(); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$categories = isset( $this ) && method_exists( $this, 'get_categories' ) ? $this->get_categories() : array(); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

if ( empty( $categories ) ) {
	global $wpdb;
	$categories = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
		"SELECT * FROM {$wpdb->prefix}nsol_cookie_categories WHERE is_active = 1 ORDER BY priority ASC"
	);
}
?>

<div id="nsol-cookie-preferences" class="nsol-preferences-modal" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Cookie Preferences', 'nsol-cookies-solution' ); ?>" style="display:none;">
	<div class="nsol-modal-overlay"></div>
	<div class="nsol-modal-container">
		<div class="nsol-modal-header">
			<h3><?php echo esc_html( isset( $texts['preferences_title'] ) ? $texts['preferences_title'] : __( 'Cookie Preferences', 'nsol-cookies-solution' ) ); ?></h3>
			<button type="button" class="nsol-modal-close" id="nsol-preferences-close" aria-label="<?php esc_attr_e( 'Close', 'nsol-cookies-solution' ); ?>">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
			</button>
		</div>

		<div class="nsol-modal-body">
			<?php if ( isset( $texts['preferences_description'] ) && $texts['preferences_description'] ) : ?>
			<p class="nsol-preferences-description"><?php echo esc_html( $texts['preferences_description'] ); ?></p>
			<?php endif; ?>

			<div class="nsol-categories-list">
				<?php foreach ( $categories as $cat ) : ?>
				<div class="nsol-category-item" data-category="<?php echo esc_attr( $cat->slug ); ?>">
					<div class="nsol-category-header">
						<div class="nsol-category-info">
							<h4 class="nsol-category-name"><?php echo esc_html( nsol_cookie_translate( $cat->name, 'category_' . $cat->id . '_name' ) ); ?></h4>
							<?php if ( $cat->is_required ) : ?>
							<span class="nsol-category-badge nsol-always-active"><?php echo esc_html( isset( $texts['always_active_text'] ) ? $texts['always_active_text'] : __( 'Always Active', 'nsol-cookies-solution' ) ); ?></span>
							<?php endif; ?>
						</div>
						<label class="nsol-toggle" <?php echo $cat->is_required ? 'style="opacity:0.5;pointer-events:none;"' : ''; ?>>
							<input type="checkbox" class="nsol-category-toggle" data-category="<?php echo esc_attr( $cat->slug ); ?>" <?php checked( $cat->is_required, 1 ); ?> <?php disabled( $cat->is_required, 1 ); ?>>
							<span class="nsol-toggle-slider"></span>
						</label>
					</div>
					<div class="nsol-category-description">
						<p><?php echo esc_html( nsol_cookie_translate( $cat->description, 'category_' . $cat->id . '_description' ) ); ?></p>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="nsol-modal-footer">
			<button type="button" class="nsol-btn nsol-btn-save" id="nsol-save-preferences">
				<?php echo esc_html( isset( $texts['save_settings_text'] ) ? $texts['save_settings_text'] : __( 'Save Preferences', 'nsol-cookies-solution' ) ); ?>
			</button>
		</div>
	</div>
</div>
