<?php
/**
 * Shared local disposal rules for canonical item + jurisdiction.
 *
 * These posts are internal facts. Public search_result posts keep language,
 * SEO and editorial content, while this layer owns local disposal routes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_local_rule_set_post_type() {
	return 'rh_local_rule_set';
}

function rh_register_local_rule_set_cpt() {
	register_post_type(
		rh_local_rule_set_post_type(),
		array(
			'labels'              => array(
				'name'          => __( 'Local Rule Sets', 'recycle-helper' ),
				'singular_name' => __( 'Local Rule Set', 'recycle-helper' ),
				'add_new_item'  => __( 'Add local rule set', 'recycle-helper' ),
				'edit_item'     => __( 'Edit local rule set', 'recycle-helper' ),
				'menu_name'     => __( 'Local Rule Sets', 'recycle-helper' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_rest'        => false,
			'query_var'           => false,
			'rewrite'             => false,
			'menu_icon'           => 'dashicons-clipboard',
			'supports'            => array( 'title' ),
		)
	);
}
add_action( 'init', 'rh_register_local_rule_set_cpt', 10 );

function rh_register_local_rule_set_meta() {
	register_post_meta(
		rh_local_rule_set_post_type(),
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
		rh_local_rule_set_post_type(),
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
add_action( 'init', 'rh_register_local_rule_set_meta', 12 );

function rh_get_local_rule_set_jurisdiction_slugs( $rule_set_id ) {
	$taxonomy = function_exists( 'rh_jurisdiction_taxonomy' ) ? rh_jurisdiction_taxonomy() : 'rh_jurisdiction';
	$terms = wp_get_post_terms( absint( $rule_set_id ), $taxonomy, array( 'fields' => 'slugs' ) );

	if ( is_wp_error( $terms ) ) {
		return array();
	}

	return array_values( array_filter( array_map( 'sanitize_title', $terms ) ) );
}

function rh_get_local_rule_set_ids_for_item_jurisdiction( $item_id, $jurisdiction = '' ) {
	$item_id = absint( $item_id );
	$jurisdiction = function_exists( 'rh_normalize_jurisdiction_slug' )
		? rh_normalize_jurisdiction_slug( $jurisdiction )
		: sanitize_title( (string) $jurisdiction );

	if ( ! $item_id || '' === $jurisdiction ) {
		return array();
	}

	$posts = get_posts(
		array(
			'post_type'      => rh_local_rule_set_post_type(),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'orderby'        => 'ID',
			'order'          => 'ASC',
			'meta_key'       => 'rh_item_id',
			'meta_value'     => (string) $item_id,
		)
	);
	$matched = array();

	foreach ( $posts as $post_id ) {
		if ( in_array( $jurisdiction, rh_get_local_rule_set_jurisdiction_slugs( $post_id ), true ) ) {
			$matched[] = (int) $post_id;
		}
	}

	return $matched;
}

function rh_get_local_rule_set_for_item_jurisdiction( $item_id, $jurisdiction = '' ) {
	$ids = rh_get_local_rule_set_ids_for_item_jurisdiction( $item_id, $jurisdiction );

	return $ids ? (int) $ids[0] : 0;
}

function rh_get_local_rule_set_for_search_result( $search_result_id, $jurisdiction = '' ) {
	$search_result_id = absint( $search_result_id );

	if ( ! $search_result_id || 'search_result' !== get_post_type( $search_result_id ) || ! function_exists( 'rh_get_search_result_item_id' ) ) {
		return 0;
	}

	$item_id = rh_get_search_result_item_id( $search_result_id );

	if ( ! $item_id ) {
		return 0;
	}

	if ( '' === trim( (string) $jurisdiction ) ) {
		$jurisdictions = function_exists( 'rh_get_search_result_admin_jurisdiction_slugs' )
			? rh_get_search_result_admin_jurisdiction_slugs( $search_result_id )
			: array();
		$jurisdiction = $jurisdictions[0] ?? '';
	}

	return rh_get_local_rule_set_for_item_jurisdiction( $item_id, $jurisdiction );
}

function rh_get_local_rule_set_disposal_routes( $rule_set_id = 0 ) {
	$rule_set_id = absint( $rule_set_id );

	if ( ! $rule_set_id || rh_local_rule_set_post_type() !== get_post_type( $rule_set_id ) ) {
		return array();
	}

	$raw = get_post_meta( $rule_set_id, 'disposal_routes', true );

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

function rh_update_local_rule_set_disposal_routes( $rule_set_id, $routes ) {
	$rule_set_id = absint( $rule_set_id );

	if ( ! $rule_set_id || rh_local_rule_set_post_type() !== get_post_type( $rule_set_id ) ) {
		return false;
	}

	$encoded = rh_sanitize_search_result_disposal_routes_meta( $routes );

	if ( '' === $encoded ) {
		delete_post_meta( $rule_set_id, 'disposal_routes' );
		return true;
	}

	update_post_meta( $rule_set_id, 'disposal_routes', $encoded );

	return true;
}

function rh_local_rule_set_title( $item_id, $jurisdiction = '' ) {
	$item_code = ( $item_id && function_exists( 'rh_get_item_code' ) ) ? rh_get_item_code( $item_id ) : '';
	$item_title = $item_id ? get_the_title( $item_id ) : '';
	$jurisdiction = function_exists( 'rh_normalize_jurisdiction_slug' )
		? rh_normalize_jurisdiction_slug( $jurisdiction )
		: sanitize_title( (string) $jurisdiction );

	return trim( sprintf( '%s%s / %s', $item_title, $item_code ? ' (' . $item_code . ')' : '', $jurisdiction ) );
}

function rh_ensure_local_rule_set( $item_id, $jurisdiction = '', $routes = array() ) {
	$item_id = absint( $item_id );
	$jurisdiction = function_exists( 'rh_normalize_jurisdiction_slug' )
		? rh_normalize_jurisdiction_slug( $jurisdiction )
		: sanitize_title( (string) $jurisdiction );

	if ( ! $item_id || '' === $jurisdiction ) {
		return 0;
	}

	$existing = rh_get_local_rule_set_for_item_jurisdiction( $item_id, $jurisdiction );

	if ( $existing ) {
		if ( ! empty( $routes ) ) {
			rh_update_local_rule_set_disposal_routes( $existing, $routes );
		}

		return $existing;
	}

	$rule_set_id = wp_insert_post(
		array(
			'post_type'   => rh_local_rule_set_post_type(),
			'post_status' => 'publish',
			'post_title'  => rh_local_rule_set_title( $item_id, $jurisdiction ),
		),
		true
	);

	if ( is_wp_error( $rule_set_id ) || ! $rule_set_id ) {
		return 0;
	}

	update_post_meta( $rule_set_id, 'rh_item_id', $item_id );

	if ( function_exists( 'rh_assign_post_to_jurisdiction' ) ) {
		rh_assign_post_to_jurisdiction( $rule_set_id, $jurisdiction );
	}

	if ( ! empty( $routes ) ) {
		rh_update_local_rule_set_disposal_routes( $rule_set_id, $routes );
	}

	return (int) $rule_set_id;
}

function rh_get_local_rule_set_route_lookup( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'search_result_id' => 0,
			'item_id'          => 0,
			'jurisdiction'     => '',
		)
	);

	$post_id = absint( $args['search_result_id'] );
	$item_id = absint( $args['item_id'] );
	$jurisdiction = (string) $args['jurisdiction'];

	if ( ! $item_id && $post_id && function_exists( 'rh_get_search_result_item_id' ) ) {
		$item_id = rh_get_search_result_item_id( $post_id );
	}

	if ( '' === trim( $jurisdiction ) && $post_id && function_exists( 'rh_get_search_result_admin_jurisdiction_slugs' ) ) {
		$jurisdictions = rh_get_search_result_admin_jurisdiction_slugs( $post_id );
		$jurisdiction = $jurisdictions[0] ?? '';
	}

	$jurisdiction = function_exists( 'rh_normalize_jurisdiction_slug' )
		? rh_normalize_jurisdiction_slug( $jurisdiction )
		: sanitize_title( $jurisdiction );

	$rule_set_id = $item_id ? rh_get_local_rule_set_for_item_jurisdiction( $item_id, $jurisdiction ) : 0;

	if ( $rule_set_id ) {
		$routes = rh_get_local_rule_set_disposal_routes( $rule_set_id );

		return array(
			'source'       => 'shared_local_rule_set',
			'rule_set_id'  => $rule_set_id,
			'item_id'      => $item_id,
			'jurisdiction' => $jurisdiction,
			'routes'       => $routes,
		);
	}

	$legacy_routes = ( $post_id && function_exists( 'rh_get_search_result_disposal_routes' ) )
		? rh_get_search_result_disposal_routes( $post_id )
		: array();

	return array(
		'source'       => $legacy_routes ? 'legacy_search_result' : 'none',
		'rule_set_id'  => $rule_set_id,
		'item_id'      => $item_id,
		'jurisdiction' => $jurisdiction,
		'routes'       => $legacy_routes,
	);
}

function rh_save_local_rule_set_routes_for_search_result( $search_result_id, $routes ) {
	$search_result_id = absint( $search_result_id );

	if ( ! $search_result_id || 'search_result' !== get_post_type( $search_result_id ) || ! function_exists( 'rh_get_search_result_item_id' ) ) {
		return 0;
	}

	$item_id = rh_get_search_result_item_id( $search_result_id );
	$jurisdictions = function_exists( 'rh_get_search_result_admin_jurisdiction_slugs' )
		? rh_get_search_result_admin_jurisdiction_slugs( $search_result_id )
		: array();
	$jurisdiction = $jurisdictions[0] ?? '';

	if ( ! $item_id || '' === $jurisdiction ) {
		return 0;
	}

	$rule_set_id = rh_get_local_rule_set_for_item_jurisdiction( $item_id, $jurisdiction );

	if ( empty( $routes ) && ! $rule_set_id ) {
		return 0;
	}

	if ( ! $rule_set_id ) {
		$rule_set_id = rh_ensure_local_rule_set( $item_id, $jurisdiction );
	}

	if ( ! $rule_set_id ) {
		return 0;
	}

	rh_update_local_rule_set_disposal_routes( $rule_set_id, $routes );

	return $rule_set_id;
}

function rh_register_local_rule_set_metaboxes() {
	add_meta_box( 'rh_local_rule_set_details', __( 'ITEM + Jurisdiction', 'recycle-helper' ), 'rh_render_local_rule_set_details_metabox', rh_local_rule_set_post_type(), 'side', 'high' );
	add_meta_box( 'rh_local_rule_set_disposal_routes', __( 'LOCAL RULES / What to do with the item', 'recycle-helper' ), 'rh_render_local_rule_set_routes_metabox', rh_local_rule_set_post_type(), 'normal', 'high' );
}
add_action( 'add_meta_boxes_' . 'rh_local_rule_set', 'rh_register_local_rule_set_metaboxes' );

function rh_hide_local_rule_set_jurisdiction_taxonomy_metabox() {
	$taxonomy = function_exists( 'rh_jurisdiction_taxonomy' ) ? rh_jurisdiction_taxonomy() : 'rh_jurisdiction';

	remove_meta_box( $taxonomy . 'div', rh_local_rule_set_post_type(), 'side' );
	remove_meta_box( 'tagsdiv-' . $taxonomy, rh_local_rule_set_post_type(), 'side' );
}
add_action( 'add_meta_boxes_' . 'rh_local_rule_set', 'rh_hide_local_rule_set_jurisdiction_taxonomy_metabox', 20 );

function rh_hide_local_rule_set_jurisdiction_block_editor_panel() {
	global $post;

	if ( ! $post || rh_local_rule_set_post_type() !== get_post_type( $post ) ) {
		return;
	}

	$taxonomy = function_exists( 'rh_jurisdiction_taxonomy' ) ? rh_jurisdiction_taxonomy() : 'rh_jurisdiction';
	$script = 'wp.domReady(function(){if(wp.data&&wp.data.dispatch("core/edit-post")){wp.data.dispatch("core/edit-post").removeEditorPanel("taxonomy-panel-' . esc_js( $taxonomy ) . '");}});';

	wp_add_inline_script( 'wp-edit-post', $script );
}
add_action( 'enqueue_block_editor_assets', 'rh_hide_local_rule_set_jurisdiction_block_editor_panel' );

function rh_get_local_rule_set_jurisdiction_terms_for_admin() {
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

function rh_render_local_rule_set_jurisdiction_term_radios( $terms, $selected_slug = '', $parent = 0, $depth = 0 ) {
	foreach ( $terms as $term ) {
		if ( (int) $term->parent !== (int) $parent ) {
			continue;
		}

		$indent = str_repeat( '&nbsp;&nbsp;&nbsp;', absint( $depth ) );
		?>
		<label style="display:block;margin:4px 0;">
			<?php echo wp_kses_post( $indent ); ?>
			<input type="radio" name="rh_local_rule_set_jurisdiction_slug" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( $selected_slug, $term->slug ); ?>>
			<?php echo esc_html( $term->name . ' (' . $term->slug . ')' ); ?>
		</label>
		<?php
		rh_render_local_rule_set_jurisdiction_term_radios( $terms, $selected_slug, (int) $term->term_id, $depth + 1 );
	}
}

function rh_render_local_rule_set_details_metabox( $post ) {
	wp_nonce_field( 'rh_save_local_rule_set_meta', 'rh_local_rule_set_meta_nonce' );

	$item_id = absint( get_post_meta( $post->ID, 'rh_item_id', true ) );
	$jurisdictions = rh_get_local_rule_set_jurisdiction_slugs( $post->ID );
	$selected_jurisdiction = $jurisdictions[0] ?? '';
	$terms = rh_get_local_rule_set_jurisdiction_terms_for_admin();
	?>
	<p class="description">
		<?php esc_html_e( 'One record stores the actual local rules for one rh_item + jurisdiction pair. Language and SEO are not involved here.', 'recycle-helper' ); ?>
	</p>
	<p>
		<label for="rh_item_id"><strong>rh_item</strong></label><br>
		<select class="widefat" id="rh_item_id" name="rh_item_id">
			<option value="0">—</option>
			<?php if ( function_exists( 'rh_get_items_for_select' ) ) : ?>
				<?php foreach ( rh_get_items_for_select() as $id => $label ) : ?>
					<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $item_id, (int) $id ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			<?php endif; ?>
		</select>
	</p>
	<div style="margin:1em 0;">
		<strong><?php esc_html_e( 'Jurisdiction', 'recycle-helper' ); ?></strong><br>
		<?php if ( $terms ) : ?>
			<?php rh_render_local_rule_set_jurisdiction_term_radios( $terms, $selected_jurisdiction ); ?>
		<?php else : ?>
			<code><?php echo esc_html( $jurisdictions ? implode( ', ', $jurisdictions ) : '—' ); ?></code>
			<p class="description"><?php esc_html_e( 'No jurisdiction terms are available.', 'recycle-helper' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

function rh_render_local_rule_set_routes_metabox( $post ) {
	wp_nonce_field( 'rh_save_local_rule_set_routes', 'rh_local_rule_set_routes_nonce' );

	$routes = rh_get_local_rule_set_disposal_routes( $post->ID );
	?>
	<style>
		.rh-disposal-route-admin-row { margin: 0 0 16px; padding: 12px; border: 1px solid #dcdcde; background: #fff; }
		.rh-disposal-route-admin-row p { margin: 0 0 12px; }
	</style>
	<p class="description">
		<?php esc_html_e( 'These rules are shared by all language versions of search_result pages linked to the same rh_item and jurisdiction.', 'recycle-helper' ); ?>
	</p>
	<div data-disposal-routes-list>
		<?php
		foreach ( $routes as $index => $route ) {
			rh_render_search_result_disposal_route_row( $index, $route );
		}
		?>
	</div>
	<p>
		<button type="button" class="button button-secondary" data-add-disposal-route><?php esc_html_e( 'Add route', 'recycle-helper' ); ?></button>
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

function rh_save_local_rule_set_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || rh_local_rule_set_post_type() !== get_post_type( $post_id ) ) {
		return;
	}

	if ( isset( $_POST['rh_local_rule_set_meta_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rh_local_rule_set_meta_nonce'] ) ), 'rh_save_local_rule_set_meta' ) && current_user_can( 'edit_post', $post_id ) ) {
		update_post_meta( $post_id, 'rh_item_id', absint( $_POST['rh_item_id'] ?? 0 ) );

		$jurisdiction_slug = sanitize_title( wp_unslash( $_POST['rh_local_rule_set_jurisdiction_slug'] ?? '' ) );
		if ( '' !== $jurisdiction_slug && function_exists( 'rh_assign_post_to_jurisdiction' ) ) {
			rh_assign_post_to_jurisdiction( $post_id, $jurisdiction_slug );
		}
	}

	if ( isset( $_POST['rh_local_rule_set_routes_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rh_local_rule_set_routes_nonce'] ) ), 'rh_save_local_rule_set_routes' ) && current_user_can( 'edit_post', $post_id ) ) {
		$route_warnings = array();
		$routes = function_exists( 'rh_parse_search_result_disposal_routes_admin_submission' )
			? rh_parse_search_result_disposal_routes_admin_submission( $_POST['rh_disposal_routes'] ?? array(), $route_warnings )
			: array();

		if ( ! empty( $route_warnings ) && function_exists( 'rh_set_disposal_route_admin_warnings' ) ) {
			rh_set_disposal_route_admin_warnings( $post_id, $route_warnings );

			if ( empty( $routes ) ) {
				return;
			}
		}

		rh_update_local_rule_set_disposal_routes( $post_id, $routes );
	}
}
add_action( 'save_post_' . 'rh_local_rule_set', 'rh_save_local_rule_set_meta' );

function rh_migrate_pilot_local_rule_sets() {
	$migration_version = 1;

	if ( (int) get_option( 'rh_local_rule_set_migration_version', 0 ) >= $migration_version ) {
		return;
	}

	if ( ! function_exists( 'rh_get_item_by_code' ) || ! function_exists( 'rh_find_search_result_by_slug' ) || ! function_exists( 'rh_get_search_result_disposal_routes' ) ) {
		return;
	}

	$pilots = array(
		array(
			'item_code'          => 'book',
			'search_result_slug' => 'book',
			'jurisdiction'       => 'vilnius',
		),
		array(
			'item_code'          => 'microwave',
			'search_result_slug' => 'microwave',
			'jurisdiction'       => 'vilnius',
		),
	);

	foreach ( $pilots as $pilot ) {
		$item_id = rh_get_item_by_code( $pilot['item_code'] );
		$search_result_id = rh_find_search_result_by_slug( $pilot['search_result_slug'] );

		if ( ! $item_id || ! $search_result_id ) {
			continue;
		}

		$routes = rh_get_search_result_disposal_routes( $search_result_id );

		if ( empty( $routes ) ) {
			continue;
		}

		rh_ensure_local_rule_set( $item_id, $pilot['jurisdiction'], $routes );
	}

	update_option( 'rh_local_rule_set_migration_version', $migration_version, false );
}
add_action( 'init', 'rh_migrate_pilot_local_rule_sets', 70 );
