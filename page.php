<?php
/**
 * Default template for simple pages. A page that needs a special layout
 * has its own template in page-templates/.
 */

get_header();
?>

<div class="rh-container rh-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="rh-page__hero">
			<h1><?php the_title(); ?></h1>
		</header>
		<div class="rh-page__content">
			<?php the_content(); ?>
		</div>
	<?php endwhile; ?>
</div>

<?php
get_footer();
