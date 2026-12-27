<?php
/**
 * Fallback template: WordPress uses it when no more specific template matches
 * (front-page.php, single-material.php and so on). It is rarely used on the live site.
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
		<p><?php esc_html_e( 'Nothing found.', 'recycle-helper' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
