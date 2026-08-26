<?php
/**
 * Template Name: Карта
 */

get_header();

$map_page_texts = rh_get_map_page_texts( get_query_var( 'lang' ) );
?>

<nav class="rh-breadcrumbs" aria-label="<?php echo esc_attr( $map_page_texts['breadcrumbs_label'] ); ?>">
	<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>"><?php echo esc_html( $map_page_texts['home'] ); ?></a>
	<span aria-hidden="true">→</span>
	<span class="is-current"><?php echo esc_html( $map_page_texts['map'] ); ?></span>
</nav>

<header class="rh-page__hero">
	<h1><?php echo esc_html( $map_page_texts['title'] ); ?></h1>
	<p><?php echo esc_html( $map_page_texts['subtitle'] ); ?></p>
</header>

<?php
get_template_part(
	'template-parts/map/map-component',
	null,
	array(
		'mode'                   => 'map',
		'default_material'       => 'all',
		'default_category'       => 'all',
		'show_material_filters'  => true,
		'show_point_type_filter' => false,
		'lock_material'          => false,
	)
);
?>

<p class="rh-map-attribution">
	<?php echo esc_html( $map_page_texts['attribution'] ); ?>
	<a href="<?php echo esc_url( rh_localized_url( '/sources/' ) ); ?>"><?php echo esc_html( $map_page_texts['more'] ); ?></a>
</p>

<div class="rh-suggest-point">
	<h3><?php echo esc_html( $map_page_texts['suggest_title'] ); ?></h3>
	<p><?php echo esc_html( $map_page_texts['suggest_text'] ); ?></p>
	<a href="<?php echo esc_url( rh_localized_url( '/contacts/' ) ); ?>" class="rh-btn rh-btn--primary"><?php echo esc_html( $map_page_texts['suggest_button'] ); ?></a>
	<p class="rh-fine-print"><?php echo esc_html( $map_page_texts['suggest_note'] ); ?></p>
</div>

<?php
get_footer();
