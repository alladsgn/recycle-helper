<?php
/**
 * Archive of the "material" post type: the single "Where to dispose?" page.
 */

get_header();

$region_in = rh_get_region_value( 'region_in' );

$material_terms = function_exists( 'rh_get_material_category_terms' ) ? rh_get_material_category_terms() : get_terms(
	array(
		'taxonomy'   => 'material_category',
		'hide_empty' => false,
	)
);

$dropoff_methods = function_exists( 'rh_get_material_dropoff_methods' ) ? rh_get_material_dropoff_methods() : array();

$materials = get_posts(
	array(
		'post_type'        => 'material',
		'post_status'      => 'publish',
		'posts_per_page'   => -1,
		'orderby'          => 'title',
		'order'            => 'ASC',
		'suppress_filters' => false,
	)
);
?>

<nav class="rh-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumbs', 'recycle-helper' ); ?>">
	<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'recycle-helper' ); ?></a>
	<span aria-hidden="true">→</span>
	<span class="is-current"><?php esc_html_e( 'Where to dispose?', 'recycle-helper' ); ?></span>
</nav>

<header class="rh-page__hero rh-page__hero--materials">
	<h1><?php esc_html_e( 'Where to dispose?', 'recycle-helper' ); ?></h1>
	<p><?php echo esc_html( sprintf( __( 'The full list of materials: how to sort them, where to take them and what to do with them %s. Filter by category or disposal method.', 'recycle-helper' ), $region_in ) ); ?></p>
</header>

<section class="rh-materials" data-materials-catalog>
	<div class="rh-materials__toolbar">
		<div class="rh-material-filters" aria-label="<?php esc_attr_e( 'Material filters', 'recycle-helper' ); ?>">
			<label class="rh-material-filter">
				<span class="rh-material-filter__label"><?php esc_html_e( 'Category:', 'recycle-helper' ); ?></span>
				<select class="rh-material-filter__select" data-filter-group="category" aria-label="<?php esc_attr_e( 'Category', 'recycle-helper' ); ?>">
					<option value="all"><?php esc_html_e( 'All', 'recycle-helper' ); ?></option>
					<?php if ( ! is_wp_error( $material_terms ) ) : ?>
						<?php foreach ( $material_terms as $term ) : ?>
							<?php $category_key = function_exists( 'rh_get_material_category_key' ) ? rh_get_material_category_key( $term ) : $term->slug; ?>
							<option value="<?php echo esc_attr( $category_key ); ?>"><?php echo esc_html( $term->name ); ?></option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</label>

			<label class="rh-material-filter">
				<span class="rh-material-filter__label"><?php esc_html_e( 'Disposal method:', 'recycle-helper' ); ?></span>
				<select class="rh-material-filter__select" data-filter-group="dropoff" aria-label="<?php esc_attr_e( 'Disposal method', 'recycle-helper' ); ?>">
					<option value="all"><?php esc_html_e( 'All', 'recycle-helper' ); ?></option>
					<?php foreach ( $dropoff_methods as $method_value => $method_label ) : ?>
						<option value="<?php echo esc_attr( $method_value ); ?>"><?php echo esc_html( $method_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		</div>

		<p class="rh-materials__count">
			<?php esc_html_e( 'Showing:', 'recycle-helper' ); ?>
			<span data-materials-count><?php echo esc_html( count( $materials ) ); ?></span>
		</p>
	</div>

	<?php if ( $materials ) : ?>
		<div class="rh-materials__grid">
			<?php foreach ( $materials as $material ) : ?>
				<?php get_template_part( 'template-parts/material-card', null, array( 'post' => $material ) ); ?>
			<?php endforeach; ?>
		</div>
		<p class="rh-materials__empty" data-materials-empty hidden><?php esc_html_e( 'Nothing matches these filters yet.', 'recycle-helper' ); ?></p>
	<?php else : ?>
		<p class="rh-materials__empty"><?php esc_html_e( 'No materials have been added yet.', 'recycle-helper' ); ?></p>
	<?php endif; ?>
</section>

<?php
get_footer();
