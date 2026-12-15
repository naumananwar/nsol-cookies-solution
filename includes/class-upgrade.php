<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class Upgrade {

	public static function check_upgrade() {
		$db_version = get_option( 'nsol_cookies_db_version', '0' );

		if ( version_compare( $db_version, NSOL_COOKIES_DB_VERSION, '<' ) ) {
			self::upgrade_db();
			self::seed_default_data();
			update_option( 'nsol_cookies_db_version', NSOL_COOKIES_DB_VERSION );
		}
	}

	private static function seed_default_data() {
		if ( ! class_exists( 'NSOL_Cookie_Solution\Activator' ) ) {
			require_once NSOL_COOKIES_PATH . 'includes/class-activator.php';
		}
		Activator::set_default_options();
		Activator::set_default_categories();
		Activator::set_default_cookies();
	}

	private static function upgrade_db() {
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
	}
}
