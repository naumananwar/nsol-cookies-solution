<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class Geo_Targeting {

	private $settings;

	public function __construct() {
		$this->settings = get_option( 'nsol_cookies_settings', array() );
	}

	public function detect_region() {
		if ( is_admin() ) {
			return;
		}

		$advanced = isset( $this->settings['advanced'] ) ? $this->settings['advanced'] : array();
		if ( empty( $advanced['enable_geo'] ) ) {
			return;
		}

		if ( isset( $_COOKIE['nsol_geo_country'] ) ) {
			return;
		}

		$country = $this->detect_country();

		if ( $country ) {
			setcookie(
				'nsol_geo_country',
				$country,
				time() + WEEK_IN_SECONDS,
				COOKIEPATH,
				COOKIE_DOMAIN,
				is_ssl(),
				true
			);
			$_COOKIE['nsol_geo_country'] = $country;
		}
	}

	private function detect_country() {
		$service = isset( $this->settings['advanced']['geo_service'] ) ? $this->settings['advanced']['geo_service'] : 'cloudflare';

		switch ( $service ) {
			case 'cloudflare':
				return $this->detect_via_cloudflare();
			case 'ipapi':
				return $this->detect_via_ipapi();
			case 'maxmind':
				return $this->detect_via_maxmind();
			default:
				return $this->detect_via_cloudflare();
		}
	}

	private function detect_via_cloudflare() {
		if ( isset( $_SERVER['HTTP_CF_IPCOUNTRY'] ) ) {
			return sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_IPCOUNTRY'] ) );
		}
		return '';
	}

	private function detect_via_ipapi() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		if ( ! $ip || $ip === '127.0.0.1' || $ip === '::1' ) {
			return '';
		}

		$response = wp_remote_get( "http://ip-api.com/json/{$ip}?fields=countryCode", array(
			'timeout' => 5,
		) );

		if ( is_wp_error( $response ) ) {
			return '';
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		return isset( $data['countryCode'] ) ? $data['countryCode'] : '';
	}

	private function detect_via_maxmind() {
		$upload_dir = wp_upload_dir();
		$db_path    = $upload_dir['basedir'] . '/nsol-cookies/GeoLite2-Country.mmdb';

		if ( ! file_exists( $db_path ) ) {
			return '';
		}

		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		if ( ! $ip || $ip === '127.0.0.1' || $ip === '::1' ) {
			return '';
		}

		try {
			if ( class_exists( '\GeoIp2\Database\Reader' ) ) {
				$reader = new \GeoIp2\Database\Reader( $db_path );
				$record = $reader->country( $ip );
				return $record->country->isoCode;
			}
		} catch ( \Exception $e ) {
			return '';
		}

		return '';
	}

	public function is_gdpr_region() {
		$advanced = isset( $this->settings['advanced'] ) ? $this->settings['advanced'] : array();
		$countries = isset( $advanced['gdpr_countries'] ) ? explode( ',', $advanced['gdpr_countries'] ) : array();
		$countries = array_map( 'trim', $countries );

		$country = isset( $_COOKIE['nsol_geo_country'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['nsol_geo_country'] ) ) : '';

		return in_array( $country, $countries, true );
	}

	public function is_ccpa_region() {
		$advanced  = isset( $this->settings['advanced'] ) ? $this->settings['advanced'] : array();
		$regions   = isset( $advanced['ccpa_regions'] ) ? explode( ',', $advanced['ccpa_regions'] ) : array();
		$regions   = array_map( 'trim', $regions );

		$country = isset( $_COOKIE['nsol_geo_country'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['nsol_geo_country'] ) ) : '';

		return in_array( $country, $regions, true );
	}

	public function get_effective_consent_mode() {
		$advanced = isset( $this->settings['advanced'] ) ? $this->settings['advanced'] : array();
		$general  = isset( $this->settings['general'] ) ? $this->settings['general'] : array();

		if ( empty( $advanced['enable_geo'] ) ) {
			return isset( $general['consent_mode'] ) ? $general['consent_mode'] : 'opt_in';
		}

		if ( $this->is_gdpr_region() ) {
			return 'opt_in';
		}

		if ( $this->is_ccpa_region() ) {
			return 'opt_out';
		}

		return isset( $advanced['default_behavior'] ) ? $advanced['default_behavior'] : 'opt_in';
	}
}
