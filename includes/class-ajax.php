<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class Ajax {

	public function save_cookie() {
		check_ajax_referer( 'nsol_cookies_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'nsol-cookies-solution' ) ) );
		}

		if ( ! isset( $_POST['category_id'], $_POST['name'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Missing required fields.', 'nsol-cookies-solution' ) ) );
		}

		global $wpdb;
		$data = array(
			'category_id'    => isset( $_POST['category_id'] ) ? intval( wp_unslash( $_POST['category_id'] ) ) : 0,
			'name'           => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
			'provider'       => isset( $_POST['provider'] ) ? sanitize_text_field( wp_unslash( $_POST['provider'] ) ) : '',
			'domain'         => isset( $_POST['domain'] ) ? sanitize_text_field( wp_unslash( $_POST['domain'] ) ) : '',
			'description'    => isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '',
			'duration'       => isset( $_POST['duration'] ) ? sanitize_text_field( wp_unslash( $_POST['duration'] ) ) : '',
			'type'           => isset( $_POST['type'] ) ? sanitize_text_field( wp_unslash( $_POST['type'] ) ) : 'http',
			'is_third_party' => isset( $_POST['is_third_party'] ) ? 1 : 0,
			'is_session'     => isset( $_POST['is_session'] ) ? 1 : 0,
			'is_sensitive'   => isset( $_POST['sensitive'] ) ? 1 : 0,
		);

		if ( ! empty( $_POST['id'] ) ) {
			$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
				"{$wpdb->prefix}nsol_cookies",
				$data,
				array( 'id' => intval( wp_unslash( $_POST['id'] ) ) )
			);
			$cookie_id = intval( wp_unslash( $_POST['id'] ) );
		} else {
			$wpdb->insert( "{$wpdb->prefix}nsol_cookies", $data ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			$cookie_id = $wpdb->insert_id;
		}

		do_action( 'nsol_cookies_saved_cookie', $cookie_id, $data );

		wp_send_json_success( array( 'message' => __( 'Cookie saved successfully.', 'nsol-cookies-solution' ) ) );
	}

	public function delete_cookie() {
		check_ajax_referer( 'nsol_cookies_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'nsol-cookies-solution' ) ) );
		}

		global $wpdb;

		$id = isset( $_POST['id'] ) ? intval( wp_unslash( $_POST['id'] ) ) : 0;
		if ( ! $id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid cookie ID.', 'nsol-cookies-solution' ) ) );
		}
		$wpdb->delete( "{$wpdb->prefix}nsol_cookies", array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching

		wp_send_json_success( array( 'message' => __( 'Cookie deleted.', 'nsol-cookies-solution' ) ) );
	}

	public function save_category() {
		check_ajax_referer( 'nsol_cookies_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'nsol-cookies-solution' ) ) );
		}

		if ( ! isset( $_POST['name'], $_POST['slug'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Missing required fields.', 'nsol-cookies-solution' ) ) );
		}

		global $wpdb;
		$data = array(
			'name'        => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
			'slug'        => isset( $_POST['slug'] ) ? sanitize_title( wp_unslash( $_POST['slug'] ) ) : '',
			'description' => isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '',
			'is_required' => isset( $_POST['is_required'] ) ? 1 : 0,
			'is_active'   => isset( $_POST['is_active'] ) ? 1 : 0,
			'priority'    => isset( $_POST['priority'] ) ? intval( wp_unslash( $_POST['priority'] ) ) : 10,
			'scripts'     => isset( $_POST['scripts'] ) ? sanitize_textarea_field( wp_unslash( $_POST['scripts'] ) ) : '',
		);

		if ( ! empty( $_POST['id'] ) ) {
			$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
				"{$wpdb->prefix}nsol_cookie_categories",
				$data,
				array( 'id' => intval( wp_unslash( $_POST['id'] ) ) )
			);
			$category_id = intval( wp_unslash( $_POST['id'] ) );
		} else {
			$wpdb->insert( "{$wpdb->prefix}nsol_cookie_categories", $data ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			$category_id = $wpdb->insert_id;
		}

		do_action( 'nsol_cookies_saved_category', $category_id, $data );

		wp_send_json_success( array( 'message' => __( 'Category saved successfully.', 'nsol-cookies-solution' ) ) );
	}

	public function delete_category() {
		check_ajax_referer( 'nsol_cookies_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'nsol-cookies-solution' ) ) );
		}

		global $wpdb;

		$id = isset( $_POST['id'] ) ? intval( wp_unslash( $_POST['id'] ) ) : 0;
		if ( ! $id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid category ID.', 'nsol-cookies-solution' ) ) );
		}
		$wpdb->delete( "{$wpdb->prefix}nsol_cookie_categories", array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$wpdb->delete( "{$wpdb->prefix}nsol_cookies", array( 'category_id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching

		wp_send_json_success( array( 'message' => __( 'Category and associated cookies deleted.', 'nsol-cookies-solution' ) ) );
	}

	public function clear_logs() {
		check_ajax_referer( 'nsol_cookies_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'nsol-cookies-solution' ) ) );
		}

		global $wpdb;

		$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}nsol_consent_logs" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.DirectDatabaseQuery.SchemaChange
		wp_send_json_success( array( 'message' => __( 'All consent logs cleared.', 'nsol-cookies-solution' ) ) );
	}

	public function handle_consent() {
		check_ajax_referer( 'nsol_cookies_nonce', 'nonce' );

		$raw_consent = isset( $_POST['consent'] ) ? json_decode( sanitize_text_field( wp_unslash( $_POST['consent'] ) ), true ) : array();
		$consent_data = is_array( $raw_consent ) ? $raw_consent : array();
		foreach ( $consent_data as $key => $value ) {
			$consent_data[ sanitize_key( $key ) ] = (bool) $value;
		}
		$action       = isset( $_POST['action_taken'] ) ? sanitize_text_field( wp_unslash( $_POST['action_taken'] ) ) : 'accept_all';

		$cookie_data = array(
			'consent'     => $consent_data,
			'timestamp'   => current_time( 'mysql' ),
			'version'     => NSOL_COOKIES_VERSION,
		);

		$expiry = isset( $_POST['expiry'] ) ? intval( wp_unslash( $_POST['expiry'] ) ) : 365;
		setcookie(
			'nsol_cookie_consent',
			wp_json_encode( $cookie_data ),
			time() + ( DAY_IN_SECONDS * $expiry ),
			COOKIEPATH,
			COOKIE_DOMAIN,
			is_ssl(),
			true
		);

		$_COOKIE['nsol_cookie_consent'] = wp_json_encode( $cookie_data );

		$this->log_consent( $consent_data, $action );

		wp_send_json_success( array(
			'message'    => __( 'Consent saved.', 'nsol-cookies-solution' ),
			'consent'    => $cookie_data,
			'categories' => $consent_data,
		) );
	}

	private function log_consent( $consent_data, $action ) {
		$settings = get_option( 'nsol_cookies_settings', array() );
		$advanced = isset( $settings['advanced'] ) ? $settings['advanced'] : array();

		if ( empty( $advanced['consent_logging'] ) ) {
			return;
		}

		global $wpdb;
		$visitor_id = $this->get_visitor_id();
		$ip_address = '';

		if ( empty( $advanced['anonymize_ip'] ) && isset( $_SERVER['REMOTE_ADDR'] ) ) {
			$ip_address = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		} elseif ( ! empty( $advanced['anonymize_ip'] ) && isset( $_SERVER['REMOTE_ADDR'] ) ) {
			$ip_parts = explode( '.', sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) );
			if ( count( $ip_parts ) === 4 ) {
				$ip_address = $ip_parts[0] . '.' . $ip_parts[1] . '.' . $ip_parts[2] . '.0';
			} else {
				$ip_address = '0.0.0.0';
			}
		}

		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"{$wpdb->prefix}nsol_consent_logs",
			array(
				'visitor_id'    => $visitor_id,
				'ip_address'    => $ip_address,
				'user_agent'    => isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '',
				'country'       => isset( $_COOKIE['nsol_geo_country'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['nsol_geo_country'] ) ) : '',
				'consent_data'  => wp_json_encode( $consent_data ),
				'consent_type'  => 'banner',
				'action_taken'  => $action,
				'page_url'      => isset( $_POST['page_url'] ) ? esc_url_raw( wp_unslash( $_POST['page_url'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
				'referrer_url'  => isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) : '',
			)
		);
	}

	public function run_scanner() {
		check_ajax_referer( 'nsol_cookies_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'nsol-cookies-solution' ) ) );
		}

		$scanner = new Scanner();
		$result  = $scanner->scan_site();

		wp_send_json_success( $result );
	}

	public function get_scan_status() {
		check_ajax_referer( 'nsol_cookies_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'nsol-cookies-solution' ) ) );
		}

		global $wpdb;

		$scan = $wpdb->get_row( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT * FROM {$wpdb->prefix}nsol_cookie_scans ORDER BY id DESC LIMIT 1"
		);

		wp_send_json_success( $scan );
	}

	public function get_consent_stats() {
		check_ajax_referer( 'nsol_cookies_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'nsol-cookies-solution' ) ) );
		}

		global $wpdb;
		$stats = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT action_taken, COUNT(*) as count, DATE(consented_at) as date
			 FROM {$wpdb->prefix}nsol_consent_logs
			 GROUP BY action_taken, DATE(consented_at)
			 ORDER BY date DESC LIMIT 30"
		);

		$totals = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT action_taken, COUNT(*) as count
			 FROM {$wpdb->prefix}nsol_consent_logs
			 GROUP BY action_taken"
		);

		$today = $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT COUNT(*) FROM {$wpdb->prefix}nsol_consent_logs
			 WHERE DATE(consented_at) = CURDATE()"
		);

		wp_send_json_success( array(
			'daily'  => $stats,
			'totals' => $totals,
			'today'  => (int) $today,
		) );
	}

	public function preview_banner() {
		check_ajax_referer( 'nsol_cookies_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'nsol-cookies-solution' ) ) );
		}

		$settings = get_option( 'nsol_cookies_settings', array() );

		if ( isset( $_POST['settings'] ) ) {
			$posted = json_decode( sanitize_text_field( wp_unslash( $_POST['settings'] ) ), true );
			if ( is_array( $posted ) ) {
				array_walk_recursive( $posted, function( &$value ) {
					$value = sanitize_text_field( (string) $value );
				} );
				$settings = array_merge( $settings, $posted );
			}
		}

		$this->settings = $settings;
		include NSOL_COOKIES_PATH . 'public/partials/banner-template.php';
		exit;
	}

	public function reset_settings() {
		check_ajax_referer( 'nsol_cookies_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'nsol-cookies-solution' ) ) );
		}

		delete_option( 'nsol_cookies_settings' );

		$activator = new Activator();
		$activator::set_default_options();

		wp_send_json_success( array( 'message' => __( 'Settings reset to defaults.', 'nsol-cookies-solution' ) ) );
	}

	public function get_cookies_data() {
		check_ajax_referer( 'nsol_cookies_nonce', 'nonce' );

		global $wpdb;
		$categories = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT * FROM {$wpdb->prefix}nsol_cookie_categories WHERE is_active = 1 ORDER BY priority ASC"
		);

		$data = array();
		foreach ( $categories as $cat ) {
			$cookies = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
				$wpdb->prepare(
					"SELECT name, provider, domain, description, duration, type, is_third_party, is_session
					 FROM {$wpdb->prefix}nsol_cookies WHERE category_id = %d",
					$cat->id
				)
			);
			$data[] = array(
				'category' => $cat->name,
				'slug'     => $cat->slug,
				'cookies'  => $cookies,
			);
		}

		wp_send_json_success( $data );
	}

	private function get_visitor_id() {
		if ( isset( $_COOKIE['nsol_visitor_id'] ) ) {
			return sanitize_text_field( wp_unslash( $_COOKIE['nsol_visitor_id'] ) );
		}
		$secret = wp_generate_password( 64, false );
		$visitor_id = wp_hash( $secret . time() . wp_rand() );
		setcookie( 'nsol_visitor_id', $visitor_id, time() + YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
		return $visitor_id;
	}
}
