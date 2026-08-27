<?php
/**
 * Canonical internal item model.
 *
 * rh_item is the global "what is this object?" layer. Public SEO pages keep
 * language/jurisdiction-specific presentation and link back to this canonical item.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_item_post_type() {
	return 'rh_item';
}

function rh_normalize_item_code( $code ) {
	$code = sanitize_title( (string) $code );

	return str_replace( '-', '_', $code );
}

function rh_register_item_cpt() {
	register_post_type(
		rh_item_post_type(),
		array(
			'labels'              => array(
				'name'          => __( 'Canonical Items', 'recycle-helper' ),
				'singular_name' => __( 'Canonical Item', 'recycle-helper' ),
				'add_new_item'  => __( 'Добавить canonical item', 'recycle-helper' ),
				'edit_item'     => __( 'Редактировать canonical item', 'recycle-helper' ),
				'menu_name'     => __( 'Canonical Items', 'recycle-helper' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_rest'        => false,
			'query_var'           => false,
			'rewrite'             => false,
			'menu_icon'           => 'dashicons-tag',
			'supports'            => array( 'title', 'thumbnail' ),
		)
	);
}
add_action( 'init', 'rh_register_item_cpt', 10 );

function rh_register_item_meta() {
	register_post_meta(
		rh_item_post_type(),
		'item_code',
		array(
			'type'              => 'string',
			'single'            => true,
			'sanitize_callback' => 'rh_normalize_item_code',
			'show_in_rest'      => false,
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);

	register_post_meta(
		'search_result',
		'rh_item_id',
		array(
			'type'              => 'integer',
			'single'            => true,
			'sanitize_callback' => 'absint',
			'show_in_rest'      => false,
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);

	register_post_meta(
		rh_item_post_type(),
		'rh_item_allowed_actions',
		array(
			'type'              => 'string',
			'single'            => true,
			'sanitize_callback' => 'rh_sanitize_item_allowed_actions_meta',
			'show_in_rest'      => false,
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'rh_register_item_meta', 12 );

function rh_parse_item_allowed_action_codes( $value ) {
	if ( function_exists( 'rh_parse_code_list_meta' ) ) {
		return rh_parse_code_list_meta( $value, 'rh_normalize_action_code' );
	}

	if ( is_string( $value ) ) {
		$decoded = json_decode( $value, true );
		$value = is_array( $decoded ) ? $decoded : preg_split( '/[\s,]+/', $value );
	}

	$codes = array();

	foreach ( (array) $value as $code ) {
		$code = strtoupper( sanitize_key( (string) $code ) );
		$code = str_replace( '-', '_', $code );

		if ( '' !== $code ) {
			$codes[ $code ] = true;
		}
	}

	return array_keys( $codes );
}

function rh_sanitize_item_allowed_actions_meta( $value ) {
	$codes = rh_parse_item_allowed_action_codes( $value );

	return empty( $codes ) ? '' : wp_json_encode( $codes );
}

function rh_get_item_by_code( $item_code ) {
	$item_code = rh_normalize_item_code( $item_code );

	if ( '' === $item_code ) {
		return 0;
	}

	$posts = get_posts(
		array(
			'post_type'      => rh_item_post_type(),
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => 'item_code',
			'meta_value'     => $item_code,
		)
	);

	return $posts ? (int) $posts[0] : 0;
}

function rh_get_item_code( $item_id ) {
	$item_id = absint( $item_id );

	if ( ! $item_id || rh_item_post_type() !== get_post_type( $item_id ) ) {
		return '';
	}

	return rh_normalize_item_code( get_post_meta( $item_id, 'item_code', true ) );
}

function rh_get_item_category_codes_for_item( $item_id ) {
	$item_id = absint( $item_id );

	if ( ! $item_id || rh_item_post_type() !== get_post_type( $item_id ) ) {
		return array();
	}

	$terms = wp_get_object_terms( $item_id, 'rh_item_category' );
	$codes = array();

	if ( is_wp_error( $terms ) ) {
		return array();
	}

	foreach ( $terms as $term ) {
		$code = get_term_meta( $term->term_id, 'rh_item_category_code', true );
		$code = function_exists( 'rh_normalize_item_category_code' ) ? rh_normalize_item_category_code( $code ) : '';

		if ( '' !== $code ) {
			$codes[ $code ] = true;
		}
	}

	return array_keys( $codes );
}

function rh_set_item_category_codes_for_item( $item_id, $category_codes ) {
	$item_id = absint( $item_id );

	if ( ! $item_id || rh_item_post_type() !== get_post_type( $item_id ) || ! function_exists( 'rh_item_category_slug' ) ) {
		return false;
	}

	$category_codes = rh_parse_code_list_meta( $category_codes, 'rh_normalize_item_category_code' );
	$slugs = array_map( 'rh_item_category_slug', $category_codes );
	$result = wp_set_object_terms( $item_id, $slugs, 'rh_item_category', false );

	return ! is_wp_error( $result );
}

function rh_get_search_result_item_id( $search_result_id ) {
	$search_result_id = absint( $search_result_id );

	if ( ! $search_result_id || 'search_result' !== get_post_type( $search_result_id ) ) {
		return 0;
	}

	$item_id = absint( get_post_meta( $search_result_id, 'rh_item_id', true ) );

	return $item_id && rh_item_post_type() === get_post_type( $item_id ) ? $item_id : 0;
}

function rh_get_item_allowed_action_codes( $item_id ) {
	$item_id = absint( $item_id );

	if ( ! $item_id || rh_item_post_type() !== get_post_type( $item_id ) ) {
		return array();
	}

	return rh_parse_item_allowed_action_codes( get_post_meta( $item_id, 'rh_item_allowed_actions', true ) );
}

function rh_set_item_allowed_action_codes( $item_id, $action_codes ) {
	$item_id = absint( $item_id );

	if ( ! $item_id || rh_item_post_type() !== get_post_type( $item_id ) ) {
		return false;
	}

	$action_codes = rh_parse_item_allowed_action_codes( $action_codes );

	if ( empty( $action_codes ) ) {
		delete_post_meta( $item_id, 'rh_item_allowed_actions' );
		return true;
	}

	update_post_meta( $item_id, 'rh_item_allowed_actions', wp_json_encode( $action_codes ) );

	return true;
}

function rh_item_allows_action( $item_id, $action_code ) {
	$action_code = function_exists( 'rh_normalize_action_code' ) ? rh_normalize_action_code( $action_code ) : strtoupper( sanitize_key( (string) $action_code ) );

	if ( '' === $action_code ) {
		return false;
	}

	$allowed_actions = rh_get_item_allowed_action_codes( $item_id );

	return empty( $allowed_actions ) || in_array( $action_code, $allowed_actions, true );
}

function rh_get_search_result_effective_thumbnail_id( $search_result_id = 0 ) {
	$search_result_id = $search_result_id ? absint( $search_result_id ) : get_the_ID();

	if ( ! $search_result_id ) {
		return 0;
	}

	$own_thumbnail_id = get_post_thumbnail_id( $search_result_id );

	if ( $own_thumbnail_id ) {
		return (int) $own_thumbnail_id;
	}

	if ( 'search_result' !== get_post_type( $search_result_id ) ) {
		return 0;
	}

	$item_id = rh_get_search_result_item_id( $search_result_id );

	return $item_id ? (int) get_post_thumbnail_id( $item_id ) : 0;
}

function rh_get_search_result_effective_thumbnail_url( $search_result_id = 0, $size = 'large' ) {
	$thumbnail_id = rh_get_search_result_effective_thumbnail_id( $search_result_id );

	if ( ! $thumbnail_id ) {
		return '';
	}

	$url = wp_get_attachment_image_url( $thumbnail_id, $size );

	return $url ? $url : '';
}

function rh_get_search_result_for_item( $item_id, $jurisdiction = '' ) {
	global $wpdb;

	$item_id = absint( $item_id );

	if ( ! $item_id || rh_item_post_type() !== get_post_type( $item_id ) ) {
		return 0;
	}

	$posts = $wpdb->get_col(
		$wpdb->prepare(
			"
			SELECT p.ID
			FROM {$wpdb->posts} AS p
			INNER JOIN {$wpdb->postmeta} AS pm
				ON pm.post_id = p.ID
				AND pm.meta_key = 'rh_item_id'
				AND pm.meta_value = %s
			WHERE p.post_type = 'search_result'
				AND p.post_status <> 'auto-draft'
			ORDER BY CASE WHEN p.post_status = 'publish' THEN 0 ELSE 1 END, p.ID ASC
			",
			(string) $item_id
		)
	);
	$matched = array();

	foreach ( $posts as $post_id ) {
		if ( $jurisdiction && function_exists( 'rh_post_matches_jurisdiction' ) && ! rh_post_matches_jurisdiction( $post_id, $jurisdiction ) ) {
			continue;
		}

		$matched[] = (int) $post_id;
	}

	foreach ( $matched as $post_id ) {
		if ( 'publish' === get_post_status( $post_id ) ) {
			return $post_id;
		}
	}

	if ( ! empty( $matched ) ) {
		return (int) $matched[0];
	}

	return 0;
}

function rh_get_items_for_select() {
	$items = get_posts(
		array(
			'post_type'      => rh_item_post_type(),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	$out = array();

	foreach ( $items as $item ) {
		$code = rh_get_item_code( $item->ID );
		$out[ $item->ID ] = get_the_title( $item->ID ) . ( $code ? ' (' . $code . ')' : '' );
	}

	return $out;
}

function rh_register_item_metaboxes() {
	add_meta_box( 'rh_item_details', __( 'Canonical item', 'recycle-helper' ), 'rh_render_item_metabox', rh_item_post_type(), 'normal', 'high' );
	add_meta_box( 'rh_search_result_item', __( 'ITEM / Canonical item', 'recycle-helper' ), 'rh_render_search_result_item_metabox', 'search_result', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'rh_register_item_metaboxes' );

function rh_render_item_metabox( $post ) {
	wp_nonce_field( 'rh_save_item_meta', 'rh_item_meta_nonce' );

	$item_code = rh_get_item_code( $post->ID );
	$selected = rh_get_item_category_codes_for_item( $post->ID );
	$allowed_actions = rh_get_item_allowed_action_codes( $post->ID );
	$action_codes = function_exists( 'rh_get_action_codes' ) ? rh_get_action_codes() : array();
	?>
	<p>
		<label for="item_code"><strong>item_code</strong></label><br>
		<input class="widefat" id="item_code" name="item_code" value="<?php echo esc_attr( $item_code ); ?>">
	</p>
	<p><strong><?php esc_html_e( 'Глобальные категории предмета', 'recycle-helper' ); ?></strong></p>
	<?php foreach ( rh_get_item_category_config( 'ru' ) as $code => $category ) : ?>
		<?php if ( 'GENERAL_REUSABLE' === $code ) : ?>
			<?php continue; ?>
		<?php endif; ?>
		<label style="display:block;margin:4px 0;">
			<input type="checkbox" name="rh_item_category_codes[]" value="<?php echo esc_attr( $code ); ?>" <?php checked( in_array( $code, $selected, true ) ); ?>>
			<?php echo esc_html( $category['label'] ); ?>
		</label>
	<?php endforeach; ?>
	<p><strong><?php esc_html_e( 'Разрешённые действия для вещи', 'recycle-helper' ); ?></strong></p>
	<p class="description">
		<?php esc_html_e( 'Если ничего не выбрано, resolver использует старую fallback-логику по категориям. Если действия выбраны, category-level providers применяются только внутри этих action codes.', 'recycle-helper' ); ?>
	</p>
	<input type="hidden" name="rh_item_allowed_actions_present" value="1">
	<?php foreach ( $action_codes as $code => $label ) : ?>
		<label style="display:block;margin:4px 0;">
			<input type="checkbox" name="rh_item_allowed_actions[]" value="<?php echo esc_attr( $code ); ?>" <?php checked( in_array( $code, $allowed_actions, true ) ); ?>>
			<?php echo esc_html( $label . ' (' . $code . ')' ); ?>
		</label>
	<?php endforeach; ?>
	<?php
}

function rh_render_search_result_item_metabox( $post ) {
	wp_nonce_field( 'rh_save_search_result_item_meta', 'rh_search_result_item_meta_nonce' );

	$item_id = rh_get_search_result_item_id( $post->ID );
	$item_code = $item_id ? rh_get_item_code( $item_id ) : '';
	$item_categories = $item_id ? rh_get_item_category_codes_for_item( $item_id ) : array();
	$category_config = function_exists( 'rh_get_item_category_config' ) ? rh_get_item_category_config( 'ru' ) : array();
	$item_thumbnail_id = $item_id ? get_post_thumbnail_id( $item_id ) : 0;
	$own_thumbnail_id = get_post_thumbnail_id( $post->ID );
	?>
	<p class="description">
		<?php esc_html_e( 'Связывает эту локальную SEO-страницу с внутренним canonical item.', 'recycle-helper' ); ?>
	</p>
	<p>
		<label for="rh_item_id"><strong>rh_item</strong></label><br>
		<select class="widefat" id="rh_item_id" name="rh_item_id">
			<option value="0">—</option>
			<?php foreach ( rh_get_items_for_select() as $id => $label ) : ?>
				<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $item_id, (int) $id ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php if ( $item_id ) : ?>
		<p>
			<strong>item_code</strong><br>
			<code><?php echo esc_html( $item_code ? $item_code : '—' ); ?></code>
		</p>
		<p>
			<strong><?php esc_html_e( 'Canonical categories', 'recycle-helper' ); ?></strong><br>
			<?php if ( $item_categories ) : ?>
				<?php foreach ( $item_categories as $category_code ) : ?>
					<?php $category_label = $category_config[ $category_code ]['label'] ?? $category_code; ?>
					<span style="display:inline-block;margin:2px 4px 2px 0;padding:2px 6px;border:1px solid #dcdcde;border-radius:3px;background:#f6f7f7;">
						<?php echo esc_html( $category_label . ' (' . $category_code . ')' ); ?>
					</span>
				<?php endforeach; ?>
			<?php else : ?>
				<span class="description"><?php esc_html_e( 'Категории у canonical item не заданы.', 'recycle-helper' ); ?></span>
			<?php endif; ?>
		</p>
		<p>
			<strong><?php esc_html_e( 'Featured image', 'recycle-helper' ); ?></strong><br>
			<?php if ( $own_thumbnail_id ) : ?>
				<span><?php esc_html_e( 'У этой search_result страницы задано собственное изображение; оно переопределяет rh_item.', 'recycle-helper' ); ?></span>
			<?php elseif ( $item_thumbnail_id ) : ?>
				<span><?php esc_html_e( 'Изображение наследуется от rh_item. Задавайте изображение здесь только для переопределения.', 'recycle-helper' ); ?></span>
			<?php else : ?>
				<span class="description"><?php esc_html_e( 'Изображение вещи лучше задать один раз на rh_item. Эта search_result страница пока использует общий fallback.', 'recycle-helper' ); ?></span>
			<?php endif; ?>
		</p>
	<?php else : ?>
		<p class="description">
			<?php esc_html_e( 'После выбора rh_item здесь появятся item_code и canonical categories.', 'recycle-helper' ); ?>
		</p>
	<?php endif; ?>
	<?php
}

function rh_save_item_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || rh_item_post_type() !== get_post_type( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['rh_item_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rh_item_meta_nonce'] ) ), 'rh_save_item_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	update_post_meta( $post_id, 'item_code', rh_normalize_item_code( $_POST['item_code'] ?? '' ) );
	rh_set_item_category_codes_for_item( $post_id, $_POST['rh_item_category_codes'] ?? array() );

	if ( isset( $_POST['rh_item_allowed_actions_present'] ) ) {
		rh_set_item_allowed_action_codes( $post_id, $_POST['rh_item_allowed_actions'] ?? array() );
	}
}
add_action( 'save_post_' . 'rh_item', 'rh_save_item_meta' );

function rh_save_search_result_item_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || 'search_result' !== get_post_type( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['rh_search_result_item_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rh_search_result_item_meta_nonce'] ) ), 'rh_save_search_result_item_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	update_post_meta( $post_id, 'rh_item_id', absint( $_POST['rh_item_id'] ?? 0 ) );
}
add_action( 'save_post_search_result', 'rh_save_search_result_item_meta' );

function rh_ensure_canonical_item( $item_code, $title, $category_codes = array() ) {
	$item_code = rh_normalize_item_code( $item_code );

	if ( '' === $item_code ) {
		return 0;
	}

	$item_id = rh_get_item_by_code( $item_code );

	if ( ! $item_id ) {
		$item_id = wp_insert_post(
			array(
				'post_type'   => rh_item_post_type(),
				'post_status' => 'publish',
				'post_title'  => sanitize_text_field( $title ),
				'post_name'   => $item_code,
			),
			true
		);

		if ( is_wp_error( $item_id ) ) {
			return 0;
		}
	}

	update_post_meta( $item_id, 'item_code', $item_code );

	if ( $category_codes ) {
		rh_set_item_category_codes_for_item( $item_id, $category_codes );
	}

	return (int) $item_id;
}

function rh_find_search_result_by_slug( $slug ) {
	$posts = get_posts(
		array(
			'post_type'      => 'search_result',
			'post_status'    => 'any',
			'name'           => sanitize_title( $slug ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	return $posts ? (int) $posts[0] : 0;
}

function rh_migrate_pilot_canonical_items() {
	$migration_version = 1;

	if ( (int) get_option( 'rh_canonical_item_migration_version', 0 ) >= $migration_version ) {
		return;
	}

	if ( function_exists( 'rh_ensure_item_category_terms' ) ) {
		rh_ensure_item_category_terms();
	}

	$pilots = array(
		array(
			'item_code'          => 'book',
			'title'              => 'Book',
			'category_codes'     => array( 'BOOKS' ),
			'search_result_slug' => 'book',
		),
		array(
			'item_code'          => 'microwave',
			'title'              => 'Microwave',
			'category_codes'     => array( 'ELECTRONICS' ),
			'search_result_slug' => 'microwave',
		),
	);

	foreach ( $pilots as $pilot ) {
		$item_id = rh_ensure_canonical_item( $pilot['item_code'], $pilot['title'], $pilot['category_codes'] );
		$search_result_id = rh_find_search_result_by_slug( $pilot['search_result_slug'] );

		if ( $item_id && $search_result_id ) {
			update_post_meta( $search_result_id, 'rh_item_id', $item_id );
		}
	}

	update_option( 'rh_canonical_item_migration_version', $migration_version, false );
}
add_action( 'init', 'rh_migrate_pilot_canonical_items', 60 );

function rh_migrate_light_bulb_item_defaults() {
	$migration_version = 1;

	if ( (int) get_option( 'rh_light_bulb_item_defaults_migration_version', 0 ) >= $migration_version ) {
		return;
	}

	$light_bulb_id = rh_get_item_by_code( 'light_bulb' );

	if ( $light_bulb_id ) {
		rh_set_item_allowed_action_codes( $light_bulb_id, array( 'RECYCLE' ) );

		$search_result_id = function_exists( 'rh_get_search_result_for_item' ) ? rh_get_search_result_for_item( $light_bulb_id, 'vilnius' ) : 0;
		$search_thumbnail_id = $search_result_id ? get_post_thumbnail_id( $search_result_id ) : 0;

		if ( $search_thumbnail_id && ! get_post_thumbnail_id( $light_bulb_id ) ) {
			set_post_thumbnail( $light_bulb_id, $search_thumbnail_id );
		}

		if ( $search_result_id && $search_thumbnail_id && (int) get_post_thumbnail_id( $light_bulb_id ) === (int) $search_thumbnail_id ) {
			delete_post_thumbnail( $search_result_id );
		}
	}

	update_option( 'rh_light_bulb_item_defaults_migration_version', $migration_version, false );
}
add_action( 'init', 'rh_migrate_light_bulb_item_defaults', 80 );
