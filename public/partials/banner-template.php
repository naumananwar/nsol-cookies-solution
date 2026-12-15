<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$settings   = isset( $this ) && isset( $this->settings ) ? $this->settings : get_option( 'nsol_cookies_settings', array() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$general    = isset( $settings['general'] ) ? $settings['general'] : array(); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$texts      = isset( $settings['texts'] ) ? $settings['texts'] : array(); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

$position   = isset( $general['position'] ) ? $general['position'] : 'bottom'; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$layout     = isset( $general['layout'] ) ? $general['layout'] : 'banner'; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$animation  = isset( $settings['design']['animation'] ) ? $settings['design']['animation'] : 'fade'; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$dark_mode  = isset( $settings['design']['dark_mode'] ) && $settings['design']['dark_mode'] ? 'nsol-dark-mode' : ''; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
?>

<div id="nsol-cookie-banner" class="nsol-cookie-banner nsol-banner-<?php echo esc_attr( $position ); ?> nsol-layout-<?php echo esc_attr( $layout ); ?> nsol-animation-<?php echo esc_attr( $animation ); ?> <?php echo esc_attr( $dark_mode ); ?>" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Cookie Consent', 'nsol-cookies-solution' ); ?>" style="display:none;">
	<div class="nsol-banner-container">
		<div class="nsol-banner-content">
			<div class="nsol-banner-header">
				<h3 class="nsol-banner-title"><?php echo esc_html( isset( $texts['banner_title'] ) ? $texts['banner_title'] : __( 'We value your privacy', 'nsol-cookies-solution' ) ); ?></h3>
				<button type="button" class="nsol-banner-close" id="nsol-banner-close" aria-label="<?php esc_attr_e( 'Close', 'nsol-cookies-solution' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
				</button>
			</div>
			<div class="nsol-banner-message">
				<p><?php echo esc_html( isset( $texts['banner_message'] ) ? $texts['banner_message'] : '' ); ?></p>
			</div>

			<?php if ( ! empty( $general['privacy_policy_page'] ) || ! empty( $general['cookie_policy_page'] ) || ! empty( $general['impressum_page'] ) ) : ?>
			<div class="nsol-banner-links">
				<?php if ( ! empty( $general['privacy_policy_page'] ) ) : ?>
					<a href="<?php echo esc_url( get_permalink( intval( $general['privacy_policy_page'] ) ) ); ?>" class="nsol-banner-link"><?php echo esc_html( isset( $texts['privacy_policy_text'] ) ? $texts['privacy_policy_text'] : __( 'Privacy Policy', 'nsol-cookies-solution' ) ); ?></a>
				<?php endif; ?>
				<?php if ( ! empty( $general['cookie_policy_page'] ) ) : ?>
					<a href="<?php echo esc_url( get_permalink( intval( $general['cookie_policy_page'] ) ) ); ?>" class="nsol-banner-link"><?php echo esc_html( isset( $texts['cookie_policy_text'] ) ? $texts['cookie_policy_text'] : __( 'Cookie Policy', 'nsol-cookies-solution' ) ); ?></a>
				<?php endif; ?>
				<?php if ( ! empty( $general['impressum_page'] ) ) : ?>
					<a href="<?php echo esc_url( get_permalink( intval( $general['impressum_page'] ) ) ); ?>" class="nsol-banner-link"><?php echo esc_html( isset( $texts['impressum_text'] ) ? $texts['impressum_text'] : __( 'Impressum', 'nsol-cookies-solution' ) ); ?></a>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>

		<div class="nsol-banner-actions">
			<button type="button" class="nsol-btn nsol-btn-accept" id="nsol-accept-all">
				<?php echo esc_html( isset( $texts['accept_all_text'] ) ? $texts['accept_all_text'] : __( 'Accept All', 'nsol-cookies-solution' ) ); ?>
			</button>
			<?php if ( ! empty( $general['reject_button'] ) ) : ?>
			<button type="button" class="nsol-btn nsol-btn-decline" id="nsol-decline-all">
				<?php echo esc_html( isset( $texts['decline_all_text'] ) ? $texts['decline_all_text'] : __( 'Decline All', 'nsol-cookies-solution' ) ); ?>
			</button>
			<?php endif; ?>
			<button type="button" class="nsol-btn nsol-btn-settings" id="nsol-open-settings">
				<?php echo esc_html( isset( $texts['settings_text'] ) ? $texts['settings_text'] : __( 'Cookie Settings', 'nsol-cookies-solution' ) ); ?>
			</button>
		</div>
	</div>
</div>

<?php if ( $layout === 'popup' || $position === 'center' ) : ?>
<div id="nsol-banner-overlay" class="nsol-banner-overlay" style="display:none;"></div>
<?php endif; ?>
