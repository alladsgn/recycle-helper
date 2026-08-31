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
	$raw_qualifiers = $route['qualifiers'] ?? array();
	if ( isset( $route['variants'] ) && is_array( $raw_qualifiers ) && ! isset( $raw_qualifiers['variant'] ) ) {
		$raw_qualifiers['variant'] = $route['variants'];
	}
	$qualifiers = function_exists( 'rh_normalize_local_rule_qualifiers' ) ? rh_normalize_local_rule_qualifiers( $raw_qualifiers ) : array();
	$source_url = esc_url_raw( $route['source_url'] ?? '' );
	$verified_at = rh_sanitize_disposal_route_date( $route['verified_at'] ?? ( $route['checked_at'] ?? '' ) );
	$verification_status = rh_sanitize_disposal_route_verification_status( $route['verification_status'] ?? '' );
	$valid_from = rh_sanitize_disposal_route_date( $route['valid_from'] ?? '' );
	$valid_to = rh_sanitize_disposal_route_date( $route['valid_to'] ?? '' );

	$has_route_content = '' !== $route_key
		|| '' !== $title
		|| '' !== $description
		|| ! empty( $conditions )
		|| ! empty( $qualifiers )
		|| '' !== $source_url
		|| '' !== $verified_at
		|| '' !== $valid_from
		|| '' !== $valid_to
		|| '' !== $material_code
		|| '' !== $map_point_type
		|| ! empty( $point_ids );

	if ( ! $has_route_content || '' === $route_key || '' === $title ) {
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
		'qualifiers'         => $qualifiers,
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

function rh_disposal_map_selector_has_public_points( $material_code = '', $point_type = '', $point_ids = array(), $lang = '', $jurisdiction = '' ) {
	$point_ids = rh_parse_disposal_route_point_ids( $point_ids );

	if ( ! empty( $point_ids ) && function_exists( 'rh_get_map_points_by_ids' ) ) {
		return ! empty( rh_get_map_points_by_ids( $point_ids, $lang, $jurisdiction ) );
	}

	$material_code = function_exists( 'rh_normalize_map_material_code' ) ? rh_normalize_map_material_code( $material_code, $lang ) : '';
	$point_type    = rh_normalize_search_result_map_point_type( $point_type );

	if ( '' === $material_code || ! function_exists( 'rh_get_map_points_by_material_code' ) ) {
		return false;
	}

	$points = rh_get_map_points_by_material_code( $material_code, $lang, 0, $jurisdiction );

	if ( '' !== $point_type ) {
		$points = array_values(
			array_filter(
				$points,
				static function ( $point ) use ( $point_type ) {
					return $point_type === ( $point['category'] ?? '' );
				}
			)
		);
	}

	return ! empty( $points );
}

function rh_search_result_has_disposal_map( $post_id = 0 ) {
	$post_id = $post_id ? absint( $post_id ) : get_queried_object_id();

	if ( ! $post_id || 'search_result' !== get_post_type( $post_id ) ) {
		return false;
	}

	$route_lookup = function_exists( 'rh_get_local_rule_set_route_lookup' )
		? rh_get_local_rule_set_route_lookup(
			array(
				'search_result_id' => $post_id,
				'jurisdiction'     => function_exists( 'rh_get_current_jurisdiction_slug' ) ? rh_get_current_jurisdiction_slug() : '',
			)
		)
		: array();
	$routes = $route_lookup['routes'] ?? rh_get_search_result_disposal_routes( $post_id );

	foreach ( $routes as $route ) {
		if ( rh_disposal_map_selector_has_public_points(
			$route['map_material_code'] ?? '',
			$route['map_point_type'] ?? '',
			$route['explicit_point_ids'] ?? array(),
			'',
			$route_lookup['jurisdiction'] ?? ''
		) ) {
			return true;
		}
	}

	return false;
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

function rh_disposal_route_admin_row_has_input( $route ) {
	if ( ! is_array( $route ) ) {
		return false;
	}

	foreach ( $route as $value ) {
		if ( is_array( $value ) ) {
			if ( rh_disposal_route_admin_row_has_input( $value ) ) {
				return true;
			}

			continue;
		}

		if ( '' !== trim( (string) $value ) ) {
			return true;
		}
	}

	return false;
}

function rh_disposal_route_admin_row_warnings( $raw_route, $row_number ) {
	$warnings = array();
	$route_key = sanitize_key( $raw_route['route_key'] ?? '' );
	$title = sanitize_text_field( $raw_route['title'] ?? '' );

	if ( '' === $route_key ) {
		$warnings[] = sprintf(
			/* translators: %d: route row number */
			__( 'Route #%d was not saved: Route key is required.', 'recycle-helper' ),
			$row_number
		);
	}

	if ( '' === $title ) {
		$warnings[] = sprintf(
			/* translators: %d: route row number */
			__( 'Route #%d was not saved: title is required.', 'recycle-helper' ),
			$row_number
		);
	}

	return $warnings;
}

function rh_set_disposal_route_admin_warnings( $post_id, $warnings ) {
	$warnings = array_values( array_unique( array_filter( array_map( 'sanitize_text_field', (array) $warnings ) ) ) );

	if ( empty( $warnings ) ) {
		return;
	}

	set_transient( 'rh_disposal_route_admin_warnings_' . get_current_user_id() . '_' . absint( $post_id ), $warnings, MINUTE_IN_SECONDS );
}

function rh_render_disposal_route_admin_warnings() {
	$post_id = absint( $_GET['post'] ?? 0 ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! $post_id ) {
		return;
	}

	$warnings = get_transient( 'rh_disposal_route_admin_warnings_' . get_current_user_id() . '_' . $post_id );

	if ( empty( $warnings ) || ! is_array( $warnings ) ) {
		return;
	}

	delete_transient( 'rh_disposal_route_admin_warnings_' . get_current_user_id() . '_' . $post_id );
	?>
	<div class="notice notice-warning is-dismissible">
		<p><strong><?php esc_html_e( 'Local route was not fully saved.', 'recycle-helper' ); ?></strong></p>
		<ul>
			<?php foreach ( $warnings as $warning ) : ?>
				<li><?php echo esc_html( $warning ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}
add_action( 'admin_notices', 'rh_render_disposal_route_admin_warnings' );

function rh_parse_search_result_disposal_routes_admin_submission( $raw_routes, &$warnings = array() ) {
	$raw_routes = (array) wp_unslash( $raw_routes );
	$routes = array();
	$seen_keys = array();
	$row_number = 1;
	$warnings = array();

	foreach ( $raw_routes as $raw_route ) {
		if ( ! is_array( $raw_route ) ) {
			$row_number++;
			continue;
		}

		if ( rh_disposal_route_admin_row_has_input( $raw_route ) ) {
			$row_warnings = rh_disposal_route_admin_row_warnings( $raw_route, $row_number );

			if ( ! empty( $row_warnings ) ) {
				$warnings = array_merge( $warnings, $row_warnings );
				$row_number++;
				continue;
			}
		}

		$route = rh_normalize_search_result_disposal_route( $raw_route, true );

		if ( empty( $route ) ) {
			$row_number++;
			continue;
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
		$row_number++;
	}

	return $routes;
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
		__( 'LOCAL RULES / Что делать с вещью', 'recycle-helper' ),
		'rh_render_search_result_disposal_routes_metabox',
		'search_result',
		'normal',
		'high'
	);

	add_meta_box(
		'rh_search_result_market',
		__( 'MARKET / Jurisdiction', 'recycle-helper' ),
		'rh_render_search_result_market_metabox',
		'search_result',
		'side',
		'high'
	);

	add_meta_box(
		'rh_search_result_resolver_preview',
		__( 'RESULT PREVIEW / Resolver output', 'recycle-helper' ),
		'rh_render_search_result_resolver_preview_metabox',
		'search_result',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes_search_result', 'rh_register_search_result_disposal_routes_metabox' );

function rh_hide_search_result_jurisdiction_taxonomy_metabox() {
	$taxonomy = function_exists( 'rh_jurisdiction_taxonomy' ) ? rh_jurisdiction_taxonomy() : 'rh_jurisdiction';

	remove_meta_box( $taxonomy . 'div', 'search_result', 'side' );
	remove_meta_box( 'tagsdiv-' . $taxonomy, 'search_result', 'side' );
	remove_meta_box( 'material_categorydiv', 'search_result', 'side' );
}
add_action( 'add_meta_boxes_search_result', 'rh_hide_search_result_jurisdiction_taxonomy_metabox', 20 );

function rh_hide_search_result_jurisdiction_block_editor_panel() {
	global $post;

	if ( ! $post || 'search_result' !== get_post_type( $post ) ) {
		return;
	}

	$taxonomy = function_exists( 'rh_jurisdiction_taxonomy' ) ? rh_jurisdiction_taxonomy() : 'rh_jurisdiction';
	$panels = array( 'taxonomy-panel-' . $taxonomy, 'taxonomy-panel-material_category' );
	$script = 'wp.domReady(function(){if(wp.data&&wp.data.dispatch("core/edit-post")){var editPost=wp.data.dispatch("core/edit-post");' . implode(
		'',
		array_map(
			static function ( $panel ) {
				return 'editPost.removeEditorPanel("' . esc_js( $panel ) . '");';
			},
			$panels
		)
	) . '}});';

	wp_add_inline_script( 'wp-edit-post', $script );
}
add_action( 'enqueue_block_editor_assets', 'rh_hide_search_result_jurisdiction_block_editor_panel' );

function rh_register_search_result_related_categories_metabox() {
	add_meta_box(
		'rh_search_result_related_categories',
		__( 'RELATED CONTENT / Editorial categories', 'recycle-helper' ),
		'rh_render_search_result_related_categories_metabox',
		'search_result',
		'side',
		'low'
	);
}
add_action( 'add_meta_boxes_search_result', 'rh_register_search_result_related_categories_metabox', 30 );

function rh_search_result_collapsed_postbox_classes( $classes ) {
	$classes[] = 'closed';

	return array_values( array_unique( $classes ) );
}
add_filter( 'postbox_classes_search_result_rh_search_result_related_categories', 'rh_search_result_collapsed_postbox_classes' );
add_filter( 'postbox_classes_search_result_rh_search_result_action_options', 'rh_search_result_collapsed_postbox_classes' );
add_filter( 'postbox_classes_search_result_acf-group_search_result_advanced_legacy', 'rh_search_result_collapsed_postbox_classes' );

function rh_get_search_result_admin_jurisdiction_context( $post_id ) {
	$taxonomy = function_exists( 'rh_jurisdiction_taxonomy' ) ? rh_jurisdiction_taxonomy() : 'rh_jurisdiction';
	$terms = wp_get_post_terms( (int) $post_id, $taxonomy, array( 'fields' => 'slugs' ) );
	$actual_slugs = is_wp_error( $terms ) ? array() : array_values( array_filter( array_map( 'sanitize_title', $terms ) ) );
	$fallback = function_exists( 'rh_get_current_jurisdiction_slug' ) ? rh_get_current_jurisdiction_slug() : 'vilnius';
	$fallback = function_exists( 'rh_normalize_jurisdiction_slug' ) ? rh_normalize_jurisdiction_slug( $fallback ) : sanitize_title( $fallback );

	if ( ! empty( $actual_slugs ) ) {
		return array(
			'actual_slugs' => $actual_slugs,
			'effective_slugs' => $actual_slugs,
			'source'       => 'taxonomy',
			'is_fallback'  => false,
		);
	}

	return array(
		'actual_slugs'    => array(),
		'effective_slugs' => $fallback ? array( $fallback ) : array(),
		'source'          => 'current_market_fallback',
		'is_fallback'     => true,
	);
}

function rh_get_search_result_admin_jurisdiction_slugs( $post_id ) {
	$context = rh_get_search_result_admin_jurisdiction_context( $post_id );

	return $context['effective_slugs'];
}

function rh_search_result_matches_effective_jurisdiction( $post_id, $jurisdiction = '' ) {
	$post_id = absint( $post_id );
	$jurisdiction = function_exists( 'rh_normalize_jurisdiction_slug' )
		? rh_normalize_jurisdiction_slug( $jurisdiction )
		: sanitize_title( (string) $jurisdiction );

	if ( ! $post_id || '' === $jurisdiction || 'search_result' !== get_post_type( $post_id ) ) {
		return false;
	}

	return in_array( $jurisdiction, rh_get_search_result_admin_jurisdiction_slugs( $post_id ), true );
}

function rh_get_search_result_jurisdiction_terms_for_admin() {
	$taxonomy = function_exists( 'rh_jurisdiction_taxonomy' ) ? rh_jurisdiction_taxonomy() : 'rh_jurisdiction';
	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	return is_wp_error( $terms ) ? array() : $terms;
}

function rh_render_search_result_jurisdiction_term_radios( $terms, $selected_slug = '', $parent = 0, $depth = 0 ) {
	foreach ( $terms as $term ) {
		if ( (int) $term->parent !== (int) $parent ) {
			continue;
		}

		$indent = str_repeat( '&nbsp;&nbsp;&nbsp;', absint( $depth ) );
		?>
		<label style="display:block;margin:4px 0;">
			<?php echo wp_kses_post( $indent ); ?>
			<input type="radio" name="rh_search_result_jurisdiction_slug" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( $selected_slug, $term->slug ); ?>>
			<?php echo esc_html( $term->name . ' (' . $term->slug . ')' ); ?>
		</label>
		<?php
		rh_render_search_result_jurisdiction_term_radios( $terms, $selected_slug, (int) $term->term_id, $depth + 1 );
	}
}

function rh_get_search_result_admin_language_label( $post_id ) {
	if ( function_exists( 'pll_get_post_language' ) ) {
		$lang = pll_get_post_language( (int) $post_id, 'slug' );

		if ( $lang ) {
			return $lang;
		}
	}

	return get_locale();
}

function rh_render_search_result_market_metabox( $post ) {
	wp_nonce_field( 'rh_save_search_result_market', 'rh_search_result_market_nonce' );

	$jurisdiction_context = rh_get_search_result_admin_jurisdiction_context( $post->ID );
	$selected_jurisdiction = $jurisdiction_context['effective_slugs'][0] ?? '';
	$terms = rh_get_search_result_jurisdiction_terms_for_admin();
	$language = rh_get_search_result_admin_language_label( $post->ID );
	?>
	<p class="description">
		<?php esc_html_e( 'Выберите jurisdiction для этой SEO-страницы. Language остаётся независимым и редактируется через Polylang.', 'recycle-helper' ); ?>
	</p>
	<?php if ( ! empty( $jurisdiction_context['is_fallback'] ) ) : ?>
		<p class="description" style="color:#b32d2e;">
			<?php echo esc_html( sprintf( __( 'Jurisdiction не сохранён. Сейчас используется legacy fallback: %s.', 'recycle-helper' ), $selected_jurisdiction ) ); ?>
		</p>
	<?php endif; ?>
	<?php if ( $terms ) : ?>
		<div>
			<strong><?php esc_html_e( 'Jurisdiction', 'recycle-helper' ); ?></strong>
			<?php rh_render_search_result_jurisdiction_term_radios( $terms, $selected_jurisdiction ); ?>
		</div>
	<?php else : ?>
		<p class="description"><?php esc_html_e( 'No jurisdiction terms are available.', 'recycle-helper' ); ?></p>
	<?php endif; ?>
	<p>
		<strong><?php esc_html_e( 'Language', 'recycle-helper' ); ?></strong><br>
		<code><?php echo esc_html( $language ); ?></code>
	</p>
	<p>
		<strong><?php esc_html_e( 'Publish status', 'recycle-helper' ); ?></strong><br>
		<code><?php echo esc_html( get_post_status( $post ) ); ?></code>
	</p>
	<?php
}

function rh_render_search_result_related_categories_metabox( $post ) {
	$taxonomy = 'material_category';
	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);
	$selected = wp_get_post_terms( $post->ID, $taxonomy, array( 'fields' => 'ids' ) );
	$selected = is_wp_error( $selected ) ? array() : array_map( 'absint', $selected );

	wp_nonce_field( 'rh_save_search_result_related_categories', 'rh_search_result_related_categories_nonce' );
	?>
	<p class="description">
		<?php esc_html_e( 'Secondary editorial grouping for related content. Does not affect resolver/actions.', 'recycle-helper' ); ?>
	</p>
	<?php if ( empty( $terms ) || is_wp_error( $terms ) ) : ?>
		<p class="description"><?php esc_html_e( 'No editorial categories are available.', 'recycle-helper' ); ?></p>
	<?php else : ?>
		<?php foreach ( $terms as $term ) : ?>
			<label style="display:block;margin:4px 0;">
				<input type="checkbox" name="rh_search_result_material_category_ids[]" value="<?php echo esc_attr( $term->term_id ); ?>" <?php checked( in_array( (int) $term->term_id, $selected, true ) ); ?>>
				<?php echo esc_html( $term->name ); ?>
			</label>
		<?php endforeach; ?>
	<?php endif; ?>
	<?php
}

function rh_save_search_result_related_categories_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || 'search_result' !== get_post_type( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['rh_search_result_related_categories_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rh_search_result_related_categories_nonce'] ) ), 'rh_save_search_result_related_categories' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$term_ids = array_values( array_filter( array_map( 'absint', (array) ( $_POST['rh_search_result_material_category_ids'] ?? array() ) ) ) );
	wp_set_object_terms( $post_id, $term_ids, 'material_category', false );
}
add_action( 'save_post_search_result', 'rh_save_search_result_related_categories_meta' );

function rh_save_search_result_market_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || 'search_result' !== get_post_type( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['rh_search_result_market_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rh_search_result_market_nonce'] ) ), 'rh_save_search_result_market' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$taxonomy = function_exists( 'rh_jurisdiction_taxonomy' ) ? rh_jurisdiction_taxonomy() : 'rh_jurisdiction';
	$jurisdiction = sanitize_title( wp_unslash( $_POST['rh_search_result_jurisdiction_slug'] ?? '' ) );
	$term = '' !== $jurisdiction ? get_term_by( 'slug', $jurisdiction, $taxonomy ) : false;

	if ( ! $term ) {
		return;
	}

	wp_set_object_terms( $post_id, array( (int) $term->term_id ), $taxonomy, false );
}
add_action( 'save_post_search_result', 'rh_save_search_result_market_meta' );

