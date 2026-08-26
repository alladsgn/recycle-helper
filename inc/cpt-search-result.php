<?php
/**
 * CPT Search Result Template — узкая редакционная страница под конкретный предмет.
 *
 * В отличие от material, это не широкая Article Page по категории/фракции, а
 * подготовленный редакцией ответ уровня "батарейка", "зеркало", "пакет".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_register_search_result_cpt() {
	$labels = array(
		'name'          => __( 'Search Results', 'recycle-helper' ),
		'singular_name' => __( 'Search Result', 'recycle-helper' ),
		'add_new_item'  => __( 'Добавить Search Result', 'recycle-helper' ),
		'edit_item'     => __( 'Редактировать Search Result', 'recycle-helper' ),
		'all_items'     => __( 'Все Search Results', 'recycle-helper' ),
		'search_items'  => __( 'Искать Search Results', 'recycle-helper' ),
		'menu_name'     => __( 'Search Results', 'recycle-helper' ),
	);

	register_post_type(
		'search_result',
		array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => false,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-search',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'rewrite'      => array( 'slug' => 'dispose' ),
		)
	);
}
add_action( 'init', 'rh_register_search_result_cpt' );

function rh_get_search_result_map_material_code( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_queried_object_id();

	if ( ! $post_id || 'search_result' !== get_post_type( $post_id ) ) {
		return '';
	}

	$code = get_post_meta( $post_id, 'map_material_code', true );

	if ( function_exists( 'get_field' ) ) {
		$field_value = get_field( 'map_material_code', $post_id );

		if ( '' !== trim( (string) $field_value ) ) {
			$code = $field_value;
		}
	}

	return function_exists( 'rh_normalize_map_material_code' ) ? rh_normalize_map_material_code( $code ) : strtoupper( sanitize_key( (string) $code ) );
}

function rh_search_result_has_map_material_code( $post_id = 0 ) {
	return '' !== rh_get_search_result_map_material_code( $post_id );
}

function rh_get_disposal_route_status_config( $lang = '' ) {
	$lang = function_exists( 'rh_normalize_map_language' ) ? rh_normalize_map_language( $lang ) : ( $lang ?: 'ru' );
	$labels = array(
		'recommended' => array(
			'ru' => 'Рекомендуем',
			'lt' => 'Rekomenduojama',
			'en' => 'Recommended',
			'uk' => 'Рекомендуємо',
		),
		'alternative' => array(
			'ru' => 'Альтернатива',
			'lt' => 'Alternatyva',
			'en' => 'Alternative',
			'uk' => 'Альтернатива',
		),
	);

	foreach ( $labels as $status => $status_labels ) {
		$labels[ $status ] = array(
			'code'  => $status,
			'label' => $status_labels[ $lang ] ?? $status_labels['ru'],
			'labels' => $status_labels,
		);
	}

	return $labels;
}

function rh_normalize_disposal_route_status( $status ) {
	$status = sanitize_key( (string) $status );

	return isset( rh_get_disposal_route_status_config()[ $status ] ) ? $status : 'alternative';
}

function rh_parse_disposal_route_point_ids( $value, $validate_existing = false ) {
	if ( is_string( $value ) ) {
		$value = preg_split( '/[\s,]+/', $value );
	}

	$ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $value ) ) ) );

	if ( ! $validate_existing ) {
		return $ids;
	}

	return array_values(
		array_filter(
			$ids,
			static function ( $id ) {
				return 'rh_point' === get_post_type( $id );
			}
		)
	);
}

function rh_normalize_search_result_map_point_type( $point_type ) {
	$point_type = sanitize_key( (string) $point_type );

	if ( '' === $point_type || 'all' === $point_type ) {
		return '';
	}

	$point_types = function_exists( 'rh_get_point_types' ) ? rh_get_point_types() : array();

	return isset( $point_types[ $point_type ] ) ? $point_type : '';
}

function rh_get_disposal_route_verification_statuses() {
	if ( function_exists( 'rh_get_point_review_statuses' ) ) {
		return rh_get_point_review_statuses();
	}

	return array(
		'unreviewed'   => __( 'Не проверено', 'recycle-helper' ),
		'needs_review' => __( 'Требуется проверка', 'recycle-helper' ),
		'verified'     => __( 'Проверено', 'recycle-helper' ),
		'rejected'     => __( 'Отклонено', 'recycle-helper' ),
	);
}

function rh_sanitize_disposal_route_verification_status( $status ) {
	$status = sanitize_key( (string) $status );

	return array_key_exists( $status, rh_get_disposal_route_verification_statuses() ) ? $status : 'unreviewed';
}

function rh_sanitize_disposal_route_date( $date ) {
	$date = trim( sanitize_text_field( (string) $date ) );

	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ? $date : '';
}

function rh_normalize_search_result_disposal_route( $route, $validate_point_ids = false ) {
	if ( ! is_array( $route ) ) {
		return array();
	}

	$route_key = sanitize_key( $route['route_key'] ?? '' );
	$title     = sanitize_text_field( $route['title'] ?? '' );
	$status    = rh_normalize_disposal_route_status( $route['status'] ?? '' );
	$description = rh_sanitize_disposal_route_description( $route['description'] ?? '' );
	$material_code = function_exists( 'rh_normalize_map_material_code' ) ? rh_normalize_map_material_code( $route['map_material_code'] ?? '' ) : '';
	$map_point_type = rh_normalize_search_result_map_point_type( $route['map_point_type'] ?? '' );
	$point_ids = rh_parse_disposal_route_point_ids( $route['explicit_point_ids'] ?? array(), $validate_point_ids );
	$conditions = function_exists( 'rh_parse_item_condition_codes' ) ? rh_parse_item_condition_codes( $route['conditions'] ?? array() ) : array();
	$source_url = esc_url_raw( $route['source_url'] ?? '' );
	$verified_at = rh_sanitize_disposal_route_date( $route['verified_at'] ?? ( $route['checked_at'] ?? '' ) );
	$verification_status = rh_sanitize_disposal_route_verification_status( $route['verification_status'] ?? '' );
	$valid_from = rh_sanitize_disposal_route_date( $route['valid_from'] ?? '' );
	$valid_to = rh_sanitize_disposal_route_date( $route['valid_to'] ?? '' );

	if ( '' === $title && '' === $description && '' === $material_code && '' === $map_point_type && empty( $point_ids ) ) {
		return array();
	}

	return array(
		'route_key'          => $route_key,
		'title'              => $title,
		'status'             => $status,
		'description'        => $description,
		'map_material_code'  => $material_code,
		'map_point_type'     => $map_point_type,
		'explicit_point_ids' => $point_ids,
		'conditions'         => $conditions,
		'source_url'         => $source_url,
		'verified_at'        => $verified_at,
		'verification_status' => $verification_status,
		'valid_from'         => $valid_from,
		'valid_to'           => $valid_to,
		'has_map'            => '' !== $material_code || '' !== $map_point_type || ! empty( $point_ids ),
	);
}

function rh_sanitize_disposal_route_description( $description ) {
	$description = (string) $description;
	$description = str_replace( array( '\\r\\n', '\\n', '\\r' ), "\n", $description );
	$description = preg_replace( '/(?<=[.!?…])rn(?=\S)/u', "\n", $description );

	return sanitize_textarea_field( $description );
}

function rh_get_search_result_disposal_routes( $post_id = 0 ) {
	$post_id = $post_id ? absint( $post_id ) : get_queried_object_id();

	if ( ! $post_id || 'search_result' !== get_post_type( $post_id ) ) {
		return array();
	}

	$raw = get_post_meta( $post_id, 'disposal_routes', true );

	if ( '' === trim( (string) $raw ) ) {
		return array();
	}

	$decoded = json_decode( (string) $raw, true );

	if ( ! is_array( $decoded ) ) {
		return array();
	}

	$routes = array();

	foreach ( $decoded as $route ) {
		$normalized = rh_normalize_search_result_disposal_route( $route );

		if ( ! empty( $normalized ) ) {
			$routes[] = $normalized;
		}
	}

	return $routes;
}

function rh_search_result_has_disposal_routes( $post_id = 0 ) {
	return ! empty( rh_get_search_result_disposal_routes( $post_id ) );
}

function rh_sanitize_search_result_disposal_routes_meta( $value ) {
	$decoded = is_array( $value ) ? $value : json_decode( (string) $value, true );

	if ( ! is_array( $decoded ) ) {
		return '';
	}

	$routes = array();

	foreach ( $decoded as $route ) {
		$normalized = rh_normalize_search_result_disposal_route( $route );

		if ( empty( $normalized ) ) {
			continue;
		}

		unset( $normalized['has_map'] );
		$routes[] = $normalized;
	}

	return empty( $routes ) ? '' : wp_json_encode( $routes, JSON_UNESCAPED_UNICODE );
}

function rh_register_search_result_disposal_routes_meta() {
	register_post_meta(
		'search_result',
		'disposal_routes',
		array(
			'type'              => 'string',
			'single'            => true,
			'sanitize_callback' => 'rh_sanitize_search_result_disposal_routes_meta',
			'show_in_rest'      => false,
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'rh_register_search_result_disposal_routes_meta', 12 );

function rh_register_search_result_disposal_routes_metabox() {
	add_meta_box(
		'rh_search_result_disposal_routes',
		__( 'Маршруты утилизации', 'recycle-helper' ),
		'rh_render_search_result_disposal_routes_metabox',
		'search_result',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_search_result', 'rh_register_search_result_disposal_routes_metabox' );

function rh_render_search_result_disposal_route_row( $index, $route = array() ) {
	$route = wp_parse_args(
		(array) $route,
		array(
			'route_key'          => '',
			'title'              => '',
			'status'             => 'recommended',
			'description'        => '',
			'map_material_code'  => '',
			'map_point_type'     => '',
			'explicit_point_ids' => array(),
			'conditions'         => array(),
			'source_url'         => '',
			'verified_at'        => '',
			'verification_status' => 'unreviewed',
			'valid_from'         => '',
			'valid_to'           => '',
		)
	);

	$statuses = rh_get_disposal_route_status_config( 'ru' );
	$verification_statuses = rh_get_disposal_route_verification_statuses();
	$materials = function_exists( 'rh_get_map_material_config' ) ? rh_get_map_material_config( 'ru' ) : array();
	$point_types = function_exists( 'rh_get_point_types' ) ? rh_get_point_types() : array();
	$conditions = function_exists( 'rh_get_item_condition_config' ) ? rh_get_item_condition_config( 'ru' ) : array();
	$field_prefix = 'rh_disposal_routes[' . $index . ']';
	$point_ids = implode( ', ', rh_parse_disposal_route_point_ids( $route['explicit_point_ids'] ) );
	$route_conditions = function_exists( 'rh_parse_item_condition_codes' ) ? rh_parse_item_condition_codes( $route['conditions'] ) : array();
	?>
	<div class="rh-disposal-route-admin-row" data-disposal-route-row>
		<p>
			<label><strong><?php esc_html_e( 'Route key', 'recycle-helper' ); ?></strong></label><br>
			<input class="widefat" name="<?php echo esc_attr( $field_prefix ); ?>[route_key]" value="<?php echo esc_attr( $route['route_key'] ); ?>" placeholder="books-paper">
		</p>
		<p>
			<label><strong><?php esc_html_e( 'Название', 'recycle-helper' ); ?></strong></label><br>
			<input class="widefat" name="<?php echo esc_attr( $field_prefix ); ?>[title]" value="<?php echo esc_attr( $route['title'] ); ?>">
		</p>
		<p>
			<label><strong><?php esc_html_e( 'Статус', 'recycle-helper' ); ?></strong></label><br>
			<select class="widefat" name="<?php echo esc_attr( $field_prefix ); ?>[status]">
				<?php foreach ( $statuses as $status ) : ?>
					<option value="<?php echo esc_attr( $status['code'] ); ?>" <?php selected( $route['status'], $status['code'] ); ?>>
						<?php echo esc_html( $status['label'] . ' (' . $status['code'] . ')' ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</p>
		<?php if ( $conditions ) : ?>
			<p><strong><?php esc_html_e( 'Состояние предмета', 'recycle-helper' ); ?></strong></p>
			<?php foreach ( $conditions as $condition ) : ?>
				<label style="display:block;margin:4px 0;">
					<input type="checkbox" name="<?php echo esc_attr( $field_prefix ); ?>[conditions][]" value="<?php echo esc_attr( $condition['code'] ); ?>" <?php checked( in_array( $condition['code'], $route_conditions, true ) ); ?>>
					<?php echo esc_html( $condition['label'] . ' (' . $condition['code'] . ')' ); ?>
				</label>
			<?php endforeach; ?>
		<?php endif; ?>
		<p>
			<label><strong><?php esc_html_e( 'Описание', 'recycle-helper' ); ?></strong></label><br>
			<textarea class="widefat" rows="3" name="<?php echo esc_attr( $field_prefix ); ?>[description]"><?php echo esc_textarea( $route['description'] ); ?></textarea>
		</p>
		<p>
			<label><strong>Source URL</strong></label><br>
			<input class="widefat" type="url" name="<?php echo esc_attr( $field_prefix ); ?>[source_url]" value="<?php echo esc_attr( $route['source_url'] ); ?>">
		</p>
		<p>
			<label><strong>Verified at</strong></label><br>
			<input class="widefat" type="date" name="<?php echo esc_attr( $field_prefix ); ?>[verified_at]" value="<?php echo esc_attr( $route['verified_at'] ); ?>">
		</p>
		<p>
			<label><strong>Verification status</strong></label><br>
			<select class="widefat" name="<?php echo esc_attr( $field_prefix ); ?>[verification_status]">
				<?php foreach ( $verification_statuses as $verification_status => $verification_label ) : ?>
					<option value="<?php echo esc_attr( $verification_status ); ?>" <?php selected( $route['verification_status'], $verification_status ); ?>>
						<?php echo esc_html( $verification_label . ' (' . $verification_status . ')' ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label><strong>Valid from</strong></label><br>
			<input class="widefat" type="date" name="<?php echo esc_attr( $field_prefix ); ?>[valid_from]" value="<?php echo esc_attr( $route['valid_from'] ); ?>">
		</p>
		<p>
			<label><strong>Valid to</strong></label><br>
			<input class="widefat" type="date" name="<?php echo esc_attr( $field_prefix ); ?>[valid_to]" value="<?php echo esc_attr( $route['valid_to'] ); ?>">
		</p>
		<p>
			<label><strong><?php esc_html_e( 'Код материала для карты', 'recycle-helper' ); ?></strong></label><br>
			<select class="widefat" name="<?php echo esc_attr( $field_prefix ); ?>[map_material_code]">
				<option value=""><?php esc_html_e( 'Не связан с материалом карты', 'recycle-helper' ); ?></option>
				<?php foreach ( $materials as $material ) : ?>
					<option value="<?php echo esc_attr( $material['code'] ); ?>" <?php selected( $route['map_material_code'], $material['code'] ); ?>>
						<?php echo esc_html( $material['code'] . ' — ' . $material['label'] ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label><strong><?php esc_html_e( 'Тип точки для карты', 'recycle-helper' ); ?></strong></label><br>
			<select class="widefat" name="<?php echo esc_attr( $field_prefix ); ?>[map_point_type]">
				<option value=""><?php esc_html_e( 'Все типы', 'recycle-helper' ); ?></option>
				<?php foreach ( $point_types as $point_type => $point_type_label ) : ?>
					<option value="<?php echo esc_attr( $point_type ); ?>" <?php selected( $route['map_point_type'], $point_type ); ?>>
						<?php echo esc_html( $point_type_label . ' (' . $point_type . ')' ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label><strong><?php esc_html_e( 'Конкретные точки (опционально)', 'recycle-helper' ); ?></strong></label><br>
			<textarea class="widefat" rows="2" name="<?php echo esc_attr( $field_prefix ); ?>[explicit_point_ids]" placeholder="123, 456"><?php echo esc_textarea( $point_ids ); ?></textarea>
		</p>
		<p>
			<button type="button" class="button" data-remove-disposal-route><?php esc_html_e( 'Удалить маршрут', 'recycle-helper' ); ?></button>
		</p>
	</div>
	<?php
}

function rh_render_search_result_disposal_routes_metabox( $post ) {
	wp_nonce_field( 'rh_save_search_result_disposal_routes', 'rh_search_result_disposal_routes_nonce' );

	$routes = rh_get_search_result_disposal_routes( $post->ID );
	?>
	<style>
		.rh-disposal-route-admin-row { margin: 0 0 16px; padding: 12px; border: 1px solid #dcdcde; background: #fff; }
		.rh-disposal-route-admin-row p { margin: 0 0 12px; }
	</style>
	<p><?php esc_html_e( 'Добавьте один или несколько структурированных маршрутов. Обычные маршруты лучше связывать через код материала карты; конкретные ID точек используйте только как исключение.', 'recycle-helper' ); ?></p>
	<div data-disposal-routes-list>
		<?php
		foreach ( $routes as $index => $route ) {
			rh_render_search_result_disposal_route_row( $index, $route );
		}
		?>
	</div>
	<p>
		<button type="button" class="button button-secondary" data-add-disposal-route><?php esc_html_e( 'Добавить маршрут', 'recycle-helper' ); ?></button>
	</p>
	<template data-disposal-route-template>
		<?php rh_render_search_result_disposal_route_row( '__INDEX__' ); ?>
	</template>
	<script>
		(function () {
			var container = document.currentScript.closest('.inside');
			if (!container) {
				return;
			}
			var list = container.querySelector('[data-disposal-routes-list]');
			var template = container.querySelector('[data-disposal-route-template]');
			var addButton = container.querySelector('[data-add-disposal-route]');

			if (!list || !template || !addButton) {
				return;
			}

			addButton.addEventListener('click', function () {
				var index = list.querySelectorAll('[data-disposal-route-row]').length;
				var wrapper = document.createElement('div');
				wrapper.innerHTML = template.innerHTML.replace(/__INDEX__/g, String(index));
				list.appendChild(wrapper.firstElementChild);
			});

			container.addEventListener('click', function (event) {
				if (!event.target.matches('[data-remove-disposal-route]')) {
					return;
				}
				var row = event.target.closest('[data-disposal-route-row]');
				if (row) {
					row.remove();
				}
			});
		})();
	</script>
	<?php
}

function rh_save_search_result_disposal_routes_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['rh_search_result_disposal_routes_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rh_search_result_disposal_routes_nonce'] ) ), 'rh_save_search_result_disposal_routes' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$raw_routes = isset( $_POST['rh_disposal_routes'] ) ? (array) wp_unslash( $_POST['rh_disposal_routes'] ) : array();
	$routes = array();
	$seen_keys = array();
	$index = 1;

	foreach ( $raw_routes as $raw_route ) {
		if ( ! is_array( $raw_route ) ) {
			continue;
		}

		$route = rh_normalize_search_result_disposal_route( $raw_route, true );

		if ( empty( $route ) ) {
			continue;
		}

		if ( '' === $route['route_key'] ) {
			$route['route_key'] = 'route-' . $index;
		}

		$base_key = $route['route_key'];
		$suffix = 2;

		while ( isset( $seen_keys[ $route['route_key'] ] ) ) {
			$route['route_key'] = $base_key . '-' . $suffix;
			$suffix++;
		}

		$seen_keys[ $route['route_key'] ] = true;
		unset( $route['has_map'] );
		$routes[] = $route;
		$index++;
	}

	if ( empty( $routes ) ) {
		delete_post_meta( $post_id, 'disposal_routes' );
		return;
	}

	update_post_meta( $post_id, 'disposal_routes', wp_json_encode( $routes, JSON_UNESCAPED_UNICODE ) );
}
add_action( 'save_post_search_result', 'rh_save_search_result_disposal_routes_meta' );

function rh_flush_search_result_rewrites() {
	$rewrite_version = 1;

	if ( (int) get_option( 'rh_search_result_rewrite_version', 0 ) >= $rewrite_version ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'rh_search_result_rewrite_version', $rewrite_version );
}
add_action( 'init', 'rh_flush_search_result_rewrites', 30 );
