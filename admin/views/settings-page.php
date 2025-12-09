<?php if (!defined('ABSPATH')) { exit; } ?>
<?php $opts = isset($options) ? $options : Promo_Ticker_Settings::get_instance()->get_options(); ?>
<div class="wrap">
	<h1><?php esc_html_e('Рекламная строка — Настройки', 'promo-ticker'); ?></h1>

	<form method="post" action="options.php">
		<?php settings_fields('promo_ticker'); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="text_color"><?php esc_html_e('Цвет текста', 'promo-ticker'); ?></label></th>
				<td>
					<input type="text" id="text_color" name="promo_ticker_options[text_color]" value="<?php echo esc_attr($opts['text_color']); ?>" class="promo-ticker-color" data-default-color="#ffffff" placeholder="#ffffff">
					<p class="description"><?php esc_html_e('HEX цвет текста элементов.', 'promo-ticker'); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="background_color"><?php esc_html_e('Цвет фона', 'promo-ticker'); ?></label></th>
				<td>
					<input type="text" id="background_color" name="promo_ticker_options[background_color]" value="<?php echo esc_attr($opts['background_color']); ?>" class="promo-ticker-color" data-default-color="#222222" placeholder="#222222">
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="link_color"><?php esc_html_e('Цвет ссылок', 'promo-ticker'); ?></label></th>
				<td>
					<input type="text" id="link_color" name="promo_ticker_options[link_color]" value="<?php echo esc_attr($opts['link_color']); ?>" class="promo-ticker-color" data-default-color="#ffd700" placeholder="#ffd700">
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="speed"><?php esc_html_e('Скорость (сек/цикл)', 'promo-ticker'); ?></label></th>
				<td>
					<input type="number" step="0.1" min="5" id="speed" name="promo_ticker_options[speed]" value="<?php echo esc_attr($opts['speed']); ?>" class="small-text"> 
					<p class="description"><?php esc_html_e('Секунд на один полный проход ленты.', 'promo-ticker'); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="font_size"><?php esc_html_e('Размер шрифта (px)', 'promo-ticker'); ?></label></th>
				<td>
					<input type="number" min="10" id="font_size" name="promo_ticker_options[font_size]" value="<?php echo esc_attr($opts['font_size']); ?>" class="small-text">
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="separator"><?php esc_html_e('Разделитель', 'promo-ticker'); ?></label></th>
				<td>
					<input type="text" id="separator" name="promo_ticker_options[separator]" value="<?php echo esc_attr($opts['separator']); ?>" class="regular-text" placeholder=" • ">
					<p class="description"><?php esc_html_e('Текст/символ между элементами (поддерживает HTML).', 'promo-ticker'); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e('Направление', 'promo-ticker'); ?></th>
				<td>
					<select name="promo_ticker_options[direction]">
						<option value="left" <?php selected($opts['direction'], 'left'); ?>><?php esc_html_e('Слева направо', 'promo-ticker'); ?></option>
						<option value="right" <?php selected($opts['direction'], 'right'); ?>><?php esc_html_e('Справа налево', 'promo-ticker'); ?></option>
					</select>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="pause_on_hover"><?php esc_html_e('Пауза при наведении', 'promo-ticker'); ?></label></th>
				<td>
					<label><input type="checkbox" id="pause_on_hover" name="promo_ticker_options[pause_on_hover]" value="1" <?php checked($opts['pause_on_hover'], 1); ?>> <?php esc_html_e('Останавливать бегущую строку при наведении мыши', 'promo-ticker'); ?></label>
				</td>
			</tr>
		</table>

		<?php submit_button(); ?>
	</form>
</div>


