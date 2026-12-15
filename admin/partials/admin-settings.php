<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$general  = array_merge( array( // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	'enabled' => 1, 'position' => 'bottom', 'layout' => 'banner', 'consent_mode' => 'opt_in',
	'consent_expiry' => 365, 'auto_accept' => 0, 'reject_button' => 1,
	'close_on_click_outside' => 0, 'show_again_tab' => 1, 'show_again_position' => 'bottom_right',
	'privacy_policy_page' => 0, 'cookie_policy_page' => 0, 'impressum_page' => 0,
), isset( $settings['general'] ) ? $settings['general'] : array() );
$texts    = array_merge( array( // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	'banner_title' => '', 'banner_message' => '', 'accept_all_text' => '', 'decline_all_text' => '',
	'settings_text' => '', 'save_settings_text' => '', 'privacy_policy_text' => '',
	'cookie_policy_text' => '', 'show_again_text' => '', 'preferences_title' => '',
	'preferences_description' => '',
), isset( $settings['texts'] ) ? $settings['texts'] : array() );
$advanced = array_merge( array( // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	'enable_geo' => 0, 'geo_service' => 'cloudflare', 'default_behavior' => 'opt_in',
	'gdpr_countries' => '', 'ccpa_regions' => '', 'block_scripts' => 1,
	'block_unknown_scripts' => 0, 'cookie_declaration' => 1, 'consent_logging' => 1,
	'anonymize_ip' => 1, 'log_retention_days' => 365, 'disable_on_pages' => '',
	'disable_for_roles' => '',
), isset( $settings['advanced'] ) ? $settings['advanced'] : array() );
?>
<div class="wrap nsol-cookies-admin">
	<h1><?php esc_html_e( 'Settings', 'nsol-cookies-solution' ); ?></h1>

	<div class="nsol-notice-area"></div>

	<form method="post" action="options.php" class="nsol-settings-form">
		<?php settings_fields( 'nsol_cookies_settings_group' ); ?>

		<div class="nsol-card">
			<h2><?php esc_html_e( 'Cookie Banner', 'nsol-cookies-solution' ); ?></h2>
			<div class="nsol-toggle-wrap <?php echo ! $general['enabled'] ? 'nsol-disabled' : ''; ?>">
				<label class="nsol-toggle">
					<input type="checkbox" name="nsol_cookies_settings[general][enabled]" value="1" <?php checked( $general['enabled'], 1 ); ?> id="nsol-toggle-banner">
					<span class="nsol-toggle-slider"></span>
				</label>
				<div>
					<div class="nsol-toggle-label"><?php esc_html_e( 'Enable Cookie Banner', 'nsol-cookies-solution' ); ?></div>
					<p class="nsol-help" style="margin:2px 0 0"><?php esc_html_e( 'Turn off to hide the cookie banner and preferences modal from all visitors.', 'nsol-cookies-solution' ); ?></p>
				</div>
				<span class="nsol-toggle-status <?php echo ! $general['enabled'] ? 'nsol-off' : ''; ?>" id="nsol-toggle-status">
					<?php echo $general['enabled'] ? esc_html__( 'Active', 'nsol-cookies-solution' ) : esc_html__( 'Disabled', 'nsol-cookies-solution' ); ?>
				</span>
			</div>
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-4">
					<label><?php esc_html_e( 'Banner Position', 'nsol-cookies-solution' ); ?></label>
					<div class="nsol-position-grid">
						<?php
						$positions = array( // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
							'top'          => array( 'label' => __( 'Top', 'nsol-cookies-solution' ), 'icon' => 'top' ),
							'bottom'       => array( 'label' => __( 'Bottom', 'nsol-cookies-solution' ), 'icon' => 'bottom' ),
							'top-left'     => array( 'label' => __( 'Top Left', 'nsol-cookies-solution' ), 'icon' => 'top-left' ),
							'top-right'    => array( 'label' => __( 'Top Right', 'nsol-cookies-solution' ), 'icon' => 'top-right' ),
							'bottom-left'  => array( 'label' => __( 'Bottom Left', 'nsol-cookies-solution' ), 'icon' => 'bottom-left' ),
							'bottom-right' => array( 'label' => __( 'Bottom Right', 'nsol-cookies-solution' ), 'icon' => 'bottom-right' ),
							'center'       => array( 'label' => __( 'Center', 'nsol-cookies-solution' ), 'icon' => 'center' ),
						);
						foreach ( $positions as $nsol_val => $nsol_pos ) :
							$nsol_sel = $general['position'] === $nsol_val;
						?>
						<label class="nsol-pos-card <?php echo $nsol_sel ? 'active' : ''; ?>" data-value="<?php echo esc_attr( $nsol_val ); ?>">
							<input type="radio" name="nsol_cookies_settings[general][position]" value="<?php echo esc_attr( $nsol_val ); ?>" <?php checked( $nsol_sel ); ?>>
							<span class="nsol-pos-visual nsol-pos-<?php echo esc_attr( $nsol_pos['icon'] ); ?>">
								<span class="nsol-pos-bar"></span>
							</span>
							<span class="nsol-pos-label"><?php echo esc_html( $nsol_pos['label'] ); ?></span>
						</label>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label for="general-layout"><?php esc_html_e( 'Banner Layout', 'nsol-cookies-solution' ); ?></label>
					<select id="general-layout" name="nsol_cookies_settings[general][layout]" class="nsol-select">
						<option value="banner" <?php selected( $general['layout'], 'banner' ); ?>><?php esc_html_e( 'Banner Bar', 'nsol-cookies-solution' ); ?></option>
						<option value="popup" <?php selected( $general['layout'], 'popup' ); ?>><?php esc_html_e( 'Popup Modal', 'nsol-cookies-solution' ); ?></option>
						<option value="box" <?php selected( $general['layout'], 'box' ); ?>><?php esc_html_e( 'Floating Box', 'nsol-cookies-solution' ); ?></option>
						<option value="slide-in" <?php selected( $general['layout'], 'slide-in' ); ?>><?php esc_html_e( 'Slide In', 'nsol-cookies-solution' ); ?></option>
					</select>
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label for="general-consent-mode"><?php esc_html_e( 'Consent Mode', 'nsol-cookies-solution' ); ?></label>
					<select id="general-consent-mode" name="nsol_cookies_settings[general][consent_mode]" class="nsol-select">
						<option value="opt_in" <?php selected( $general['consent_mode'], 'opt_in' ); ?>><?php esc_html_e( 'Opt-In (GDPR)', 'nsol-cookies-solution' ); ?></option>
						<option value="opt_out" <?php selected( $general['consent_mode'], 'opt_out' ); ?>><?php esc_html_e( 'Opt-Out (CCPA)', 'nsol-cookies-solution' ); ?></option>
					</select>
				</div>
			</div>

			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-3">
					<label for="general-consent-expiry"><?php esc_html_e( 'Consent Expiry (days)', 'nsol-cookies-solution' ); ?></label>
					<input type="number" id="general-consent-expiry" name="nsol_cookies_settings[general][consent_expiry]" value="<?php echo esc_attr( $general['consent_expiry'] ); ?>" class="nsol-input" min="1" max="3650">
				</div>
				<div class="nsol-form-group nsol-col-3">
					<label class="nsol-checkbox-label"><input type="checkbox" name="nsol_cookies_settings[general][auto_accept]" value="1" <?php checked( $general['auto_accept'], 1 ); ?>><?php esc_html_e( 'Auto-accept on scroll', 'nsol-cookies-solution' ); ?></label>
				</div>
				<div class="nsol-form-group nsol-col-3">
					<label class="nsol-checkbox-label"><input type="checkbox" name="nsol_cookies_settings[general][reject_button]" value="1" <?php checked( $general['reject_button'], 1 ); ?>><?php esc_html_e( 'Show Decline button', 'nsol-cookies-solution' ); ?></label>
				</div>
				<div class="nsol-form-group nsol-col-3">
					<label class="nsol-checkbox-label"><input type="checkbox" name="nsol_cookies_settings[general][close_on_click_outside]" value="1" <?php checked( $general['close_on_click_outside'], 1 ); ?>><?php esc_html_e( 'Close on click outside', 'nsol-cookies-solution' ); ?></label>
				</div>
			</div>

			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-4">
					<label class="nsol-checkbox-label"><input type="checkbox" name="nsol_cookies_settings[general][show_again_tab]" value="1" <?php checked( $general['show_again_tab'], 1 ); ?>><?php esc_html_e( 'Show "Cookie Settings" tab', 'nsol-cookies-solution' ); ?></label>
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label for="general-show-again-position"><?php esc_html_e( 'Tab Position', 'nsol-cookies-solution' ); ?></label>
					<select id="general-show-again-position" name="nsol_cookies_settings[general][show_again_position]" class="nsol-select">
						<option value="bottom_left" <?php selected( $general['show_again_position'], 'bottom_left' ); ?>><?php esc_html_e( 'Bottom Left', 'nsol-cookies-solution' ); ?></option>
						<option value="bottom_right" <?php selected( $general['show_again_position'], 'bottom_right' ); ?>><?php esc_html_e( 'Bottom Right', 'nsol-cookies-solution' ); ?></option>
					</select>
				</div>
			</div>

			<h3><?php esc_html_e( 'Linked Pages', 'nsol-cookies-solution' ); ?></h3>
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-4">
					<label for="general-privacy-page"><?php esc_html_e( 'Privacy Policy Page', 'nsol-cookies-solution' ); ?></label>
					<?php wp_dropdown_pages( array(
						'name'             => 'nsol_cookies_settings[general][privacy_policy_page]',
						'id'               => 'general-privacy-page',
						'selected'         => intval( $general['privacy_policy_page'] ),
						'show_option_none' => esc_html__( 'Select a page', 'nsol-cookies-solution' ),
						'class'            => 'nsol-select',
					) ); ?>
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label for="general-cookie-page"><?php esc_html_e( 'Cookie Policy Page', 'nsol-cookies-solution' ); ?></label>
					<?php wp_dropdown_pages( array(
						'name'             => 'nsol_cookies_settings[general][cookie_policy_page]',
						'id'               => 'general-cookie-page',
						'selected'         => intval( $general['cookie_policy_page'] ),
						'show_option_none' => esc_html__( 'Select a page', 'nsol-cookies-solution' ),
						'class'            => 'nsol-select',
					) ); ?>
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label for="general-impressum-page"><?php esc_html_e( 'Impressum / Legal Page', 'nsol-cookies-solution' ); ?></label>
					<?php wp_dropdown_pages( array(
						'name'             => 'nsol_cookies_settings[general][impressum_page]',
						'id'               => 'general-impressum-page',
						'selected'         => intval( $general['impressum_page'] ),
						'show_option_none' => esc_html__( 'Select a page', 'nsol-cookies-solution' ),
						'class'            => 'nsol-select',
					) ); ?>
				</div>
			</div>
		</div>

		<div class="nsol-card">
			<h2><?php esc_html_e( 'Text Customization', 'nsol-cookies-solution' ); ?></h2>
			<p class="nsol-help"><?php esc_html_e( 'Customize all text displayed in the cookie banner and preference modal.', 'nsol-cookies-solution' ); ?></p>
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-6">
					<label for="text-banner-title"><?php esc_html_e( 'Banner Title', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="text-banner-title" name="nsol_cookies_settings[texts][banner_title]" value="<?php echo esc_attr( $texts['banner_title'] ); ?>" class="nsol-input">
				</div>
				<div class="nsol-form-group nsol-col-6">
					<label for="text-banner-message"><?php esc_html_e( 'Banner Message', 'nsol-cookies-solution' ); ?></label>
					<textarea id="text-banner-message" name="nsol_cookies_settings[texts][banner_message]" class="nsol-textarea" rows="3"><?php echo esc_textarea( $texts['banner_message'] ); ?></textarea>
				</div>
			</div>
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-3">
					<label for="text-accept-all"><?php esc_html_e( 'Accept All Button', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="text-accept-all" name="nsol_cookies_settings[texts][accept_all_text]" value="<?php echo esc_attr( $texts['accept_all_text'] ); ?>" class="nsol-input">
				</div>
				<div class="nsol-form-group nsol-col-3">
					<label for="text-decline-all"><?php esc_html_e( 'Decline All Button', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="text-decline-all" name="nsol_cookies_settings[texts][decline_all_text]" value="<?php echo esc_attr( $texts['decline_all_text'] ); ?>" class="nsol-input">
				</div>
				<div class="nsol-form-group nsol-col-3">
					<label for="text-settings"><?php esc_html_e( 'Settings Button', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="text-settings" name="nsol_cookies_settings[texts][settings_text]" value="<?php echo esc_attr( $texts['settings_text'] ); ?>" class="nsol-input">
				</div>
				<div class="nsol-form-group nsol-col-3">
					<label for="text-save-settings"><?php esc_html_e( 'Save Preferences', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="text-save-settings" name="nsol_cookies_settings[texts][save_settings_text]" value="<?php echo esc_attr( $texts['save_settings_text'] ); ?>" class="nsol-input">
				</div>
			</div>
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-4">
					<label for="text-privacy-policy"><?php esc_html_e( 'Privacy Policy Link', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="text-privacy-policy" name="nsol_cookies_settings[texts][privacy_policy_text]" value="<?php echo esc_attr( $texts['privacy_policy_text'] ); ?>" class="nsol-input">
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label for="text-cookie-policy"><?php esc_html_e( 'Cookie Policy Link', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="text-cookie-policy" name="nsol_cookies_settings[texts][cookie_policy_text]" value="<?php echo esc_attr( $texts['cookie_policy_text'] ); ?>" class="nsol-input">
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label for="text-show-again"><?php esc_html_e( 'Show Again Tab', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="text-show-again" name="nsol_cookies_settings[texts][show_again_text]" value="<?php echo esc_attr( $texts['show_again_text'] ); ?>" class="nsol-input">
				</div>
			</div>
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-6">
					<label for="text-preferences-title"><?php esc_html_e( 'Preferences Modal Title', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="text-preferences-title" name="nsol_cookies_settings[texts][preferences_title]" value="<?php echo esc_attr( $texts['preferences_title'] ); ?>" class="nsol-input">
				</div>
				<div class="nsol-form-group nsol-col-6">
					<label for="text-preferences-desc"><?php esc_html_e( 'Preferences Modal Description', 'nsol-cookies-solution' ); ?></label>
					<textarea id="text-preferences-desc" name="nsol_cookies_settings[texts][preferences_description]" class="nsol-textarea" rows="2"><?php echo esc_textarea( $texts['preferences_description'] ); ?></textarea>
				</div>
			</div>
		</div>

		<div class="nsol-card">
			<h2><?php esc_html_e( 'Advanced Settings', 'nsol-cookies-solution' ); ?></h2>

			<h3><?php esc_html_e( 'Geo-Targeting', 'nsol-cookies-solution' ); ?></h3>
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-3">
					<label class="nsol-checkbox-label"><input type="checkbox" name="nsol_cookies_settings[advanced][enable_geo]" value="1" <?php checked( $advanced['enable_geo'], 1 ); ?>><?php esc_html_e( 'Enable Geo-Targeting', 'nsol-cookies-solution' ); ?></label>
				</div>
				<div class="nsol-form-group nsol-col-3">
					<label for="advanced-geo-service"><?php esc_html_e( 'Geo Service', 'nsol-cookies-solution' ); ?></label>
					<select id="advanced-geo-service" name="nsol_cookies_settings[advanced][geo_service]" class="nsol-select">
						<option value="cloudflare" <?php selected( $advanced['geo_service'], 'cloudflare' ); ?>>Cloudflare</option>
						<option value="ipapi" <?php selected( $advanced['geo_service'], 'ipapi' ); ?>>ip-api.com</option>
						<option value="maxmind" <?php selected( $advanced['geo_service'], 'maxmind' ); ?>>MaxMind GeoIP</option>
					</select>
				</div>
				<div class="nsol-form-group nsol-col-3">
					<label for="advanced-default-behavior"><?php esc_html_e( 'Default (no match)', 'nsol-cookies-solution' ); ?></label>
					<select id="advanced-default-behavior" name="nsol_cookies_settings[advanced][default_behavior]" class="nsol-select">
						<option value="opt_in" <?php selected( $advanced['default_behavior'], 'opt_in' ); ?>><?php esc_html_e( 'Opt-In', 'nsol-cookies-solution' ); ?></option>
						<option value="opt_out" <?php selected( $advanced['default_behavior'], 'opt_out' ); ?>><?php esc_html_e( 'Opt-Out', 'nsol-cookies-solution' ); ?></option>
					</select>
				</div>
			</div>
			<div class="nsol-form-group">
				<label for="advanced-gdpr-countries"><?php esc_html_e( 'GDPR Countries (comma-separated ISO codes)', 'nsol-cookies-solution' ); ?></label>
				<input type="text" id="advanced-gdpr-countries" name="nsol_cookies_settings[advanced][gdpr_countries]" value="<?php echo esc_attr( $advanced['gdpr_countries'] ); ?>" class="nsol-input">
			</div>
			<div class="nsol-form-group">
				<label for="advanced-ccpa-regions"><?php esc_html_e( 'CCPA Regions (comma-separated ISO codes)', 'nsol-cookies-solution' ); ?></label>
				<input type="text" id="advanced-ccpa-regions" name="nsol_cookies_settings[advanced][ccpa_regions]" value="<?php echo esc_attr( $advanced['ccpa_regions'] ); ?>" class="nsol-input">
			</div>

			<h3><?php esc_html_e( 'Script Blocking', 'nsol-cookies-solution' ); ?></h3>
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-4">
					<label class="nsol-checkbox-label"><input type="checkbox" name="nsol_cookies_settings[advanced][block_scripts]" value="1" <?php checked( $advanced['block_scripts'], 1 ); ?>><?php esc_html_e( 'Block scripts until consent', 'nsol-cookies-solution' ); ?></label>
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label class="nsol-checkbox-label"><input type="checkbox" name="nsol_cookies_settings[advanced][block_unknown_scripts]" value="1" <?php checked( $advanced['block_unknown_scripts'], 1 ); ?>><?php esc_html_e( 'Block unknown scripts', 'nsol-cookies-solution' ); ?></label>
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label class="nsol-checkbox-label"><input type="checkbox" name="nsol_cookies_settings[advanced][cookie_declaration]" value="1" <?php checked( $advanced['cookie_declaration'], 1 ); ?>><?php esc_html_e( 'Show cookie declaration', 'nsol-cookies-solution' ); ?></label>
				</div>
			</div>

			<h3><?php esc_html_e( 'Consent Logging', 'nsol-cookies-solution' ); ?></h3>
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-4">
					<label class="nsol-checkbox-label"><input type="checkbox" name="nsol_cookies_settings[advanced][consent_logging]" value="1" <?php checked( $advanced['consent_logging'], 1 ); ?>><?php esc_html_e( 'Enable consent logging', 'nsol-cookies-solution' ); ?></label>
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label class="nsol-checkbox-label"><input type="checkbox" name="nsol_cookies_settings[advanced][anonymize_ip]" value="1" <?php checked( $advanced['anonymize_ip'], 1 ); ?>><?php esc_html_e( 'Anonymize IP addresses', 'nsol-cookies-solution' ); ?></label>
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label for="advanced-log-retention"><?php esc_html_e( 'Log retention (days)', 'nsol-cookies-solution' ); ?></label>
					<input type="number" id="advanced-log-retention" name="nsol_cookies_settings[advanced][log_retention_days]" value="<?php echo esc_attr( $advanced['log_retention_days'] ); ?>" class="nsol-input" min="1" max="3650">
				</div>
			</div>

			<h3><?php esc_html_e( 'Restrictions', 'nsol-cookies-solution' ); ?></h3>
			<div class="nsol-form-group">
				<label for="advanced-disable-pages"><?php esc_html_e( 'Disable on page IDs (comma-separated)', 'nsol-cookies-solution' ); ?></label>
				<input type="text" id="advanced-disable-pages" name="nsol_cookies_settings[advanced][disable_on_pages]" value="<?php echo esc_attr( $advanced['disable_on_pages'] ); ?>" class="nsol-input" placeholder="e.g. 1,2,3">
			</div>
			<div class="nsol-form-group">
				<label for="advanced-disable-roles"><?php esc_html_e( 'Disable for user roles (comma-separated)', 'nsol-cookies-solution' ); ?></label>
				<input type="text" id="advanced-disable-roles" name="nsol_cookies_settings[advanced][disable_for_roles]" value="<?php echo esc_attr( $advanced['disable_for_roles'] ); ?>" class="nsol-input" placeholder="e.g. administrator,editor">
			</div>
		</div>

		<div class="nsol-form-actions">
			<?php submit_button( esc_html__( 'Save All Settings', 'nsol-cookies-solution' ), 'primary', 'submit', false ); ?>
			<button type="button" id="nsol-reset-settings" class="button button-secondary"><?php esc_html_e( 'Reset to Defaults', 'nsol-cookies-solution' ); ?></button>
		</div>
	</form>
</div>
