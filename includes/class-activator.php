<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class Activator {

	public static function activate() {
		self::clear_opcache();
		self::create_tables();
		self::set_default_options();
		self::set_default_categories();
		self::set_default_cookies();
		self::maybe_create_upload_dir();
		self::schedule_crons();
	}

	public static function clear_opcache() {
		if ( ! function_exists( 'opcache_reset' ) && ! function_exists( 'opcache_invalidate' ) ) {
			return;
		}
		$nsol_files = array(
			NSOL_COOKIES_PATH . 'includes/class-admin.php',
			NSOL_COOKIES_PATH . 'includes/class-public-facing.php',
			NSOL_COOKIES_PATH . 'includes/class-activator.php',
			NSOL_COOKIES_PATH . 'includes/class-upgrade.php',
			NSOL_COOKIES_PATH . 'admin/partials/admin-settings.php',
			NSOL_COOKIES_PATH . 'admin/partials/admin-design.php',
			NSOL_COOKIES_PATH . 'admin/css/admin-style.css',
			NSOL_COOKIES_PATH . 'admin/js/admin-script.js',
		);
		foreach ( $nsol_files as $nsol_file ) {
			if ( file_exists( $nsol_file ) ) {
				opcache_invalidate( $nsol_file, true );
			}
		}
	}

	private static function schedule_crons() {
		if ( ! wp_next_scheduled( 'nsol_cookies_weekly_scan' ) ) {
			wp_schedule_event( time(), 'weekly', 'nsol_cookies_weekly_scan' );
		}
		if ( ! wp_next_scheduled( 'nsol_cookies_daily_cleanup' ) ) {
			wp_schedule_event( time(), 'daily', 'nsol_cookies_daily_cleanup' );
		}
	}

	public static function add_weekly_cron_schedule( $schedules ) {
		$schedules['weekly'] = array(
			'interval' => WEEK_IN_SECONDS,
			'display'  => __( 'Once Weekly', 'nsol-cookies-solution' ),
		);
		return $schedules;
	}

	private static function create_tables() {
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();

		$sql_cookies = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}nsol_cookies (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			category_id BIGINT UNSIGNED NOT NULL,
			name VARCHAR(255) NOT NULL,
			provider VARCHAR(255) DEFAULT '',
			domain VARCHAR(255) DEFAULT '',
			description TEXT,
			duration VARCHAR(100) DEFAULT '',
			type VARCHAR(50) DEFAULT 'http',
			is_third_party TINYINT(1) DEFAULT 0,
			is_session TINYINT(1) DEFAULT 0,
			is_sensitive TINYINT(1) DEFAULT 0,
			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			KEY category_id (category_id)
		) $charset_collate;";

		$sql_categories = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}nsol_cookie_categories (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			name VARCHAR(255) NOT NULL,
			slug VARCHAR(255) NOT NULL UNIQUE,
			description TEXT,
			is_required TINYINT(1) DEFAULT 0,
			is_active TINYINT(1) DEFAULT 1,
			priority INT DEFAULT 10,
			scripts TEXT,
			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
		) $charset_collate;";

		$sql_logs = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}nsol_consent_logs (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			visitor_id VARCHAR(64) NOT NULL,
			ip_address VARCHAR(45) DEFAULT '',
			user_agent TEXT,
			country VARCHAR(5) DEFAULT '',
			consent_data LONGTEXT,
			consent_type VARCHAR(50) DEFAULT 'banner',
			action_taken VARCHAR(50) DEFAULT 'accept_all',
			page_url TEXT,
			referrer_url TEXT,
			consented_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			KEY visitor_id (visitor_id),
			KEY consented_at (consented_at)
		) $charset_collate;";

		$sql_scans = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}nsol_cookie_scans (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			scan_type VARCHAR(50) DEFAULT 'manual',
			status VARCHAR(50) DEFAULT 'pending',
			total_pages INT DEFAULT 0,
			pages_scanned INT DEFAULT 0,
			cookies_found INT DEFAULT 0,
			started_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			completed_at DATETIME NULL,
			scan_data LONGTEXT
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql_categories );
		dbDelta( $sql_cookies );
		dbDelta( $sql_logs );
		dbDelta( $sql_scans );

		add_option( 'nsol_cookies_db_version', NSOL_COOKIES_DB_VERSION );
	}

	public static function set_default_options() {
		$defaults = array(
			'general' => array(
				'enabled'                       => 1,
				'position'                      => 'bottom',
				'layout'                        => 'banner',
				'consent_mode'                  => 'opt_in',
				'auto_accept'                   => 0,
				'reject_button'                 => 1,
				'show_again_tab'                => 0,
				'show_again_position'           => 'bottom_right',
				'close_on_click_outside'        => 0,
				'hide_banner_on_scroll'         => 0,
				'consent_expiry'                => 365,
				'privacy_policy_page'           => 0,
				'cookie_policy_page'            => 0,
				'impressum_page'                => 0,
			),
			'design' => array(
				'template'                      => 'default',
				'primary_color'                 => '#007cba',
				'secondary_color'               => '#ffffff',
				'text_color'                    => '#333333',
				'background_color'              => '#ffffff',
				'border_color'                  => '#e0e0e0',
				'button_accept_bg'              => '#007cba',
				'button_accept_text'            => '#ffffff',
				'button_decline_bg'             => '#e0e0e0',
				'button_decline_text'           => '#333333',
				'button_settings_bg'            => '#f0f0f0',
				'button_settings_text'          => '#333333',
				'font_family'                   => 'inherit',
				'font_size'                     => '14',
				'border_radius'                 => '8',
				'bar_max_width'                 => '1200',
				'overlay_opacity'               => '0.5',
				'animation'                     => 'fade',
				'dark_mode'                     => 0,
			),
			'advanced' => array(
				'enable_geo'                    => 0,
				'geo_service'                   => 'cloudflare',
				'default_behavior'              => 'opt_in',
				'gdpr_countries'                => 'AT,BE,BG,HR,CY,CZ,DK,EE,FI,FR,DE,EL,HU,IE,IT,LV,LT,LU,MT,NL,PL,PT,RO,SK,SI,ES,SE,GB,CH,NO,IS,LI',
				'ccpa_regions'                  => 'US-CA',
				'block_scripts'                 => 1,
				'block_unknown_scripts'         => 0,
				'cookie_declaration'            => 1,
				'auto_scanner_cron'             => 0,
				'scanner_interval'              => 'weekly',
				'consent_logging'               => 1,
				'anonymize_ip'                  => 1,
				'log_retention_days'            => 365,
				'minify_assets'                 => 0,
				'disable_on_pages'              => '',
				'disable_for_roles'             => '',
				'debug_mode'                    => 0,
			),
			'texts' => array(
				'banner_title'                  => __( 'We value your privacy', 'nsol-cookies-solution' ),
				'banner_message'                => __( 'We use cookies to enhance your browsing experience, serve personalized ads or content, and analyze our traffic. By clicking "Accept All", you consent to our use of cookies.', 'nsol-cookies-solution' ),
				'accept_all_text'               => __( 'Accept All', 'nsol-cookies-solution' ),
				'decline_all_text'              => __( 'Decline All', 'nsol-cookies-solution' ),
				'settings_text'                 => __( 'Cookie Settings', 'nsol-cookies-solution' ),
				'save_settings_text'            => __( 'Save Preferences', 'nsol-cookies-solution' ),
				'close_text'                    => __( 'Close', 'nsol-cookies-solution' ),
				'privacy_policy_text'           => __( 'Privacy Policy', 'nsol-cookies-solution' ),
				'cookie_policy_text'            => __( 'Cookie Policy', 'nsol-cookies-solution' ),
				'impressum_text'                => __( 'Impressum', 'nsol-cookies-solution' ),
				'show_again_text'               => __( 'Cookie Settings', 'nsol-cookies-solution' ),
				'preferences_title'             => __( 'Cookie Preferences', 'nsol-cookies-solution' ),
				'preferences_description'       => __( 'Manage your cookie preferences below.', 'nsol-cookies-solution' ),
				'always_active_text'            => __( 'Always Active', 'nsol-cookies-solution' ),
				'cookie_declaration_title'      => __( 'Cookie Declaration', 'nsol-cookies-solution' ),
				'consent_history_title'         => __( 'Your Consent History', 'nsol-cookies-solution' ),
				'consent_withdrawn_text'        => __( 'Consent Withdrawn', 'nsol-cookies-solution' ),
				'last_updated_text'             => __( 'Last Updated', 'nsol-cookies-solution' ),
			),
		);

		$existing = get_option( 'nsol_cookies_settings', array() );
		foreach ( $defaults as $section => $values ) {
			if ( ! isset( $existing[ $section ] ) ) {
				$existing[ $section ] = $values;
			} else {
				foreach ( $values as $key => $val ) {
					if ( ! isset( $existing[ $section ][ $key ] ) ) {
						$existing[ $section ][ $key ] = $val;
					}
				}
			}
		}
		update_option( 'nsol_cookies_settings', $existing );
	}

	public static function set_default_categories() {
		global $wpdb;

		$existing = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}nsol_cookie_categories" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		if ( $existing > 0 ) {
			return;
		}

		$categories = array(
			array(
				'name'        => __( 'Strictly Necessary', 'nsol-cookies-solution' ),
				'slug'        => 'necessary',
				'description' => __( 'These cookies are essential for the website to function properly. They enable core functionality such as security, network management, and accessibility. You cannot opt out of these cookies.', 'nsol-cookies-solution' ),
				'is_required' => 1,
				'priority'    => 10,
				'scripts'     => '',
			),
			array(
				'name'        => __( 'Functional', 'nsol-cookies-solution' ),
				'slug'        => 'functional',
				'description' => __( 'These cookies enable enhanced functionality and personalization, such as remembering your preferences and language settings.', 'nsol-cookies-solution' ),
				'is_required' => 0,
				'priority'    => 20,
				'scripts'     => '',
			),
			array(
				'name'        => __( 'Analytics', 'nsol-cookies-solution' ),
				'slug'        => 'analytics',
				'description' => __( 'These cookies help us understand how visitors interact with our website, measure traffic, and improve our services.', 'nsol-cookies-solution' ),
				'is_required' => 0,
				'priority'    => 30,
				'scripts'     => '',
			),
			array(
				'name'        => __( 'Marketing', 'nsol-cookies-solution' ),
				'slug'        => 'marketing',
				'description' => __( 'These cookies are used to track visitors across websites to display relevant advertisements and measure marketing campaign effectiveness.', 'nsol-cookies-solution' ),
				'is_required' => 0,
				'priority'    => 40,
				'scripts'     => '',
			),
		);

		foreach ( $categories as $cat ) {
			$wpdb->insert( "{$wpdb->prefix}nsol_cookie_categories", $cat ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		}

		self::set_default_cookies();
	}

	public static function set_default_cookies() {
		global $wpdb;

		$existing = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}nsol_cookies" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		if ( $existing > 0 ) {
			return;
		}

		$cats = $wpdb->get_results( "SELECT id, slug FROM {$wpdb->prefix}nsol_cookie_categories" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$cat_map = array();
		foreach ( $cats as $c ) {
			$cat_map[ $c->slug ] = $c->id;
		}

		$cookies = array(
			/* Necessary */
			array( 'category_slug' => 'necessary', 'name' => 'nsol_cookie_consent', 'provider' => 'This Site', 'domain' => '', 'description' => 'Stores your cookie consent preferences.', 'duration' => '365 days', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'necessary', 'name' => 'nsol_visitor_id', 'provider' => 'This Site', 'domain' => '', 'description' => 'Tracks unique visitor for consent logging.', 'duration' => '365 days', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'necessary', 'name' => 'PHPSESSID', 'provider' => 'This Site', 'domain' => '', 'description' => 'Preserves user session state across page requests.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'necessary', 'name' => 'wordpress_test_cookie', 'provider' => 'This Site', 'domain' => '', 'description' => 'WordPress test cookie to check if browser accepts cookies.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'necessary', 'name' => 'wordpress_logged_in_*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Keeps you logged into your WordPress account.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'necessary', 'name' => 'wordpress_sec_*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Security cookie to protect your account from unauthorized access.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'necessary', 'name' => 'wp-settings-*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Stores your WordPress admin preferences.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'necessary', 'name' => 'wp-settings-time-*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Tracks when your WordPress settings were last updated.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'necessary', 'name' => 'comment_author_*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Remembers your name when leaving a comment.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'necessary', 'name' => 'comment_author_email_*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Remembers your email when leaving a comment.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'necessary', 'name' => 'woocommerce_cart_hash', 'provider' => 'This Site', 'domain' => '', 'description' => 'Helps WooCommerce determine when cart contents change.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'necessary', 'name' => 'woocommerce_items_in_cart', 'provider' => 'This Site', 'domain' => '', 'description' => 'Tracks items in your WooCommerce shopping cart.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'necessary', 'name' => 'wp_woocommerce_session_*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Contains a unique code for your WooCommerce shopping cart.', 'duration' => '2 days', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'necessary', 'name' => 'woocommerce_recently_viewed', 'provider' => 'This Site', 'domain' => '', 'description' => 'Shows recently viewed products.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'necessary', 'name' => 'store_notice[notice_id]', 'provider' => 'This Site', 'domain' => '', 'description' => 'Tracks when a WooCommerce store notice is dismissed.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'necessary', 'name' => 'wpml_browser_redirect_test', 'provider' => 'This Site', 'domain' => '', 'description' => 'Tests if browser redirect is working for WPML language detection.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'necessary', 'name' => 'rc_c', 'provider' => 'This Site', 'domain' => '', 'description' => 'reCaptcha cookie used by Google to verify you are human.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'necessary', 'name' => 'wf_loginalerted_*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Wordfence security alert cookie to track login notifications.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),

			/* Functional */
			array( 'category_slug' => 'functional', 'name' => 'wp-wpml_current_language', 'provider' => 'This Site', 'domain' => '', 'description' => 'Stores the current language setting.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'functional', 'name' => 'wpml_admin_referer', 'provider' => 'This Site', 'domain' => '', 'description' => 'Security cookie for WPML admin functionality.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'functional', 'name' => 'lang', 'provider' => 'This Site', 'domain' => '', 'description' => 'Remembers your selected language preference.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'functional', 'name' => 'wp_editor_*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Remembers your preferred text editor (Visual/Text).', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'functional', 'name' => 'yith_wcwl_session_*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Stores your WooCommerce wishlist items.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'functional', 'name' => 'elementor', 'provider' => 'This Site', 'domain' => '', 'description' => 'Used by Elementor page builder for site functionality.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'functional', 'name' => 'mailpoet_subscriber', 'provider' => 'This Site', 'domain' => '', 'description' => 'Remembers MailPoet newsletter subscriber status.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'functional', 'name' => 'wpforms_*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Enables WPForms form functionality and anti-spam protection.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'functional', 'name' => 'uncode_privacy', 'provider' => 'This Site', 'domain' => '', 'description' => 'Remembers your privacy consent preferences.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'functional', 'name' => 'pH7NVC_visitor', 'provider' => 'This Site', 'domain' => '', 'description' => 'Remembers your site browsing preferences.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),
			array( 'category_slug' => 'functional', 'name' => 'cookie_notice_accepted', 'provider' => 'This Site', 'domain' => '', 'description' => 'Remembers if you have accepted cookies from another plugin.', 'duration' => '1 month', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'functional', 'name' => 'cmplz_*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Complianz GDPR cookie consent preferences.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'functional', 'name' => 'moove_gdpr_popup', 'provider' => 'This Site', 'domain' => '', 'description' => 'GDPR cookie consent popup preferences.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 0 ),
			array( 'category_slug' => 'functional', 'name' => 'wfwaf-authcookie-*', 'provider' => 'This Site', 'domain' => '', 'description' => 'Wordfence firewall authentication cookie.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 0, 'is_session' => 1 ),

			/* Analytics */
			array( 'category_slug' => 'analytics', 'name' => '_ga', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Registers a unique ID to generate statistical data on how the visitor uses the site.', 'duration' => '2 years', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_gid', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Registers a unique ID to generate statistical data on how the visitor uses the site.', 'duration' => '24 hours', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_gat', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Throttles request rate to Google Analytics.', 'duration' => '1 minute', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_ga_*', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Stores campaign and traffic data for Google Analytics 4.', 'duration' => '2 years', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_gcl_au', 'provider' => 'Google', 'domain' => 'googleadservices.com', 'description' => 'Used by Google AdSense to understand user interaction with ads.', 'duration' => '3 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_clck', 'provider' => 'Microsoft', 'domain' => 'clarity.ms', 'description' => 'Stores Microsoft Clarity analytics user ID.', 'duration' => '12 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_clsk', 'provider' => 'Microsoft', 'domain' => 'clarity.ms', 'description' => 'Stores Microsoft Clarity session data.', 'duration' => '24 hours', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => 'CLID', 'provider' => 'Microsoft', 'domain' => 'clarity.ms', 'description' => 'Microsoft Clarity cross-session identifier.', 'duration' => '12 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => 'ANONCHK', 'provider' => 'Microsoft', 'domain' => 'clarity.ms', 'description' => 'Microsoft Clarity anonymous browsing identifier.', 'duration' => '1 day', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_hjSession_*', 'provider' => 'Hotjar', 'domain' => 'hotjar.com', 'description' => 'Hotjar session cookie that holds current session data.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'analytics', 'name' => '_hjSessionUser_*', 'provider' => 'Hotjar', 'domain' => 'hotjar.com', 'description' => 'Hotjar user ID that persists across sessions.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_hjAbsoluteSessionInProgress', 'provider' => 'Hotjar', 'domain' => 'hotjar.com', 'description' => 'Hotjar first pageview detection cookie.', 'duration' => '30 minutes', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_hjIncludedInSample', 'provider' => 'Hotjar', 'domain' => 'hotjar.com', 'description' => 'Hotjar analytics sample inclusion cookie.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'analytics', 'name' => '_gaexp', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Used by Google Optimize for A/B testing.', 'duration' => '3 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => 'AMP_TOKEN', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Contains a token that can be used to retrieve a Client ID from AMP Client ID Service.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '__utma', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Legacy Google Analytics cookie that distinguishes users and sessions.', 'duration' => '2 years', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '__utmb', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Legacy Google Analytics cookie that tracks new sessions.', 'duration' => '30 minutes', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '__utmc', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Legacy Google Analytics cookie that determines session end.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'analytics', 'name' => '__utmz', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Legacy Google Analytics cookie that tracks traffic source.', 'duration' => '6 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '__utmt', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Legacy Google Analytics cookie that throttles request rate.', 'duration' => '10 minutes', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_gaexp_rc', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Google Optimize experiment inclusion cookie.', 'duration' => '3 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_opt_awcid', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Google Ads conversion tracking cookie.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_opt_awmid', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Google Ads conversion tracking cookie.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_opt_awgid', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Google Ads conversion tracking cookie.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_opt_awkid', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Google Ads conversion tracking cookie.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_opt_awsn', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Google Ads conversion tracking cookie.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_opt_awlnk', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Google Ads conversion tracking cookie.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_opt_awq', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Google Ads conversion tracking cookie.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_opt_awg', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Google Ads conversion tracking cookie.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_opt_awk', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Google Ads conversion tracking cookie.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'analytics', 'name' => '_opt_awt', 'provider' => 'Google', 'domain' => 'google-analytics.com', 'description' => 'Google Ads conversion tracking cookie.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),

			/* Marketing */
			array( 'category_slug' => 'marketing', 'name' => '_fbp', 'provider' => 'Meta', 'domain' => 'facebook.com', 'description' => 'Used by Facebook to deliver advertisements.', 'duration' => '3 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'IDE', 'provider' => 'Google', 'domain' => 'doubleclick.net', 'description' => 'Used by Google DoubleClick to register user actions after viewing or clicking ads.', 'duration' => '13 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'MUID', 'provider' => 'Microsoft', 'domain' => 'bing.com', 'description' => 'Used by Microsoft Bing as a unique user identifier.', 'duration' => '13 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'fr', 'provider' => 'Meta', 'domain' => 'facebook.com', 'description' => 'Used by Facebook to deliver targeted advertisements.', 'duration' => '3 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'tr', 'provider' => 'Meta', 'domain' => 'facebook.com', 'description' => 'Facebook pixel tracking cookie.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => '_gcl_au', 'provider' => 'Google', 'domain' => 'googleadservices.com', 'description' => 'Used by Google AdSense to understand user interaction with ads.', 'duration' => '3 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'GPS', 'provider' => 'Google', 'domain' => 'youtube.com', 'description' => 'YouTube GPS cookie registers a unique ID to track views.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => 'VISITOR_INFO1_LIVE', 'provider' => 'Google', 'domain' => 'youtube.com', 'description' => 'YouTube cookie that measures bandwidth to determine video player interface.', 'duration' => '6 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'YSC', 'provider' => 'Google', 'domain' => 'youtube.com', 'description' => 'YouTube session cookie that tracks views of embedded videos.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => 'yt-remote-device-id', 'provider' => 'Google', 'domain' => 'youtube.com', 'description' => 'Stores YouTube video player preferences.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => 'yt-remote-connected-devices', 'provider' => 'Google', 'domain' => 'youtube.com', 'description' => 'Stores YouTube video player preferences.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => 'yt.innertube::nextId', 'provider' => 'Google', 'domain' => 'youtube.com', 'description' => 'YouTube session cookie for video recommendations.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => 'yt.innertube::requests', 'provider' => 'Google', 'domain' => 'youtube.com', 'description' => 'YouTube session cookie for tracking API requests.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => 'test_cookie', 'provider' => 'Google', 'domain' => 'doubleclick.net', 'description' => 'DoubleClick test cookie to check if browser supports cookies.', 'duration' => '15 minutes', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'DSID', 'provider' => 'Google', 'domain' => 'doubleclick.net', 'description' => 'Google Ads conversion tracking and remarketing.', 'duration' => '2 weeks', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => '_gcl_gs', 'provider' => 'Google', 'domain' => 'googleadservices.com', 'description' => 'Google Ads conversion tracking.', 'duration' => '3 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => '_gcl_dc', 'provider' => 'Google', 'domain' => 'googleadservices.com', 'description' => 'Google Ads conversion tracking.', 'duration' => '3 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'hubspotutk', 'provider' => 'HubSpot', 'domain' => 'hubspot.com', 'description' => 'HubSpot marketing email tracking cookie.', 'duration' => '13 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => '__hstc', 'provider' => 'HubSpot', 'domain' => 'hubspot.com', 'description' => 'HubSpot analytics cookie that tracks visits, pages viewed and interactions.', 'duration' => '13 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => '__hssc', 'provider' => 'HubSpot', 'domain' => 'hubspot.com', 'description' => 'HubSpot session cookie.', 'duration' => '30 minutes', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => '__hsfb', 'provider' => 'HubSpot', 'domain' => 'hubspot.com', 'description' => 'HubSpot heartbeat cookie for keeping sessions alive.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => '_hjIncludedInPageviewSample', 'provider' => 'Hotjar', 'domain' => 'hotjar.com', 'description' => 'Hotjar pageview sample inclusion cookie for heatmaps.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => '_hjIncludedInSessionSample', 'provider' => 'Hotjar', 'domain' => 'hotjar.com', 'description' => 'Hotjar session sample inclusion cookie.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => 'UserMatchHistory', 'provider' => 'LinkedIn', 'domain' => 'linkedin.com', 'description' => 'LinkedIn ad targeting cookie for user matching.', 'duration' => '30 days', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'lidc', 'provider' => 'LinkedIn', 'domain' => 'linkedin.com', 'description' => 'LinkedIn routing cookie for data center selection.', 'duration' => '24 hours', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'bcookie', 'provider' => 'LinkedIn', 'domain' => 'linkedin.com', 'description' => 'LinkedIn browser identifier cookie.', 'duration' => '2 years', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'bscookie', 'provider' => 'LinkedIn', 'domain' => 'linkedin.com', 'description' => 'LinkedIn secure browser cookie.', 'duration' => '2 years', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'AnalyticsSyncHistory', 'provider' => 'LinkedIn', 'domain' => 'linkedin.com', 'description' => 'LinkedIn analytics sync history cookie.', 'duration' => '30 days', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'personalization_id', 'provider' => 'X (Twitter)', 'domain' => 'twitter.com', 'description' => 'Twitter personalization and ad targeting cookie.', 'duration' => '2 years', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'guest_id', 'provider' => 'X (Twitter)', 'domain' => 'twitter.com', 'description' => 'Twitter anonymous visitor cookie.', 'duration' => '2 years', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'ct0', 'provider' => 'X (Twitter)', 'domain' => 'twitter.com', 'description' => 'Twitter CSRF token cookie.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => 'twitter_ads_id', 'provider' => 'X (Twitter)', 'domain' => 'twitter.com', 'description' => 'Twitter advertising identifier cookie.', 'duration' => '2 years', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => '_pin_unauth', 'provider' => 'Pinterest', 'domain' => 'pinterest.com', 'description' => 'Pinterest anonymous visitor tracking cookie.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => '_pinterest_ct_ua', 'provider' => 'Pinterest', 'domain' => 'pinterest.com', 'description' => 'Pinterest conversion tracking cookie.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'intercom-id-*', 'provider' => 'Intercom', 'domain' => 'intercom.io', 'description' => 'Intercom messenger session identifier.', 'duration' => '1 year', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'intercom-session-*', 'provider' => 'Intercom', 'domain' => 'intercom.io', 'description' => 'Intercom active session identifier.', 'duration' => '1 week', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'AEC', 'provider' => 'Google', 'domain' => 'google.com', 'description' => 'Google security cookie to prevent fraud and ensure transaction security.', 'duration' => '6 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'NID', 'provider' => 'Google', 'domain' => 'google.com', 'description' => 'Google cookie for ad personalization and Google Maps preferences.', 'duration' => '6 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => '1P_JAR', 'provider' => 'Google', 'domain' => 'google.com', 'description' => 'Google Ads optimization and personalization cookie.', 'duration' => '1 month', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'DV', 'provider' => 'Google', 'domain' => 'google.com', 'description' => 'Google personalization cookie for Google services.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => 'CONSENT', 'provider' => 'Google', 'domain' => 'google.com', 'description' => 'Google cookie consent tracking for Google services.', 'duration' => '2 years', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => '__gads', 'provider' => 'Google', 'domain' => 'doubleclick.net', 'description' => 'Google Ad Manager advertising cookie.', 'duration' => '13 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => '__gpi', 'provider' => 'Google', 'domain' => 'doubleclick.net', 'description' => 'Google Ads Service advertising cookie.', 'duration' => '13 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'FLC', 'provider' => 'Google', 'domain' => 'doubleclick.net', 'description' => 'Google Ad Manager frequency cookie.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => '_uetsid', 'provider' => 'Microsoft', 'domain' => 'bing.com', 'description' => 'Microsoft Bing Universal Event Tracking session cookie.', 'duration' => 'Session', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 1 ),
			array( 'category_slug' => 'marketing', 'name' => '_uetvid', 'provider' => 'Microsoft', 'domain' => 'bing.com', 'description' => 'Microsoft Bing Universal Event Tracking visitor cookie.', 'duration' => '13 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => '_ttp', 'provider' => 'TikTok', 'domain' => 'tiktok.com', 'description' => 'TikTok pixel tracking cookie for ad measurement.', 'duration' => '13 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => '_tt_enable_cookie', 'provider' => 'TikTok', 'domain' => 'tiktok.com', 'description' => 'TikTok pixel enable cookie for ad tracking.', 'duration' => '13 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
			array( 'category_slug' => 'marketing', 'name' => 'mc', 'provider' => 'Quantcast', 'domain' => 'quantserve.com', 'description' => 'Quantcast advertising measurement cookie.', 'duration' => '13 months', 'type' => 'http', 'is_third_party' => 1, 'is_session' => 0 ),
		);

		foreach ( $cookies as $cookie ) {
			$cat_id = isset( $cat_map[ $cookie['category_slug'] ] ) ? $cat_map[ $cookie['category_slug'] ] : 0;
			if ( ! $cat_id ) {
				continue;
			}
			$wpdb->insert( "{$wpdb->prefix}nsol_cookies", array( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
				'category_id'    => $cat_id,
				'name'           => $cookie['name'],
				'provider'       => $cookie['provider'],
				'domain'         => $cookie['domain'],
				'description'    => $cookie['description'],
				'duration'       => $cookie['duration'],
				'type'           => $cookie['type'],
				'is_third_party' => $cookie['is_third_party'],
				'is_session'     => $cookie['is_session'],
			) );
		}
	}

	private static function maybe_create_upload_dir() {
		$upload_dir = wp_upload_dir();
		$dir        = $upload_dir['basedir'] . '/nsol-cookies';
		if ( ! file_exists( $dir ) ) {
			wp_mkdir_p( $dir );
		}
	}
}
