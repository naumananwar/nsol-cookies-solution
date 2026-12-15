<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class Deactivator {

	public static function deactivate() {
		wp_clear_scheduled_hook( 'nsol_cookies_weekly_scan' );
		wp_clear_scheduled_hook( 'nsol_cookies_daily_cleanup' );
	}
}
