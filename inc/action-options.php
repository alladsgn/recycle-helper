<?php
/**
 * Editorial action options for item-focused search_result pages.
 *
 * This layer describes what a person can do with an item. It is intentionally
 * separate from map material codes and waste streams.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_get_action_codes() {
	return array(
		'GIVE_AWAY' => __( 'Отдать', 'recycle-helper' ),
		'SELL'      => __( 'Продать', 'recycle-helper' ),
		'RETURN'    => __( 'Вернуть', 'recycle-helper' ),
		'RECYCLE'   => __( 'Сдать на переработку', 'recycle-helper' ),
		'DISPOSE'   => __( 'Выбросить', 'recycle-helper' ),
	);
}

function rh_get_action_mode_codes() {
	return array(
		'DROP_OFF' => __( 'Физический пункт', 'recycle-helper' ),
		'ONLINE'   => __( 'Онлайн', 'recycle-helper' ),
		'PICKUP'   => __( 'Вывоз', 'recycle-helper' ),
	);
}

function rh_get_item_condition_config( $lang = '' ) {
	$lang = function_exists( 'rh_normalize_map_language' ) ? rh_normalize_map_language( $lang ) : ( $lang ?: 'ru' );

	$config = array(
		'usable' => array(
			'ru' => 'Работает / можно использовать',
			'lt' => 'Veikia / galima naudoti',
			'en' => 'Usable / working',
			'uk' => 'Працює / можна використовувати',
		),
		'broken' => array(
			'ru' => 'Сломано / нельзя использовать',
			'lt' => 'Sugedę / netinkama naudoti',
			'en' => 'Broken / unusable',
			'uk' => 'Зламано / не можна використовувати',
		),
	);

	foreach ( $config as $code => $labels ) {
		$config[ $code ] = array(
			'code'   => $code,
			'label'  => $labels[ $lang ] ?? $labels['ru'],
			'labels' => $labels,
		);
	}

	return $config;
}

function rh_normalize_item_condition_code( $code ) {
	$code = strtolower( sanitize_key( (string) $code ) );
	$aliases = array(
		'working'  => 'usable',
		'workable' => 'usable',
		'usable'   => 'usable',
		'unusable' => 'broken',
		'broken'   => 'broken',
	);

	return $aliases[ $code ] ?? '';
}

function rh_parse_item_condition_codes( $value ) {
	return rh_parse_code_list_meta( $value, 'rh_normalize_item_condition_code' );
}

function rh_get_item_variant_config( $lang = '' ) {
	$lang = function_exists( 'rh_normalize_map_language' ) ? rh_normalize_map_language( $lang ) : ( $lang ?: 'ru' );

	$config = array(
		'led'          => array(
			'ru' => 'LED',
			'lt' => 'LED',
			'en' => 'LED',
			'uk' => 'LED',
		),
		'fluorescent'  => array(
			'ru' => 'Люминесцентная / энергосберегающая',
			'lt' => 'Liuminescencinė / taupioji',
			'en' => 'Fluorescent / energy-saving',
			'uk' => 'Люмінесцентна / енергоощадна',
		),
		'incandescent' => array(
			'ru' => 'Лампа накаливания',
			'lt' => 'Kaitrinė lemputė',
			'en' => 'Incandescent',
			'uk' => 'Лампа розжарювання',
		),
		'halogen'      => array(
			'ru' => 'Галогенная',
			'lt' => 'Halogeninė',
			'en' => 'Halogen',
			'uk' => 'Галогенна',
		),
	);

	foreach ( $config as $code => $labels ) {
		$config[ $code ] = array(
			'code'   => $code,
			'label'  => $labels[ $lang ] ?? $labels['ru'],
			'labels' => $labels,
		);
	}

	return $config;
}

function rh_normalize_item_variant_code( $code ) {
	$code = strtolower( sanitize_key( (string) $code ) );
	$code = str_replace( '-', '_', $code );
	$aliases = array(
		'led'            => 'led',
		'fluorescent'    => 'fluorescent',
		'cfl'            => 'fluorescent',
		'energy_saving'  => 'fluorescent',
		'energysaving'   => 'fluorescent',
		'incandescent'   => 'incandescent',
		'filament'       => 'incandescent',
		'halogen'        => 'halogen',
	);

	return $aliases[ $code ] ?? '';
}

function rh_parse_item_variant_codes( $value ) {
	return rh_parse_code_list_meta( $value, 'rh_normalize_item_variant_code' );
}

function rh_normalize_local_rule_qualifiers( $qualifiers ) {
	if ( ! is_array( $qualifiers ) ) {
		return array();
	}

	$normalized = array();
	$variants = array();

	if ( isset( $qualifiers['variant'] ) ) {
		$variants = rh_parse_item_variant_codes( $qualifiers['variant'] );
	} elseif ( isset( $qualifiers['variants'] ) ) {
		$variants = rh_parse_item_variant_codes( $qualifiers['variants'] );
	}

	if ( ! empty( $variants ) ) {
		$normalized['variant'] = $variants;
	}

	return $normalized;
}

function rh_get_route_variant_codes( $route ) {
	if ( ! is_array( $route ) ) {
		return array();
	}

	$qualifiers = rh_normalize_local_rule_qualifiers( $route['qualifiers'] ?? array() );

	return $qualifiers['variant'] ?? rh_parse_item_variant_codes( $route['variants'] ?? array() );
}

function rh_get_allowed_action_mode_pairs() {
	return array(
		'GIVE_AWAY:DROP_OFF' => true,
		'GIVE_AWAY:ONLINE'   => true,
		'SELL:ONLINE'        => true,
	);
}

function rh_normalize_action_code( $code ) {
	$code = strtoupper( sanitize_key( (string) $code ) );
	$code = str_replace( '-', '_', $code );

	return isset( rh_get_action_codes()[ $code ] ) ? $code : '';
}

function rh_normalize_action_mode_code( $code ) {
	$code = strtoupper( sanitize_key( (string) $code ) );
	$code = str_replace( '-', '_', $code );

	return isset( rh_get_action_mode_codes()[ $code ] ) ? $code : '';
}

function rh_is_allowed_action_mode_pair( $action, $mode ) {
	$action = rh_normalize_action_code( $action );
	$mode   = rh_normalize_action_mode_code( $mode );

	return isset( rh_get_allowed_action_mode_pairs()[ $action . ':' . $mode ] );
}

function rh_get_item_category_config( $lang = '' ) {
	$lang = function_exists( 'rh_normalize_map_language' ) ? rh_normalize_map_language( $lang ) : ( $lang ?: 'ru' );

	$config = array(
		'GENERAL_REUSABLE' => array(
			'ru' => 'Вещи для повторного использования',
			'lt' => 'Pakartotinai naudojami daiktai',
			'en' => 'Reusable items',
			'uk' => 'Речі для повторного використання',
		),
		'FURNITURE' => array(
			'ru' => 'Мебель',
			'lt' => 'Baldai',
			'en' => 'Furniture',
			'uk' => 'Меблі',
		),
		'CLOTHING' => array(
			'ru' => 'Одежда',
			'lt' => 'Drabužiai',
			'en' => 'Clothing',
			'uk' => 'Одяг',
		),
		'SHOES' => array(
			'ru' => 'Обувь',
			'lt' => 'Avalynė',
			'en' => 'Footwear',
			'uk' => 'Взуття',
		),
		'BEDDING' => array(
			'ru' => 'Постельное бельё',
			'lt' => 'Patalynė',
			'en' => 'Bedding',
			'uk' => 'Постільна білизна',
		),
		'HOUSEHOLD_ITEMS' => array(
			'ru' => 'Домашние вещи',
			'lt' => 'Namų apyvokos daiktai',
			'en' => 'Household items',
			'uk' => 'Побутові речі',
		),
		'DISHES' => array(
			'ru' => 'Посуда',
			'lt' => 'Indai',
			'en' => 'Dishes',
			'uk' => 'Посуд',
		),
		'BOOKS' => array(
			'ru' => 'Книги',
			'lt' => 'Knygos',
			'en' => 'Books',
			'uk' => 'Книги',
		),
		'TOYS' => array(
			'ru' => 'Игрушки',
			'lt' => 'Žaislai',
			'en' => 'Toys',
			'uk' => 'Іграшки',
		),
		'ELECTRONICS' => array(
			'ru' => 'Электроника',
			'lt' => 'Elektronika',
			'en' => 'Electronics',
			'uk' => 'Електроніка',
		),
	);

	foreach ( $config as $code => $labels ) {
		$config[ $code ] = array(
			'code'  => $code,
			'label' => $labels[ $lang ] ?? $labels['ru'],
			'labels' => $labels,
		);
	}

	return $config;
}

function rh_normalize_item_category_code( $code ) {
	$code = strtoupper( sanitize_key( (string) $code ) );
	$code = str_replace( '-', '_', $code );

	return isset( rh_get_item_category_config()[ $code ] ) ? $code : '';
}

function rh_get_real_item_category_codes() {
	return array_values(
		array_filter(
			array_keys( rh_get_item_category_config() ),
			static function ( $code ) {
				return 'GENERAL_REUSABLE' !== $code;
			}
		)
	);
}

function rh_item_has_real_reusable_category( $categories ) {
	return (bool) array_intersect( rh_parse_code_list_meta( $categories, 'rh_normalize_item_category_code' ), rh_get_real_item_category_codes() );
}

function rh_action_option_matches_item_categories( $item_categories, $option_categories ) {
	$item_categories   = rh_parse_code_list_meta( $item_categories, 'rh_normalize_item_category_code' );
	$option_categories = rh_parse_code_list_meta( $option_categories, 'rh_normalize_item_category_code' );

	if ( array_intersect( $item_categories, $option_categories ) ) {
		return true;
	}

	return in_array( 'GENERAL_REUSABLE', $option_categories, true ) && rh_item_has_real_reusable_category( $item_categories );
}

function rh_item_category_slug( $code ) {
	return strtolower( str_replace( '_', '-', rh_normalize_item_category_code( $code ) ) );
}

function rh_register_action_option_entities() {
	register_post_type(
		'rh_provider',
		array(
			'labels' => array(
				'name'          => __( 'Провайдеры действий', 'recycle-helper' ),
				'singular_name' => __( 'Провайдер действий', 'recycle-helper' ),
				'add_new_item'  => __( 'Добавить провайдера', 'recycle-helper' ),
				'edit_item'     => __( 'Редактировать провайдера', 'recycle-helper' ),
				'menu_name'     => __( 'Провайдеры действий', 'recycle-helper' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_rest' => false,
			'menu_icon'    => 'dashicons-groups',
			'supports'     => array( 'title' ),
		)
	);

	register_post_type(
		'rh_action_option',
		array(
			'labels' => array(
				'name'          => __( 'Варианты действий', 'recycle-helper' ),
				'singular_name' => __( 'Вариант действия', 'recycle-helper' ),
				'add_new_item'  => __( 'Добавить вариант', 'recycle-helper' ),
				'edit_item'     => __( 'Редактировать вариант', 'recycle-helper' ),
				'menu_name'     => __( 'Варианты действий', 'recycle-helper' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_rest' => false,
			'menu_icon'    => 'dashicons-share-alt2',
			'supports'     => array( 'title' ),
		)
	);

	register_taxonomy(
		'rh_item_category',
		array( 'rh_item', 'search_result', 'rh_action_option' ),
		array(
			'labels'       => array(
				'name'          => __( 'Категории вещи', 'recycle-helper' ),
				'singular_name' => __( 'Категория вещи', 'recycle-helper' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_rest' => false,
			'hierarchical' => false,
			'rewrite'      => false,
		)
	);
}
add_action( 'init', 'rh_register_action_option_entities', 11 );

function rh_hide_item_category_taxonomy_from_search_result_admin() {
	remove_meta_box( 'tagsdiv-rh_item_category', 'search_result', 'side' );
}
add_action( 'add_meta_boxes_search_result', 'rh_hide_item_category_taxonomy_from_search_result_admin', 20 );

function rh_remove_item_category_search_result_submenu() {
	remove_submenu_page( 'edit.php?post_type=search_result', 'edit-tags.php?taxonomy=rh_item_category&post_type=search_result' );
}
add_action( 'admin_menu', 'rh_remove_item_category_search_result_submenu', 99 );

function rh_hide_item_category_from_search_result_quick_edit( $show_in_quick_edit, $taxonomy_name, $post_type ) {
	if ( 'search_result' === $post_type && 'rh_item_category' === $taxonomy_name ) {
		return false;
	}

	return $show_in_quick_edit;
}
add_filter( 'quick_edit_show_taxonomy', 'rh_hide_item_category_from_search_result_quick_edit', 10, 3 );

function rh_register_action_option_meta() {
	$provider_fields = array(
		'provider_key',
		'provider_website_url',
		'provider_country_code',
		'provider_region_code',
		'provider_active',
		'provider_source_url',
		'provider_checked_at',
		'provider_verification_status',
		'provider_summary',
	);

	foreach ( $provider_fields as $key ) {
		register_post_meta(
			'rh_provider',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'sanitize_callback' => 'rh_sanitize_action_option_meta',
				'show_in_rest'      => false,
				'auth_callback'     => static function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}

	$option_fields = array(
		'option_key',
		'action',
		'mode',
		'provider_id',
		'accepted_item_categories',
		'accepted_item_conditions',
		'point_ids',
		'address_text',
		'option_url',
		'source_url',
		'checked_at',
		'verification_status',
		'active',
		'note',
		'explicit_search_result_ids',
		'excluded_search_result_ids',
	);

	foreach ( $option_fields as $key ) {
		register_post_meta(
			'rh_action_option',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'sanitize_callback' => 'rh_sanitize_action_option_meta',
				'show_in_rest'      => false,
				'auth_callback'     => static function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}

	foreach ( array( 'rh_item_category_codes', 'rh_action_option_include_ids', 'rh_action_option_exclude_ids' ) as $key ) {
		register_post_meta(
			'search_result',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'sanitize_callback' => 'rh_sanitize_action_option_meta',
				'show_in_rest'      => false,
				'auth_callback'     => static function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'rh_register_action_option_meta', 12 );

function rh_sanitize_action_option_meta( $value ) {
	if ( is_array( $value ) ) {
		return wp_json_encode( $value, JSON_UNESCAPED_UNICODE );
	}

	return is_string( $value ) ? sanitize_textarea_field( $value ) : sanitize_text_field( (string) $value );
}

function rh_get_provider_summary_languages() {
	return array( 'ru', 'lt', 'en', 'uk' );
}

function rh_get_provider_summary_language_labels() {
	return array(
		'ru' => __( 'Русский', 'recycle-helper' ),
		'lt' => __( 'Lietuvių', 'recycle-helper' ),
		'en' => __( 'English', 'recycle-helper' ),
		'uk' => __( 'Українська', 'recycle-helper' ),
	);
}

function rh_normalize_provider_summary( $value ) {
	if ( is_string( $value ) ) {
		$decoded = json_decode( $value, true );
		$value = is_array( $decoded ) ? $decoded : array();
	}

	$value = is_array( $value ) ? $value : array();
	$summary = array();

	foreach ( rh_get_provider_summary_languages() as $lang ) {
		$text = sanitize_textarea_field( $value[ $lang ] ?? '' );

		if ( '' !== $text ) {
			$summary[ $lang ] = $text;
		}
	}

	return $summary;
}

function rh_provider_summary_to_meta( $summary ) {
	return wp_json_encode( rh_normalize_provider_summary( $summary ), JSON_UNESCAPED_UNICODE );
}

function rh_get_provider_summary( $provider_id, $lang = '' ) {
	$provider_id = absint( $provider_id );

	if ( ! $provider_id || 'rh_provider' !== get_post_type( $provider_id ) ) {
		return '';
	}

	$lang = function_exists( 'rh_normalize_map_language' ) ? rh_normalize_map_language( $lang ) : ( $lang ?: 'ru' );
	$summary = rh_normalize_provider_summary( get_post_meta( $provider_id, 'provider_summary', true ) );
	$fallback_order = array_values( array_unique( array_filter( array( $lang, 'ru', 'lt', 'en', 'uk' ) ) ) );

	foreach ( $fallback_order as $fallback_lang ) {
		if ( ! empty( $summary[ $fallback_lang ] ) ) {
			return $summary[ $fallback_lang ];
		}
	}

	return '';
}

function rh_ensure_item_category_terms() {
	foreach ( rh_get_item_category_config( 'ru' ) as $code => $category ) {
		$slug = rh_item_category_slug( $code );
		$term = get_term_by( 'slug', $slug, 'rh_item_category' );

		if ( $term ) {
			update_term_meta( $term->term_id, 'rh_item_category_code', $code );
			continue;
		}

		$created = wp_insert_term(
			$category['label'],
			'rh_item_category',
			array(
				'slug' => $slug,
			)
		);

		if ( ! is_wp_error( $created ) && ! empty( $created['term_id'] ) ) {
			update_term_meta( (int) $created['term_id'], 'rh_item_category_code', $code );
		}
	}
}

function rh_parse_code_list_meta( $value, $normalizer = null ) {
	if ( is_array( $value ) ) {
		$items = $value;
	} else {
		$decoded = json_decode( (string) $value, true );
		$items = is_array( $decoded ) ? $decoded : preg_split( '/[\r\n,]+/', (string) $value );
	}

	$items = is_array( $items ) ? $items : array();
	$out   = array();

	foreach ( $items as $item ) {
		$item = is_scalar( $item ) ? trim( (string) $item ) : '';

		if ( '' === $item ) {
			continue;
		}

		$normalized = is_callable( $normalizer ) ? call_user_func( $normalizer, $item ) : $item;

		if ( '' !== $normalized ) {
			$out[ $normalized ] = true;
		}
	}

	return array_keys( $out );
}

function rh_parse_id_list_meta( $value ) {
	return array_values(
		array_filter(
			array_unique( array_map( 'absint', rh_parse_code_list_meta( $value ) ) )
		)
	);
}

function rh_action_option_meta_array( $post_id, $key, $normalizer = null ) {
	return rh_parse_code_list_meta( get_post_meta( (int) $post_id, $key, true ), $normalizer );
}

function rh_update_json_list_meta( $post_id, $key, $values ) {
	$values = is_array( $values ) ? array_values( $values ) : array();
	update_post_meta( (int) $post_id, $key, wp_json_encode( $values, JSON_UNESCAPED_UNICODE ) );
}

function rh_update_optional_json_list_meta( $post_id, $key, $values ) {
	$values = is_array( $values ) ? array_values( array_filter( $values ) ) : array();

	if ( empty( $values ) ) {
		delete_post_meta( (int) $post_id, $key );
		return;
	}

	update_post_meta( (int) $post_id, $key, wp_json_encode( $values, JSON_UNESCAPED_UNICODE ) );
}

function rh_get_action_option_by_key( $option_key ) {
	$posts = get_posts(
		array(
			'post_type'      => 'rh_action_option',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => 'option_key',
			'meta_value'     => sanitize_key( $option_key ),
		)
	);

	return $posts ? (int) $posts[0] : 0;
}

function rh_get_provider_by_key( $provider_key ) {
	$posts = get_posts(
		array(
			'post_type'      => 'rh_provider',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => 'provider_key',
			'meta_value'     => sanitize_key( $provider_key ),
		)
	);

	return $posts ? (int) $posts[0] : 0;
}

function rh_get_provider_options_for_select() {
	$providers = get_posts(
		array(
			'post_type'      => 'rh_provider',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	$options = array();

	foreach ( $providers as $provider ) {
		$options[ $provider->ID ] = get_the_title( $provider );
	}

	return $options;
}

function rh_get_action_option_posts_for_select() {
	$options = get_posts(
		array(
			'post_type'      => 'rh_action_option',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	$out = array();

	foreach ( $options as $option ) {
		$key = get_post_meta( $option->ID, 'option_key', true );
		$out[ $option->ID ] = sprintf( '%s (%s)', get_the_title( $option ), $key ? $key : $option->ID );
	}

	return $out;
}

function rh_register_action_option_metaboxes() {
	add_meta_box( 'rh_provider_details', __( 'Данные провайдера', 'recycle-helper' ), 'rh_render_provider_metabox', 'rh_provider', 'normal', 'high' );
	add_meta_box( 'rh_provider_summary', __( 'Короткое описание сервиса', 'recycle-helper' ), 'rh_render_provider_summary_metabox', 'rh_provider', 'normal', 'default' );
	add_meta_box( 'rh_action_option_details', __( 'Данные варианта действия', 'recycle-helper' ), 'rh_render_action_option_metabox', 'rh_action_option', 'normal', 'high' );
	add_meta_box( 'rh_search_result_action_options', __( 'ADVANCED / LEGACY — action overrides', 'recycle-helper' ), 'rh_render_search_result_action_options_metabox', 'search_result', 'side', 'low' );
}
add_action( 'add_meta_boxes', 'rh_register_action_option_metaboxes' );

function rh_render_provider_metabox( $post ) {
	wp_nonce_field( 'rh_save_action_options_meta', 'rh_action_options_meta_nonce' );

	$fields = array(
		'provider_key'                 => 'provider_key',
		'provider_website_url'         => 'website_url',
		'provider_country_code'        => 'country_code',
		'provider_region_code'         => 'region_code',
		'provider_active'              => 'active',
		'provider_source_url'          => 'source_url',
		'provider_checked_at'          => 'checked_at',
		'provider_verification_status' => 'verification_status',
	);

	foreach ( $fields as $key => $label ) {
		$value = get_post_meta( $post->ID, $key, true );
		?>
		<p>
			<label for="<?php echo esc_attr( $key ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
			<input class="widefat" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>">
		</p>
		<?php
	}
}

function rh_render_provider_summary_metabox( $post ) {
	wp_nonce_field( 'rh_save_action_options_meta', 'rh_action_options_meta_nonce' );

	$summary = rh_normalize_provider_summary( get_post_meta( $post->ID, 'provider_summary', true ) );
	$labels  = rh_get_provider_summary_language_labels();
	?>
	<p class="description">
		<?php esc_html_e( 'Общее описание сервиса. Показывается на карточках вещей и не должно содержать информацию, специфичную для конкретного предмета.', 'recycle-helper' ); ?>
	</p>
	<?php foreach ( rh_get_provider_summary_languages() as $lang ) : ?>
		<p>
			<label for="provider_summary_<?php echo esc_attr( $lang ); ?>"><strong><?php echo esc_html( $labels[ $lang ] ?? strtoupper( $lang ) ); ?></strong></label><br>
			<textarea class="widefat" rows="3" id="provider_summary_<?php echo esc_attr( $lang ); ?>" name="provider_summary[<?php echo esc_attr( $lang ); ?>]"><?php echo esc_textarea( $summary[ $lang ] ?? '' ); ?></textarea>
		</p>
	<?php endforeach; ?>
	<?php
}

function rh_render_action_option_metabox( $post ) {
	wp_nonce_field( 'rh_save_action_options_meta', 'rh_action_options_meta_nonce' );

	$provider_id = absint( get_post_meta( $post->ID, 'provider_id', true ) );
	$action      = rh_normalize_action_code( get_post_meta( $post->ID, 'action', true ) );
	$mode        = rh_normalize_action_mode_code( get_post_meta( $post->ID, 'mode', true ) );
	$categories  = rh_action_option_meta_array( $post->ID, 'accepted_item_categories', 'rh_normalize_item_category_code' );
	$conditions  = rh_parse_item_condition_codes( get_post_meta( $post->ID, 'accepted_item_conditions', true ) );
	$point_ids   = implode( ', ', rh_parse_id_list_meta( get_post_meta( $post->ID, 'point_ids', true ) ) );
	?>
	<p>
		<label for="option_key"><strong>option_key</strong></label><br>
		<input class="widefat" id="option_key" name="option_key" value="<?php echo esc_attr( get_post_meta( $post->ID, 'option_key', true ) ); ?>">
	</p>
	<p>
		<label for="action"><strong>action</strong></label><br>
		<select class="widefat" id="action" name="action">
			<?php foreach ( rh_get_action_codes() as $code => $label ) : ?>
				<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $action, $code ); ?>><?php echo esc_html( $code . ' — ' . $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="mode"><strong>mode</strong></label><br>
		<select class="widefat" id="mode" name="mode">
			<?php foreach ( rh_get_action_mode_codes() as $code => $label ) : ?>
				<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $mode, $code ); ?>><?php echo esc_html( $code . ' — ' . $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="provider_id"><strong>provider_id</strong></label><br>
		<select class="widefat" id="provider_id" name="provider_id">
			<option value="0">—</option>
			<?php foreach ( rh_get_provider_options_for_select() as $id => $label ) : ?>
				<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $provider_id, $id ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p><strong>accepted_item_categories[]</strong></p>
	<?php foreach ( rh_get_item_category_config( 'ru' ) as $code => $category ) : ?>
		<label style="display:block;margin:4px 0;">
			<input type="checkbox" name="accepted_item_categories[]" value="<?php echo esc_attr( $code ); ?>" <?php checked( in_array( $code, $categories, true ) ); ?>>
			<?php echo esc_html( $code . ' — ' . $category['label'] ); ?>
		</label>
	<?php endforeach; ?>
	<p><strong>accepted_item_conditions[]</strong></p>
	<?php foreach ( rh_get_item_condition_config( 'ru' ) as $code => $condition ) : ?>
		<label style="display:block;margin:4px 0;">
			<input type="checkbox" name="accepted_item_conditions[]" value="<?php echo esc_attr( $code ); ?>" <?php checked( in_array( $code, $conditions, true ) ); ?>>
			<?php echo esc_html( $code . ' — ' . $condition['label'] ); ?>
		</label>
	<?php endforeach; ?>
	<p>
		<label for="point_ids"><strong>point_ids[]</strong></label><br>
		<textarea class="widefat" rows="2" id="point_ids" name="point_ids"><?php echo esc_textarea( $point_ids ); ?></textarea>
	</p>
	<?php foreach ( array( 'address_text', 'option_url', 'source_url', 'checked_at', 'verification_status', 'active', 'note', 'explicit_search_result_ids', 'excluded_search_result_ids' ) as $key ) : ?>
		<p>
			<label for="<?php echo esc_attr( $key ); ?>"><strong><?php echo esc_html( $key ); ?></strong></label><br>
			<textarea class="widefat" rows="<?php echo 'note' === $key ? 3 : 1; ?>" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>"><?php echo esc_textarea( get_post_meta( $post->ID, $key, true ) ); ?></textarea>
		</p>
	<?php endforeach; ?>
	<?php
}

function rh_render_search_result_action_options_metabox( $post ) {
	wp_nonce_field( 'rh_save_action_options_meta', 'rh_action_options_meta_nonce' );

	$selected = rh_action_option_meta_array( $post->ID, 'rh_item_category_codes', 'rh_normalize_item_category_code' );
	$included = rh_parse_id_list_meta( get_post_meta( $post->ID, 'rh_action_option_include_ids', true ) );
	$excluded = rh_parse_id_list_meta( get_post_meta( $post->ID, 'rh_action_option_exclude_ids', true ) );
	$options  = rh_get_action_option_posts_for_select();
	?>
	<p class="description">
		<?php esc_html_e( 'Эти поля сохранены для совместимости и ручных исключений. Для новых страниц категории должны приходить из canonical rh_item, а обычные правила — из LOCAL RULES.', 'recycle-helper' ); ?>
	</p>
	<p><strong><?php esc_html_e( 'Legacy категории вещи на search_result', 'recycle-helper' ); ?></strong></p>
	<?php foreach ( rh_get_item_category_config( 'ru' ) as $code => $category ) : ?>
		<?php if ( 'GENERAL_REUSABLE' === $code ) : ?>
			<?php continue; ?>
		<?php endif; ?>
		<label style="display:block;margin:4px 0;">
			<input type="checkbox" name="rh_item_category_codes[]" value="<?php echo esc_attr( $code ); ?>" <?php checked( in_array( $code, $selected, true ) ); ?>>
			<?php echo esc_html( $category['label'] ); ?>
		</label>
	<?php endforeach; ?>
	<p>
		<label for="rh_action_option_include_ids"><strong><?php esc_html_e( 'Legacy include: включить конкретные варианты', 'recycle-helper' ); ?></strong></label>
		<select class="widefat" id="rh_action_option_include_ids" name="rh_action_option_include_ids[]" multiple size="5">
			<?php foreach ( $options as $id => $label ) : ?>
				<option value="<?php echo esc_attr( $id ); ?>" <?php selected( in_array( (int) $id, $included, true ) ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="rh_action_option_exclude_ids"><strong><?php esc_html_e( 'Legacy exclude: исключить конкретные варианты', 'recycle-helper' ); ?></strong></label>
		<select class="widefat" id="rh_action_option_exclude_ids" name="rh_action_option_exclude_ids[]" multiple size="5">
			<?php foreach ( $options as $id => $label ) : ?>
				<option value="<?php echo esc_attr( $id ); ?>" <?php selected( in_array( (int) $id, $excluded, true ) ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

function rh_save_action_options_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! isset( $_POST['rh_action_options_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rh_action_options_meta_nonce'] ) ), 'rh_save_action_options_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$post_type = get_post_type( $post_id );

	if ( 'rh_provider' === $post_type ) {
		foreach ( array( 'provider_key', 'provider_website_url', 'provider_country_code', 'provider_region_code', 'provider_active', 'provider_source_url', 'provider_checked_at', 'provider_verification_status' ) as $key ) {
			update_post_meta( $post_id, $key, isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '' );
		}

		$summary = rh_normalize_provider_summary( isset( $_POST['provider_summary'] ) ? wp_unslash( $_POST['provider_summary'] ) : array() );

		if ( empty( $summary ) ) {
			delete_post_meta( $post_id, 'provider_summary' );
		} else {
			update_post_meta( $post_id, 'provider_summary', rh_provider_summary_to_meta( $summary ) );
		}
	}

	if ( 'rh_action_option' === $post_type ) {
		$action = rh_normalize_action_code( $_POST['action'] ?? '' );
		$mode   = rh_normalize_action_mode_code( $_POST['mode'] ?? '' );

		if ( ! rh_is_allowed_action_mode_pair( $action, $mode ) ) {
			$action = '';
			$mode   = '';
		}

		update_post_meta( $post_id, 'option_key', sanitize_key( $_POST['option_key'] ?? '' ) );
		update_post_meta( $post_id, 'action', $action );
		update_post_meta( $post_id, 'mode', $mode );
		update_post_meta( $post_id, 'provider_id', absint( $_POST['provider_id'] ?? 0 ) );
		rh_update_json_list_meta( $post_id, 'accepted_item_categories', array_map( 'rh_normalize_item_category_code', (array) ( $_POST['accepted_item_categories'] ?? array() ) ) );
		rh_update_json_list_meta( $post_id, 'accepted_item_conditions', rh_parse_item_condition_codes( $_POST['accepted_item_conditions'] ?? array() ) );
		rh_update_json_list_meta( $post_id, 'point_ids', rh_parse_id_list_meta( $_POST['point_ids'] ?? '' ) );

		foreach ( array( 'address_text', 'option_url', 'source_url', 'checked_at', 'verification_status', 'active', 'note' ) as $key ) {
			update_post_meta( $post_id, $key, isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '' );
		}

		rh_update_json_list_meta( $post_id, 'explicit_search_result_ids', rh_parse_id_list_meta( $_POST['explicit_search_result_ids'] ?? '' ) );
		rh_update_json_list_meta( $post_id, 'excluded_search_result_ids', rh_parse_id_list_meta( $_POST['excluded_search_result_ids'] ?? '' ) );
	}

	if ( 'search_result' === $post_type ) {
		$item_category_codes = array_values(
			array_filter(
				array_map( 'rh_normalize_item_category_code', (array) ( $_POST['rh_item_category_codes'] ?? array() ) ),
				static function ( $code ) {
					return '' !== $code && 'GENERAL_REUSABLE' !== $code;
				}
			)
		);

		rh_update_optional_json_list_meta( $post_id, 'rh_item_category_codes', $item_category_codes );
		rh_update_optional_json_list_meta( $post_id, 'rh_action_option_include_ids', rh_parse_id_list_meta( $_POST['rh_action_option_include_ids'] ?? array() ) );
		rh_update_optional_json_list_meta( $post_id, 'rh_action_option_exclude_ids', rh_parse_id_list_meta( $_POST['rh_action_option_exclude_ids'] ?? array() ) );
		wp_set_object_terms( $post_id, array_map( 'rh_item_category_slug', rh_action_option_meta_array( $post_id, 'rh_item_category_codes', 'rh_normalize_item_category_code' ) ), 'rh_item_category', false );
	}
}
add_action( 'save_post', 'rh_save_action_options_meta' );

function rh_prepare_action_option( $post_id, $lang = '' ) {
	$post_id = (int) $post_id;
	$action  = rh_normalize_action_code( get_post_meta( $post_id, 'action', true ) );
	$mode    = rh_normalize_action_mode_code( get_post_meta( $post_id, 'mode', true ) );

	if ( ! rh_is_allowed_action_mode_pair( $action, $mode ) ) {
		return array();
	}

	$provider_id = absint( get_post_meta( $post_id, 'provider_id', true ) );
	$point_ids   = rh_parse_id_list_meta( get_post_meta( $post_id, 'point_ids', true ) );
	$url         = esc_url_raw( get_post_meta( $post_id, 'option_url', true ) );
	$provider_active = $provider_id ? '1' === (string) get_post_meta( $provider_id, 'provider_active', true ) : false;
	$provider_verification_status = $provider_id ? strtoupper( trim( (string) get_post_meta( $provider_id, 'provider_verification_status', true ) ) ) : '';

	if ( ! $url && $provider_id ) {
		$url = esc_url_raw( get_post_meta( $provider_id, 'provider_website_url', true ) );
	}

	return array(
		'id'                       => $post_id,
		'option_key'               => sanitize_key( get_post_meta( $post_id, 'option_key', true ) ),
		'action'                   => $action,
		'mode'                     => $mode,
		'provider_id'              => $provider_id,
		'provider_name'            => $provider_id ? get_the_title( $provider_id ) : '',
		'provider_url'             => $provider_id ? esc_url_raw( get_post_meta( $provider_id, 'provider_website_url', true ) ) : '',
		'provider_summary'         => $provider_id ? rh_get_provider_summary( $provider_id, $lang ) : '',
		'provider_active'          => $provider_active,
		'provider_verification_status' => $provider_verification_status,
		'accepted_item_categories' => rh_action_option_meta_array( $post_id, 'accepted_item_categories', 'rh_normalize_item_category_code' ),
		'accepted_item_conditions' => rh_parse_item_condition_codes( get_post_meta( $post_id, 'accepted_item_conditions', true ) ),
		'point_ids'                => $point_ids,
		'point_count'              => count( $point_ids ),
		'address_text'             => trim( (string) get_post_meta( $post_id, 'address_text', true ) ),
		'url'                      => $url,
		'source_url'               => esc_url_raw( get_post_meta( $post_id, 'source_url', true ) ),
		'checked_at'               => trim( (string) get_post_meta( $post_id, 'checked_at', true ) ),
		'verification_status'      => strtoupper( trim( (string) get_post_meta( $post_id, 'verification_status', true ) ) ),
		'active'                   => '1' === (string) get_post_meta( $post_id, 'active', true ) && $provider_active && 'VERIFIED' === $provider_verification_status,
		'note'                     => trim( (string) get_post_meta( $post_id, 'note', true ) ),
		'map_eligible'             => 'GIVE_AWAY' === $action && 'DROP_OFF' === $mode && ! empty( $point_ids ),
	);
}

function rh_get_action_options_for_item( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'search_result_id'    => 0,
			'item_id'             => 0,
			'item_code'           => '',
			'item_category_codes' => array(),
			'lang'                => '',
			'jurisdiction'        => '',
		)
	);

	$post_id    = absint( $args['search_result_id'] );
	$item_id    = absint( $args['item_id'] );
	$categories = rh_parse_code_list_meta( $args['item_category_codes'], 'rh_normalize_item_category_code' );
	$jurisdiction = function_exists( 'rh_normalize_jurisdiction_slug' )
		? rh_normalize_jurisdiction_slug( $args['jurisdiction'] )
		: '';

	if ( ! $item_id && '' !== trim( (string) $args['item_code'] ) && function_exists( 'rh_get_item_by_code' ) ) {
		$item_id = rh_get_item_by_code( $args['item_code'] );
	}

	if ( ! $item_id && $post_id && function_exists( 'rh_get_search_result_item_id' ) ) {
		$item_id = rh_get_search_result_item_id( $post_id );
	}

	if ( $item_id && empty( $categories ) && function_exists( 'rh_get_item_category_codes_for_item' ) ) {
		$categories = rh_get_item_category_codes_for_item( $item_id );
	}

	if ( $post_id && empty( $categories ) ) {
		$categories = rh_action_option_meta_array( $post_id, 'rh_item_category_codes', 'rh_normalize_item_category_code' );
	}

	$allowed_actions = ( $item_id && function_exists( 'rh_get_item_allowed_action_codes' ) )
		? rh_get_item_allowed_action_codes( $item_id )
		: array();
	$include_ids = $post_id ? rh_parse_id_list_meta( get_post_meta( $post_id, 'rh_action_option_include_ids', true ) ) : array();
	$exclude_ids = $post_id ? rh_parse_id_list_meta( get_post_meta( $post_id, 'rh_action_option_exclude_ids', true ) ) : array();
	$exclude_map = array_fill_keys( $exclude_ids, true );

	$candidate_ids = get_posts(
		array(
			'post_type'      => 'rh_action_option',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'   => 'active',
					'value' => '1',
				),
				array(
					'key'   => 'verification_status',
					'value' => 'VERIFIED',
				),
			),
		)
	);

	foreach ( $include_ids as $include_id ) {
		if ( ! in_array( $include_id, $candidate_ids, true ) && 'rh_action_option' === get_post_type( $include_id ) ) {
			$candidate_ids[] = $include_id;
		}
	}

	$matched = array();

	foreach ( $candidate_ids as $option_id ) {
		$option_id = (int) $option_id;

		if ( isset( $exclude_map[ $option_id ] ) ) {
			continue;
		}

		if ( ! rh_action_option_matches_jurisdiction( $option_id, $jurisdiction ) ) {
			continue;
		}

		$option = rh_prepare_action_option( $option_id, $args['lang'] );

		if ( empty( $option ) || empty( $option['active'] ) || 'VERIFIED' !== $option['verification_status'] ) {
			continue;
		}

		if ( ! empty( $allowed_actions ) && ! in_array( $option['action'], $allowed_actions, true ) ) {
			continue;
		}

		$is_explicit = in_array( $option_id, $include_ids, true );
		$matches_categories = rh_action_option_matches_item_categories( $categories, $option['accepted_item_categories'] );

		if ( ! $is_explicit && ! $matches_categories ) {
			continue;
		}

		$matched[ $option_id ] = $option;
	}

	$out = array(
		'GIVE_AWAY' => array(
			'physical' => array(),
			'online'   => array(),
		),
		'SELL'      => array(
			'online' => array(),
		),
	);

	foreach ( $matched as $option ) {
		if ( 'GIVE_AWAY' === $option['action'] && 'DROP_OFF' === $option['mode'] ) {
			$out['GIVE_AWAY']['physical'][] = $option;
		} elseif ( 'GIVE_AWAY' === $option['action'] && 'ONLINE' === $option['mode'] ) {
			$out['GIVE_AWAY']['online'][] = $option;
		} elseif ( 'SELL' === $option['action'] && 'ONLINE' === $option['mode'] ) {
			$out['SELL']['online'][] = $option;
		}
	}

	return $out;
}

function rh_action_option_matches_jurisdiction( $option_id, $jurisdiction = '' ) {
	$option_id = absint( $option_id );

	if ( ! $option_id ) {
		return false;
	}

	if ( '' === trim( (string) $jurisdiction ) || ! function_exists( 'rh_post_matches_jurisdiction' ) ) {
		return true;
	}

	if ( ! rh_post_matches_jurisdiction( $option_id, $jurisdiction ) ) {
		return false;
	}

	$provider_id = absint( get_post_meta( $option_id, 'provider_id', true ) );

	return ! $provider_id || rh_post_matches_jurisdiction( $provider_id, $jurisdiction );
}

function rh_get_local_action_model_for_item( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'search_result_id' => 0,
			'item_id'          => 0,
			'item_code'        => '',
			'lang'             => '',
			'jurisdiction'     => '',
			'condition'        => '',
			'variant'          => '',
			'qualifiers'       => array(),
		)
	);

	$post_id = absint( $args['search_result_id'] );
	$item_id = absint( $args['item_id'] );
	$item_code = function_exists( 'rh_normalize_item_code' ) ? rh_normalize_item_code( $args['item_code'] ) : sanitize_key( (string) $args['item_code'] );
	$jurisdiction = function_exists( 'rh_normalize_jurisdiction_slug' )
		? rh_normalize_jurisdiction_slug( $args['jurisdiction'] )
		: sanitize_key( (string) $args['jurisdiction'] );
	$condition = rh_normalize_item_condition_code( $args['condition'] );
	$variant = rh_normalize_item_variant_code( $args['variant'] );
	$qualifiers = rh_normalize_local_rule_qualifiers( (array) $args['qualifiers'] );

	if ( '' === $variant && ! empty( $qualifiers['variant'] ) ) {
		$variant = $qualifiers['variant'][0];
	}

	if ( '' !== $variant ) {
		$qualifiers['variant'] = array( $variant );
	}

	if ( ! $item_id && '' !== $item_code && function_exists( 'rh_get_item_by_code' ) ) {
		$item_id = rh_get_item_by_code( $item_code );
	}

	if ( ! $item_id && $post_id && function_exists( 'rh_get_search_result_item_id' ) ) {
		$item_id = rh_get_search_result_item_id( $post_id );
	}

	if ( '' === trim( (string) $args['jurisdiction'] ) && $post_id && function_exists( 'rh_get_search_result_admin_jurisdiction_slugs' ) ) {
		$jurisdictions = rh_get_search_result_admin_jurisdiction_slugs( $post_id );
		$jurisdiction = $jurisdictions[0] ?? $jurisdiction;
	}

	if ( $item_id && ! $post_id && function_exists( 'rh_get_search_result_for_item' ) ) {
		$post_id = rh_get_search_result_for_item( $item_id, $jurisdiction );
	}

	if ( ! $post_id || 'search_result' !== get_post_type( $post_id ) ) {
		return array();
	}

	if ( $jurisdiction && function_exists( 'rh_search_result_matches_effective_jurisdiction' ) && ! rh_search_result_matches_effective_jurisdiction( $post_id, $jurisdiction ) ) {
		return array();
	}

	if ( $jurisdiction && ! function_exists( 'rh_search_result_matches_effective_jurisdiction' ) && function_exists( 'rh_post_matches_jurisdiction' ) && ! rh_post_matches_jurisdiction( $post_id, $jurisdiction ) ) {
		return array();
	}

	$item_categories = ( $item_id && function_exists( 'rh_get_item_category_codes_for_item' ) )
		? rh_get_item_category_codes_for_item( $item_id )
		: array();

	if ( empty( $item_categories ) ) {
		$item_categories = rh_action_option_meta_array( $post_id, 'rh_item_category_codes', 'rh_normalize_item_category_code' );
	}

	$allowed_actions = ( $item_id && function_exists( 'rh_get_item_allowed_action_codes' ) )
		? rh_get_item_allowed_action_codes( $item_id )
		: array();
	$actions = array();
	$options = rh_get_action_options_for_item(
		array(
			'search_result_id'    => $post_id,
			'item_id'             => $item_id,
			'item_category_codes' => $item_categories,
			'lang'                => $args['lang'],
			'jurisdiction'        => $jurisdiction,
		)
	);

	foreach ( array( 'physical', 'online' ) as $bucket ) {
		foreach ( $options['GIVE_AWAY'][ $bucket ] ?? array() as $option ) {
			if ( ! rh_local_action_model_option_matches_condition( $option, $condition ) ) {
				continue;
			}

			$actions[] = rh_prepare_local_action_model_option_entry( $option, $jurisdiction, $condition );
		}
	}

	foreach ( $options['SELL']['online'] ?? array() as $option ) {
		if ( ! rh_local_action_model_option_matches_condition( $option, $condition ) ) {
			continue;
		}

		$actions[] = rh_prepare_local_action_model_option_entry( $option, $jurisdiction, $condition );
	}

	$route_lookup = function_exists( 'rh_get_local_rule_set_route_lookup' )
		? rh_get_local_rule_set_route_lookup(
			array(
				'search_result_id' => $post_id,
				'item_id'          => $item_id,
				'jurisdiction'     => $jurisdiction,
			)
		)
		: array(
			'source'       => 'legacy_search_result',
			'rule_set_id'  => 0,
			'item_id'      => $item_id,
			'jurisdiction' => $jurisdiction,
			'routes'       => function_exists( 'rh_get_search_result_disposal_routes' ) ? rh_get_search_result_disposal_routes( $post_id ) : array(),
		);

	foreach ( $route_lookup['routes'] ?? array() as $route ) {
		if ( ! empty( $allowed_actions ) && ! in_array( 'RECYCLE', $allowed_actions, true ) ) {
			continue;
		}

		if ( ! rh_local_action_model_route_matches_condition( $route, $condition ) ) {
			continue;
		}

		if ( ! rh_local_action_model_route_matches_qualifiers( $route, $qualifiers ) ) {
			continue;
		}

		$actions[] = rh_prepare_local_action_model_disposal_route_entry( $route, $args['lang'], $jurisdiction, $condition, $qualifiers );
	}

	return array(
		'item'         => array(
			'id'                  => $item_id ?: $post_id,
			'post_type'           => $item_id ? 'rh_item' : 'search_result',
			'item_code'           => $item_id && function_exists( 'rh_get_item_code' ) ? rh_get_item_code( $item_id ) : get_post_field( 'post_name', $post_id ),
			'title'               => $item_id ? get_the_title( $item_id ) : get_the_title( $post_id ),
			'item_category_codes' => $item_categories,
			'allowed_action_codes' => $allowed_actions,
		),
		'search_result' => array(
			'id'     => $post_id,
			'slug'   => get_post_field( 'post_name', $post_id ),
			'title'  => get_the_title( $post_id ),
			'status' => get_post_status( $post_id ),
		),
		'local_rule_set' => array(
			'id'     => (int) ( $route_lookup['rule_set_id'] ?? 0 ),
			'source' => $route_lookup['source'] ?? 'none',
		),
		'jurisdiction' => array(
			'slug' => $jurisdiction,
		),
		'condition'    => $condition,
		'variant'      => $variant,
		'qualifiers'   => $qualifiers,
		'actions'      => $actions,
	);
}

function rh_local_action_model_option_matches_condition( $option, $condition = '' ) {
	$condition = rh_normalize_item_condition_code( $condition );

	if ( '' === $condition ) {
		return true;
	}

	$accepted_conditions = rh_condition_codes_for_action_option( $option );

	return empty( $accepted_conditions ) || in_array( $condition, $accepted_conditions, true );
}

function rh_condition_codes_for_action_option( $option ) {
	$accepted_conditions = rh_parse_item_condition_codes( $option['accepted_item_conditions'] ?? array() );

	return ! empty( $accepted_conditions ) ? $accepted_conditions : rh_default_item_conditions_for_action( $option['action'] ?? '' );
}

function rh_local_action_model_route_matches_condition( $route, $condition = '' ) {
	$condition = rh_normalize_item_condition_code( $condition );

	if ( '' === $condition ) {
		return true;
	}

	$route_conditions = rh_parse_item_condition_codes( $route['conditions'] ?? array() );

	return empty( $route_conditions ) || in_array( $condition, $route_conditions, true );
}

function rh_local_action_model_route_matches_qualifiers( $route, $qualifiers = array() ) {
	$qualifiers = rh_normalize_local_rule_qualifiers( (array) $qualifiers );

	if ( empty( $qualifiers ) ) {
		return true;
	}

	$route_qualifiers = rh_normalize_local_rule_qualifiers( $route['qualifiers'] ?? array() );

	foreach ( $qualifiers as $key => $values ) {
		$values = array_values( array_filter( (array) $values ) );

		if ( empty( $values ) ) {
			continue;
		}

		$route_values = array_values( array_filter( (array) ( $route_qualifiers[ $key ] ?? array() ) ) );

		if ( empty( $route_values ) ) {
			continue;
		}

		if ( empty( array_intersect( $values, $route_values ) ) ) {
			return false;
		}
	}

	return true;
}

function rh_default_item_conditions_for_action( $action ) {
	$action = rh_normalize_action_code( $action );

	if ( in_array( $action, array( 'GIVE_AWAY', 'SELL' ), true ) ) {
		return array( 'usable' );
	}

	return array();
}

function rh_prepare_local_action_model_option_entry( $option, $jurisdiction = '', $condition = '' ) {
	return array(
		'source'       => 'rh_action_option',
		'action'       => $option['action'] ?? '',
		'mode'         => $option['mode'] ?? '',
		'applies'      => true,
		'jurisdiction' => $jurisdiction,
		'condition'    => $condition,
		'option'       => array(
			'id'      => (int) ( $option['id'] ?? 0 ),
			'key'     => $option['option_key'] ?? '',
			'note'    => $option['note'] ?? '',
			'url'     => $option['url'] ?? '',
			'checked' => $option['checked_at'] ?? '',
		),
		'provider'     => array(
			'id'      => (int) ( $option['provider_id'] ?? 0 ),
			'name'    => $option['provider_name'] ?? '',
			'url'     => $option['provider_url'] ?? '',
			'summary' => $option['provider_summary'] ?? '',
		),
		'points'       => array(
			'ids'   => array_values( array_map( 'absint', (array) ( $option['point_ids'] ?? array() ) ) ),
			'count' => (int) ( $option['point_count'] ?? 0 ),
		),
		'rule'         => array(
			'item_category_codes' => array_values( (array) ( $option['accepted_item_categories'] ?? array() ) ),
			'condition_codes'     => rh_condition_codes_for_action_option( $option ),
			'material_code'       => '',
			'point_type'          => '',
		),
	);
}

function rh_prepare_local_action_model_disposal_route_entry( $route, $lang = '', $jurisdiction = '', $condition = '', $qualifiers = array() ) {
	$route_qualifiers = rh_normalize_local_rule_qualifiers( $route['qualifiers'] ?? array() );

	return array(
		'source'       => 'disposal_route',
		'action'       => 'RECYCLE',
		'mode'         => 'DROP_OFF',
		'applies'      => true,
		'jurisdiction' => $jurisdiction,
		'condition'    => $condition,
		'route'        => array(
			'key'         => $route['route_key'] ?? '',
			'title'       => $route['title'] ?? '',
			'status'      => $route['status'] ?? '',
			'description' => $route['description'] ?? '',
			'has_map'     => ! empty( $route['has_map'] ),
			'qualifiers'  => $route_qualifiers,
		),
		'source_metadata' => array(
			'url' => $route['source_url'] ?? '',
		),
		'verification' => array(
			'status'      => $route['verification_status'] ?? '',
			'verified_at' => $route['verified_at'] ?? '',
			'valid_from'  => $route['valid_from'] ?? '',
			'valid_to'    => $route['valid_to'] ?? '',
		),
		'provider'     => array(),
		'points'       => array(
			'ids'   => array_values( array_map( 'absint', (array) ( $route['explicit_point_ids'] ?? array() ) ) ),
			'count' => rh_count_local_action_model_route_points( $route, $lang, $jurisdiction ),
		),
		'rule'         => array(
			'item_category_codes' => array(),
			'condition_codes'     => rh_parse_item_condition_codes( $route['conditions'] ?? array() ),
			'qualifiers'          => $route_qualifiers,
			'selected_qualifiers' => rh_normalize_local_rule_qualifiers( (array) $qualifiers ),
			'material_code'       => $route['map_material_code'] ?? '',
			'point_type'          => $route['map_point_type'] ?? '',
			'has_map'             => ! empty( $route['has_map'] ),
		),
	);
}

function rh_count_local_action_model_route_points( $route, $lang = '', $jurisdiction = '' ) {
	$explicit_point_ids = (array) ( $route['explicit_point_ids'] ?? array() );

	if ( ! empty( $explicit_point_ids ) && function_exists( 'rh_get_map_points_by_ids' ) ) {
		return count( rh_get_map_points_by_ids( $explicit_point_ids, $lang, $jurisdiction ) );
	}

	$material_code = $route['map_material_code'] ?? '';
	$point_type    = $route['map_point_type'] ?? '';

	if ( '' !== $material_code && function_exists( 'rh_get_map_points_by_material_code' ) ) {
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

		return count( $points );
	}

	if ( '' !== $point_type && function_exists( 'rh_get_map_points' ) ) {
		return count( rh_get_map_points( $point_type, $lang, $jurisdiction ) );
	}

	return 0;
}

function rh_get_search_result_action_map_point_ids( $post_id = 0 ) {
	$post_id = $post_id ? absint( $post_id ) : get_queried_object_id();
	$options = rh_get_action_options_for_item(
		array(
			'search_result_id' => $post_id,
		)
	);
	$ids = array();

	foreach ( $options['GIVE_AWAY']['physical'] ?? array() as $option ) {
		if ( ! empty( $option['map_eligible'] ) ) {
			$ids = array_merge( $ids, (array) $option['point_ids'] );
		}
	}

	return array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
}

function rh_search_result_has_action_map_points( $post_id = 0 ) {
	return ! empty( rh_get_search_result_action_map_point_ids( $post_id ) );
}

function rh_action_option_text( $key, $lang = '' ) {
	$lang = function_exists( 'rh_normalize_map_language' ) ? rh_normalize_map_language( $lang ) : ( $lang ?: 'ru' );
	$texts = array(
		'give_away' => array(
			'ru' => 'Отдать',
			'lt' => 'Atiduoti',
			'en' => 'Give away',
			'uk' => 'Віддати',
		),
		'sell' => array(
			'ru' => 'Продать',
			'lt' => 'Parduoti',
			'en' => 'Sell',
			'uk' => 'Продати',
		),
		'online' => array(
			'ru' => 'Онлайн',
			'lt' => 'Internetu',
			'en' => 'Online',
			'uk' => 'Онлайн',
		),
		'points' => array(
			'ru' => '%d точек',
			'lt' => '%d punktai',
			'en' => '%d points',
			'uk' => '%d точок',
		),
		'show_on_map' => array(
			'ru' => 'Показать на карте',
			'lt' => 'Rodyti žemėlapyje',
			'en' => 'Show on map',
			'uk' => 'Показати на карті',
		),
		'official_link' => array(
			'ru' => 'Открыть сайт',
			'lt' => 'Atidaryti svetainę',
			'en' => 'Open website',
			'uk' => 'Відкрити сайт',
		),
	);

	return $texts[ $key ][ $lang ] ?? $texts[ $key ]['ru'] ?? '';
}

function rh_render_search_result_action_options( $post_id, $lang = '' ) {
	$options = rh_get_action_options_for_item(
		array(
			'search_result_id' => $post_id,
			'lang'             => $lang,
		)
	);

	if ( empty( $options['GIVE_AWAY']['physical'] ) && empty( $options['GIVE_AWAY']['online'] ) && empty( $options['SELL']['online'] ) ) {
		return;
	}
	?>
	<div class="rh-action-options" data-action-options>
		<?php if ( ! empty( $options['GIVE_AWAY']['physical'] ) || ! empty( $options['GIVE_AWAY']['online'] ) ) : ?>
			<section class="rh-action-options__group">
				<h3><?php echo esc_html( rh_action_option_text( 'give_away', $lang ) ); ?></h3>
				<div class="rh-action-options__list">
					<?php foreach ( array_merge( $options['GIVE_AWAY']['physical'], $options['GIVE_AWAY']['online'] ) as $option ) : ?>
						<?php rh_render_action_option_card( $option, $lang ); ?>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>
		<?php if ( ! empty( $options['SELL']['online'] ) ) : ?>
			<section class="rh-action-options__group">
				<h3><?php echo esc_html( rh_action_option_text( 'sell', $lang ) ); ?></h3>
				<div class="rh-action-options__list">
					<?php foreach ( $options['SELL']['online'] as $option ) : ?>
						<?php rh_render_action_option_card( $option, $lang ); ?>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php
}

function rh_render_action_option_card( $option, $lang = '' ) {
	$is_online = 'ONLINE' === ( $option['mode'] ?? '' );
	?>
	<article class="rh-action-option-card">
		<div class="rh-action-option-card__top">
			<h4><?php echo esc_html( $option['provider_name'] ?: get_the_title( $option['id'] ) ); ?></h4>
			<?php if ( $is_online ) : ?>
				<span class="rh-action-option-card__badge"><?php echo esc_html( rh_action_option_text( 'online', $lang ) ); ?></span>
			<?php elseif ( ! empty( $option['point_count'] ) ) : ?>
				<span class="rh-action-option-card__badge"><?php echo esc_html( sprintf( rh_action_option_text( 'points', $lang ), (int) $option['point_count'] ) ); ?></span>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $option['address_text'] ) ) : ?>
			<p><?php echo esc_html( $option['address_text'] ); ?></p>
		<?php endif; ?>
		<div class="rh-action-option-card__links">
			<?php if ( ! empty( $option['map_eligible'] ) ) : ?>
				<a href="#rh-action-options-map"><?php echo esc_html( rh_action_option_text( 'show_on_map', $lang ) ); ?></a>
			<?php endif; ?>
			<?php if ( ! empty( $option['url'] ) ) : ?>
				<a href="<?php echo esc_url( $option['url'] ); ?>" rel="nofollow noopener" target="_blank"><?php echo esc_html( rh_action_option_text( 'official_link', $lang ) ); ?></a>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

function rh_editorial_action_options_seed_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/editorial-action-options-vilnius.json';
}

function rh_read_editorial_action_options_seed() {
	$file_path = rh_editorial_action_options_seed_file_path();

	if ( '' === $file_path || ! file_exists( $file_path ) ) {
		return new WP_Error( 'rh_action_seed_missing', 'Seed file wp-content/uploads/imports/editorial-action-options-vilnius.json not found.' );
	}

	$data = json_decode( (string) file_get_contents( $file_path ), true );

	if ( ! is_array( $data ) ) {
		return new WP_Error( 'rh_action_seed_bad_json', 'Seed JSON is not valid.' );
	}

	return $data;
}

function rh_find_dekui_point_ids_for_action_options() {
	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	$points = array();

	foreach ( $ids as $post_id ) {
		$keys = function_exists( 'rh_get_point_source_ref_keys' ) ? rh_get_point_source_ref_keys( $post_id ) : array();
		$matched = array_values(
			array_filter(
				$keys,
				static function ( $key ) {
					return 0 === strpos( $key, 'vilnius_gis:88:' ) || 0 === strpos( $key, 'vaatc:dekui_current:' );
				}
			)
		);

		if ( empty( $matched ) ) {
			continue;
		}

		$points[] = array(
			'id'         => (int) $post_id,
			'title'      => get_the_title( $post_id ),
			'address'    => get_post_meta( $post_id, 'point_address', true ),
			'lat'        => get_post_meta( $post_id, 'point_lat', true ),
			'lng'        => get_post_meta( $post_id, 'point_lng', true ),
			'provenance' => $matched,
		);
	}

	usort(
		$points,
		static function ( $a, $b ) {
			return strcmp( $a['address'], $b['address'] );
		}
	);

	return $points;
}

function rh_find_caritas_exact_point_for_action_options() {
	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	$exact = array();
	$needle = 'M. K. Paco g. 4, Vilnius';

	foreach ( $ids as $post_id ) {
		$address = trim( (string) get_post_meta( $post_id, 'point_address', true ) );

		if ( mb_strtolower( $address, 'UTF-8' ) === mb_strtolower( $needle, 'UTF-8' ) ) {
			$exact[] = (int) $post_id;
		}
	}

	return $exact;
}

function rh_import_editorial_action_options( $dry_run = true ) {
	$seed = rh_read_editorial_action_options_seed();

	if ( is_wp_error( $seed ) ) {
		return $seed;
	}

	$dekui_points = rh_find_dekui_point_ids_for_action_options();

	if ( count( $dekui_points ) < 1 ) {
		return new WP_Error( 'rh_action_dekui_ambiguous', 'DĖK\'ui provenance not found; import stopped.' );
	}

	$caritas_points = rh_find_caritas_exact_point_for_action_options();
	$result = array(
		'dry_run' => (bool) $dry_run,
		'categories' => array( 'new' => 0, 'existing' => 0 ),
		'providers' => array( 'new' => 0, 'updated' => 0, 'existing' => 0 ),
		'options' => array( 'new' => 0, 'updated' => 0, 'existing' => 0 ),
		'dekui_points' => $dekui_points,
		'caritas_exact_point_found' => ! empty( $caritas_points ),
		'caritas_point_ids' => $caritas_points,
		'errors' => array(),
	);

	foreach ( rh_get_item_category_config( 'ru' ) as $code => $category ) {
		$term = get_term_by( 'slug', rh_item_category_slug( $code ), 'rh_item_category' );

		if ( $term ) {
			$result['categories']['existing']++;
			continue;
		}

		$result['categories']['new']++;

		if ( ! $dry_run ) {
			$created = wp_insert_term( $category['label'], 'rh_item_category', array( 'slug' => rh_item_category_slug( $code ) ) );

			if ( ! is_wp_error( $created ) && ! empty( $created['term_id'] ) ) {
				update_term_meta( (int) $created['term_id'], 'rh_item_category_code', $code );
			}
		}
	}

	$provider_ids = array();

	foreach ( $seed['providers'] ?? array() as $provider ) {
		$key = sanitize_key( $provider['provider_key'] ?? '' );

		if ( '' === $key ) {
			continue;
		}

		$post_id = rh_get_provider_by_key( $key );
		$is_new = ! $post_id;

		if ( $is_new ) {
			$result['providers']['new']++;
		} else {
			$result['providers'][ $dry_run ? 'existing' : 'updated' ]++;
		}

		if ( ! $dry_run ) {
			if ( ! $post_id ) {
				$post_id = wp_insert_post(
					array(
						'post_type'   => 'rh_provider',
						'post_status' => 'publish',
						'post_title'  => sanitize_text_field( $provider['name'] ?? $key ),
					)
				);
			} else {
				wp_update_post(
					array(
						'ID'         => $post_id,
						'post_title' => sanitize_text_field( $provider['name'] ?? get_the_title( $post_id ) ),
					)
				);
			}

			foreach ( array( 'provider_key', 'provider_website_url', 'provider_country_code', 'provider_region_code', 'provider_active', 'provider_source_url', 'provider_checked_at', 'provider_verification_status' ) as $meta_key ) {
				$seed_key = str_replace( 'provider_', '', $meta_key );
				update_post_meta( $post_id, $meta_key, sanitize_textarea_field( (string) ( $provider[ $seed_key ] ?? $provider[ $meta_key ] ?? '' ) ) );
			}

			$summary = rh_normalize_provider_summary( $provider['summary'] ?? $provider['provider_summary'] ?? array() );

			if ( ! empty( $summary ) ) {
				update_post_meta( $post_id, 'provider_summary', rh_provider_summary_to_meta( $summary ) );
			}
		}

		$provider_ids[ $key ] = $post_id;
	}

	foreach ( $seed['options'] ?? array() as $option ) {
		$key = sanitize_key( $option['option_key'] ?? '' );

		if ( '' === $key ) {
			continue;
		}

		$provider_key = sanitize_key( $option['provider_key'] ?? '' );
		$point_ids = array_map( 'absint', (array) ( $option['point_ids'] ?? array() ) );

		if ( 'dekui-give-away-dropoff' === $key ) {
			$point_ids = wp_list_pluck( $dekui_points, 'id' );
		}

		if ( 'caritas-socialine-tarnyba-give-away-dropoff' === $key ) {
			$point_ids = $caritas_points;
		}

		$post_id = rh_get_action_option_by_key( $key );
		$is_new = ! $post_id;

		if ( $is_new ) {
			$result['options']['new']++;
		} else {
			$result['options'][ $dry_run ? 'existing' : 'updated' ]++;
		}

		if ( $dry_run ) {
			continue;
		}

		if ( ! $post_id ) {
			$post_id = wp_insert_post(
				array(
					'post_type'   => 'rh_action_option',
					'post_status' => 'publish',
					'post_title'  => sanitize_text_field( $option['title'] ?? $key ),
				)
			);
		} else {
			wp_update_post(
				array(
					'ID'         => $post_id,
					'post_title' => sanitize_text_field( $option['title'] ?? get_the_title( $post_id ) ),
				)
			);
		}

		$provider_id = $provider_ids[ $provider_key ] ?? rh_get_provider_by_key( $provider_key );
		update_post_meta( $post_id, 'option_key', $key );
		update_post_meta( $post_id, 'action', rh_normalize_action_code( $option['action'] ?? '' ) );
		update_post_meta( $post_id, 'mode', rh_normalize_action_mode_code( $option['mode'] ?? '' ) );
		update_post_meta( $post_id, 'provider_id', absint( $provider_id ) );
		rh_update_json_list_meta( $post_id, 'accepted_item_categories', array_map( 'rh_normalize_item_category_code', (array) ( $option['accepted_item_categories'] ?? array() ) ) );
		rh_update_json_list_meta( $post_id, 'point_ids', $point_ids );
		update_post_meta( $post_id, 'address_text', sanitize_text_field( $option['address_text'] ?? '' ) );
		update_post_meta( $post_id, 'option_url', esc_url_raw( $option['url'] ?? '' ) );
		update_post_meta( $post_id, 'source_url', esc_url_raw( $option['source_url'] ?? '' ) );
		update_post_meta( $post_id, 'checked_at', sanitize_text_field( $option['checked_at'] ?? '' ) );
		update_post_meta( $post_id, 'verification_status', sanitize_text_field( strtoupper( $option['verification_status'] ?? '' ) ) );
		update_post_meta( $post_id, 'active', ! empty( $option['active'] ) ? '1' : '0' );
		update_post_meta( $post_id, 'note', sanitize_textarea_field( $option['note'] ?? '' ) );
		rh_update_json_list_meta( $post_id, 'explicit_search_result_ids', array_map( 'absint', (array) ( $option['explicit_search_result_ids'] ?? array() ) ) );
		rh_update_json_list_meta( $post_id, 'excluded_search_result_ids', array_map( 'absint', (array) ( $option['excluded_search_result_ids'] ?? array() ) ) );
		wp_set_object_terms( $post_id, array_map( 'rh_item_category_slug', rh_action_option_meta_array( $post_id, 'accepted_item_categories', 'rh_normalize_item_category_code' ) ), 'rh_item_category', false );
	}

	return $result;
}

function rh_add_action_options_import_page() {
	add_submenu_page(
		'edit.php?post_type=rh_action_option',
		__( 'Редакционные варианты действий', 'recycle-helper' ),
		__( 'Импорт действий', 'recycle-helper' ),
		'manage_options',
		'rh-action-options-import',
		'rh_render_action_options_import_page'
	);
}
add_action( 'admin_menu', 'rh_add_action_options_import_page' );

function rh_render_action_options_import_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$dry_run = rh_import_editorial_action_options( true );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Редакционные варианты действий', 'recycle-helper' ); ?></h1>
		<p><?php echo esc_html( rh_editorial_action_options_seed_file_path() ); ?></p>
		<?php if ( is_wp_error( $dry_run ) ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( $dry_run->get_error_message() ); ?></p></div>
		<?php else : ?>
			<pre><?php echo esc_html( wp_json_encode( $dry_run, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) ); ?></pre>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="rh_import_editorial_action_options">
				<?php wp_nonce_field( 'rh_import_editorial_action_options' ); ?>
				<?php submit_button( __( 'Импортировать', 'recycle-helper' ) ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

function rh_handle_editorial_action_options_import() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Недостаточно прав.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_editorial_action_options' );

	$result = rh_import_editorial_action_options( false );
	$redirect = add_query_arg(
		array(
			'post_type' => 'rh_action_option',
			'page'      => 'rh-action-options-import',
			'imported'  => is_wp_error( $result ) ? '0' : '1',
		),
		admin_url( 'edit.php' )
	);

	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_rh_import_editorial_action_options', 'rh_handle_editorial_action_options_import' );
