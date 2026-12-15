<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

final class Core {

	private static $instance = null;
	private $loader;

	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->loader = new Loader();
		$this->define_hooks();
	}

	private function define_hooks() {
		$admin      = new Admin();
		$public     = new Public_Facing();
		$rest       = new Rest_API();
		$shortcodes = new Shortcodes();
		$gutenberg  = new Gutenberg();
		$ajax       = new Ajax();
		$scanner    = new Scanner();
		$geo        = new Geo_Targeting();
		$export_import = new Export_Import();
		$wpml       = new WPML_Integration();
		$this->loader->add_filter( 'cron_schedules', 'NSOL_Cookie_Solution\Activator', 'add_weekly_cron_schedule' );
		$this->loader->add_action( 'admin_enqueue_scripts', $admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $admin, 'enqueue_scripts' );
		$this->loader->add_action( 'admin_menu', $admin, 'add_menu_pages' );
		$this->loader->add_action( 'admin_init', $admin, 'register_settings' );
		$this->loader->add_action( 'admin_init', 'NSOL_Cookie_Solution\Upgrade', 'check_upgrade' );
		$this->loader->add_action( 'admin_post_nsol_cookies_export', $export_import, 'export_settings' );
		$this->loader->add_action( 'admin_post_nsol_cookies_import', $export_import, 'import_settings' );
		$this->loader->add_action( 'wp_ajax_nsol_save_cookie', $ajax, 'save_cookie' );
		$this->loader->add_action( 'wp_ajax_nsol_delete_cookie', $ajax, 'delete_cookie' );
		$this->loader->add_action( 'wp_ajax_nsol_save_category', $ajax, 'save_category' );
		$this->loader->add_action( 'wp_ajax_nsol_delete_category', $ajax, 'delete_category' );
		$this->loader->add_action( 'wp_ajax_nsol_clear_logs', $ajax, 'clear_logs' );
		$this->loader->add_action( 'wp_ajax_nsol_run_scanner', $ajax, 'run_scanner' );
		$this->loader->add_action( 'wp_ajax_nsol_get_scan_status', $ajax, 'get_scan_status' );
		$this->loader->add_action( 'wp_ajax_nsol_get_consent_stats', $ajax, 'get_consent_stats' );
		$this->loader->add_action( 'wp_ajax_nsol_preview_banner', $ajax, 'preview_banner' );
		$this->loader->add_action( 'wp_ajax_nsol_reset_settings', $ajax, 'reset_settings' );
		$this->loader->add_action( 'wp_ajax_nopriv_nsol_consent', $ajax, 'handle_consent' );
		$this->loader->add_action( 'wp_ajax_nsol_consent', $ajax, 'handle_consent' );
		$this->loader->add_action( 'wp_enqueue_scripts', $public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $public, 'enqueue_scripts' );
		$this->loader->add_action( 'wp_footer', $public, 'render_banner' );
		$this->loader->add_action( 'wp_footer', $public, 'render_preferences_modal' );
		$this->loader->add_action( 'wp_footer', $public, 'render_show_again_tab' );
		$this->loader->add_action( 'init', $gutenberg, 'register_block' );
		$this->loader->add_action( 'rest_api_init', $rest, 'register_routes' );
		$this->loader->add_action( 'nsol_cookies_weekly_scan', $scanner, 'auto_scan' );
		$this->loader->add_action( 'nsol_cookies_daily_cleanup', $scanner, 'cleanup_old_logs' );
		$this->loader->add_action( 'wp', $geo, 'detect_region' );
		$this->loader->add_action( 'wp_ajax_nsol_get_cookies_data', $ajax, 'get_cookies_data' );
		$this->loader->add_action( 'wp_ajax_nopriv_nsol_get_cookies_data', $ajax, 'get_cookies_data' );
	}

	public function run() {
		$this->loader->run();
	}

	public function get_loader() {
		return $this->loader;
	}
}
