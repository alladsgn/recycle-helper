<?php
/**
 * Minimal jurisdiction layer for market-specific data.
 *
 * Jurisdiction is intentionally separate from language: /ru/, /lt/, /en/ and
 * /uk/ continue to describe UI language, while this taxonomy describes where a
 * point, provider, action option, or local SEO page applies.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_jurisdiction_taxonomy() {
	return 'rh_jurisdiction';
}

function rh_get_jurisdiction_object_types() {
	return array( 'rh_point', 'rh_provider', 'rh_action_option', 'search_result', 'rh_local_rule_set' );
}

function rh_register_jurisdiction_taxonomy() {
	register_taxonomy(
		rh_jurisdiction_taxonomy(),
		rh_get_jurisdiction_object_types(),
		array(
			'labels'       => array(
				'name'          => __( 'Jurisdictions', 'recycle-helper' ),
				'singular_name' => __( 'Jurisdiction', 'recycle-helper' ),
				'search_items'  => __( 'Search jurisdictions', 'recycle-helper' ),
				'all_items'     => __( 'All jurisdictions', 'recycle-helper' ),
				'parent_item'   => __( 'Parent jurisdiction', 'recycle-helper' ),
				'edit_item'     => __( 'Edit jurisdiction', 'recycle-helper' ),
				'add_new_item'  => __( 'Add jurisdiction', 'recycle-helper' ),
				'menu_name'     => __( 'Jurisdictions', 'recycle-helper' ),
			),
			'public'            => false,
			'publicly_queryable'=> false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'rh_register_jurisdiction_taxonomy', 8 );

function rh_get_default_jurisdiction_tree() {
	return array(
		'lithuania' => array(
			'name' => 'Lithuania',
			'meta' => array(
				'rh_jurisdiction_level' => 'country',
				'rh_country_code'       => 'LT',
			),
			'children' => array(
				'vilnius' => array(
					'name' => 'Vilnius',
					'meta' => array(
						'rh_jurisdiction_level' => 'city',
						'rh_country_code'       => 'LT',
						'rh_region_key'         => 'vilnius',
					),
				),
			),
		),
	);
}

function rh_ensure_default_jurisdiction_terms() {
	static $ensured = false;

	if ( $ensured ) {
		return;
	}

	foreach ( rh_get_default_jurisdiction_tree() as $country_slug => $country ) {
		$country_term_id = rh_ensure_jurisdiction_term( $country['name'], $country_slug, 0, $country['meta'] ?? array() );

		foreach ( $country['children'] ?? array() as $child_slug => $child ) {
			rh_ensure_jurisdiction_term( $child['name'], $child_slug, $country_term_id, $child['meta'] ?? array() );
		}
	}

	$ensured = true;
}
add_action( 'init', 'rh_ensure_default_jurisdiction_terms', 20 );

function rh_ensure_jurisdiction_term( $name, $slug, $parent_id = 0, $meta = array() ) {
	$taxonomy = rh_jurisdiction_taxonomy();
	$slug     = sanitize_title( $slug );
	$term     = get_term_by( 'slug', $slug, $taxonomy );

	if ( ! $term ) {
		$created = wp_insert_term(
			sanitize_text_field( $name ),
			$taxonomy,
			array(
				'slug'   => $slug,
				'parent' => absint( $parent_id ),
			)
		);

		if ( is_wp_error( $created ) || empty( $created['term_id'] ) ) {
			return 0;
		}

		$term_id = (int) $created['term_id'];
	} else {
		$term_id = (int) $term->term_id;

		if ( absint( $parent_id ) !== (int) $term->parent ) {
			wp_update_term( $term_id, $taxonomy, array( 'parent' => absint( $parent_id ) ) );
		}
	}

	foreach ( $meta as $meta_key => $meta_value ) {
		update_term_meta( $term_id, sanitize_key( $meta_key ), sanitize_text_field( (string) $meta_value ) );
	}

	return $term_id;
}

function rh_get_current_jurisdiction_slug() {
	return sanitize_key( rh_get_region_value( 'region_key', 'vilnius' ) );
}

function rh_normalize_jurisdiction_slug( $slug = '', $fallback = '' ) {
	$slug     = sanitize_title( (string) $slug );
	$fallback = sanitize_title( (string) ( $fallback ?: rh_get_current_jurisdiction_slug() ) );

	if ( '' === $slug || 'all' === $slug ) {
		return $fallback;
	}

	$term = get_term_by( 'slug', $slug, rh_jurisdiction_taxonomy() );

	return $term ? $slug : $fallback;
}

function rh_assign_post_to_jurisdiction( $post_id, $jurisdiction_slug = '' ) {
	$post_id = absint( $post_id );

	if ( ! $post_id || ! in_array( get_post_type( $post_id ), rh_get_jurisdiction_object_types(), true ) ) {
		return false;
	}

	rh_ensure_default_jurisdiction_terms();

	$jurisdiction_slug = rh_normalize_jurisdiction_slug( $jurisdiction_slug );
	$term = get_term_by( 'slug', $jurisdiction_slug, rh_jurisdiction_taxonomy() );

	if ( ! $term ) {
		return false;
	}

	$result = wp_set_object_terms( $post_id, array( (int) $term->term_id ), rh_jurisdiction_taxonomy(), false );

	return ! is_wp_error( $result );
}

function rh_sync_point_jurisdiction_from_region_meta( $meta_id, $post_id, $meta_key ) {
	if ( 'point_region_key' !== (string) $meta_key || 'rh_point' !== get_post_type( $post_id ) ) {
		return;
	}

	$region_key = get_post_meta( (int) $post_id, 'point_region_key', true );
	rh_assign_post_to_jurisdiction( (int) $post_id, $region_key );
}
add_action( 'added_post_meta', 'rh_sync_point_jurisdiction_from_region_meta', 10, 3 );
add_action( 'updated_post_meta', 'rh_sync_point_jurisdiction_from_region_meta', 10, 3 );

function rh_migrate_default_jurisdiction_terms() {
	$migration_version = 1;

	if ( (int) get_option( 'rh_jurisdiction_migration_version', 0 ) >= $migration_version ) {
		return;
	}

	rh_ensure_default_jurisdiction_terms();

	$vilnius = get_term_by( 'slug', 'vilnius', rh_jurisdiction_taxonomy() );

	if ( ! $vilnius || empty( $vilnius->term_taxonomy_id ) ) {
		return;
	}

	rh_bulk_assign_vilnius_jurisdiction( (int) $vilnius->term_taxonomy_id );
	wp_update_term_count_now( array( (int) $vilnius->term_taxonomy_id ), rh_jurisdiction_taxonomy() );

	update_option( 'rh_jurisdiction_migration_version', $migration_version, false );
	if ( function_exists( 'rh_clear_map_points_cache' ) ) {
		rh_clear_map_points_cache();
	}
}
add_action( 'init', 'rh_migrate_default_jurisdiction_terms', 40 );

function rh_bulk_assign_vilnius_jurisdiction( $term_taxonomy_id ) {
	global $wpdb;

	$term_taxonomy_id = absint( $term_taxonomy_id );

	if ( ! $term_taxonomy_id ) {
		return;
	}

	$taxonomy = rh_jurisdiction_taxonomy();
	$post_types = array( 'rh_provider', 'rh_action_option', 'search_result' );
	$post_type_placeholders = implode( ', ', array_fill( 0, count( $post_types ), '%s' ) );

	$wpdb->query(
		$wpdb->prepare(
			"
			INSERT IGNORE INTO {$wpdb->term_relationships} (object_id, term_taxonomy_id, term_order)
			SELECT p.ID, %d, 0
			FROM {$wpdb->posts} AS p
			LEFT JOIN {$wpdb->term_relationships} AS tr_existing
				ON tr_existing.object_id = p.ID
			LEFT JOIN {$wpdb->term_taxonomy} AS tt_existing
				ON tt_existing.term_taxonomy_id = tr_existing.term_taxonomy_id
				AND tt_existing.taxonomy = %s
			WHERE p.post_type IN ( {$post_type_placeholders} )
				AND p.post_status <> 'auto-draft'
				AND tt_existing.term_taxonomy_id IS NULL
			",
			array_merge( array( $term_taxonomy_id, $taxonomy ), $post_types )
		)
	);

	$wpdb->query(
		$wpdb->prepare(
			"
			INSERT IGNORE INTO {$wpdb->term_relationships} (object_id, term_taxonomy_id, term_order)
			SELECT p.ID, %d, 0
			FROM {$wpdb->posts} AS p
			LEFT JOIN {$wpdb->postmeta} AS region_meta
				ON region_meta.post_id = p.ID
				AND region_meta.meta_key = 'point_region_key'
			LEFT JOIN {$wpdb->term_relationships} AS tr_existing
				ON tr_existing.object_id = p.ID
			LEFT JOIN {$wpdb->term_taxonomy} AS tt_existing
				ON tt_existing.term_taxonomy_id = tr_existing.term_taxonomy_id
				AND tt_existing.taxonomy = %s
			WHERE p.post_type = 'rh_point'
				AND p.post_status <> 'auto-draft'
				AND (
					region_meta.meta_id IS NULL
					OR region_meta.meta_value = ''
					OR region_meta.meta_value = 'vilnius'
				)
				AND tt_existing.term_taxonomy_id IS NULL
			",
			$term_taxonomy_id,
			$taxonomy
		)
	);
}

function rh_post_matches_jurisdiction( $post_id, $jurisdiction_slug = '' ) {
	$post_id = absint( $post_id );
	$slug    = rh_normalize_jurisdiction_slug( $jurisdiction_slug );

	if ( ! $post_id ) {
		return false;
	}

	if ( has_term( $slug, rh_jurisdiction_taxonomy(), $post_id ) ) {
		return true;
	}

	$region_key = get_post_meta( $post_id, 'point_region_key', true );

	return '' === trim( (string) $region_key ) || sanitize_key( $region_key ) === $slug;
}
