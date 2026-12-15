<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class WPML_Integration {

	public function __construct() {
		add_action( 'init', array( $this, 'register_strings' ) );
		add_action( 'nsol_cookies_saved_category', array( $this, 'category_saved' ), 10, 2 );
		add_action( 'nsol_cookies_saved_cookie', array( $this, 'cookie_saved' ), 10, 2 );
	}

	public function register_strings() {
		if ( ! function_exists( 'icl_register_string' ) && ! function_exists( 'wpml_register_string' ) ) {
			return;
		}

		$settings = get_option( 'nsol_cookies_settings', array() );
		$texts    = isset( $settings['texts'] ) ? $settings['texts'] : array();

		$strings = array(
			'banner_title'            => __( 'We value your privacy', 'nsol-cookies-solution' ),
			'banner_message'          => '',
			'accept_all_text'         => __( 'Accept All', 'nsol-cookies-solution' ),
			'decline_all_text'        => __( 'Decline All', 'nsol-cookies-solution' ),
			'settings_text'           => __( 'Cookie Settings', 'nsol-cookies-solution' ),
			'save_settings_text'      => __( 'Save Preferences', 'nsol-cookies-solution' ),
			'privacy_policy_text'     => __( 'Privacy Policy', 'nsol-cookies-solution' ),
			'cookie_policy_text'      => __( 'Cookie Policy', 'nsol-cookies-solution' ),
			'impressum_text'          => __( 'Impressum', 'nsol-cookies-solution' ),
			'show_again_text'         => __( 'Cookie Settings', 'nsol-cookies-solution' ),
			'preferences_title'       => __( 'Cookie Preferences', 'nsol-cookies-solution' ),
			'preferences_description' => __( 'Manage your cookie preferences below.', 'nsol-cookies-solution' ),
			'always_active_text'      => __( 'Always Active', 'nsol-cookies-solution' ),
			'cookie_declaration_title' => __( 'Cookie Declaration', 'nsol-cookies-solution' ),
			'consent_history_title'   => __( 'Your Consent History', 'nsol-cookies-solution' ),
			'consent_withdrawn_text'  => __( 'Consent Withdrawn', 'nsol-cookies-solution' ),
			'last_updated_text'       => __( 'Last Updated', 'nsol-cookies-solution' ),
			'close_text'              => __( 'Close', 'nsol-cookies-solution' ),
		);

		foreach ( $strings as $key => $default ) {
			$value = isset( $texts[ $key ] ) && '' !== $texts[ $key ] ? $texts[ $key ] : $default;
			$this->register_string( 'texts_' . $key, $value, 'Banner Text' );
		}

		global $wpdb;
		$categories = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT id, name, description FROM {$wpdb->prefix}nsol_cookie_categories"
		);
		foreach ( $categories as $cat ) {
			$this->register_string( 'category_' . $cat->id . '_name', $cat->name, 'Category Name' );
			$this->register_string( 'category_' . $cat->id . '_description', $cat->description, 'Category Description' );
		}

		$cookies = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT id, name, description, provider FROM {$wpdb->prefix}nsol_cookies"
		);
		foreach ( $cookies as $cookie ) {
			$this->register_string( 'cookie_' . $cookie->id . '_name', $cookie->name, 'Cookie Name' );
			$this->register_string( 'cookie_' . $cookie->id . '_description', $cookie->description, 'Cookie Description' );
			$this->register_string( 'cookie_' . $cookie->id . '_provider', $cookie->provider, 'Cookie Provider' );
		}
	}

	public function category_saved( $category_id, $data ) {
		if ( ! function_exists( 'icl_register_string' ) && ! function_exists( 'wpml_register_string' ) ) {
			return;
		}
		if ( isset( $data['name'] ) ) {
			$this->register_string( 'category_' . $category_id . '_name', $data['name'], 'Category Name' );
		}
		if ( isset( $data['description'] ) ) {
			$this->register_string( 'category_' . $category_id . '_description', $data['description'], 'Category Description' );
		}
	}

	public function cookie_saved( $cookie_id, $data ) {
		if ( ! function_exists( 'icl_register_string' ) && ! function_exists( 'wpml_register_string' ) ) {
			return;
		}
		if ( isset( $data['name'] ) ) {
			$this->register_string( 'cookie_' . $cookie_id . '_name', $data['name'], 'Cookie Name' );
		}
		if ( isset( $data['description'] ) ) {
			$this->register_string( 'cookie_' . $cookie_id . '_description', $data['description'], 'Cookie Description' );
		}
		if ( isset( $data['provider'] ) ) {
			$this->register_string( 'cookie_' . $cookie_id . '_provider', $data['provider'], 'Cookie Provider' );
		}
	}

	public static function translate( $string, $name ) {
		if ( function_exists( 'wpml_register_string' ) ) {
			return wpml_register_string( $string, $name, 'nsol-cookies-solution' );
		}
		if ( function_exists( 'icl_t' ) ) {
			return icl_t( 'nsol-cookies-solution', $name, $string );
		}
		return $string;
	}

	private function register_string( $name, $value, $context = 'NSOL Cookie Solution' ) {
		if ( function_exists( 'wpml_register_string' ) ) {
			wpml_register_string( $value, $name, $context, 'nsol-cookies-solution' );
		} elseif ( function_exists( 'icl_register_string' ) ) {
			icl_register_string( $context, $name, $value );
		}
	}

	public static function get_translated_category_name( $cat ) {
		return self::translate( $cat->name, 'category_' . $cat->id . '_name' );
	}

	public static function get_translated_category_description( $cat ) {
		return self::translate( $cat->description, 'category_' . $cat->id . '_description' );
	}

	public static function get_translated_cookie_name( $cookie ) {
		return self::translate( $cookie->name, 'cookie_' . $cookie->id . '_name' );
	}

	public static function get_translated_cookie_description( $cookie ) {
		return self::translate( $cookie->description, 'cookie_' . $cookie->id . '_description' );
	}

	public static function get_translated_cookie_provider( $cookie ) {
		return self::translate( $cookie->provider, 'cookie_' . $cookie->id . '_provider' );
	}
}