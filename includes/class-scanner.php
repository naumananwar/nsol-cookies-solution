<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class Scanner {

	public function scan_site() {
		global $wpdb;

		$scan_id = $this->create_scan_record();
		$pages   = $this->get_pages_to_scan();
		$all_cookies = array();

		foreach ( $pages as $page ) {
			$cookies = $this->scan_page( $page['url'] );
			if ( ! empty( $cookies ) ) {
				$all_cookies = array_merge( $all_cookies, $cookies );
			}
			$this->update_scan_progress( $scan_id, count( $all_cookies ) );
		}

		$unique_cookies = $this->deduplicate_cookies( $all_cookies );
		$this->save_found_cookies( $unique_cookies );
		$this->complete_scan( $scan_id, $unique_cookies );

		return array(
			'pages_scanned' => count( $pages ),
			'cookies_found' => count( $unique_cookies ),
			'cookies'       => $unique_cookies,
		);
	}

	private function create_scan_record() {
		global $wpdb;
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"{$wpdb->prefix}nsol_cookie_scans",
			array(
				'scan_type' => 'manual',
				'status'    => 'running',
			)
		);
		return $wpdb->insert_id;
	}

	private function get_pages_to_scan() {
		$pages = array(
			array( 'url' => home_url(), 'title' => 'Home' ),
		);

		$post_types = get_post_types( array( 'public' => true ), 'names' );
		$posts = get_posts( array(
			'post_type'      => $post_types,
			'posts_per_page' => 50,
			'post_status'    => 'publish',
		) );

		foreach ( $posts as $post ) {
			$pages[] = array(
				'url'   => get_permalink( $post->ID ),
				'title' => $post->post_title,
			);
		}

		return $pages;
	}

	private function scan_page( $url ) {
		$response = wp_remote_get( $url, array(
			'timeout' => 30,
			'headers' => array( 'User-Agent' => 'NSOL Cookie Scanner/1.0' ),
		) );

		if ( is_wp_error( $response ) ) {
			return array();
		}

		$headers = wp_remote_retrieve_headers( $response );
		$body    = wp_remote_retrieve_body( $response );
		$cookies = wp_remote_retrieve_cookies( $response );
		$found   = array();

		foreach ( $cookies as $cookie ) {
			$found[] = array(
				'name'        => $cookie->name,
				'domain'      => $cookie->domain,
				'duration'    => $cookie->expires ? $this->format_expiry( $cookie->expires ) : 'Session',
				'is_session'  => $cookie->expires ? 0 : 1,
				'is_third_party' => $this->is_third_party( $cookie->domain ),
				'source_url'  => $url,
			);
		}

		$found = array_merge( $found, $this->scan_scripts_for_cookies( $body, $url ) );

		return $found;
	}

	private function scan_scripts_for_cookies( $body, $url ) {
		$found  = array();
		$known  = $this->get_known_third_party_cookies();
		$domain = wp_parse_url( $url, PHP_URL_HOST );

		if ( preg_match_all( '/<script[^>]*src=["\']([^"\']+)["\'][^>]*>/i', $body, $matches ) ) {
			foreach ( $matches[1] as $src ) {
				$src_domain = wp_parse_url( $src, PHP_URL_HOST );
				if ( $src_domain && $src_domain !== $domain ) {
					foreach ( $known as $known_cookie ) {
						if ( strpos( $src, $known_cookie['domain'] ) !== false ) {
							$found[] = array(
								'name'            => $known_cookie['name'],
								'domain'          => $known_cookie['domain'],
								'duration'        => isset( $known_cookie['duration'] ) ? $known_cookie['duration'] : 'Unknown',
								'is_session'      => 0,
								'is_third_party'  => 1,
								'category'        => $known_cookie['category'],
								'source_url'      => $url,
							);
						}
					}
				}
			}
		}

		if ( preg_match_all( '/<iframe[^>]*src=["\']([^"\']+)["\'][^>]*>/i', $body, $iframe_matches ) ) {
			foreach ( $iframe_matches[1] as $src ) {
				$src_domain = wp_parse_url( $src, PHP_URL_HOST );
				if ( $src_domain && $src_domain !== $domain ) {
					$found[] = array(
						'name'           => 'iframe_' . $src_domain,
						'domain'         => $src_domain,
						'duration'       => 'Unknown',
						'is_session'     => 1,
						'is_third_party' => 1,
						'category'       => 'marketing',
						'source_url'     => $url,
					);
				}
			}
		}

		return $found;
	}

	private function get_known_third_party_cookies() {
		return array(
			array( 'name' => '_ga', 'domain' => 'google-analytics.com', 'duration' => '2 years', 'category' => 'analytics' ),
			array( 'name' => '_gid', 'domain' => 'google-analytics.com', 'duration' => '24 hours', 'category' => 'analytics' ),
			array( 'name' => '_gat', 'domain' => 'google-analytics.com', 'duration' => '1 minute', 'category' => 'analytics' ),
			array( 'name' => '__gads', 'domain' => 'doubleclick.net', 'duration' => '13 months', 'category' => 'marketing' ),
			array( 'name' => 'IDE', 'domain' => 'doubleclick.net', 'duration' => '13 months', 'category' => 'marketing' ),
			array( 'name' => 'test_cookie', 'domain' => 'doubleclick.net', 'duration' => 'Session', 'category' => 'marketing' ),
			array( 'name' => '_fbp', 'domain' => 'facebook.com', 'duration' => '3 months', 'category' => 'marketing' ),
			array( 'name' => 'fr', 'domain' => 'facebook.com', 'duration' => '3 months', 'category' => 'marketing' ),
			array( 'name' => 'tr', 'domain' => 'facebook.com', 'duration' => 'Session', 'category' => 'marketing' ),
			array( 'name' => '_gcl_au', 'domain' => 'googleadservices.com', 'duration' => '3 months', 'category' => 'marketing' ),
			array( 'name' => 'GPS', 'domain' => 'youtube.com', 'duration' => 'Session', 'category' => 'marketing' ),
			array( 'name' => 'VISITOR_INFO1_LIVE', 'domain' => 'youtube.com', 'duration' => '6 months', 'category' => 'marketing' ),
			array( 'name' => 'YSC', 'domain' => 'youtube.com', 'duration' => 'Session', 'category' => 'marketing' ),
			array( 'name' => 'MUID', 'domain' => 'bing.com', 'duration' => '13 months', 'category' => 'analytics' ),
			array( 'name' => '_clck', 'domain' => 'clarity.ms', 'duration' => '12 months', 'category' => 'analytics' ),
			array( 'name' => '_clsk', 'domain' => 'clarity.ms', 'duration' => '24 hours', 'category' => 'analytics' ),
			array( 'name' => 'hotjar', 'domain' => 'hotjar.com', 'duration' => 'Session', 'category' => 'analytics' ),
			array( 'name' => '_hjSession', 'domain' => 'hotjar.com', 'duration' => 'Session', 'category' => 'analytics' ),
			array( 'name' => 'intercom', 'domain' => 'intercom.io', 'duration' => 'Session', 'category' => 'functional' ),
			array( 'name' => 'hubspotutk', 'domain' => 'hubspot.com', 'duration' => '13 months', 'category' => 'marketing' ),
		);
	}

	private function format_expiry( $expires ) {
		if ( ! $expires ) {
			return 'Session';
		}
		$diff = $expires - time();
		if ( $diff < 0 ) {
			return 'Expired';
		}
		if ( $diff < HOUR_IN_SECONDS ) {
			return round( $diff / MINUTE_IN_SECONDS ) . ' minutes';
		}
		if ( $diff < DAY_IN_SECONDS ) {
			return round( $diff / HOUR_IN_SECONDS ) . ' hours';
		}
		if ( $diff < YEAR_IN_SECONDS ) {
			return round( $diff / DAY_IN_SECONDS ) . ' days';
		}
		return round( $diff / YEAR_IN_SECONDS ) . ' years';
	}

	private function is_third_party( $cookie_domain ) {
		$site_domain = wp_parse_url( home_url(), PHP_URL_HOST );
		if ( ! $cookie_domain ) {
			return 0;
		}
		return strpos( $cookie_domain, $site_domain ) === false ? 1 : 0;
	}

	private function deduplicate_cookies( $cookies ) {
		$unique = array();
		$seen   = array();
		foreach ( $cookies as $cookie ) {
			$name   = isset( $cookie['name'] ) ? $cookie['name'] : '';
			$domain = isset( $cookie['domain'] ) ? $cookie['domain'] : '';
			$key    = $name . '|' . $domain;
			if ( ! isset( $seen[ $key ] ) ) {
				$seen[ $key ] = true;
				$unique[]     = $cookie;
			}
		}
		return $unique;
	}

	private function save_found_cookies( $cookies ) {
		global $wpdb;
		$cat_table = $wpdb->prefix . 'nsol_cookie_categories';
		$categories = $wpdb->get_results( "SELECT id, slug FROM {$wpdb->prefix}nsol_cookie_categories" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.NotPrepared
		$cat_map    = array();
		foreach ( $categories as $cat ) {
			$cat_map[ $cat->slug ] = $cat->id;
		}

		$default_cat_id = isset( $cat_map['necessary'] ) ? $cat_map['necessary'] : ( ! empty( $cat_map ) ? reset( $cat_map ) : 0 );

		foreach ( $cookies as $cookie ) {
			$cat_slug = isset( $cookie['category'] ) ? $cookie['category'] : 'necessary';
			$cat_id   = isset( $cat_map[ $cat_slug ] ) ? $cat_map[ $cat_slug ] : $default_cat_id;

			$existing = $wpdb->get_var( $wpdb->prepare( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
				"SELECT id FROM {$wpdb->prefix}nsol_cookies WHERE name = %s AND domain = %s",
				isset( $cookie['name'] ) ? $cookie['name'] : '',
				isset( $cookie['domain'] ) ? $cookie['domain'] : ''
			) );

			if ( ! $existing ) {
				$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
					"{$wpdb->prefix}nsol_cookies",
					array(
						'category_id'    => $cat_id,
						'name'           => isset( $cookie['name'] ) ? $cookie['name'] : '',
						'domain'         => isset( $cookie['domain'] ) ? $cookie['domain'] : '',
						'duration'       => isset( $cookie['duration'] ) ? $cookie['duration'] : 'Unknown',
						'type'           => 'http',
						'is_third_party' => isset( $cookie['is_third_party'] ) ? $cookie['is_third_party'] : 0,
						'is_session'     => isset( $cookie['is_session'] ) ? $cookie['is_session'] : 0,
						'description'    => sprintf(
							/* translators: %s: cookie domain */
							__( 'Auto-detected cookie from %s', 'nsol-cookies-solution' ),
							isset( $cookie['domain'] ) ? $cookie['domain'] : ''
						),
					)
				);
			}
		}
	}

	private function update_scan_progress( $scan_id, $cookies_found ) {
		global $wpdb;
		$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"{$wpdb->prefix}nsol_cookie_scans",
			array( 'cookies_found' => $cookies_found ),
			array( 'id' => $scan_id )
		);
	}

	private function complete_scan( $scan_id, $cookies ) {
		global $wpdb;
		$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"{$wpdb->prefix}nsol_cookie_scans",
			array(
				'status'       => 'completed',
				'completed_at' => current_time( 'mysql' ),
				'scan_data'    => wp_json_encode( $cookies ),
			),
			array( 'id' => $scan_id )
		);
	}

	public function cleanup_old_logs() {
		$settings = get_option( 'nsol_cookies_settings', array() );
		$advanced = isset( $settings['advanced'] ) ? $settings['advanced'] : array();
		$retention = isset( $advanced['log_retention_days'] ) ? intval( $advanced['log_retention_days'] ) : 365;

		global $wpdb;
		$wpdb->query( $wpdb->prepare( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.DirectDatabaseQuery.SchemaChange
			"DELETE FROM {$wpdb->prefix}nsol_consent_logs WHERE consented_at < DATE_SUB(NOW(), INTERVAL %d DAY)",
			$retention
		) );
	}

	public function auto_scan() {
		$this->scan_site();
	}
}
