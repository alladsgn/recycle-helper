<?php
/**
 * Template Name: Правовая информация
 */

get_header();
?>

<nav class="rh-breadcrumbs">
	<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>"><?php esc_html_e( 'Главная', 'recycle-helper' ); ?></a>
	<span aria-hidden="true">→</span>
	<span class="is-current"><?php esc_html_e( 'Правовая информация', 'recycle-helper' ); ?></span>
</nav>

<header class="rh-page__hero">
	<h1><?php esc_html_e( 'Правовая информация', 'recycle-helper' ); ?></h1>
	<p><?php esc_html_e( 'Политика конфиденциальности, использование cookies, правила пользования сайтом и источники данных.', 'recycle-helper' ); ?></p>
</header>

<div class="rh-legal-content">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content(); // Весь текст (GDPR, cookies, источники данных) — обычный контент в редакторе.
	endwhile;
	?>
</div>

<?php
get_footer();
