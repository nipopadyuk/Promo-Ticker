<?php
if (!defined('ABSPATH')) {
	exit;
}

class Promo_Ticker_CPT {
	private static $instance = null;

	public static function get_instance() {
		if (self::$instance === null) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action('init', [$this, 'register_cpt']);
		add_action('add_meta_boxes', [$this, 'register_metaboxes']);
		add_action('save_post', [$this, 'save_post']);
	}

	public function register_cpt() {
		$labels = [
			'name' => __('Рекламные элементы', 'promo-ticker'),
			'singular_name' => __('Элемент строки', 'promo-ticker'),
			'add_new' => __('Добавить элемент', 'promo-ticker'),
			'add_new_item' => __('Добавить новый элемент строки', 'promo-ticker'),
			'edit_item' => __('Редактировать элемент строки', 'promo-ticker'),
			'new_item' => __('Новый элемент', 'promo-ticker'),
			'view_item' => __('Просмотреть элемент', 'promo-ticker'),
			'view_items' => __('Просмотреть элементы', 'promo-ticker'),
			'search_items' => __('Искать элементы', 'promo-ticker'),
			'not_found' => __('Не найдено', 'promo-ticker'),
			'not_found_in_trash' => __('Не найдено в корзине', 'promo-ticker'),
			'all_items' => __('Все элементы строки', 'promo-ticker'),
			'menu_name' => __('Рекламная строка', 'promo-ticker'),
		];

		$args = [
			'labels' => $labels,
			'public' => true,
			'publicly_queryable' => true,
			'show_ui' => true,
			'show_in_menu' => 'promo-ticker',
			'show_in_admin_bar' => true,
			'supports' => ['title', 'excerpt'],
			'menu_icon' => 'dashicons-megaphone',
			'has_archive' => false,
			'rewrite' => [
				'slug' => 'promo-ticker',
				'with_front' => false,
			],
		];

		register_post_type('promo_ticker_item', $args);
	}

	public function register_metaboxes() {
		add_meta_box(
			'promo_ticker_schedule',
			__('Расписание показа', 'promo-ticker'),
			[$this, 'render_schedule_metabox'],
			'promo_ticker_item',
			'side',
			'default'
		);
	}

	public function render_schedule_metabox($post) {
		wp_nonce_field('promo_ticker_schedule_nonce', 'promo_ticker_schedule_nonce_field');
		$start = get_post_meta($post->ID, '_promo_ticker_start', true);
		$end = get_post_meta($post->ID, '_promo_ticker_end', true);
		$start_val = $start ? date('Y-m-d\TH:i', intval($start)) : '';
		$end_val = $end ? date('Y-m-d\TH:i', intval($end)) : '';
		?>
		<p>
			<label for="promo_ticker_start"><strong><?php esc_html_e('Дата и время начала', 'promo-ticker'); ?></strong></label>
			<input type="datetime-local" id="promo_ticker_start" name="promo_ticker_start" value="<?php echo esc_attr($start_val); ?>" class="widefat">
		</p>
		<p>
			<label for="promo_ticker_end"><strong><?php esc_html_e('Дата и время окончания', 'promo-ticker'); ?></strong></label>
			<input type="datetime-local" id="promo_ticker_end" name="promo_ticker_end" value="<?php echo esc_attr($end_val); ?>" class="widefat">
			<span class="description" style="display:block;margin-top:4px;"><?php esc_html_e('Оставьте пустым, чтобы не ограничивать по времени.', 'promo-ticker'); ?></span>
		</p>
		<?php
	}

	public function save_post($post_id) {
		if (!isset($_POST['promo_ticker_schedule_nonce_field']) || !wp_verify_nonce($_POST['promo_ticker_schedule_nonce_field'], 'promo_ticker_schedule_nonce')) {
			return;
		}
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
			return;
		}
		$post_type = get_post_type($post_id);
		if ($post_type !== 'promo_ticker_item') {
			return;
		}
		if (!current_user_can('edit_post', $post_id)) {
			return;
		}

		$start_raw = isset($_POST['promo_ticker_start']) ? sanitize_text_field($_POST['promo_ticker_start']) : '';
		$end_raw = isset($_POST['promo_ticker_end']) ? sanitize_text_field($_POST['promo_ticker_end']) : '';

		// Convert to timestamp in site time
		$start_ts = $start_raw ? strtotime($start_raw) : '';
		$end_ts = $end_raw ? strtotime($end_raw) : '';

		if ($start_ts) {
			update_post_meta($post_id, '_promo_ticker_start', intval($start_ts));
		} else {
			delete_post_meta($post_id, '_promo_ticker_start');
		}

		if ($end_ts) {
			update_post_meta($post_id, '_promo_ticker_end', intval($end_ts));
		} else {
			delete_post_meta($post_id, '_promo_ticker_end');
		}
	}
}


