<?php
/**
 * Reusable collection points map component.
 *
 * Accepted args:
 * - mode: map|home|search
 * - default_material: all or an existing material code
 * - default_category: all or an existing point_type
 * - show_material_filters: bool
 * - show_point_type_filter: bool
 * - lock_material: bool
 * - explicit_point_ids: int[]
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args(
	is_array( $args ?? null ) ? $args : array(),
	array(
		'mode'                   => 'map',
		'default_material'       => 'all',
		'default_category'       => 'all',
		'show_material_filters'  => true,
		'show_point_type_filter' => true,
		'lock_material'          => false,
		'explicit_point_ids'     => array(),
	)
);

$lang          = get_query_var( 'lang' );
$lang          = $lang ? $lang : ( function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : '' );
$map_ui_texts  = rh_get_map_ui_texts( $lang );
$map_materials = rh_get_map_material_config( $lang );
$material_codes = array_keys( $map_materials );
$allowed_modes = array( 'map', 'home', 'search' );
$point_types = function_exists( 'rh_get_point_types' ) ? rh_get_point_types() : array();
$allowed_categories = array_merge( array( 'all' ), array_keys( $point_types ) );

$mode = in_array( $args['mode'], $allowed_modes, true ) ? $args['mode'] : 'map';
$default_material = in_array( $args['default_material'], $material_codes, true ) ? $args['default_material'] : 'all';

if ( 'all' === $args['default_material'] ) {
	$default_material = 'all';
}

$default_category = in_array( $args['default_category'], $allowed_categories, true ) ? $args['default_category'] : 'all';
$show_material_filters = (bool) $args['show_material_filters'];
$show_point_type_filter = (bool) $args['show_point_type_filter'];
$lock_material = (bool) $args['lock_material'];
$explicit_point_ids = array_values( array_filter( array_unique( array_map( 'absint', (array) $args['explicit_point_ids'] ) ) ) );
$point_type_select_id = wp_unique_id( 'rh-point-type-filter-' );
$type_options = array( 'all' => $map_ui_texts['pointTypeAll'] ) + $point_types;
?>

<div
	class="rh-map-component rh-map-component--<?php echo esc_attr( $mode ); ?>"
	data-map-component
	data-map-mode="<?php echo esc_attr( $mode ); ?>"
	data-default-material="<?php echo esc_attr( $default_material ); ?>"
	data-default-category="<?php echo esc_attr( $default_category ); ?>"
	data-lock-material="<?php echo esc_attr( $lock_material ? 'true' : 'false' ); ?>"
	data-explicit-point-ids="<?php echo esc_attr( implode( ',', $explicit_point_ids ) ); ?>"
>
	<div class="rh-map-controls">
		<?php if ( $show_material_filters ) : ?>
			<div class="rh-map-control-row rh-material-map-filter" data-material-filters>
				<span class="rh-material-map-filter__label"><?php echo esc_html( $map_ui_texts['materialsFilterLabel'] ); ?></span>
				<div class="rh-material-map-filter__buttons">
					<button class="rh-material-chip" type="button" data-material-filter="all" aria-pressed="false" <?php disabled( $lock_material && 'all' !== $default_material ); ?>>
						<span><?php echo esc_html( $map_ui_texts['materialsAll'] ); ?></span>
					</button>
					<?php foreach ( $map_materials as $material ) : ?>
						<?php if ( isset( $material['show_filter'] ) && ! $material['show_filter'] ) : ?>
							<?php continue; ?>
						<?php endif; ?>
						<button
							class="rh-material-chip"
							type="button"
							data-material-filter="<?php echo esc_attr( $material['code'] ); ?>"
							aria-pressed="false"
							<?php disabled( $lock_material && $default_material !== $material['code'] ); ?>
							style="--rh-material-color: <?php echo esc_attr( $material['color'] ); ?>; --rh-material-bg: <?php echo esc_attr( $material['background'] ); ?>;"
						>
							<?php if ( ! empty( $material['icon_url'] ) ) : ?>
								<img class="rh-material-chip__icon" src="<?php echo esc_url( $material['icon_url'] ); ?>" alt="" aria-hidden="true">
							<?php else : ?>
								<span class="rh-material-chip__dot" aria-hidden="true"></span>
							<?php endif; ?>
							<span><?php echo esc_html( $material['label'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( $show_point_type_filter ) : ?>
			<div class="rh-map-control-row rh-map-type-filter" data-point-type-filter>
				<label class="rh-material-filter__label" for="<?php echo esc_attr( $point_type_select_id ); ?>"><?php echo esc_html( $map_ui_texts['pointTypeFilterLabel'] ); ?></label>
				<select id="<?php echo esc_attr( $point_type_select_id ); ?>" class="rh-material-filter__select rh-map-type-filter__select" data-point-type-select>
					<?php foreach ( $type_options as $category => $label ) : ?>
						<option value="<?php echo esc_attr( $category ); ?>" <?php selected( $default_category, $category ); ?>>
							<?php echo esc_html( $label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
		<?php endif; ?>

		<div class="rh-map-control-row rh-map-location-control">
			<span class="rh-material-map-filter__label"><?php echo esc_html( $map_ui_texts['locateButton'] ); ?></span>
			<div>
				<button class="rh-map-location-switch" type="button" role="switch" aria-checked="false" aria-label="<?php echo esc_attr( $map_ui_texts['locateButton'] ); ?>" data-locate-button>
					<span class="rh-map-location-switch__track" aria-hidden="true">
						<span class="rh-map-location-switch__thumb"></span>
					</span>
				</button>
				<span class="rh-map-location-status" data-location-status aria-live="polite"></span>
			</div>
		</div>
	</div>

	<div class="rh-map-view">
		<div class="rh-map-canvas" data-map-container></div>
		<div class="rh-points-list" data-points-list aria-live="polite">
			<div class="rh-points-empty">
				<h3><?php echo esc_html( $map_ui_texts['emptyTitle'] ); ?></h3>
				<p><?php echo esc_html( $map_ui_texts['emptyText'] ); ?></p>
			</div>
		</div>
	</div>
</div>