function rh_search_result_preview_conditions( $post_id, $jurisdiction = '' ) {
	$post_id = absint( $post_id );
	$has_condition_specific_rules = false;
	$condition_codes = array( '' );
	$route_lookup = function_exists( 'rh_get_local_rule_set_route_lookup' )
		? rh_get_local_rule_set_route_lookup(
			array(
				'search_result_id' => $post_id,
				'jurisdiction'     => $jurisdiction,
			)
		)
		: array();
	$routes = $route_lookup['routes'] ?? rh_get_search_result_disposal_routes( $post_id );

	foreach ( $routes as $route ) {
		$route_conditions = function_exists( 'rh_parse_item_condition_codes' ) ? rh_parse_item_condition_codes( $route['conditions'] ?? array() ) : array();

		if ( empty( $route_conditions ) ) {
			continue;
		}

		$has_condition_specific_rules = true;
		$condition_codes = array_merge( $condition_codes, $route_conditions );
	}

	if ( function_exists( 'rh_get_action_options_for_item' ) ) {
		$options = rh_get_action_options_for_item(
			array(
				'search_result_id' => $post_id,
				'jurisdiction'     => $jurisdiction,
			)
		);

		foreach ( array( 'GIVE_AWAY', 'SELL' ) as $action ) {
			foreach ( $options[ $action ] ?? array() as $bucket ) {
				foreach ( $bucket as $option ) {
					$option_conditions = function_exists( 'rh_parse_item_condition_codes' ) ? rh_parse_item_condition_codes( $option['accepted_item_conditions'] ?? array() ) : array();

					if ( empty( $option_conditions ) ) {
						continue;
					}

					$has_condition_specific_rules = true;
					$condition_codes = array_merge( $condition_codes, $option_conditions );
				}
			}
		}
	}

	if ( $has_condition_specific_rules && function_exists( 'rh_get_item_condition_config' ) ) {
		$condition_codes = array_merge( $condition_codes, array_keys( rh_get_item_condition_config( 'ru' ) ) );
	}

	return array_values( array_unique( array_filter( $condition_codes, static function ( $code ) {
		return '' === $code || ( function_exists( 'rh_normalize_item_condition_code' ) && '' !== rh_normalize_item_condition_code( $code ) );
	} ) ) );
}

