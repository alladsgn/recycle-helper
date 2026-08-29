<?php
/**
 * Collection points for the public map.
 *
 * Points are editorial data, not public standalone pages. The map and future
 * "points nearby" blocks expose only the sanitized fields from REST.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_get_point_types() {
	return array(
		'container' => __( 'Контейнеры', 'recycle-helper' ),
		'deposit'   => __( 'Депозитные автоматы', 'recycle-helper' ),
		'hazardous' => __( 'Опасные отходы / EMP', 'recycle-helper' ),
		'store'     => __( 'Магазин или аптека', 'recycle-helper' ),
		'site'      => __( 'Площадка приема', 'recycle-helper' ),
		'network'   => __( 'Отдельная сеть точек', 'recycle-helper' ),
	);
}

function rh_register_point_cpt() {
	$labels = array(
		'name'          => __( 'Пункты приема', 'recycle-helper' ),
		'singular_name' => __( 'Пункт приема', 'recycle-helper' ),
		'add_new_item'  => __( 'Добавить пункт приема', 'recycle-helper' ),
		'edit_item'     => __( 'Редактировать пункт приема', 'recycle-helper' ),
		'all_items'     => __( 'Все пункты приема', 'recycle-helper' ),
		'search_items'  => __( 'Искать пункты приема', 'recycle-helper' ),
		'menu_name'     => __( 'Пункты приема', 'recycle-helper' ),
	);

	register_post_type(
		'rh_point',
		array(
			'labels'          => $labels,
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'show_in_rest'    => true,
			'menu_icon'       => 'dashicons-location-alt',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'rh_register_point_cpt' );

function rh_register_point_meta() {
	$meta_fields = array(
		'point_address'     => 'sanitize_text_field',
		'point_lat'         => 'rh_sanitize_point_coordinate',
		'point_lng'         => 'rh_sanitize_point_coordinate',
		'point_type'        => 'sanitize_key',
		'point_materials'   => 'sanitize_textarea_field',
		'point_provider'    => 'sanitize_text_field',
		'point_hours'       => 'sanitize_textarea_field',
		'point_note'        => 'sanitize_textarea_field',
		'point_source_url'  => 'esc_url_raw',
		'point_verified_at' => 'sanitize_text_field',
		'point_verified_source_url' => 'sanitize_textarea_field',
		'point_region_key'  => 'sanitize_key',
		'point_source'      => 'sanitize_key',
		'point_source_refs' => 'sanitize_textarea_field',
		'point_source_ref_keys' => 'sanitize_textarea_field',
		'point_import_id'   => 'sanitize_text_field',
		'point_import_reason' => 'sanitize_textarea_field',
		'point_imported_at' => 'sanitize_text_field',
		'point_correction_note' => 'sanitize_textarea_field',
		'point_review_status' => 'rh_sanitize_point_review_status',
		'point_reviewed_at' => 'sanitize_text_field',
		'point_reviewed_by' => 'absint',
		'point_needs_address_review' => 'sanitize_text_field',
		'point_vasa_row_count' => 'sanitize_text_field',
		'point_vasa_container_count' => 'sanitize_text_field',
		'point_vasa_source_ids' => 'sanitize_textarea_field',
		'point_vasa_waste_object_ids' => 'sanitize_textarea_field',
		'point_vasa_dumpster_ids' => 'sanitize_textarea_field',
		'point_vasa_inventory_numbers' => 'sanitize_textarea_field',
		'point_vasa_install_types' => 'sanitize_textarea_field',
		'point_vasa_route_names' => 'sanitize_textarea_field',
		'point_vasa_service_addresses' => 'sanitize_textarea_field',
		'point_vasa_priklauso_values' => 'sanitize_textarea_field',
		'point_vasa_unknown_materials' => 'sanitize_textarea_field',
		'point_vilnius_gis_layer' => 'sanitize_text_field',
		'point_vilnius_gis_address_key' => 'sanitize_text_field',
		'point_vilnius_gis_object_id' => 'sanitize_text_field',
		'point_vilnius_gis_number' => 'sanitize_text_field',
		'point_vilnius_gis_object_ids' => 'sanitize_textarea_field',
		'point_vilnius_gis_container_numbers' => 'sanitize_textarea_field',
		'point_vilnius_gis_bulky_name' => 'sanitize_text_field',
		'point_vilnius_gis_bulky_type' => 'sanitize_text_field',
		'point_vilnius_gis_bulky_address' => 'sanitize_text_field',
		'point_vilnius_gis_bulky_note' => 'sanitize_text_field',
		'point_vilnius_gis_bulky_url' => 'esc_url_raw',
		'point_atvr_facility_id' => 'sanitize_text_field',
		'point_atvr_waste_code' => 'sanitize_text_field',
		'point_atvr_waste_name' => 'sanitize_text_field',
		'point_atvr_operator' => 'sanitize_text_field',
		'point_atvr_operator_legal_code' => 'sanitize_text_field',
		'point_atvr_status' => 'sanitize_text_field',
		'point_atvr_raw_address' => 'sanitize_text_field',
		'point_atvr_electronics_facility_id' => 'sanitize_text_field',
		'point_atvr_electronics_codes' => 'sanitize_textarea_field',
		'point_atvr_electronics_waste_names' => 'sanitize_textarea_field',
		'point_atvr_electronics_operator' => 'sanitize_text_field',
		'point_atvr_electronics_operator_legal_code' => 'sanitize_text_field',
		'point_atvr_electronics_status' => 'sanitize_textarea_field',
		'point_atvr_electronics_raw_address' => 'sanitize_text_field',
		'point_atvr_electronics_lat' => 'rh_sanitize_point_coordinate',
		'point_atvr_electronics_lng' => 'rh_sanitize_point_coordinate',
		'point_atvr_electronics_source_dataset' => 'sanitize_text_field',
		'point_atvr_electronics_license' => 'sanitize_text_field',
		'point_atvr_batteries_facility_id' => 'sanitize_text_field',
		'point_atvr_batteries_household_codes' => 'sanitize_textarea_field',
		'point_atvr_batteries_accumulator_codes' => 'sanitize_textarea_field',
		'point_atvr_batteries_waste_names' => 'sanitize_textarea_field',
		'point_atvr_batteries_operator' => 'sanitize_text_field',
		'point_atvr_batteries_operator_legal_code' => 'sanitize_text_field',
		'point_atvr_batteries_status' => 'sanitize_textarea_field',
		'point_atvr_batteries_raw_address' => 'sanitize_text_field',
		'point_atvr_batteries_lat' => 'rh_sanitize_point_coordinate',
		'point_atvr_batteries_lng' => 'rh_sanitize_point_coordinate',
		'point_atvr_batteries_distance_m' => 'sanitize_text_field',
		'point_atvr_batteries_source_dataset' => 'sanitize_text_field',
		'point_atvr_batteries_license' => 'sanitize_text_field',
		'point_epa_address_key' => 'sanitize_text_field',
		'point_epa_equipment' => 'sanitize_textarea_field',
		'point_epa_provider_names' => 'sanitize_textarea_field',
		'point_epa_settlement' => 'sanitize_text_field',
		'point_epa_coordinate_source_point_id' => 'absint',
		'point_source_dataset' => 'sanitize_text_field',
		'point_source_license' => 'sanitize_text_field',
		'point_reuse_permission' => 'sanitize_text_field',
		'point_operational_whitelist' => 'sanitize_text_field',
	);

	foreach ( $meta_fields as $meta_key => $sanitize_callback ) {
		register_post_meta(
			'rh_point',
			$meta_key,
			array(
				'type'              => 'string',
				'single'            => true,
				'sanitize_callback' => $sanitize_callback,
				'show_in_rest'      => false,
				'auth_callback'     => static function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}

	$review_meta_fields = array(
		'point_review_note'        => 'sanitize_textarea_field',
		'point_verification_method' => 'rh_sanitize_point_verification_method',
	);

	foreach ( $review_meta_fields as $meta_key => $sanitize_callback ) {
		register_post_meta(
			'rh_point',
			$meta_key,
			array(
				'type'              => 'string',
				'single'            => true,
				'sanitize_callback' => $sanitize_callback,
				'show_in_rest'      => false,
				'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', 'rh_register_point_meta' );

function rh_sanitize_point_coordinate( $value ) {
	return is_numeric( $value ) ? (string) $value : '';
}

function rh_get_point_review_statuses() {
	return array(
		'unreviewed'   => __( 'Не проверено', 'recycle-helper' ),
		'needs_review' => __( 'Требуется проверка', 'recycle-helper' ),
		'verified'     => __( 'Проверено', 'recycle-helper' ),
		'rejected'     => __( 'Отклонено', 'recycle-helper' ),
	);
}

function rh_sanitize_point_review_status( $value ) {
	$value = sanitize_key( $value );

	return array_key_exists( $value, rh_get_point_review_statuses() ) ? $value : 'unreviewed';
}

function rh_get_point_review_status( $post_id ) {
	$status = rh_sanitize_point_review_status( get_post_meta( $post_id, 'point_review_status', true ) );

	return '' === $status ? 'unreviewed' : $status;
}

function rh_get_point_verification_methods() {
	return array(
		''            => __( 'Способ не выбран', 'recycle-helper' ),
		'source'      => __( 'Проверено только по данным VASA', 'recycle-helper' ),
		'street_view' => __( 'Подтверждено в Google Street View', 'recycle-helper' ),
		'aerial'      => __( 'Подтверждено по спутнику или ортофото', 'recycle-helper' ),
		'field'       => __( 'Подтверждено на месте', 'recycle-helper' ),
		'unclear'     => __( 'Подтвердить не удалось', 'recycle-helper' ),
	);
}

function rh_sanitize_point_verification_method( $value ) {
	$value = sanitize_key( $value );

	return array_key_exists( $value, rh_get_point_verification_methods() ) ? $value : '';
}

function rh_point_material_tokens( $materials ) {
	$tokens = array();
	$materials = (string) $materials;

	if ( false !== stripos( $materials, 'MKA' ) ) {
		$tokens[] = 'MKA';
	}

	if ( false !== stripos( $materials, 'PAPER' ) || false !== stripos( $materials, 'POP-PET' ) ) {
		$tokens[] = 'PAPER';
	}

	if ( false !== stripos( $materials, 'PACKAGING' ) || false !== stripos( $materials, 'PLASTIC' ) || false !== stripos( $materials, 'POP-PET' ) ) {
		$tokens[] = 'PACKAGING';
	}

	if ( false !== stripos( $materials, 'STIKL' ) ) {
		$tokens[] = 'STIKL';
	}

	if ( false !== stripos( $materials, 'TEXTILE' ) ) {
		$tokens[] = 'TEXTILE';
	}

	if ( false !== stripos( $materials, 'COOKING_OIL' ) ) {
		$tokens[] = 'COOKING_OIL';
	}

	if ( false !== stripos( $materials, 'BULKY' ) ) {
		$tokens[] = 'BULKY';
	}

	if ( false !== stripos( $materials, 'REUSE' ) ) {
		$tokens[] = 'REUSE';
	}

	if ( false !== stripos( $materials, 'GREEN' ) ) {
		$tokens[] = 'GREEN';
	}

	if ( false !== stripos( $materials, 'ELECTRONICS' ) ) {
		$tokens[] = 'ELECTRONICS';
	}

	if ( false !== stripos( $materials, 'LAMPS' ) ) {
		$tokens[] = 'LAMPS';
	}

	if ( false !== stripos( $materials, 'BATTERIES' ) ) {
		$tokens[] = 'BATTERIES';
	}

	return array_values( array_unique( $tokens ) );
}

function rh_point_material_meta_contains_any( $values ) {
	$query = array( 'relation' => 'OR' );

	foreach ( (array) $values as $value ) {
		$value = trim( (string) $value );

		if ( '' !== $value ) {
			$query[] = array(
				'key'     => 'point_materials',
				'value'   => $value,
				'compare' => 'LIKE',
			);
		}
	}

	return count( $query ) > 1 ? $query : array();
}

function rh_point_material_meta_not_contains_any( $values ) {
	$query = array();

	foreach ( (array) $values as $value ) {
		$value = trim( (string) $value );

		if ( '' !== $value ) {
			$query[] = array(
				'key'     => 'point_materials',
				'value'   => $value,
				'compare' => 'NOT LIKE',
			);
		}
	}

	return $query;
}

function rh_point_material_meta_query_for_filter( $filter ) {
	if ( 'mka_only' === $filter ) {
		return array_merge(
			array(
				array(
					'key'     => 'point_materials',
					'value'   => 'MKA',
					'compare' => 'LIKE',
				),
			),
			rh_point_material_meta_not_contains_any( array( 'PAPER', 'PACKAGING', 'PLASTIC', 'POP-PET', 'STIKL', 'FOOD', 'TEXTILE', 'COOKING_OIL', 'BULKY', 'REUSE', 'GREEN', 'ELECTRONICS', 'LAMPS', 'BATTERIES' ) )
		);
	}

	$material_filters = array(
		'paper'   => array( 'PAPER', 'POP-PET' ),
		'packaging' => array( 'PACKAGING', 'PLASTIC', 'POP-PET' ),
		'plastic' => array( 'PACKAGING', 'PLASTIC', 'POP-PET' ),
		'pop_pet' => array( 'PAPER', 'PACKAGING', 'PLASTIC', 'POP-PET' ),
		'stikl'   => array( 'STIKL' ),
		'sorting' => array( 'PAPER', 'PACKAGING', 'PLASTIC', 'POP-PET', 'STIKL' ),
		'textile' => array( 'TEXTILE' ),
		'bulky'   => array( 'BULKY' ),
		'reuse'   => array( 'REUSE' ),
		'green'   => array( 'GREEN' ),
		'electronics' => array( 'ELECTRONICS' ),
		'lamps' => array( 'LAMPS' ),
		'batteries' => array( 'BATTERIES' ),
	);

	if ( isset( $material_filters[ $filter ] ) ) {
		$query = rh_point_material_meta_contains_any( $material_filters[ $filter ] );

		return $query ? array( $query ) : array();
	}

	return array();
}

function rh_point_material_tokens_label( $post_id ) {
	$tokens = rh_point_material_tokens( get_post_meta( $post_id, 'point_materials', true ) );

	return $tokens ? implode( ', ', $tokens ) : '—';
}

function rh_get_points_last_import_date_label() {
	$dates = array_filter(
		array(
			get_option( 'rh_points_last_import_date', '' ),
			get_option( 'rh_vilnius_gis_textile_last_import_date', '' ),
			get_option( 'rh_vilnius_gis_dekui_data_retrieved_date', '' ),
			get_option( 'rh_vilnius_gis_bulky_last_import_date', '' ),
			get_option( 'rh_atvr_vaatc_green_last_import_date', '' ),
			get_option( 'rh_atvr_vaatc_electronics_last_import_date', '' ),
			get_option( 'rh_atvr_vaatc_batteries_last_import_date', '' ),
		),
		static function ( $date ) {
			return '' !== trim( (string) $date );
		}
	);

	if ( empty( $dates ) ) {
		return __( 'импорт ещё не выполнялся', 'recycle-helper' );
	}

	$date = max(
		array_map(
			static function ( $date ) {
				return strtotime( $date );
			},
			$dates
		)
	);

	return date_i18n( get_option( 'date_format' ), $date );
}

function rh_point_admin_columns( $columns ) {
	$new_columns = array();

	foreach ( $columns as $key => $label ) {
		$new_columns[ $key ] = $label;

		if ( 'title' === $key ) {
			$new_columns['rh_point_address']        = __( 'Адрес', 'recycle-helper' );
			$new_columns['rh_point_materials']      = __( 'Материалы', 'recycle-helper' );
			$new_columns['rh_point_source']         = __( 'Источник', 'recycle-helper' );
			$new_columns['rh_point_review_status']  = __( 'Статус проверки', 'recycle-helper' );
			$new_columns['rh_point_review_note']    = __( 'Комментарий', 'recycle-helper' );
			$new_columns['rh_point_address_review'] = __( 'Адрес', 'recycle-helper' );
			$new_columns['rh_point_reviewed_at']    = __( 'Дата проверки', 'recycle-helper' );
		}
	}

	return $new_columns;
}
add_filter( 'manage_rh_point_posts_columns', 'rh_point_admin_columns' );

function rh_point_admin_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'rh_point_address':
			echo esc_html( get_post_meta( $post_id, 'point_address', true ) ?: '—' );
			break;
		case 'rh_point_materials':
			echo esc_html( rh_point_material_tokens_label( $post_id ) );
			break;
		case 'rh_point_source':
			echo esc_html( strtoupper( (string) get_post_meta( $post_id, 'point_source', true ) ) ?: '—' );
			break;
		case 'rh_point_review_status':
			$statuses = rh_get_point_review_statuses();
			echo esc_html( $statuses[ rh_get_point_review_status( $post_id ) ] ?? $statuses['unreviewed'] );
			break;
		case 'rh_point_review_note':
			echo esc_html( rh_point_trim_text( get_post_meta( $post_id, 'point_review_note', true ), 80 ) ?: '—' );
			break;
		case 'rh_point_address_review':
			if ( '1' === (string) get_post_meta( $post_id, 'point_needs_address_review', true ) ) {
				echo '<strong style="color:#b32d2e;">' . esc_html__( 'Проверить адрес', 'recycle-helper' ) . '</strong>';
			} else {
				echo esc_html__( 'Один адрес', 'recycle-helper' );
			}
			break;
		case 'rh_point_reviewed_at':
			$reviewed_at = get_post_meta( $post_id, 'point_reviewed_at', true );
			echo esc_html( $reviewed_at ? mysql2date( get_option( 'date_format' ), $reviewed_at ) : '—' );
			break;
	}
}
add_action( 'manage_rh_point_posts_custom_column', 'rh_point_admin_column_content', 10, 2 );

function rh_point_trim_text( $value, $limit ) {
	$value = trim( preg_replace( '/\s+/', ' ', (string) $value ) );

	if ( '' === $value ) {
		return '';
	}

	if ( function_exists( 'mb_strlen' ) && function_exists( 'mb_substr' ) ) {
		return mb_strlen( $value, 'UTF-8' ) > $limit ? mb_substr( $value, 0, $limit, 'UTF-8' ) . '...' : $value;
	}

	return strlen( $value ) > $limit ? substr( $value, 0, $limit ) . '...' : $value;
}

function rh_point_admin_filter_value( $key ) {
	return sanitize_key( wp_unslash( $_GET[ $key ] ?? '' ) );
}

function rh_point_admin_filter_meta_query( $filters ) {
	$meta_query = array( 'relation' => 'AND' );

	if ( ! empty( $filters['source'] ) ) {
		$meta_query[] = array(
			'key'   => 'point_source',
			'value' => $filters['source'],
		);
	}

	if ( ! empty( $filters['material'] ) ) {
		foreach ( rh_point_material_meta_query_for_filter( $filters['material'] ) as $material_query ) {
			$meta_query[] = $material_query;
		}
	}

	if ( ! empty( $filters['address_review'] ) ) {
		if ( 'needs' === $filters['address_review'] ) {
			$meta_query[] = array(
				'key'   => 'point_needs_address_review',
				'value' => '1',
			);
		} elseif ( 'single' === $filters['address_review'] ) {
			$meta_query[] = array(
				'relation' => 'OR',
				array(
					'key'   => 'point_needs_address_review',
					'value' => '0',
				),
				array(
					'key'     => 'point_needs_address_review',
					'value'   => '',
					'compare' => '=',
				),
				array(
					'key'     => 'point_needs_address_review',
					'compare' => 'NOT EXISTS',
				),
			);
		}
	}

	if ( ! empty( $filters['review_status'] ) ) {
		if ( 'unreviewed' === $filters['review_status'] ) {
			$meta_query[] = array(
				'relation' => 'OR',
				array(
					'key'     => 'point_review_status',
					'compare' => 'NOT EXISTS',
				),
				array(
					'key'   => 'point_review_status',
					'value' => '',
				),
				array(
					'key'   => 'point_review_status',
					'value' => 'unreviewed',
				),
			);
		} elseif ( array_key_exists( $filters['review_status'], rh_get_point_review_statuses() ) ) {
			$meta_query[] = array(
				'key'   => 'point_review_status',
				'value' => $filters['review_status'],
			);
		}
	}

	return count( $meta_query ) > 1 ? $meta_query : array();
}

function rh_point_admin_current_filters() {
	return array(
		'source'         => rh_point_admin_filter_value( 'rh_point_source' ),
		'material'       => rh_point_admin_filter_value( 'rh_point_material' ),
		'address_review' => rh_point_admin_filter_value( 'rh_point_address_review' ),
		'review_status'  => rh_point_admin_filter_value( 'rh_point_review_status' ),
	);
}

function rh_point_admin_filter_dropdowns( $post_type ) {
	if ( 'rh_point' !== $post_type ) {
		return;
	}

	$filters = rh_point_admin_current_filters();

	rh_point_admin_select(
		'rh_point_source',
		$filters['source'],
		array(
			''     => __( 'Все источники', 'recycle-helper' ),
			'vasa' => 'VASA',
			'atvr' => 'ATVR',
			'vilnius_gis' => 'Vilnius GIS',
		)
	);

	rh_point_admin_select(
		'rh_point_material',
		$filters['material'],
		array(
			''         => __( 'Все материалы', 'recycle-helper' ),
			'mka_only' => __( 'Только MKA', 'recycle-helper' ),
			'paper'    => __( 'Содержит бумагу/картон', 'recycle-helper' ),
			'packaging' => __( 'Содержит пластик, металл или упаковку', 'recycle-helper' ),
			'stikl'    => __( 'Содержит стекло', 'recycle-helper' ),
			'sorting'  => __( 'Бумага, пластик или стекло', 'recycle-helper' ),
			'textile'  => __( 'Содержит текстиль', 'recycle-helper' ),
			'bulky'    => __( 'Содержит крупногабаритные отходы', 'recycle-helper' ),
			'reuse'    => __( 'Содержит повторное использование', 'recycle-helper' ),
			'green'    => __( 'Содержит зелёные отходы', 'recycle-helper' ),
		)
	);

	rh_point_admin_select(
		'rh_point_address_review',
		$filters['address_review'],
		array(
			''       => __( 'Все адреса', 'recycle-helper' ),
			'needs'  => __( 'Требуется проверка адреса', 'recycle-helper' ),
			'single' => __( 'Один обслуживаемый адрес', 'recycle-helper' ),
		)
	);

	rh_point_admin_select(
		'rh_point_review_status',
		$filters['review_status'],
		array_merge(
			array( '' => __( 'Все статусы проверки', 'recycle-helper' ) ),
			rh_get_point_review_statuses()
		)
	);
}
add_action( 'restrict_manage_posts', 'rh_point_admin_filter_dropdowns' );

function rh_point_admin_select( $name, $selected, $options ) {
	echo '<select name="' . esc_attr( $name ) . '">';

	foreach ( $options as $value => $label ) {
		printf(
			'<option value="%1$s"%2$s>%3$s</option>',
			esc_attr( $value ),
			selected( $selected, $value, false ),
			esc_html( $label )
		);
	}

	echo '</select>';
}

function rh_point_admin_apply_filters( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || 'rh_point' !== $query->get( 'post_type' ) ) {
		return;
	}

	$meta_query = rh_point_admin_filter_meta_query( rh_point_admin_current_filters() );

	if ( ! empty( $meta_query ) ) {
		$query->set( 'meta_query', $meta_query );
	}
}
add_action( 'pre_get_posts', 'rh_point_admin_apply_filters' );

function rh_point_admin_views( $views ) {
	$worksets = array(
		'rh_sorting' => array(
			'label'   => __( 'Сортировочные точки', 'recycle-helper' ),
			'filters' => array( 'source' => 'vasa', 'material' => 'sorting' ),
		),
		'rh_sorting_address' => array(
			'label'   => __( 'Сначала проверить адрес', 'recycle-helper' ),
			'filters' => array( 'source' => 'vasa', 'material' => 'sorting', 'address_review' => 'needs' ),
		),
		'rh_sorting_regular' => array(
			'label'   => __( 'Обычная проверка', 'recycle-helper' ),
			'filters' => array( 'source' => 'vasa', 'material' => 'sorting', 'address_review' => 'single' ),
		),
		'rh_mka_only' => array(
			'label'   => __( 'Только смешанные отходы', 'recycle-helper' ),
			'filters' => array( 'source' => 'vasa', 'material' => 'mka_only' ),
		),
		'rh_verified' => array(
			'label'   => __( 'Проверенные', 'recycle-helper' ),
			'filters' => array( 'review_status' => 'verified' ),
		),
		'rh_rejected' => array(
			'label'   => __( 'Отклонённые', 'recycle-helper' ),
			'filters' => array( 'review_status' => 'rejected' ),
		),
	);

	foreach ( $worksets as $key => $workset ) {
		$count = rh_count_points_for_admin_filters( $workset['filters'] );
		$url   = add_query_arg(
			rh_point_admin_filters_to_query_args( $workset['filters'] ),
			admin_url( 'edit.php?post_type=rh_point' )
		);

		$views[ $key ] = sprintf(
			'<a href="%1$s">%2$s <span class="count">(%3$d)</span></a>',
			esc_url( $url ),
			esc_html( $workset['label'] ),
			(int) $count
		);
	}

	return $views;
}
add_filter( 'views_edit-rh_point', 'rh_point_admin_views' );

function rh_point_admin_filters_to_query_args( $filters ) {
	$args = array();

	foreach ( array( 'source', 'material', 'address_review', 'review_status' ) as $key ) {
		if ( ! empty( $filters[ $key ] ) ) {
			$args[ 'rh_point_' . $key ] = $filters[ $key ];
		}
	}

	return $args;
}

function rh_count_points_for_admin_filters( $filters ) {
	$query_args = array(
		'post_type'      => 'rh_point',
		'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => false,
		'meta_query'     => rh_point_admin_filter_meta_query( $filters ),
	);

	$query = new WP_Query( $query_args );

	return (int) $query->found_posts;
}

function rh_point_review_meta_box() {
	add_meta_box(
		'rh_point_review',
		__( 'Проверка пункта приема', 'recycle-helper' ),
		'rh_render_point_review_meta_box',
		'rh_point',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_rh_point', 'rh_point_review_meta_box' );

function rh_render_point_review_meta_box( $post ) {
	if ( ! current_user_can( 'edit_post', $post->ID ) ) {
		return;
	}

	wp_nonce_field( 'rh_save_point_review_' . $post->ID, 'rh_point_review_nonce' );

	$lat              = get_post_meta( $post->ID, 'point_lat', true );
	$lng              = get_post_meta( $post->ID, 'point_lng', true );
	$review_status    = rh_get_point_review_status( $post->ID );
	$review_statuses  = rh_get_point_review_statuses();
	$verification_method = rh_sanitize_point_verification_method( get_post_meta( $post->ID, 'point_verification_method', true ) );
	$verification_methods = rh_get_point_verification_methods();
	$review_note      = get_post_meta( $post->ID, 'point_review_note', true );
	$container_count  = get_post_meta( $post->ID, 'point_vasa_container_count', true );
	$address_review   = '1' === (string) get_post_meta( $post->ID, 'point_needs_address_review', true );
	$has_coords       = is_numeric( $lat ) && is_numeric( $lng );
	$coord_value      = $has_coords ? $lat . ', ' . $lng : '';
	$google_maps_url  = $has_coords ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $coord_value ) : '';
	$street_view_url  = $has_coords ? 'https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=' . rawurlencode( $coord_value ) : '';
	$osm_url          = $has_coords ? sprintf( 'https://www.openstreetmap.org/?mlat=%1$s&mlon=%2$s#map=18/%1$s/%2$s', rawurlencode( (string) $lat ), rawurlencode( (string) $lng ) ) : '';
	$service_addresses = rh_point_decode_json_list( get_post_meta( $post->ID, 'point_vasa_service_addresses', true ) );
	$technical_fields = array(
		'point_import_id'                  => __( 'Import ID', 'recycle-helper' ),
		'point_vasa_source_ids'           => __( 'Source row IDs', 'recycle-helper' ),
		'point_vasa_waste_object_ids'     => __( 'Waste object IDs', 'recycle-helper' ),
		'point_vasa_dumpster_ids'         => __( 'Dumpster IDs', 'recycle-helper' ),
		'point_vasa_inventory_numbers'    => __( 'Inventory numbers', 'recycle-helper' ),
		'point_vasa_install_types'        => __( 'Install types', 'recycle-helper' ),
		'point_vasa_route_names'          => __( 'Route names', 'recycle-helper' ),
		'point_vasa_priklauso_values'     => __( 'Priklauso', 'recycle-helper' ),
		'point_vasa_unknown_materials'    => __( 'Unknown material codes', 'recycle-helper' ),
	);
	?>
	<style>
		.rh-point-review-grid { display: grid; grid-template-columns: 180px minmax(0, 1fr); gap: 8px 16px; }
		.rh-point-review-grid dt { font-weight: 600; }
		.rh-point-review-grid dd { margin: 0; }
		.rh-point-review-flag { color: #b32d2e; font-weight: 700; }
		.rh-point-review-actions { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 16px; }
		.rh-point-review-map-links { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 6px; }
		.rh-point-review-technical { margin-top: 18px; }
		.rh-point-review-technical pre { max-height: 180px; overflow: auto; white-space: pre-wrap; }
	</style>
	<dl class="rh-point-review-grid">
		<dt><?php esc_html_e( 'Адрес', 'recycle-helper' ); ?></dt>
		<dd><?php echo esc_html( get_post_meta( $post->ID, 'point_address', true ) ?: '—' ); ?></dd>

		<dt><?php esc_html_e( 'Координаты', 'recycle-helper' ); ?></dt>
		<dd>
			<span id="rh-point-coordinates"><?php echo esc_html( $coord_value ?: '—' ); ?></span>
			<?php if ( $has_coords ) : ?>
				<button type="button" class="button button-small" id="rh-copy-point-coordinates" data-coordinates="<?php echo esc_attr( $coord_value ); ?>"><?php esc_html_e( 'Скопировать координаты', 'recycle-helper' ); ?></button>
				<div class="rh-point-review-map-links">
					<a href="<?php echo esc_url( $google_maps_url ); ?>" target="_blank" rel="noopener noreferrer">Google Maps</a>
					<a href="<?php echo esc_url( $street_view_url ); ?>" target="_blank" rel="noopener noreferrer">Google Street View</a>
					<a href="<?php echo esc_url( $osm_url ); ?>" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>
				</div>
			<?php endif; ?>
		</dd>

		<dt><?php esc_html_e( 'Материалы', 'recycle-helper' ); ?></dt>
		<dd><?php echo nl2br( esc_html( get_post_meta( $post->ID, 'point_materials', true ) ?: '—' ) ); ?></dd>

		<dt><?php esc_html_e( 'Число контейнеров', 'recycle-helper' ); ?></dt>
		<dd><?php echo esc_html( $container_count ?: '—' ); ?></dd>

		<dt><?php esc_html_e( 'Обслуживаемые адреса', 'recycle-helper' ); ?></dt>
		<dd>
			<?php if ( $service_addresses ) : ?>
				<ul>
					<?php foreach ( $service_addresses as $address ) : ?>
						<li><?php echo esc_html( $address ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				—
			<?php endif; ?>
		</dd>

		<dt><?php esc_html_e( 'Проверка адреса', 'recycle-helper' ); ?></dt>
		<dd>
			<?php if ( $address_review ) : ?>
				<span class="rh-point-review-flag"><?php esc_html_e( 'Проверить адрес', 'recycle-helper' ); ?></span>
			<?php else : ?>
				<?php esc_html_e( 'Один обслуживаемый адрес', 'recycle-helper' ); ?>
			<?php endif; ?>
		</dd>

		<dt><?php esc_html_e( 'Причина импорта', 'recycle-helper' ); ?></dt>
		<dd><?php echo nl2br( esc_html( get_post_meta( $post->ID, 'point_import_reason', true ) ?: '—' ) ); ?></dd>

		<dt><?php esc_html_e( 'Статус проверки', 'recycle-helper' ); ?></dt>
		<dd>
			<select name="rh_point_review_status">
				<?php foreach ( $review_statuses as $status => $label ) : ?>
					<option value="<?php echo esc_attr( $status ); ?>"<?php selected( $review_status, $status ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</dd>

		<dt><?php esc_html_e( 'Способ проверки', 'recycle-helper' ); ?></dt>
		<dd>
			<select name="rh_point_verification_method">
				<?php foreach ( $verification_methods as $method => $label ) : ?>
					<option value="<?php echo esc_attr( $method ); ?>"<?php selected( $verification_method, $method ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</dd>

		<dt><?php esc_html_e( 'Комментарий проверки', 'recycle-helper' ); ?></dt>
		<dd>
			<textarea name="rh_point_review_note" rows="5" style="width:100%;" placeholder="<?php esc_attr_e( 'Например: контейнеры видны в Street View; координаты не соответствуют адресу; требуется проверка на месте.', 'recycle-helper' ); ?>"><?php echo esc_textarea( $review_note ); ?></textarea>
		</dd>
	</dl>

	<script>
	(function () {
		var button = document.getElementById('rh-copy-point-coordinates');
		if (!button) return;
		button.addEventListener('click', function () {
			var value = button.getAttribute('data-coordinates') || '';
			if (!value) return;
			if (window.navigator && window.navigator.clipboard) {
				window.navigator.clipboard.writeText(value).then(function () {
					button.textContent = 'Скопировано';
				});
			}
		});
	}());
	</script>

	<div class="rh-point-review-actions">
		<button type="submit" class="button button-primary" name="rh_point_review_action" value="verified"><?php esc_html_e( 'Проверено', 'recycle-helper' ); ?></button>
		<button type="submit" class="button" name="rh_point_review_action" value="needs_review"><?php esc_html_e( 'Требуется проверка', 'recycle-helper' ); ?></button>
		<button type="submit" class="button" name="rh_point_review_action" value="rejected"><?php esc_html_e( 'Отклонить', 'recycle-helper' ); ?></button>
	</div>

	<details class="rh-point-review-technical">
		<summary><?php esc_html_e( 'Технические VASA-ID', 'recycle-helper' ); ?></summary>
		<dl class="rh-point-review-grid">
			<?php foreach ( $technical_fields as $meta_key => $label ) : ?>
				<?php $value = get_post_meta( $post->ID, $meta_key, true ); ?>
				<dt><?php echo esc_html( $label ); ?></dt>
				<dd><pre><?php echo esc_html( rh_point_format_technical_value( $value ) ); ?></pre></dd>
			<?php endforeach; ?>
		</dl>
	</details>
	<?php
}

function rh_point_decode_json_list( $value ) {
	$decoded = json_decode( (string) $value, true );

	return is_array( $decoded ) ? array_values( array_filter( array_map( 'strval', $decoded ), 'strlen' ) ) : array();
}

function rh_point_format_technical_value( $value ) {
	$decoded = rh_point_decode_json_list( $value );

	if ( $decoded ) {
		return implode( "\n", $decoded );
	}

	return '' !== trim( (string) $value ) ? (string) $value : '—';
}

function rh_save_point_review_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( empty( $_POST['rh_point_review_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rh_point_review_nonce'] ) ), 'rh_save_point_review_' . $post_id ) ) {
		return;
	}

	$status = sanitize_key( wp_unslash( $_POST['rh_point_review_action'] ?? $_POST['rh_point_review_status'] ?? 'unreviewed' ) );
	$note   = sanitize_textarea_field( wp_unslash( $_POST['rh_point_review_note'] ?? '' ) );
	$method = rh_sanitize_point_verification_method( wp_unslash( $_POST['rh_point_verification_method'] ?? '' ) );

	update_post_meta( $post_id, 'point_review_note', $note );
	if ( '' === $method ) {
		delete_post_meta( $post_id, 'point_verification_method' );
	} else {
		update_post_meta( $post_id, 'point_verification_method', $method );
	}
	rh_update_point_review_status( $post_id, $status );
}
add_action( 'save_post_rh_point', 'rh_save_point_review_meta' );

function rh_update_point_review_status( $post_id, $status ) {
	$status = rh_sanitize_point_review_status( $status );

	update_post_meta( $post_id, 'point_review_status', $status );

	if ( 'unreviewed' === $status ) {
		delete_post_meta( $post_id, 'point_reviewed_at' );
		delete_post_meta( $post_id, 'point_reviewed_by' );
		return;
	}

	update_post_meta( $post_id, 'point_reviewed_at', current_time( 'mysql' ) );
	update_post_meta( $post_id, 'point_reviewed_by', get_current_user_id() );
}

function rh_point_bulk_actions( $actions ) {
	$actions['rh_point_mark_verified']     = __( 'Отметить как проверенные', 'recycle-helper' );
	$actions['rh_point_mark_needs_review'] = __( 'Отметить как требующие проверки', 'recycle-helper' );
	$actions['rh_point_mark_rejected']     = __( 'Отклонить', 'recycle-helper' );

	return $actions;
}
add_filter( 'bulk_actions-edit-rh_point', 'rh_point_bulk_actions' );

function rh_point_handle_bulk_action( $redirect_url, $action, $post_ids ) {
	$status_map = array(
		'rh_point_mark_verified'     => 'verified',
		'rh_point_mark_needs_review' => 'needs_review',
		'rh_point_mark_rejected'     => 'rejected',
	);

	if ( empty( $status_map[ $action ] ) ) {
		return $redirect_url;
	}

	$updated = 0;

	foreach ( $post_ids as $post_id ) {
		$post_id = (int) $post_id;

		if ( current_user_can( 'edit_post', $post_id ) ) {
			rh_update_point_review_status( $post_id, $status_map[ $action ] );
			$updated++;
		}
	}

	return add_query_arg( 'rh_point_review_updated', $updated, $redirect_url );
}
add_filter( 'handle_bulk_actions-edit-rh_point', 'rh_point_handle_bulk_action', 10, 3 );

function rh_point_bulk_action_notice() {
	if ( empty( $_GET['rh_point_review_updated'] ) ) {
		return;
	}

	printf(
		'<div class="notice notice-success is-dismissible"><p>%s</p></div>',
		esc_html(
			sprintf(
				__( 'Статус проверки обновлен для записей: %d.', 'recycle-helper' ),
				(int) $_GET['rh_point_review_updated']
			)
		)
	);
}
add_action( 'admin_notices', 'rh_point_bulk_action_notice' );
