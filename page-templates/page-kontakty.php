<?php
/**
 * Template Name: Контакты
 *
 * Форма ниже — просто разметка. Реальную отправку писем подключим через
 * готовый плагин (Contact Form 7 или WPForms) — писать свой обработчик формы
 * с нуля не имеет смысла, это решённая задача.
 */

get_header();
?>

<nav class="rh-breadcrumbs">
	<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>"><?php esc_html_e( 'Главная', 'recycle-helper' ); ?></a>
	<span aria-hidden="true">→</span>
	<span class="is-current"><?php esc_html_e( 'Контакты', 'recycle-helper' ); ?></span>
</nav>

<header class="rh-page__hero">
	<h1><?php esc_html_e( 'Контакты', 'recycle-helper' ); ?></h1>
	<p><?php esc_html_e( 'Нашли ошибку, хотите предложить пункт приёма или просто написать нам — мы на связи.', 'recycle-helper' ); ?></p>
</header>

<div class="rh-contact-layout">
	<div class="rh-contact-form">
		<h3><?php esc_html_e( 'Написать нам', 'recycle-helper' ); ?></h3>
		<?php
		// TODO: заменить на шорткод формы после установки Contact Form 7 / WPForms, например:
		// echo do_shortcode( '[contact-form-7 id="123" title="Контакты"]' );
		?>
	</div>

	<aside class="rh-contact-alt">
		<h3><?php esc_html_e( 'Другие способы связи', 'recycle-helper' ); ?></h3>
		<p>✉️ <strong><?php esc_html_e( 'Email', 'recycle-helper' ); ?></strong><br>
			<a href="mailto:info@recycle.lt">info@recycle.lt</a></p>
		<div class="rh-note">
			<?php esc_html_e( 'Мы — волонтёрский проект из двух человек, отвечаем не мгновенно, но отвечаем всем.', 'recycle-helper' ); ?>
		</div>
	</aside>
</div>

<?php
get_footer();
