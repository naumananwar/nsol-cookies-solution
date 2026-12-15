<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class Rest_API {

	public function register_routes() {
		register_rest_route( 'nsol-cookies/v1', '/consent', array(
			'methods'             => 'POST',
			'callback'            => array( $this, 'handle_consent' ),
			'permission_callback' => '__return_true',
		) );

		register_rest_route( 'nsol-cookies/v1', '/cookies', array(
			'methods'             => 'GET',
			'callback'            => array( $this, 'get_cookies' ),
			'permission_callback' => '__return_true',
		) );

		register_rest_route( 'nsol-cookies/v1', '/consent-status', array(
			'methods'             => 'GET',
			'callback'            => array( $this, 'get_consent_status' ),
			'permission_callback' => '__return_true',
		) );

		register_rest_route( 'nsol-cookies/v1', '/categories', array(
			'methods'             => 'GET',
			'callback'            => array( $this, 'get_categories' ),
			'permission_callback' => '__return_true',
		) );

		register_rest_route( 'nsol-cookies/v1', '/stats', array(
			'methods'             => 'GET',
			'callback'            => array( $this, 'get_stats' ),
			'permission_callback' => function () {
				return current_user_can( 'manage_options' );
			},
		) );

		register_rest_route( 'nsol-cookies/v1', '/settings', array(
			'methods'             => 'GET',
			'callback'            => array( $this, 'get_settings' ),
			'permission_callback' => function () {
				return current_user_can( 'manage_options' );
			},
		) );

		register_rest_route( 'nsol-cookies/v1', '/settings', array(
			'methods'             => 'PUT',
			'callback'            => array( $this, 'update_settings' ),
			'permission_callback' => function () {
				return current_user_can( 'manage_options' );
			},
		) );
	}

	public function handle_consent( $request ) {
		$params = $request->get_params();

		$consent_data = isset( $params['consent'] ) ? $params['consent'] : array();
		$action       = isset( $params['action_taken'] ) ? sanitize_text_field( $params['action_taken'] ) : 'accept_all';

		$cookie_data = array(
			'consent'   => $consent_data,
			'timestamp' => current_time( 'mysql' ),
			'version'   => NSOL_COOKIES_VERSION,
		);

		$expiry = isset( $params['expiry'] ) ? intval( $params['expiry'] ) : 365;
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

		return rest_ensure_response( array(
			'success' => true,
			'consent' => $cookie_data,
		) );
	}

	public function get_cookies() {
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
				'required' => (bool) $cat->is_required,
				'cookies'  => $cookies,
			);
		}

		return rest_ensure_response( $data );
	}

	public function get_consent_status() {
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

		return rest_ensure_response( array(
			'consent_given' => ! is_null( $consent ),
			'consent_data'  => $consent,
			'timestamp'     => current_time( 'mysql' ),
		) );
	}

	public function get_categories() {
		global $wpdb;
		$categories = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT id, name, slug, description, is_required, is_active, priority
			 FROM {$wpdb->prefix}nsol_cookie_categories
			 WHERE is_active = 1
			 ORDER BY priority ASC"
		);

		return rest_ensure_response( $categories );
	}

	public function get_stats() {
		global $wpdb;

		$total_consents = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}nsol_consent_logs" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$today_consents = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}nsol_consent_logs WHERE DATE(consented_at) = CURDATE()" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching

		$actions = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT action_taken, COUNT(*) as count FROM {$wpdb->prefix}nsol_consent_logs GROUP BY action_taken"
		);

		$recent = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT * FROM {$wpdb->prefix}nsol_consent_logs ORDER BY consented_at DESC LIMIT 10"
		);

		return rest_ensure_response( array(
			'total_consents' => (int) $total_consents,
			'today_consents' => (int) $today_consents,
			'actions'        => $actions,
			'recent'         => $recent,
		) );
	}

	public function get_settings() {
		$settings = get_option( 'nsol_cookies_settings', array() );
		return rest_ensure_response( $settings );
	}

	public function update_settings( $request ) {
		$params  = $request->get_params();

		$admin = new Admin();
		$sanitized = $admin->sanitize_settings( $params );

		update_option( 'nsol_cookies_settings', $sanitized );

		return rest_ensure_response( array(
			'success' => true,
			'settings' => $sanitized,
		) );
	}
}
