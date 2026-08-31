<?php
/**
 * Единая карточка материала для каталога и блока «Читайте также».
 *
 * Можно передать post через get_template_part( ..., null, array( 'post' => $post ) ).
 */

$material_post = $args['post'] ?? get_post();

if ( ! $material_post instanceof WP_Post ) {
	return;
}

$material_id = $material_post->ID;
$categories  = get_the_terms( $material_id, 'material_category' );
$category    = ( $categories && ! is_wp_error( $categories ) ) ? $categories[0] : null;

$category_key   = $category && function_exists( 'rh_get_material_category_key' ) ? rh_get_material_category_key( $category ) : '';
$category_slug  = $category_key ? $category_key : 'default';
$category_label = $category ? $category->name : __( 'Материал', 'recycle-helper' );
$category_slugs = array();

if ( $categories && ! is_wp_error( $categories ) ) {
	foreach ( $categories as $material_category ) {
		$material_category_key = function_exists( 'rh_get_material_category_key' ) ? rh_get_material_category_key( $material_category ) : $material_category->slug;

		if ( $material_category_key ) {
			$category_slugs[] = $material_category_key;
		}
	}
}

$container_color = function_exists( 'get_field' ) ? get_field( 'container_color', $material_id ) : '';
$container_color = $container_color ? $container_color : 'none';
$container_color = 'brown' === $container_color ? 'orange' : $container_color;

$container_labels = array(
	'yellow' => __( 'Жёлтый контейнер', 'recycle-helper' ),
	'green'  => __( 'Зелёный контейнер', 'recycle-helper' ),
	'blue'   => __( 'Синий контейнер', 'recycle-helper' ),
	'orange' => __( 'Оранжевый контейнер', 'recycle-helper' ),
	'black'  => __( 'Чёрный контейнер', 'recycle-helper' ),
);

$dropoff_method = function_exists( 'get_field' ) ? get_field( 'dropoff_method', $material_id ) : '';
$dropoff_labels = function_exists( 'rh_get_material_dropoff_methods' ) ? rh_get_material_dropoff_methods() : array();

$badge_label    = '';
$badge_modifier = '';

if ( 'none' !== $container_color && isset( $container_labels[ $container_color ] ) ) {
	$badge_label    = $container_labels[ $container_color ];
	$badge_modifier = $container_color;
} elseif ( $dropoff_method && isset( $dropoff_labels[ $dropoff_method ] ) ) {
	$badge_label    = $dropoff_labels[ $dropoff_method ];
	$badge_modifier = 'dropoff';
}

$filter_dropoff_method = isset( $dropoff_labels[ $dropoff_method ] ) ? $dropoff_method : '';
$thumbnail_id = 0;

if ( 'search_result' === get_post_type( $material_id ) && function_exists( 'rh_get_search_result_effective_thumbnail_id' ) ) {
	$thumbnail_id = rh_get_search_result_effective_thumbnail_id( $material_id );
} else {
	$thumbnail_id = get_post_thumbnail_id( $material_id );
}
?>

<a
	href="<?php echo esc_url( get_permalink( $material_post ) ); ?>"
	class="rh-material-card rh-material-card--<?php echo esc_attr( $category_slug ); ?>"
	data-material-card
	data-category="<?php echo esc_attr( implode( ' ', $category_slugs ) ); ?>"
	data-container-color="<?php echo esc_attr( $container_color ); ?>"
	data-dropoff-method="<?php echo esc_attr( $filter_dropoff_method ); ?>"
>
	<span class="rh-material-card__media" aria-hidden="true">
		<?php
		if ( $thumbnail_id ) {
			echo wp_get_attachment_image(
				$thumbnail_id,
				'medium_large',
				false,
				array(
					'class'   => 'rh-material-card__image',
					'loading' => 'lazy',
				)
			);
		}
		?>
	</span>
	<span class="rh-material-card__body">
		<span class="rh-material-card__tag"><?php echo esc_html( $category_label ); ?></span>
		<h3><?php echo esc_html( get_the_title( $material_post ) ); ?></h3>
		<?php if ( $badge_label ) : ?>
			<span class="rh-material-card__container rh-material-card__container--<?php echo esc_attr( $badge_modifier ); ?>">
				<span class="rh-material-card__container-dot" aria-hidden="true"></span>
				<span><?php echo esc_html( $badge_label ); ?></span>
			</span>
		<?php endif; ?>
	</span>
</a>
