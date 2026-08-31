<?php
/**
 * Reusable collection points map component.
 *
 * Accepted args:
 * - mode: map|home|search
 * - default_material: all or an existing material code
 * - default_category: all or an existing point_type
 * - show_material_filters: bool
 * - show_material_filter_label: bool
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
		'component_id'           => '',
		'component_aria_label'   => '',
		'component_heading'      => '',
		'focus_target'           => false,
		'mode'                   => 'map',
		'default_material'       => 'all',
		'default_category'       => 'all',
		'show_material_filters'  => true,
		'show_material_filter_label' => true,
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
$show_material_filter_label = (bool) $args['show_material_filter_label'];
$show_point_type_filter = (bool) $args['show_point_type_filter'];
$lock_material = (bool) $args['lock_material'];
$explicit_point_ids = array_values( array_filter( array_unique( array_map( 'absint', (array) $args['explicit_point_ids'] ) ) ) );
$component_id = sanitize_html_class( (string) $args['component_id'] );
$component_aria_label = sanitize_text_field( (string) $args['component_aria_label'] );
$component_heading = sanitize_text_field( (string) $args['component_heading'] );
$focus_target = (bool) $args['focus_target'];
$point_type_select_id = wp_unique_id( 'rh-point-type-filter-' );
$type_options = array( 'all' => $map_ui_texts['pointTypeAll'] ) + $point_types;
$primary_material_filter_codes = array( 'MKA', 'PAPER', 'PACKAGING', 'STIKL', 'TEXTILE' );
$map_material_filter_labels = array(
	'ru' => array( 'PACKAGING' => 'Пластик и металл' ),
	'lt' => array( 'PACKAGING' => 'Plastikas ir metalas' ),
	'en' => array( 'PACKAGING' => 'Plastic and metal' ),
	'uk' => array( 'PACKAGING' => 'Пластик і метал' ),
);
$visible_material_filters = array();
$more_material_filters = array();
$more_open_icon_url = rh_get_versioned_theme_asset_url( 'assets/img/map-icons/open.svg' );
$more_close_icon_url = rh_get_versioned_theme_asset_url( 'assets/img/map-icons/close.svg' );

foreach ( $map_materials as $material ) {
	if ( isset( $material['show_filter'] ) && ! $material['show_filter'] ) {
		continue;
	}

	if ( in_array( $material['code'], $primary_material_filter_codes, true ) ) {
		$visible_material_filters[] = $material;
	} else {
		$more_material_filters[] = $material;
	}
}
?>

<div
	<?php if ( $component_id ) : ?>
		id="<?php echo esc_attr( $component_id ); ?>"
	<?php endif; ?>
	class="rh-map-component rh-map-component--<?php echo esc_attr( $mode ); ?>"
	<?php if ( $component_aria_label ) : ?>
		role="region"
		aria-label="<?php echo esc_attr( $component_aria_label ); ?>"
	<?php endif; ?>
	<?php if ( $focus_target ) : ?>
		tabindex="-1"
	<?php endif; ?>
	data-map-component
	data-map-mode="<?php echo esc_attr( $mode ); ?>"
	data-default-material="<?php echo esc_attr( $default_material ); ?>"
	data-default-category="<?php echo esc_attr( $default_category ); ?>"
	data-lock-material="<?php echo esc_attr( $lock_material ? 'true' : 'false' ); ?>"
	data-explicit-point-ids="<?php echo esc_attr( implode( ',', $explicit_point_ids ) ); ?>"
>
	<?php if ( $component_heading ) : ?>
		<h2 class="rh-map-component__heading"><?php echo esc_html( $component_heading ); ?></h2>
	<?php endif; ?>

	<div class="rh-map-controls">
		<?php if ( $show_material_filters ) : ?>
			<div class="rh-map-control-row rh-material-map-filter" data-material-filters>
				<?php if ( $show_material_filter_label ) : ?>
					<span class="rh-material-map-filter__label"><?php echo esc_html( $map_ui_texts['materialsFilterLabel'] ); ?></span>
				<?php endif; ?>
				<div class="rh-material-map-filter__main">
					<div class="rh-map-location-pill">
						<button class="rh-map-location-switch" type="button" role="switch" aria-checked="false" aria-label="<?php echo esc_attr( $map_ui_texts['locateButton'] ); ?>" data-locate-button>
							<span class="rh-map-location-switch__text" data-location-switch-text><?php echo esc_html( $map_ui_texts['locateButton'] ); ?></span>
							<span class="rh-map-location-switch__track" aria-hidden="true">
								<span class="rh-map-location-switch__thumb"></span>
							</span>
						</button>
					</div>
					<div class="rh-material-map-filter__buttons">
						<button class="rh-material-chip" type="button" data-material-filter="all" aria-pressed="false" <?php disabled( $lock_material && 'all' !== $default_material ); ?>>
							<span><?php echo esc_html( $map_ui_texts['materialsAll'] ); ?></span>
						</button>
						<?php foreach ( $visible_material_filters as $material ) : ?>
							<?php $material_filter_label = $map_material_filter_labels[ $lang ][ $material['code'] ] ?? $material['label']; ?>
							<button
								class="rh-material-chip"
								type="button"
								data-material-filter="<?php echo esc_attr( $material['code'] ); ?>"
								aria-pressed="false"
								<?php disabled( $lock_material && $default_material !== $material['code'] ); ?>
								style="--rh-material-color: <?php echo esc_attr( $material['color'] ); ?>; --rh-material-bg: <?php echo esc_attr( $material['background'] ); ?>;"
							>
								<span><?php echo esc_html( $material_filter_label ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
					<?php if ( $more_material_filters ) : ?>
						<div class="rh-material-more" data-material-more>
							<button class="rh-material-more__toggle" type="button" aria-expanded="false" aria-haspopup="true" data-material-more-toggle>
								<span><?php echo esc_html( sprintf( $map_ui_texts['materialsMore'], count( $more_material_filters ) ) ); ?></span>
								<span class="rh-material-more__icon" aria-hidden="true">
									<img class="rh-material-more__icon-img rh-material-more__icon-img--open" src="<?php echo esc_url( $more_open_icon_url ); ?>" alt="">
									<img class="rh-material-more__icon-img rh-material-more__icon-img--close" src="<?php echo esc_url( $more_close_icon_url ); ?>" alt="">
								</span>
							</button>
							<div class="rh-material-more__menu" data-material-more-menu hidden>
								<div class="rh-material-more__options">
									<?php foreach ( $more_material_filters as $material ) : ?>
										<label class="rh-material-more__option">
											<input type="checkbox" value="<?php echo esc_attr( $material['code'] ); ?>" data-material-more-option <?php disabled( $lock_material && $default_material !== $material['code'] ); ?>>
											<span><?php echo esc_html( $material['label'] ); ?></span>
										</label>
									<?php endforeach; ?>
								</div>
								<div class="rh-material-more__actions">
									<button class="rh-material-more__button rh-material-more__button--reset" type="button" data-material-more-reset><?php echo esc_html( $map_ui_texts['materialsReset'] ); ?></button>
									<button class="rh-material-more__button rh-material-more__button--apply" type="button" data-material-more-apply><?php echo esc_html( $map_ui_texts['materialsApply'] ); ?></button>
								</div>
							</div>
						</div>
					<?php endif; ?>
					<span class="rh-map-location-status" data-location-status aria-live="polite"></span>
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

		<?php if ( ! $show_material_filters ) : ?>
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
		<?php endif; ?>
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
