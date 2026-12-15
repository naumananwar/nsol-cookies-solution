<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

$nsol_tables = array(
	"{$wpdb->prefix}nsol_cookies",
	"{$wpdb->prefix}nsol_cookie_categories",
	"{$wpdb->prefix}nsol_consent_logs",
	"{$wpdb->prefix}nsol_cookie_scans",
);

foreach ( $nsol_tables as $nsol_table ) {
	$wpdb->query( "DROP TABLE IF EXISTS $nsol_table" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.DirectDatabaseQuery.SchemaChange,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

delete_option( 'nsol_cookies_settings' );
delete_option( 'nsol_cookies_db_version' );

$nsol_upload_dir = wp_upload_dir();
$nsol_dir        = $nsol_upload_dir['basedir'] . '/nsol-cookies';
if ( file_exists( $nsol_dir ) ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	WP_Filesystem();
	global $wp_filesystem;
	if ( $wp_filesystem ) {
		$wp_filesystem->rmdir( $nsol_dir, true );
	}
}

wp_clear_scheduled_hook( 'nsol_cookies_weekly_scan' );
wp_clear_scheduled_hook( 'nsol_cookies_daily_cleanup' );
