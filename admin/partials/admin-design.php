<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$design = array_merge( array( // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	'template' => 'default', 'primary_color' => '#007cba', 'secondary_color' => '#ffffff',
	'text_color' => '#333333', 'background_color' => '#ffffff', 'border_color' => '#e0e0e0',
	'button_accept_bg' => '#007cba', 'button_accept_text' => '#ffffff',
	'button_decline_bg' => '#e0e0e0', 'button_decline_text' => '#333333',
	'button_settings_bg' => '#f0f0f0', 'button_settings_text' => '#333333',
	'font_family' => 'inherit', 'font_size' => '14', 'border_radius' => '8',
	'bar_max_width' => '1200', 'overlay_opacity' => '0.5', 'animation' => 'fade',
	'dark_mode' => 0,
), isset( $settings['design'] ) ? $settings['design'] : array() ); ?>
<div class="wrap nsol-cookies-admin">
	<h1><?php esc_html_e( 'Banner Design', 'nsol-cookies-solution' ); ?></h1>

	<div class="nsol-notice-area"></div>

	<div class="nsol-admin-row">
		<div class="nsol-admin-col-6">
			<form id="nsol-design-form" method="post" action="options.php" class="nsol-card">
				<?php settings_fields( 'nsol_cookies_settings_group' ); ?>
				<input type="hidden" name="nsol_cookies_settings[design][template]" value="default">

				<h2><?php esc_html_e( 'Layout & Colors', 'nsol-cookies-solution' ); ?></h2>

				<div class="nsol-form-row">
					<div class="nsol-form-group nsol-col-6">
						<label for="design-primary-color"><?php esc_html_e( 'Primary Color', 'nsol-cookies-solution' ); ?></label>
						<input type="text" id="design-primary-color" name="nsol_cookies_settings[design][primary_color]" value="<?php echo esc_attr( $design['primary_color'] ); ?>" class="nsol-color-picker nsol-input">
					</div>
					<div class="nsol-form-group nsol-col-6">
						<label for="design-secondary-color"><?php esc_html_e( 'Secondary Color', 'nsol-cookies-solution' ); ?></label>
						<input type="text" id="design-secondary-color" name="nsol_cookies_settings[design][secondary_color]" value="<?php echo esc_attr( $design['secondary_color'] ); ?>" class="nsol-color-picker nsol-input">
					</div>
				</div>

				<div class="nsol-form-row">
					<div class="nsol-form-group nsol-col-6">
						<label for="design-text-color"><?php esc_html_e( 'Text Color', 'nsol-cookies-solution' ); ?></label>
						<input type="text" id="design-text-color" name="nsol_cookies_settings[design][text_color]" value="<?php echo esc_attr( $design['text_color'] ); ?>" class="nsol-color-picker nsol-input">
					</div>
					<div class="nsol-form-group nsol-col-6">
						<label for="design-background-color"><?php esc_html_e( 'Background Color', 'nsol-cookies-solution' ); ?></label>
						<input type="text" id="design-background-color" name="nsol_cookies_settings[design][background_color]" value="<?php echo esc_attr( $design['background_color'] ); ?>" class="nsol-color-picker nsol-input">
					</div>
				</div>

				<div class="nsol-form-group">
					<label for="design-border-color"><?php esc_html_e( 'Border Color', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="design-border-color" name="nsol_cookies_settings[design][border_color]" value="<?php echo esc_attr( $design['border_color'] ); ?>" class="nsol-color-picker nsol-input">
				</div>

				<h3><?php esc_html_e( 'Button Colors', 'nsol-cookies-solution' ); ?></h3>
				<div class="nsol-form-row">
					<div class="nsol-form-group nsol-col-6">
						<label for="design-btn-accept-bg"><?php esc_html_e( 'Accept Button Background', 'nsol-cookies-solution' ); ?></label>
						<input type="text" id="design-btn-accept-bg" name="nsol_cookies_settings[design][button_accept_bg]" value="<?php echo esc_attr( $design['button_accept_bg'] ); ?>" class="nsol-color-picker nsol-input">
					</div>
					<div class="nsol-form-group nsol-col-6">
						<label for="design-btn-accept-text"><?php esc_html_e( 'Accept Button Text', 'nsol-cookies-solution' ); ?></label>
						<input type="text" id="design-btn-accept-text" name="nsol_cookies_settings[design][button_accept_text]" value="<?php echo esc_attr( $design['button_accept_text'] ); ?>" class="nsol-color-picker nsol-input">
					</div>
				</div>
				<div class="nsol-form-row">
					<div class="nsol-form-group nsol-col-6">
						<label for="design-btn-decline-bg"><?php esc_html_e( 'Decline Button Background', 'nsol-cookies-solution' ); ?></label>
						<input type="text" id="design-btn-decline-bg" name="nsol_cookies_settings[design][button_decline_bg]" value="<?php echo esc_attr( $design['button_decline_bg'] ); ?>" class="nsol-color-picker nsol-input">
					</div>
					<div class="nsol-form-group nsol-col-6">
						<label for="design-btn-decline-text"><?php esc_html_e( 'Decline Button Text', 'nsol-cookies-solution' ); ?></label>
						<input type="text" id="design-btn-decline-text" name="nsol_cookies_settings[design][button_decline_text]" value="<?php echo esc_attr( $design['button_decline_text'] ); ?>" class="nsol-color-picker nsol-input">
					</div>
				</div>
				<div class="nsol-form-row">
					<div class="nsol-form-group nsol-col-6">
						<label for="design-btn-settings-bg"><?php esc_html_e( 'Settings Button Background', 'nsol-cookies-solution' ); ?></label>
						<input type="text" id="design-btn-settings-bg" name="nsol_cookies_settings[design][button_settings_bg]" value="<?php echo esc_attr( $design['button_settings_bg'] ); ?>" class="nsol-color-picker nsol-input">
					</div>
					<div class="nsol-form-group nsol-col-6">
						<label for="design-btn-settings-text"><?php esc_html_e( 'Settings Button Text', 'nsol-cookies-solution' ); ?></label>
						<input type="text" id="design-btn-settings-text" name="nsol_cookies_settings[design][button_settings_text]" value="<?php echo esc_attr( $design['button_settings_text'] ); ?>" class="nsol-color-picker nsol-input">
					</div>
				</div>

				<h3><?php esc_html_e( 'Typography & Sizing', 'nsol-cookies-solution' ); ?></h3>
				<div class="nsol-form-row">
					<div class="nsol-form-group nsol-col-4">
						<label for="design-font-family"><?php esc_html_e( 'Font Family', 'nsol-cookies-solution' ); ?></label>
						<select id="design-font-family" name="nsol_cookies_settings[design][font_family]" class="nsol-select">
							<option value="inherit" <?php selected( $design['font_family'], 'inherit' ); ?>><?php esc_html_e( 'Inherit from theme', 'nsol-cookies-solution' ); ?></option>
							<option value="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" <?php selected( $design['font_family'], "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" ); ?>>System UI</option>
							<option value="Georgia, serif" <?php selected( $design['font_family'], 'Georgia, serif' ); ?>>Georgia</option>
							<option value="'Times New Roman', serif" <?php selected( $design['font_family'], "'Times New Roman', serif" ); ?>>Times New Roman</option>
							<option value="'Courier New', monospace" <?php selected( $design['font_family'], "'Courier New', monospace" ); ?>>Courier New</option>
						</select>
					</div>
					<div class="nsol-form-group nsol-col-4">
						<label for="design-font-size"><?php esc_html_e( 'Font Size (px)', 'nsol-cookies-solution' ); ?></label>
						<input type="number" id="design-font-size" name="nsol_cookies_settings[design][font_size]" value="<?php echo esc_attr( $design['font_size'] ); ?>" class="nsol-input" min="10" max="30">
					</div>
					<div class="nsol-form-group nsol-col-4">
						<label for="design-border-radius"><?php esc_html_e( 'Border Radius (px)', 'nsol-cookies-solution' ); ?></label>
						<input type="number" id="design-border-radius" name="nsol_cookies_settings[design][border_radius]" value="<?php echo esc_attr( $design['border_radius'] ); ?>" class="nsol-input" min="0" max="30">
					</div>
				</div>

				<div class="nsol-form-row">
					<div class="nsol-form-group nsol-col-4">
						<label for="design-bar-max-width"><?php esc_html_e( 'Bar Max Width (px)', 'nsol-cookies-solution' ); ?></label>
						<input type="number" id="design-bar-max-width" name="nsol_cookies_settings[design][bar_max_width]" value="<?php echo esc_attr( $design['bar_max_width'] ); ?>" class="nsol-input" min="400" max="2000">
					</div>
					<div class="nsol-form-group nsol-col-4">
						<label for="design-overlay-opacity"><?php esc_html_e( 'Overlay Opacity (0-1)', 'nsol-cookies-solution' ); ?></label>
						<input type="number" id="design-overlay-opacity" name="nsol_cookies_settings[design][overlay_opacity]" value="<?php echo esc_attr( $design['overlay_opacity'] ); ?>" class="nsol-input" min="0" max="1" step="0.1">
					</div>
					<div class="nsol-form-group nsol-col-4">
						<label for="design-animation"><?php esc_html_e( 'Animation', 'nsol-cookies-solution' ); ?></label>
						<select id="design-animation" name="nsol_cookies_settings[design][animation]" class="nsol-select">
							<option value="none" <?php selected( $design['animation'], 'none' ); ?>><?php esc_html_e( 'None', 'nsol-cookies-solution' ); ?></option>
							<option value="fade" <?php selected( $design['animation'], 'fade' ); ?>><?php esc_html_e( 'Fade', 'nsol-cookies-solution' ); ?></option>
							<option value="slide-up" <?php selected( $design['animation'], 'slide-up' ); ?>><?php esc_html_e( 'Slide Up', 'nsol-cookies-solution' ); ?></option>
							<option value="slide-down" <?php selected( $design['animation'], 'slide-down' ); ?>><?php esc_html_e( 'Slide Down', 'nsol-cookies-solution' ); ?></option>
							<option value="flip" <?php selected( $design['animation'], 'flip' ); ?>><?php esc_html_e( 'Flip', 'nsol-cookies-solution' ); ?></option>
							<option value="bounce" <?php selected( $design['animation'], 'bounce' ); ?>><?php esc_html_e( 'Bounce', 'nsol-cookies-solution' ); ?></option>
						</select>
					</div>
				</div>

				<div class="nsol-form-group">
					<label class="nsol-checkbox-label">
						<input type="checkbox" name="nsol_cookies_settings[design][dark_mode]" value="1" <?php checked( $design['dark_mode'], 1 ); ?>>
						<?php esc_html_e( 'Enable Dark Mode (adapts to system preference)', 'nsol-cookies-solution' ); ?>
					</label>
				</div>

				<div class="nsol-form-actions">
					<?php submit_button( __( 'Save Design Settings', 'nsol-cookies-solution' ), 'primary', 'submit', false ); ?>
					<button type="button" id="nsol-preview-banner" class="button button-secondary"><?php esc_html_e( 'Preview Banner', 'nsol-cookies-solution' ); ?></button>
				</div>
			</form>
		</div>

		<div class="nsol-admin-col-6">
			<div class="nsol-card">
				<h2><?php esc_html_e( 'Banner Preview', 'nsol-cookies-solution' ); ?></h2>
				<div id="nsol-live-preview-area">
					<div class="nsol-preview-placeholder">
						<p><?php esc_html_e( 'Click "Preview Banner" to see your design live.', 'nsol-cookies-solution' ); ?></p>
					</div>
				</div>
			</div>

			<div class="nsol-card">
				<h2><?php esc_html_e( 'Available Templates', 'nsol-cookies-solution' ); ?></h2>
				<div class="nsol-template-grid">
					<div class="nsol-template-item active">
						<div class="nsol-template-preview nsol-template-default"></div>
						<span><?php esc_html_e( 'Default', 'nsol-cookies-solution' ); ?></span>
					</div>
					<div class="nsol-template-item">
						<div class="nsol-template-preview nsol-template-minimal"></div>
						<span><?php esc_html_e( 'Minimal', 'nsol-cookies-solution' ); ?></span>
					</div>
					<div class="nsol-template-item">
						<div class="nsol-template-preview nsol-template-dark"></div>
						<span><?php esc_html_e( 'Dark', 'nsol-cookies-solution' ); ?></span>
					</div>
					<div class="nsol-template-item">
						<div class="nsol-template-preview nsol-template-rounded"></div>
						<span><?php esc_html_e( 'Rounded', 'nsol-cookies-solution' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
