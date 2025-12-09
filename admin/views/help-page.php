<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="wrap">
	<h1><?php esc_html_e('Рекламная строка — Инструкция', 'promo-ticker'); ?></h1>

	<h2><?php esc_html_e('1. Добавьте элементы для строки', 'promo-ticker'); ?></h2>
	<ol>
		<li><?php esc_html_e('Откройте меню «Рекламная строка» → «Все элементы строки».', 'promo-ticker'); ?></li>
		<li><?php esc_html_e('Нажмите «Добавить элемент». Заполните заголовок (это текст в ленте) и при необходимости краткое описание (будет добавлено после тире).', 'promo-ticker'); ?></li>
		<li><?php esc_html_e('Опубликуйте элемент.', 'promo-ticker'); ?></li>
	</ol>

	<h2><?php esc_html_e('2. Вставьте шорткод', 'promo-ticker'); ?></h2>
	<p><?php esc_html_e('Вставьте шорткод на страницу/в запись/виджет:', 'promo-ticker'); ?></p>
	<pre>[promo_ticker]</pre>
	<p><?php esc_html_e('Поддерживаемые атрибуты: limit, orderby, order. Пример:', 'promo-ticker'); ?> <code>[promo_ticker limit="10" orderby="date" order="DESC"]</code></p>

	<h2><?php esc_html_e('3. Настройте внешний вид и скорость', 'promo-ticker'); ?></h2>
	<p><?php esc_html_e('Перейдите в «Рекламная строка» → «Настройки». Здесь можно изменить цвета, скорость прокрутки, размер шрифта, разделитель, направление движения и включить паузу при наведении.', 'promo-ticker'); ?></p>

	<h2><?php esc_html_e('Примечания', 'promo-ticker'); ?></h2>
	<ul>
		<li><?php esc_html_e('Скорость задается в секундах на один полный проход ленты.', 'promo-ticker'); ?></li>
		<li><?php esc_html_e('Лента дублирует контент для бесшовной бесконечной прокрутки.', 'promo-ticker'); ?></li>
		<li><?php esc_html_e('Цвет ссылок задается отдельно от основного цвета текста.', 'promo-ticker'); ?></li>
	</ul>
</div>


