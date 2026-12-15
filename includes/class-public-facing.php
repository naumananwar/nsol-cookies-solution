<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class Public_Facing {

	private $settings;
	private $categories;

	public function __construct() {
		$this->settings   = get_option( 'nsol_cookies_settings', array() );
	}

	private function get_categories() {
		global $wpdb;
		$cache_key = 'nsol_cookies_active_categories';
		$categories = wp_cache_get( $cache_key, 'nsol_cookies' );
		if ( false === $categories ) {
			$categories = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
				$wpdb->prepare(
					"SELECT * FROM {$wpdb->prefix}nsol_cookie_categories WHERE is_active = %d ORDER BY priority ASC",
					1
				)
			);
			wp_cache_set( $cache_key, $categories, 'nsol_cookies', HOUR_IN_SECONDS );
		}
		return $categories;
	}

	public function enqueue_styles() {
		if ( $this->should_disable() ) {
			return;
		}
		wp_enqueue_style(
			'nsol-cookies-banner-base',
			NSOL_COOKIES_URL . 'public/css/banner-base.css',
			array(),
			NSOL_COOKIES_VERSION
		);
		wp_enqueue_style(
			'nsol-cookies-public',
			NSOL_COOKIES_URL . 'public/css/public-style.css',
			array( 'nsol-cookies-banner-base' ),
			NSOL_COOKIES_VERSION
		);
	}

	public function enqueue_scripts() {
		if ( $this->should_disable() ) {
			return;
		}

		wp_enqueue_script(
			'nsol-cookie-consent',
			NSOL_COOKIES_URL . 'public/js/nsol-cookie-consent.js',
			array(),
			NSOL_COOKIES_VERSION,
			true
		);

		$this->localize_script();
	}

	private function localize_script() {
		$general = isset( $this->settings['general'] ) ? $this->settings['general'] : array();
		$design  = isset( $this->settings['design'] ) ? $this->settings['design'] : array();
		$texts   = isset( $this->settings['texts'] ) ? $this->settings['texts'] : array();

		$categories = $this->get_categories();
		$cats_data  = array();

		foreach ( $categories as $cat ) {
			$cats_data[] = array(
				'id'          => (int) $cat->id,
				'name'        => nsol_cookie_translate( $cat->name, 'category_' . $cat->id . '_name' ),
				'slug'        => $cat->slug,
				'description' => nsol_cookie_translate( $cat->description, 'category_' . $cat->id . '_description' ),
				'is_required' => (bool) $cat->is_required,
				'scripts'     => $cat->scripts ? json_decode( $cat->scripts, true ) : array(),
			);
		}

		$privacy_page = isset( $general['privacy_policy_page'] ) ? intval( $general['privacy_policy_page'] ) : 0;
		$cookie_page  = isset( $general['cookie_policy_page'] ) ? intval( $general['cookie_policy_page'] ) : 0;
		$impressum_page = isset( $general['impressum_page'] ) ? intval( $general['impressum_page'] ) : 0;

		wp_localize_script(
			'nsol-cookie-consent',
			'nsolCookies',
			array(
				'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
				'nonce'          => wp_create_nonce( 'nsol_cookies_nonce' ),
				'version'        => NSOL_COOKIES_VERSION,
				'settings'       => array(
					'position'             => isset( $general['position'] ) ? $general['position'] : 'bottom',
					'layout'               => isset( $general['layout'] ) ? $general['layout'] : 'banner',
					'consent_mode'         => isset( $general['consent_mode'] ) ? $general['consent_mode'] : 'opt_in',
					'auto_accept'          => isset( $general['auto_accept'] ) ? (bool) $general['auto_accept'] : false,
					'reject_button'        => isset( $general['reject_button'] ) ? (bool) $general['reject_button'] : true,
					'show_again_tab'       => isset( $general['show_again_tab'] ) ? (bool) $general['show_again_tab'] : true,
					'show_again_position'  => isset( $general['show_again_position'] ) ? $general['show_again_position'] : 'bottom_right',
					'close_on_click_outside' => isset( $general['close_on_click_outside'] ) ? (bool) $general['close_on_click_outside'] : false,
					'consent_expiry'       => isset( $general['consent_expiry'] ) ? intval( $general['consent_expiry'] ) : 365,
					'privacy_policy_url'   => $privacy_page ? get_permalink( $privacy_page ) : '',
					'cookie_policy_url'    => $cookie_page ? get_permalink( $cookie_page ) : '',
					'impressum_url'        => $impressum_page ? get_permalink( $impressum_page ) : '',
					'template'             => isset( $design['template'] ) ? $design['template'] : 'default',
					'border_radius'        => isset( $design['border_radius'] ) ? $design['border_radius'] : '8',
					'animation'            => isset( $design['animation'] ) ? $design['animation'] : 'fade',
					'overlay_opacity'      => isset( $design['overlay_opacity'] ) ? $design['overlay_opacity'] : '0.5',
					'dark_mode'            => isset( $design['dark_mode'] ) ? (bool) $design['dark_mode'] : false,
				),
				'texts'  => array(
					'banner_title'            => isset( $texts['banner_title'] ) ? $texts['banner_title'] : __( 'We value your privacy', 'nsol-cookies-solution' ),
					'banner_message'          => isset( $texts['banner_message'] ) ? $texts['banner_message'] : '',
					'accept_all'              => isset( $texts['accept_all_text'] ) ? $texts['accept_all_text'] : __( 'Accept All', 'nsol-cookies-solution' ),
					'decline_all'             => isset( $texts['decline_all_text'] ) ? $texts['decline_all_text'] : __( 'Decline All', 'nsol-cookies-solution' ),
					'settings'                => isset( $texts['settings_text'] ) ? $texts['settings_text'] : __( 'Cookie Settings', 'nsol-cookies-solution' ),
					'save_settings'           => isset( $texts['save_settings_text'] ) ? $texts['save_settings_text'] : __( 'Save Preferences', 'nsol-cookies-solution' ),
					'close'                   => isset( $texts['close_text'] ) ? $texts['close_text'] : __( 'Close', 'nsol-cookies-solution' ),
					'privacy_policy'          => isset( $texts['privacy_policy_text'] ) ? $texts['privacy_policy_text'] : __( 'Privacy Policy', 'nsol-cookies-solution' ),
					'cookie_policy'           => isset( $texts['cookie_policy_text'] ) ? $texts['cookie_policy_text'] : __( 'Cookie Policy', 'nsol-cookies-solution' ),
					'impressum'               => isset( $texts['impressum_text'] ) ? $texts['impressum_text'] : __( 'Impressum', 'nsol-cookies-solution' ),
					'show_again'              => isset( $texts['show_again_text'] ) ? $texts['show_again_text'] : __( 'Cookie Settings', 'nsol-cookies-solution' ),
					'preferences_title'       => isset( $texts['preferences_title'] ) ? $texts['preferences_title'] : __( 'Cookie Preferences', 'nsol-cookies-solution' ),
					'preferences_description' => isset( $texts['preferences_description'] ) ? $texts['preferences_description'] : '',
					'always_active'           => isset( $texts['always_active_text'] ) ? $texts['always_active_text'] : __( 'Always Active', 'nsol-cookies-solution' ),
				),
				'categories' => $cats_data,
			)
		);
	}

	public function render_banner() {
		if ( $this->should_disable() ) {
			return;
		}
		include NSOL_COOKIES_PATH . 'public/partials/banner-template.php';
	}

	public function render_preferences_modal() {
		if ( $this->should_disable() ) {
			return;
		}
		include NSOL_COOKIES_PATH . 'public/partials/preferences-modal.php';
	}

	public function render_show_again_tab() {
		if ( $this->should_disable() ) {
			return;
		}
		$general = isset( $this->settings['general'] ) ? $this->settings['general'] : array();
		if ( empty( $general['show_again_tab'] ) ) {
			return;
		}
		$position = isset( $general['show_again_position'] ) ? $general['show_again_position'] : 'bottom_right';
		$text     = isset( $this->settings['texts']['show_again_text'] ) ? $this->settings['texts']['show_again_text'] : __( 'Cookie Settings', 'nsol-cookies-solution' );
		?>
		<button id="nsol-cookie-show-again" class="nsol-show-again-tab nsol-show-again-<?php echo esc_attr( $position ); ?>" aria-label="<?php echo esc_attr( $text ); ?>" style="display:none;">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5A10 10 0 0 0 12 2z"/><circle cx="8.5" cy="8.5" r="1.5"/></svg>
			<span><?php echo esc_html( $text ); ?></span>
		</button>
		<?php
	}

	private function should_disable() {
		if ( is_admin() ) {
			return true;
		}

		$general = isset( $this->settings['general'] ) ? $this->settings['general'] : array();
		$advanced = isset( $this->settings['advanced'] ) ? $this->settings['advanced'] : array();

		if ( isset( $general['enabled'] ) && ! $general['enabled'] ) {
			return true;
		}

		if ( ! empty( $advanced['disable_on_pages'] ) ) {
			$disabled_pages = array_map( 'trim', explode( ',', $advanced['disable_on_pages'] ) );
			$current_id     = get_queried_object_id();
			if ( in_array( (string) $current_id, $disabled_pages, true ) ) {
				return true;
			}
		}

		if ( ! empty( $advanced['disable_for_roles'] ) && is_user_logged_in() ) {
			$user   = wp_get_current_user();
			$roles  = array_map( 'trim', explode( ',', $advanced['disable_for_roles'] ) );
			if ( array_intersect( $roles, (array) $user->roles ) ) {
				return true;
			}
		}

		return false;
	}
}
