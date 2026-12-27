<?php
/**
 * Template Name: Legal information
 */

get_header();
?>

<nav class="rh-breadcrumbs">
	<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'recycle-helper' ); ?></a>
	<span aria-hidden="true">→</span>
	<span class="is-current"><?php esc_html_e( 'Legal information', 'recycle-helper' ); ?></span>
</nav>

<header class="rh-page__hero">
	<h1><?php esc_html_e( 'Legal information', 'recycle-helper' ); ?></h1>
	<p><?php esc_html_e( 'Privacy policy, use of cookies, terms of use and data sources.', 'recycle-helper' ); ?></p>
</header>

<div class="rh-legal-content">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content(); // All text (GDPR, cookies, data sources) is regular content in the editor.
	endwhile;
	?>
</div>

<?php
get_footer();