function rh_search_result_preview_condition_label( $condition ) {
	if ( '' === $condition ) {
		return __( 'All / no condition selected', 'recycle-helper' );
	}

	$config = function_exists( 'rh_get_item_condition_config' ) ? rh_get_item_condition_config( 'ru' ) : array();

	return isset( $config[ $condition ] ) ? $config[ $condition ]['label'] . ' (' . $condition . ')' : $condition;
}

function rh_search_result_preview_variants( $post_id, $jurisdiction = '' ) {
	$post_id = absint( $post_id );
	$has_variant_specific_rules = false;
	$variant_codes = array( '' );
	$route_lookup = function_exists( 'rh_get_local_rule_set_route_lookup' )
		? rh_get_local_rule_set_route_lookup(
			array(
				'search_result_id' => $post_id,
				'jurisdiction'     => $jurisdiction,
			)
		)
		: array();
	$routes = $route_lookup['routes'] ?? rh_get_search_result_disposal_routes( $post_id );

	foreach ( $routes as $route ) {
		$route_variants = function_exists( 'rh_get_route_variant_codes' ) ? rh_get_route_variant_codes( $route ) : array();

		if ( empty( $route_variants ) ) {
			continue;
		}

		$has_variant_specific_rules = true;
		$variant_codes = array_merge( $variant_codes, $route_variants );
	}

	if ( $has_variant_specific_rules && function_exists( 'rh_get_item_variant_config' ) ) {
		$variant_codes = array_merge( $variant_codes, array_keys( rh_get_item_variant_config( 'ru' ) ) );
	}

	return array_values( array_unique( array_filter( $variant_codes, static function ( $code ) {
		return '' === $code || ( function_exists( 'rh_normalize_item_variant_code' ) && '' !== rh_normalize_item_variant_code( $code ) );
	} ) ) );
}

