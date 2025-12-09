<?php
if (!defined('ABSPATH')) {
	exit;
}

class Promo_Ticker_Settings {
	private static $instance = null;
	private $option_key = 'promo_ticker_options';

	public static function get_instance() {
		if (self::$instance === null) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action('admin_menu', [$this, 'add_menu']);
		add_action('admin_init', [$this, 'register_settings']);
		add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
	}

	public function get_defaults() {
		return [
			'text_color' => '#ffffff',
			'background_color' => '#222222',
			'link_color' => '#ffd700',
			'speed' => 20, // seconds per loop
			'pause_on_hover' => 1,
			'font_size' => 16,
			'separator' => ' • ',
			'direction' => 'left', // left or right
		];
	}

	public function add_menu() {
		$parent_slug = 'promo-ticker';
		add_menu_page(
			__('Рекламная строка', 'promo-ticker'),
			__('Рекламная строка', 'promo-ticker'),
			'manage_options',
			$parent_slug,
			[$this, 'render_settings_page'],
			'dashicons-megaphone',
			56
		);

		add_submenu_page(
			$parent_slug,
			__('Настройки', 'promo-ticker'),
			__('Настройки', 'promo-ticker'),
			'manage_options',
			$parent_slug,
			[$this, 'render_settings_page']
		);

		add_submenu_page(
			$parent_slug,
			__('Инструкция', 'promo-ticker'),
			__('Инструкция', 'promo-ticker'),
			'manage_options',
			'promo-ticker-help',
			[$this, 'render_help_page']
		);
	}

	public function register_settings() {
		register_setting('promo_ticker', $this->option_key, [$this, 'sanitize_options']);
	}

	public function sanitize_options($input) {
		$defaults = $this->get_defaults();
		$output = [];
		$output['text_color'] = isset($input['text_color']) ? sanitize_hex_color($input['text_color']) : $defaults['text_color'];
		$output['background_color'] = isset($input['background_color']) ? sanitize_hex_color($input['background_color']) : $defaults['background_color'];
		$output['link_color'] = isset($input['link_color']) ? sanitize_hex_color($input['link_color']) : $defaults['link_color'];
		$output['speed'] = isset($input['speed']) ? max(5, floatval($input['speed'])) : $defaults['speed'];
		$output['pause_on_hover'] = !empty($input['pause_on_hover']) ? 1 : 0;
		$output['font_size'] = isset($input['font_size']) ? max(10, absint($input['font_size'])) : $defaults['font_size'];
		$output['separator'] = isset($input['separator']) ? wp_kses_post($input['separator']) : $defaults['separator'];
		$direction = isset($input['direction']) ? sanitize_text_field($input['direction']) : $defaults['direction'];
		$output['direction'] = in_array($direction, ['left', 'right'], true) ? $direction : 'left';
		return $output;
	}

	public function get_options() {
		return wp_parse_args(get_option($this->option_key, []), $this->get_defaults());
	}

	public function render_settings_page() {
		$options = $this->get_options();
		include PROMO_TICKER_PATH . 'admin/views/settings-page.php';
	}

	public function render_help_page() {
		include PROMO_TICKER_PATH . 'admin/views/help-page.php';
	}

	public function enqueue_admin_assets($hook) {
		if (isset($_GET['page']) && $_GET['page'] === 'promo-ticker') {
			wp_enqueue_style('wp-color-picker');
			wp_enqueue_script('promo-ticker-settings', PROMO_TICKER_URL . 'admin/js/settings.js', ['wp-color-picker', 'jquery'], PROMO_TICKER_VERSION, true);
		}
	}
}


