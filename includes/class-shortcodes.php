<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class Shortcodes {

	public function __construct() {
		add_shortcode( 'nsol_cookie_declaration', array( $this, 'render_cookie_declaration' ) );
		add_shortcode( 'nsol_consent_preferences', array( $this, 'render_consent_preferences' ) );
		add_shortcode( 'nsol_consent_status', array( $this, 'render_consent_status' ) );
		add_shortcode( 'nsol_privacy_shortcuts', array( $this, 'render_privacy_shortcuts' ) );
	}

	public function render_cookie_declaration( $atts ) {
		$atts = shortcode_atts( array(
			'show_categories' => 'true',
			'searchable'      => 'true',
			'compact'         => 'false',
		), $atts, 'nsol_cookie_declaration' );

		wp_enqueue_style( 'nsol-cookies-banner-base' );
		wp_enqueue_style( 'nsol-cookies-public' );
		wp_enqueue_script( 'nsol-cookie-consent' );

		ob_start();
		include NSOL_COOKIES_PATH . 'public/partials/cookie-declaration.php';
		return ob_get_clean();
	}

	public function render_consent_preferences( $atts ) {
		wp_enqueue_style( 'nsol-cookies-banner-base' );
		wp_enqueue_style( 'nsol-cookies-public' );
		wp_enqueue_script( 'nsol-cookie-consent' );

		ob_start();
		include NSOL_COOKIES_PATH . 'public/partials/preferences-modal.php';
		return ob_get_clean();
	}

	public function render_consent_status( $atts ) {
		$atts = shortcode_atts( array(
			'show_details' => 'true',
			'class'        => '',
		), $atts, 'nsol_consent_status' );

		$raw_cookie = isset( $_COOKIE['nsol_cookie_consent'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['nsol_cookie_consent'] ) ) : null;
		$consent = null;
		if ( $raw_cookie ) {
			$decoded = json_decode( $raw_cookie, true );
			if ( is_array( $decoded ) ) {
				$consent = array();
				foreach ( $decoded as $key => $value ) {
					$safe_key = sanitize_key( $key );
					if ( is_array( $value ) ) {
						foreach ( $value as $vk => $vv ) {
							$consent[ $safe_key ][ sanitize_key( $vk ) ] = is_bool( $vv ) ? $vv : sanitize_text_field( (string) $vv );
						}
					} elseif ( is_bool( $value ) ) {
						$consent[ $safe_key ] = $value;
					} else {
						$consent[ $safe_key ] = sanitize_text_field( (string) $value );
					}
				}
			}
		}
		ob_start();
		?>
		<div class="nsol-consent-status <?php echo esc_attr( $atts['class'] ); ?>">
			<div class="nsol-consent-status-icon">
				<?php if ( $consent ) : ?>
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4CAF50" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
				<?php else : ?>
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FF9800" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
				<?php endif; ?>
			</div>
			<div class="nsol-consent-status-text">
				<?php if ( $consent ) : ?>
					<strong><?php esc_html_e( 'Consent Given', 'nsol-cookies-solution' ); ?></strong>
					<?php if ( $atts['show_details'] === 'true' ) : ?>
						<p><?php esc_html_e( 'Your cookie preferences have been saved.', 'nsol-cookies-solution' ); ?></p>
						<small><?php
						/* translators: %s: consent timestamp */
						echo esc_html( sprintf( __( 'Consented on: %s', 'nsol-cookies-solution' ), isset( $consent['timestamp'] ) ? $consent['timestamp'] : __( 'Unknown', 'nsol-cookies-solution' ) ) );
						?></small>
					<?php endif; ?>
				<?php else : ?>
					<strong><?php esc_html_e( 'No Consent Given', 'nsol-cookies-solution' ); ?></strong>
					<?php if ( $atts['show_details'] === 'true' ) : ?>
						<p><?php esc_html_e( 'You have not yet set your cookie preferences.', 'nsol-cookies-solution' ); ?></p>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	public function render_privacy_shortcuts( $atts ) {
		$atts = shortcode_atts( array(
			'show_preferences' => 'true',
			'show_policy'      => 'true',
			'show_declaration' => 'true',
		), $atts, 'nsol_privacy_shortcuts' );

		$settings    = get_option( 'nsol_cookies_settings', array() );
		$general     = isset( $settings['general'] ) ? $settings['general'] : array();
		$privacy_url = isset( $general['privacy_policy_page'] ) && $general['privacy_policy_page'] ? get_permalink( intval( $general['privacy_policy_page'] ) ) : '';

		ob_start();
		?>
		<div class="nsol-privacy-shortcuts">
			<?php if ( $atts['show_preferences'] === 'true' ) : ?>
				<button class="nsol-privacy-btn nsol-open-preferences" type="button">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
					<?php esc_html_e( 'Cookie Preferences', 'nsol-cookies-solution' ); ?>
				</button>
			<?php endif; ?>
			<?php if ( $atts['show_policy'] === 'true' && $privacy_url ) : ?>
				<a href="<?php echo esc_url( $privacy_url ); ?>" class="nsol-privacy-btn nsol-privacy-link">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
					<?php esc_html_e( 'Privacy Policy', 'nsol-cookies-solution' ); ?>
				</a>
			<?php endif; ?>
			<?php if ( $atts['show_declaration'] === 'true' ) : ?>
				<a href="#nsol-cookie-declaration" class="nsol-privacy-btn nsol-privacy-link">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
					<?php esc_html_e( 'Cookie Declaration', 'nsol-cookies-solution' ); ?>
				</a>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}
}