function rh_search_result_preview_variant_label( $variant ) {
	if ( '' === $variant ) {
		return __( 'All / no variant selected', 'recycle-helper' );
	}

	$config = function_exists( 'rh_get_item_variant_config' ) ? rh_get_item_variant_config( 'ru' ) : array();

	return isset( $config[ $variant ] ) ? $config[ $variant ]['label'] . ' (' . $variant . ')' : $variant;
}

function rh_search_result_preview_action_label( $action ) {
	$actions = function_exists( 'rh_get_action_codes' ) ? rh_get_action_codes() : array();

	return isset( $actions[ $action ] ) ? $actions[ $action ] . ' (' . $action . ')' : $action;
}

function rh_search_result_preview_mode_label( $mode ) {
	$modes = function_exists( 'rh_get_action_mode_codes' ) ? rh_get_action_mode_codes() : array();

	return isset( $modes[ $mode ] ) ? $modes[ $mode ] . ' (' . $mode . ')' : $mode;
}

function rh_render_search_result_preview_action( $action ) {
	$provider_name = $action['provider']['name'] ?? '';
	$route_title = $action['route']['title'] ?? '';
	$points_count = (int) ( $action['points']['count'] ?? 0 );
	$material_code = $action['rule']['material_code'] ?? '';
	$point_type = $action['rule']['point_type'] ?? '';
	$route_variants = $action['rule']['qualifiers']['variant'] ?? array();
	?>
	<li>
		<strong><?php echo esc_html( rh_search_result_preview_action_label( $action['action'] ?? '' ) ); ?></strong>
		<span><?php echo esc_html( rh_search_result_preview_mode_label( $action['mode'] ?? '' ) ); ?></span>
		<?php if ( $provider_name ) : ?>
			<br><span><?php echo esc_html( sprintf( '→ %s', $provider_name ) ); ?></span>
		<?php elseif ( $route_title ) : ?>
			<br><span><?php echo esc_html( sprintf( '→ %s', $route_title ) ); ?></span>
		<?php endif; ?>
		<?php if ( $material_code || $point_type ) : ?>
			<br><code><?php echo esc_html( trim( $material_code . ( $point_type ? ' + ' . $point_type : '' ) ) ); ?></code>
		<?php endif; ?>
		<?php if ( ! empty( $route_variants ) ) : ?>
			<br><code><?php echo esc_html( 'variant: ' . implode( ', ', array_map( 'sanitize_key', (array) $route_variants ) ) ); ?></code>
		<?php endif; ?>
		<br><span><?php echo esc_html( sprintf( _n( '→ %d point', '→ %d points', $points_count, 'recycle-helper' ), $points_count ) ); ?></span>
	</li>
	<?php
}

