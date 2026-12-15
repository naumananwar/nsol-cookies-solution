<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class Export_Import {

	public function export_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Unauthorized' );
		}
		check_admin_referer( 'nsol_cookies_export' );

		$settings  = get_option( 'nsol_cookies_settings', array() );

		global $wpdb;
		$categories = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}nsol_cookie_categories ORDER BY priority ASC" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$cookies    = array();
		foreach ( $categories as $cat ) {
			$cat_cookies = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
				$wpdb->prepare( "SELECT * FROM {$wpdb->prefix}nsol_cookies WHERE category_id = %d", $cat->id )
			);
			$cookies[ $cat->slug ] = $cat_cookies;
		}

		$export = array(
			'plugin'      => 'nsol-cookies-solution',
			'version'     => NSOL_COOKIES_VERSION,
			'exported_at' => current_time( 'mysql' ),
			'settings'    => $settings,
			'categories'  => $categories,
			'cookies'     => $cookies,
		);

		$filename = 'nsol-cookies-settings-' . gmdate( 'Y-m-d-H-i-s' ) . '.json';

		nocache_headers();
		header( 'Content-Type: application/json' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
		header( 'Content-Length: ' . strlen( wp_json_encode( $export ) ) );
		echo wp_json_encode( $export, JSON_PRETTY_PRINT );
		exit;
	}

	public function import_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Unauthorized' );
		}
		check_admin_referer( 'nsol_cookies_import' );

		if ( ! isset( $_FILES['import_file'], $_FILES['import_file']['error'], $_FILES['import_file']['tmp_name'] ) || intval( $_FILES['import_file']['error'] ) !== UPLOAD_ERR_OK ) {
			wp_die( esc_html__( 'File upload failed.', 'nsol-cookies-solution' ) );
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized,WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- tmp_name is server-generated path, not user text
		$file_contents = file_get_contents( wp_unslash( $_FILES['import_file']['tmp_name'] ) );
		$data          = json_decode( $file_contents, true );

		if ( ! $data || ! isset( $data['plugin'] ) || $data['plugin'] !== 'nsol-cookies-solution' ) {
			wp_die( esc_html__( 'Invalid import file.', 'nsol-cookies-solution' ) );
		}

		if ( isset( $data['settings'] ) ) {
			$admin = new Admin();
			$sanitized_settings = $admin->sanitize_settings( $data['settings'] );
			update_option( 'nsol_cookies_settings', $sanitized_settings );
		}

		if ( isset( $data['categories'] ) ) {
			global $wpdb;
			$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}nsol_cookie_categories" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.DirectDatabaseQuery.SchemaChange
			$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}nsol_cookies" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.DirectDatabaseQuery.SchemaChange

			foreach ( $data['categories'] as $cat ) {
				$cat = (array) $cat;
				$cat_data = array(
					'name'        => isset( $cat['name'] ) ? sanitize_text_field( $cat['name'] ) : '',
					'slug'        => isset( $cat['slug'] ) ? sanitize_title( $cat['slug'] ) : '',
					'description' => isset( $cat['description'] ) ? sanitize_textarea_field( $cat['description'] ) : '',
					'is_required' => ! empty( $cat['is_required'] ) ? 1 : 0,
					'is_active'   => ! empty( $cat['is_active'] ) ? 1 : 0,
					'priority'    => isset( $cat['priority'] ) ? intval( $cat['priority'] ) : 10,
					'scripts'     => isset( $cat['scripts'] ) ? sanitize_textarea_field( $cat['scripts'] ) : '',
				);
				$wpdb->insert( "{$wpdb->prefix}nsol_cookie_categories", $cat_data ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
				$cat_id = $wpdb->insert_id;

				if ( isset( $data['cookies'][ $cat['slug'] ] ) ) {
					foreach ( $data['cookies'][ $cat['slug'] ] as $cookie ) {
						$cookie = (array) $cookie;
						$cookie_data = array(
							'category_id'    => $cat_id,
							'name'           => isset( $cookie['name'] ) ? sanitize_text_field( $cookie['name'] ) : '',
							'provider'       => isset( $cookie['provider'] ) ? sanitize_text_field( $cookie['provider'] ) : '',
							'domain'         => isset( $cookie['domain'] ) ? sanitize_text_field( $cookie['domain'] ) : '',
							'description'    => isset( $cookie['description'] ) ? sanitize_textarea_field( $cookie['description'] ) : '',
							'duration'       => isset( $cookie['duration'] ) ? sanitize_text_field( $cookie['duration'] ) : '',
							'type'           => isset( $cookie['type'] ) ? sanitize_text_field( $cookie['type'] ) : 'http',
							'is_third_party' => ! empty( $cookie['is_third_party'] ) ? 1 : 0,
							'is_session'     => ! empty( $cookie['is_session'] ) ? 1 : 0,
							'is_sensitive'   => ! empty( $cookie['sensitive'] ) ? 1 : 0,
						);
						$wpdb->insert( "{$wpdb->prefix}nsol_cookies", $cookie_data ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
					}
				}
			}
		}

		$redirect = add_query_arg(
			array( 'page' => 'nsol-cookies-import-export', 'imported' => '1' ),
			admin_url( 'admin.php' )
		);
		wp_safe_redirect( $redirect );
		exit;
	}
}
