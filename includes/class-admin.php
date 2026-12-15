<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class Admin {

	private $settings;

	public function __construct() {
		$this->settings = get_option( 'nsol_cookies_settings', array() );
	}

	public function enqueue_styles( $hook ) {
		if ( strpos( $hook, 'nsol-cookies' ) === false ) {
			return;
		}
		wp_enqueue_style(
			'nsol-cookies-admin',
			NSOL_COOKIES_URL . 'admin/css/admin-style.css',
			array(),
			NSOL_COOKIES_VERSION
		);
		wp_enqueue_style( 'wp-color-picker' );
	}

	public function enqueue_scripts( $hook ) {
		if ( strpos( $hook, 'nsol-cookies' ) === false ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script(
			'nsol-cookies-admin',
			NSOL_COOKIES_URL . 'admin/js/admin-script.js',
			array( 'jquery', 'wp-color-picker', 'jquery-ui-sortable' ),
			NSOL_COOKIES_VERSION,
			true
		);
		wp_enqueue_script(
			'nsol-cookies-banner-preview',
			NSOL_COOKIES_URL . 'admin/js/banner-preview.js',
			array( 'jquery' ),
			NSOL_COOKIES_VERSION,
			true
		);

		wp_localize_script(
			'nsol-cookies-admin',
			'nsolCookiesAdmin',
			array(
				'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'nsol_cookies_admin_nonce' ),
				'i18n'     => array(
					'confirmDelete'     => __( 'Are you sure you want to delete this item?', 'nsol-cookies-solution' ),
					'confirmClearLogs'  => __( 'Are you sure you want to clear all consent logs?', 'nsol-cookies-solution' ),
					'confirmReset'      => __( 'Are you sure you want to reset all settings to defaults?', 'nsol-cookies-solution' ),
					'saved'             => __( 'Settings saved successfully.', 'nsol-cookies-solution' ),
					'error'             => __( 'An error occurred. Please try again.', 'nsol-cookies-solution' ),
					'noCookies'         => __( 'No cookies found for this category.', 'nsol-cookies-solution' ),
					'scanComplete'      => __( 'Scan complete!', 'nsol-cookies-solution' ),
					'scanRunning'       => __( 'Scan is running...', 'nsol-cookies-solution' ),
				),
			)
		);
	}

	public function add_menu_pages() {
		add_menu_page(
			__( 'NSOL Cookie Solution', 'nsol-cookies-solution' ),
			__( 'Cookie Solution', 'nsol-cookies-solution' ),
			'manage_options',
			'nsol-cookies',
			array( $this, 'render_dashboard' ),
			'dashicons-privacy',
			80
		);

		add_submenu_page(
			'nsol-cookies',
			__( 'Cookie Categories', 'nsol-cookies-solution' ),
			__( 'Categories', 'nsol-cookies-solution' ),
			'manage_options',
			'nsol-cookies-categories',
			array( $this, 'render_categories' )
		);

		add_submenu_page(
			'nsol-cookies',
			__( 'Cookies', 'nsol-cookies-solution' ),
			__( 'Cookies', 'nsol-cookies-solution' ),
			'manage_options',
			'nsol-cookies-list',
			array( $this, 'render_cookies' )
		);

		add_submenu_page(
			'nsol-cookies',
			__( 'Banner Design', 'nsol-cookies-solution' ),
			__( 'Design', 'nsol-cookies-solution' ),
			'manage_options',
			'nsol-cookies-design',
			array( $this, 'render_design' )
		);

		add_submenu_page(
			'nsol-cookies',
			__( 'Settings', 'nsol-cookies-solution' ),
			__( 'Settings', 'nsol-cookies-solution' ),
			'manage_options',
			'nsol-cookies-settings',
			array( $this, 'render_settings' )
		);

		add_submenu_page(
			'nsol-cookies',
			__( 'Cookie Scanner', 'nsol-cookies-solution' ),
			__( 'Scanner', 'nsol-cookies-solution' ),
			'manage_options',
			'nsol-cookies-scanner',
			array( $this, 'render_scanner' )
		);

		add_submenu_page(
			'nsol-cookies',
			__( 'Consent Logs', 'nsol-cookies-solution' ),
			__( 'Consent Logs', 'nsol-cookies-solution' ),
			'manage_options',
			'nsol-cookies-logs',
			array( $this, 'render_logs' )
		);

		add_submenu_page(
			'nsol-cookies',
			__( 'Import / Export', 'nsol-cookies-solution' ),
			__( 'Import/Export', 'nsol-cookies-solution' ),
			'manage_options',
			'nsol-cookies-import-export',
			array( $this, 'render_import_export' )
		);
	}

	public function register_settings() {
		register_setting(
			'nsol_cookies_settings_group',
			'nsol_cookies_settings',
			array( $this, 'sanitize_settings' )
		);
	}

	public function sanitize_settings( $input ) {
		if ( ! is_array( $input ) ) {
			return get_option( 'nsol_cookies_settings', array() );
		}

		$safe = get_option( 'nsol_cookies_settings', array() );

		// --- General ---
		if ( isset( $input['general'] ) && is_array( $input['general'] ) ) {
			$g = $input['general'];
			$safe['general']['enabled']               = ! empty( $g['enabled'] ) ? 1 : 0;
			$safe['general']['position']              = in_array( $g['position'] ?? '', array( 'top', 'bottom', 'top-left', 'top-right', 'bottom-left', 'bottom-right', 'center' ), true ) ? $g['position'] : 'bottom';
			$safe['general']['layout']                = in_array( $g['layout'] ?? '', array( 'banner', 'popup', 'box', 'slide-in' ), true ) ? $g['layout'] : 'banner';
			$safe['general']['consent_mode']          = in_array( $g['consent_mode'] ?? '', array( 'opt_in', 'opt_out' ), true ) ? $g['consent_mode'] : 'opt_in';
			$safe['general']['consent_expiry']        = isset( $g['consent_expiry'] ) ? absint( $g['consent_expiry'] ) : 365;
			$safe['general']['auto_accept']            = ! empty( $g['auto_accept'] ) ? 1 : 0;
			$safe['general']['reject_button']          = ! empty( $g['reject_button'] ) ? 1 : 0;
			$safe['general']['close_on_click_outside'] = ! empty( $g['close_on_click_outside'] ) ? 1 : 0;
			$safe['general']['show_again_tab']         = ! empty( $g['show_again_tab'] ) ? 1 : 0;
			$safe['general']['show_again_position']    = in_array( $g['show_again_position'] ?? '', array( 'bottom_left', 'bottom_right' ), true ) ? $g['show_again_position'] : 'bottom_right';
			$safe['general']['privacy_policy_page']    = isset( $g['privacy_policy_page'] ) ? absint( $g['privacy_policy_page'] ) : 0;
			$safe['general']['cookie_policy_page']     = isset( $g['cookie_policy_page'] ) ? absint( $g['cookie_policy_page'] ) : 0;
			$safe['general']['impressum_page']         = isset( $g['impressum_page'] ) ? absint( $g['impressum_page'] ) : 0;
		}

		// --- Texts ---
		if ( isset( $input['texts'] ) && is_array( $input['texts'] ) ) {
			$text_fields = array( 'banner_title', 'banner_message', 'accept_all_text', 'decline_all_text', 'settings_text', 'save_settings_text', 'privacy_policy_text', 'cookie_policy_text', 'show_again_text', 'preferences_title', 'preferences_description' );
			foreach ( $text_fields as $field ) {
				$safe['texts'][ $field ] = isset( $input['texts'][ $field ] ) ? sanitize_text_field( $input['texts'][ $field ] ) : '';
			}
		}

		// --- Design ---
		if ( isset( $input['design'] ) && is_array( $input['design'] ) ) {
			$d = $input['design'];
			$safe['design']['template']          = 'default';
			foreach ( array( 'primary_color', 'secondary_color', 'text_color', 'background_color', 'border_color', 'button_accept_bg', 'button_accept_text', 'button_decline_bg', 'button_decline_text', 'button_settings_bg', 'button_settings_text' ) as $color ) {
				$safe['design'][ $color ] = isset( $d[ $color ] ) ? sanitize_text_field( $d[ $color ] ) : '';
			}
			$safe['design']['font_family']       = isset( $d['font_family'] ) ? sanitize_text_field( $d['font_family'] ) : 'inherit';
			$safe['design']['font_size']         = isset( $d['font_size'] ) ? absint( $d['font_size'] ) : 14;
			$safe['design']['border_radius']     = isset( $d['border_radius'] ) ? absint( $d['border_radius'] ) : 8;
			$safe['design']['bar_max_width']     = isset( $d['bar_max_width'] ) ? absint( $d['bar_max_width'] ) : 1200;
			$safe['design']['overlay_opacity']   = isset( $d['overlay_opacity'] ) ? min( 1.0, max( 0, floatval( $d['overlay_opacity'] ) ) ) : 0.5;
			$safe['design']['animation']         = in_array( $d['animation'] ?? '', array( 'none', 'fade', 'slide-up', 'slide-down', 'flip', 'bounce' ), true ) ? $d['animation'] : 'fade';
			$safe['design']['dark_mode']         = ! empty( $d['dark_mode'] ) ? 1 : 0;
		}

		// --- Advanced ---
		if ( isset( $input['advanced'] ) && is_array( $input['advanced'] ) ) {
			$a = $input['advanced'];
			$safe['advanced']['enable_geo']           = ! empty( $a['enable_geo'] ) ? 1 : 0;
			$safe['advanced']['geo_service']          = in_array( $a['geo_service'] ?? '', array( 'cloudflare', 'ipapi', 'maxmind' ), true ) ? $a['geo_service'] : 'cloudflare';
			$safe['advanced']['default_behavior']     = in_array( $a['default_behavior'] ?? '', array( 'opt_in', 'opt_out' ), true ) ? $a['default_behavior'] : 'opt_in';
			$safe['advanced']['gdpr_countries']       = isset( $a['gdpr_countries'] ) ? sanitize_text_field( $a['gdpr_countries'] ) : '';
			$safe['advanced']['ccpa_regions']         = isset( $a['ccpa_regions'] ) ? sanitize_text_field( $a['ccpa_regions'] ) : '';
			$safe['advanced']['block_scripts']        = ! empty( $a['block_scripts'] ) ? 1 : 0;
			$safe['advanced']['block_unknown_scripts'] = ! empty( $a['block_unknown_scripts'] ) ? 1 : 0;
			$safe['advanced']['cookie_declaration']   = ! empty( $a['cookie_declaration'] ) ? 1 : 0;
			$safe['advanced']['consent_logging']      = ! empty( $a['consent_logging'] ) ? 1 : 0;
			$safe['advanced']['anonymize_ip']         = ! empty( $a['anonymize_ip'] ) ? 1 : 0;
			$safe['advanced']['log_retention_days']   = isset( $a['log_retention_days'] ) ? absint( $a['log_retention_days'] ) : 365;
			$safe['advanced']['disable_on_pages']     = isset( $a['disable_on_pages'] ) ? sanitize_text_field( $a['disable_on_pages'] ) : '';
			$safe['advanced']['disable_for_roles']    = isset( $a['disable_for_roles'] ) ? sanitize_text_field( $a['disable_for_roles'] ) : '';
		}

		return $safe;
	}

	private function get_categories() {
		global $wpdb;
		$cache_key = 'nsol_cookies_all_categories';
		$categories = wp_cache_get( $cache_key, 'nsol_cookies' );
		if ( false === $categories ) {
			$categories = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
				"SELECT * FROM {$wpdb->prefix}nsol_cookie_categories ORDER BY priority ASC"
			);
			wp_cache_set( $cache_key, $categories, 'nsol_cookies', HOUR_IN_SECONDS );
		}
		return $categories;
	}

	private function get_cookies_for_category( $category_id ) {
		global $wpdb;
		return $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare(
				"SELECT * FROM {$wpdb->prefix}nsol_cookies WHERE category_id = %d ORDER BY name ASC",
				$category_id
			)
		);
	}

	public function render_dashboard() {
		global $wpdb;
		$total_cookies    = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}nsol_cookies" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$total_categories = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}nsol_cookie_categories" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$total_logs       = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}nsol_consent_logs" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching

		$recent_logs = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT * FROM {$wpdb->prefix}nsol_consent_logs ORDER BY consented_at DESC LIMIT 10"
		);

		$consent_stats = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT action_taken, COUNT(*) as count FROM {$wpdb->prefix}nsol_consent_logs GROUP BY action_taken"
		);

		include NSOL_COOKIES_PATH . 'admin/partials/admin-dashboard.php';
	}

	public function render_categories() {
		$categories = $this->get_categories();
		include NSOL_COOKIES_PATH . 'admin/partials/admin-categories.php';
	}

	public function render_cookies() {
		global $wpdb;
		$categories = $this->get_categories();
		$cookies    = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT c.*, cat.name as category_name
			 FROM {$wpdb->prefix}nsol_cookies c
			 LEFT JOIN {$wpdb->prefix}nsol_cookie_categories cat ON c.category_id = cat.id
			 ORDER BY cat.priority ASC, c.name ASC"
		);
		include NSOL_COOKIES_PATH . 'admin/partials/admin-cookies.php';
	}

	public function render_design() {
		$settings   = $this->settings;
		$categories = $this->get_categories();
		include NSOL_COOKIES_PATH . 'admin/partials/admin-design.php';
	}

	public function render_settings() {
		$settings = $this->settings;
		include NSOL_COOKIES_PATH . 'admin/partials/admin-settings.php';
	}

	public function render_scanner() {
		global $wpdb;
		$last_scan = $wpdb->get_row( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT * FROM {$wpdb->prefix}nsol_cookie_scans ORDER BY id DESC LIMIT 1"
		);
		include NSOL_COOKIES_PATH . 'admin/partials/admin-scanner.php';
	}

	public function render_logs() {
		global $wpdb;
		$paged    = isset( $_GET['paged'] ) ? max( 1, intval( wp_unslash( $_GET['paged'] ) ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$per_page = 20;
		$offset   = ( $paged - 1 ) * $per_page;

		$total  = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}nsol_consent_logs" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$logs   = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare(
				"SELECT * FROM {$wpdb->prefix}nsol_consent_logs ORDER BY consented_at DESC LIMIT %d OFFSET %d",
				$per_page,
				$offset
			)
		);
		$pages  = ceil( $total / $per_page );
		include NSOL_COOKIES_PATH . 'admin/partials/admin-logs.php';
	}

	public function render_import_export() {
		include NSOL_COOKIES_PATH . 'admin/partials/admin-import-export.php';
	}
}