function rh_render_search_result_resolver_preview_metabox( $post ) {
	if ( ! function_exists( 'rh_get_local_action_model_for_item' ) ) {
		echo '<p class="description">' . esc_html__( 'Resolver preview is not available yet.', 'recycle-helper' ) . '</p>';
		return;
	}

	$jurisdiction_context = rh_get_search_result_admin_jurisdiction_context( $post->ID );
	$jurisdiction = $jurisdiction_context['effective_slugs'][0] ?? ( function_exists( 'rh_get_current_jurisdiction_slug' ) ? rh_get_current_jurisdiction_slug() : 'vilnius' );
	$conditions = rh_search_result_preview_conditions( $post->ID, $jurisdiction );
	$variants = rh_search_result_preview_variants( $post->ID, $jurisdiction );
	?>
	<style>
		.rh-result-preview { display: grid; gap: 12px; }
		.rh-result-preview__panel { padding: 12px; border: 1px solid #dcdcde; background: #fff; }
		.rh-result-preview__panel h4 { margin: 0 0 8px; }
		.rh-result-preview__panel ul { margin: 0; padding-left: 18px; }
		.rh-result-preview__panel li + li { margin-top: 10px; }
		.rh-result-preview code { font-size: 12px; }
	</style>
	<p class="description">
		<?php esc_html_e( 'Read-only preview of item + jurisdiction + condition + optional variant. It does not save anything to the database.', 'recycle-helper' ); ?>
	</p>
	<div class="rh-result-preview">
		<?php foreach ( $conditions as $condition ) : ?>
			<?php foreach ( $variants as $variant ) : ?>
				<?php
				$model = rh_get_local_action_model_for_item(
					array(
						'search_result_id' => $post->ID,
						'jurisdiction'     => $jurisdiction,
						'condition'        => $condition,
						'variant'          => $variant,
					)
				);
				$actions = $model['actions'] ?? array();
				$item = $model['item'] ?? array();
				?>
				<div class="rh-result-preview__panel">
					<h4>
						<?php echo esc_html( rh_search_result_preview_condition_label( $condition ) ); ?>
						<?php if ( '' !== $variant ) : ?>
							<br><span><?php echo esc_html( rh_search_result_preview_variant_label( $variant ) ); ?></span>
						<?php endif; ?>
					</h4>
					<p>
						<strong><?php echo esc_html( $item['title'] ?? get_the_title( $post ) ); ?></strong>
						<?php if ( ! empty( $item['item_code'] ) ) : ?>
							<code><?php echo esc_html( $item['item_code'] ); ?></code>
						<?php endif; ?>
						<br><span><?php echo esc_html( sprintf( 'Jurisdiction: %s', $jurisdiction ) ); ?></span>
						<?php if ( '' !== $variant ) : ?>
							<br><span><?php echo esc_html( sprintf( 'Variant: %s', $variant ) ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $jurisdiction_context['is_fallback'] ) ) : ?>
							<br><span class="description"><?php esc_html_e( 'Using current market fallback; no Jurisdictions taxonomy term is saved on this search_result.', 'recycle-helper' ); ?></span>
						<?php endif; ?>
					</p>
					<?php if ( $actions ) : ?>
						<ul>
							<?php foreach ( $actions as $action ) : ?>
								<?php rh_render_search_result_preview_action( $action ); ?>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<p class="description"><?php esc_html_e( 'No actions matched for this state.', 'recycle-helper' ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</div>
	<?php
}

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
			'qualifiers'         => array(),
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
	$variants = function_exists( 'rh_get_item_variant_config' ) ? rh_get_item_variant_config( 'ru' ) : array();
	$field_prefix = 'rh_disposal_routes[' . $index . ']';
	$point_ids = implode( ', ', rh_parse_disposal_route_point_ids( $route['explicit_point_ids'] ) );
	$route_conditions = function_exists( 'rh_parse_item_condition_codes' ) ? rh_parse_item_condition_codes( $route['conditions'] ) : array();
	$route_variants = function_exists( 'rh_get_route_variant_codes' ) ? rh_get_route_variant_codes( $route ) : array();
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
		<?php if ( $variants ) : ?>
			<p>
				<strong><?php esc_html_e( 'Вариант предмета', 'recycle-helper' ); ?></strong><br>
				<span class="description"><?php esc_html_e( 'Оставьте пустым, если route применим ко всем вариантам. Это qualifier variant, а не отдельный rh_item.', 'recycle-helper' ); ?></span>
			</p>
			<?php foreach ( $variants as $variant ) : ?>
				<label style="display:block;margin:4px 0;">
					<input type="checkbox" name="<?php echo esc_attr( $field_prefix ); ?>[qualifiers][variant][]" value="<?php echo esc_attr( $variant['code'] ); ?>" <?php checked( in_array( $variant['code'], $route_variants, true ) ); ?>>
					<?php echo esc_html( $variant['label'] . ' (' . $variant['code'] . ')' ); ?>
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
			<span class="description"><?php esc_html_e( 'Карта необязательна. Если точки ещё не связаны, правило и действие всё равно будут показаны, но без списка ближайших мест.', 'recycle-helper' ); ?></span>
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

	$jurisdiction_context = rh_get_search_result_admin_jurisdiction_context( $post->ID );
	$jurisdiction = $jurisdiction_context['effective_slugs'][0] ?? '';
	$route_lookup = function_exists( 'rh_get_local_rule_set_route_lookup' )
		? rh_get_local_rule_set_route_lookup(
			array(
				'search_result_id' => $post->ID,
				'jurisdiction'     => $jurisdiction,
			)
		)
		: array();
	$routes = $route_lookup['routes'] ?? rh_get_search_result_disposal_routes( $post->ID );
	$rule_set_id = (int) ( $route_lookup['rule_set_id'] ?? 0 );
	$route_source = $route_lookup['source'] ?? 'legacy_search_result';
	$item_id = function_exists( 'rh_get_search_result_item_id' ) ? rh_get_search_result_item_id( $post->ID ) : 0;
	$item_code = ( $item_id && function_exists( 'rh_get_item_code' ) ) ? rh_get_item_code( $item_id ) : '';
	?>
	<style>
		.rh-disposal-route-admin-row { margin: 0 0 16px; padding: 12px; border: 1px solid #dcdcde; background: #fff; }
		.rh-disposal-route-admin-row p { margin: 0 0 12px; }
	</style>
	<p>
		<strong><?php esc_html_e( 'Shared local rule set', 'recycle-helper' ); ?></strong><br>
		<?php if ( $item_id && $jurisdiction ) : ?>
			<code><?php echo esc_html( trim( ( $item_code ?: 'item#' . $item_id ) . ' + ' . $jurisdiction ) ); ?></code>
			<?php if ( ! empty( $jurisdiction_context['is_fallback'] ) ) : ?>
				<br><span class="description"><?php esc_html_e( 'Jurisdiction is currently inferred from the current market fallback because this search_result has no saved Jurisdictions taxonomy term.', 'recycle-helper' ); ?></span>
			<?php endif; ?>
			<?php if ( $rule_set_id ) : ?>
				<br><span><?php echo esc_html( sprintf( 'Rule set #%d · source: %s', $rule_set_id, $route_source ) ); ?></span>
			<?php else : ?>
				<br><span class="description"><?php esc_html_e( 'Общий rule set ещё не создан. Он будет безопасно создан при сохранении маршрутов, но не создаётся от простого просмотра админки.', 'recycle-helper' ); ?></span>
			<?php endif; ?>
		<?php else : ?>
			<span class="description"><?php esc_html_e( 'Нет связки rh_item + jurisdiction; используется legacy disposal_routes этой search_result страницы.', 'recycle-helper' ); ?></span>
		<?php endif; ?>
	</p>
	<p><?php esc_html_e( 'Эти local rules общие для всех языковых search_result страниц с тем же rh_item и jurisdiction. Language, URL, SEO и редакционный текст остаются на search_result.', 'recycle-helper' ); ?></p>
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

	$route_warnings = array();
	$routes = rh_parse_search_result_disposal_routes_admin_submission( $_POST['rh_disposal_routes'] ?? array(), $route_warnings );

	if ( ! empty( $route_warnings ) ) {
		rh_set_disposal_route_admin_warnings( $post_id, $route_warnings );

		if ( empty( $routes ) ) {
			return;
		}
	}

	if ( function_exists( 'rh_save_local_rule_set_routes_for_search_result' ) ) {
		$rule_set_id = rh_save_local_rule_set_routes_for_search_result( $post_id, $routes );

		if ( $rule_set_id ) {
			return;
		}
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
