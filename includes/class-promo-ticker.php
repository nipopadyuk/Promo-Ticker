<?php
if (!defined('ABSPATH')) {
	exit;
}

class Promo_Ticker {
	private static $instance = null;
	private $shortcode_tag = 'promo_ticker';
	private $style_handle = 'promo-ticker-style';

	public static function get_instance() {
		if (self::$instance === null) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_shortcode($this->shortcode_tag, [$this, 'render_shortcode']);
		add_action('wp_enqueue_scripts', [$this, 'register_assets']);
	}

	public function register_assets() {
		wp_register_style($this->style_handle, PROMO_TICKER_URL . 'assets/css/promo-ticker.css', [], PROMO_TICKER_VERSION);
	}

	public function render_shortcode($atts) {
		$atts = shortcode_atts([
			'limit' => 20,
			'orderby' => 'date',
			'order' => 'DESC',
		], $atts, $this->shortcode_tag);

		$limit = absint($atts['limit']);
		$limit = $limit > 0 ? $limit : 20;

		$now = current_time('timestamp');

		$meta_query = [
			'relation' => 'AND',
			[
				'relation' => 'OR',
				[
					'key' => '_promo_ticker_start',
					'value' => $now,
					'compare' => '<=',
					'type' => 'NUMERIC',
				],
				[
					'key' => '_promo_ticker_start',
					'compare' => 'NOT EXISTS',
				],
				[
					'key' => '_promo_ticker_start',
					'value' => '',
					'compare' => '=',
				],
			],
			[
				'relation' => 'OR',
				[
					'key' => '_promo_ticker_end',
					'value' => $now,
					'compare' => '>=',
					'type' => 'NUMERIC',
				],
				[
					'key' => '_promo_ticker_end',
					'compare' => 'NOT EXISTS',
				],
				[
					'key' => '_promo_ticker_end',
					'value' => '',
					'compare' => '=',
				],
			],
		];

		$query = new WP_Query([
			'post_type' => 'promo_ticker_item',
			'post_status' => 'publish',
			'posts_per_page' => $limit,
			'orderby' => sanitize_text_field($atts['orderby']),
			'order' => sanitize_text_field($atts['order']),
			'no_found_rows' => true,
			'meta_query' => $meta_query,
		]);

		if (!$query->have_posts()) {
			return '';
		}

		$options = Promo_Ticker_Settings::get_instance()->get_options();

		wp_enqueue_style($this->style_handle);

		$bg = $options['background_color'];
		$color = $options['text_color'];
		$link_color = $options['link_color'];
		$duration = floatval($options['speed']);
		$font_size = absint($options['font_size']);
		$separator = $options['separator'];
		$direction = $options['direction'] === 'right' ? 'reverse' : 'normal';
		$pause_on_hover = !empty($options['pause_on_hover']);

		$items = [];
		while ($query->have_posts()) {
			$query->the_post();
			$title = get_the_title();
			$excerpt = has_excerpt() ? ' - ' . wp_strip_all_tags(get_the_excerpt()) : '';
			$items[] = sprintf('<span class="promo-ticker__item">%s%s</span>', esc_html($title), esc_html($excerpt));
		}
		wp_reset_postdata();

		$content_once = implode('<span class="promo-ticker__sep">' . wp_kses_post($separator) . '</span>', $items);

		$wrapper_classes = 'promo-ticker';
		if ($pause_on_hover) {
			$wrapper_classes .= ' promo-ticker--pause';
		}

		$inline_style = sprintf('background-color:%1$s;color:%2$s;font-size:%3$dpx;--promoTickerLink:%4$s;--promoTickerDuration:%5$ss;--promoTickerDirection:%6$s;', esc_attr($bg), esc_attr($color), $font_size, esc_attr($link_color), $duration, esc_attr($direction));

		$html  = '<div class="' . esc_attr($wrapper_classes) . '" style="' . esc_attr($inline_style) . '">';
		$html .= '<div class="promo-ticker__mask">';
		$html .= '<div class="promo-ticker__track">';
		$html .= '<span class="promo-ticker__content">' . $content_once . '</span>';
		$html .= '<span class="promo-ticker__content" aria-hidden="true">' . $content_once . '</span>';
		$html .= '</div>';
		$html .= '</div>';
		$html .= '</div>';

		return $html;
	}
}


