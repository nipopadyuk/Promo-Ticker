<?php
/*
Plugin Name: Рекламная строка (Promo Ticker)
Description: Выводит бегущую рекламную строку через шорткод [promo_ticker]. Создает CPT для управления акциями и настройки внешнего вида.
Version: 1.0.3
Author: Nickolay Andreev
Text Domain: promo-ticker
Domain Path: /languages
*/

if (!defined('ABSPATH')) {
	exit;
}

define('PROMO_TICKER_VERSION', '1.0.3');
define('PROMO_TICKER_FILE', __FILE__);
define('PROMO_TICKER_PATH', plugin_dir_path(__FILE__));
define('PROMO_TICKER_URL', plugin_dir_url(__FILE__));

// Autoload includes
require_once PROMO_TICKER_PATH . 'includes/class-promo-ticker.php';
require_once PROMO_TICKER_PATH . 'includes/class-promo-ticker-cpt.php';
require_once PROMO_TICKER_PATH . 'includes/class-promo-ticker-settings.php';

function promo_ticker_bootstrap() {
	load_plugin_textdomain('promo-ticker', false, dirname(plugin_basename(__FILE__)) . '/languages');

	// Init CPT
	Promo_Ticker_CPT::get_instance();
	// Init Settings
	Promo_Ticker_Settings::get_instance();
	// Init Shortcode/Frontend
	Promo_Ticker::get_instance();
}
add_action('plugins_loaded', 'promo_ticker_bootstrap');

// Activation hook to flush rewrite for CPT
function promo_ticker_activate() {
	Promo_Ticker_CPT::get_instance()->register_cpt();
	flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'promo_ticker_activate');

function promo_ticker_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'promo_ticker_deactivate');


