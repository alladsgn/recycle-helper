<?php
/**
 * Запасной шаблон — WordPress использует его, если не находит более подходящий
 * (front-page.php, single-material.php и т.д.). В обычной работе сайта почти не задействуется.
 */

get_header();
?>

<div class="rh-container">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Ничего не найдено.', 'recycle-helper' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
