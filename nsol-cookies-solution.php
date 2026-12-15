<?php

/**
 * Plugin Name:       NSOL Cookies Solution
 * Plugin URI:        https://wordpress.org/plugins/nsol-cookies-solution
 * Description:       Complete GDPR/CCPA cookie consent solution with customizable banners, cookie scanner, consent logging, and granular category management.
 * Version:           1.1.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Nauman Anwar
 * Author URI:        https://profiles.wordpress.org/naumananwar/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       nsol-cookies-solution
 * Domain Path:       /languages
 *
 * @package NSOL_Cookie_Solution
 */

defined('ABSPATH') || exit;

define('NSOL_COOKIES_VERSION', '1.1.0');
define('NSOL_COOKIES_FILE', __FILE__);
define('NSOL_COOKIES_PATH', plugin_dir_path(__FILE__));
define('NSOL_COOKIES_URL', plugin_dir_url(__FILE__));
define('NSOL_COOKIES_BASENAME', plugin_basename(__FILE__));
define('NSOL_COOKIES_DB_VERSION', '1.0.1');

// OPcache invalidation is handled during plugin activation and upgrade only

if (! function_exists('nsol_cookie_translate')) {
	function nsol_cookie_translate($string, $name)
	{
		if (class_exists('\\NSOL_Cookie_Solution\\WPML_Integration') && method_exists('\\NSOL_Cookie_Solution\\WPML_Integration', 'translate')) {
			return \NSOL_Cookie_Solution\WPML_Integration::translate($string, $name);
		}
		return $string;
	}
}

function nsol_cookies_autoload($class)
{
	$prefix = 'NSOL_Cookie_Solution\\';
	$len    = strlen($prefix);
	if (strncmp($prefix, $class, $len) !== 0) {
		return;
	}
	$relative_class = substr($class, $len);
	$file_name      = 'class-' . strtolower(str_replace('_', '-', $relative_class)) . '.php';
	$file           = NSOL_COOKIES_PATH . 'includes/' . $file_name;
	if (file_exists($file)) {
		require $file;
	}
}
spl_autoload_register('nsol_cookies_autoload');

require NSOL_COOKIES_PATH . 'includes/class-core.php';

function nsol_cookies_init()
{
	$plugin = \NSOL_Cookie_Solution\Core::instance();
	$plugin->run();
}
add_action('plugins_loaded', 'nsol_cookies_init');

function nsol_cookies_activate()
{
	require_once NSOL_COOKIES_PATH . 'includes/class-activator.php';
	\NSOL_Cookie_Solution\Activator::activate();
}
function nsol_cookies_deactivate()
{
	require_once NSOL_COOKIES_PATH . 'includes/class-deactivator.php';
	\NSOL_Cookie_Solution\Deactivator::deactivate();
}
register_activation_hook(__FILE__, 'nsol_cookies_activate');
register_deactivation_hook(__FILE__, 'nsol_cookies_deactivate');
