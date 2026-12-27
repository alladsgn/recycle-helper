<?php
/**
 * The "material" post type is the "Article" template from Figma (Plastic, Paper, Glass, Batteries...).
 * Standard Posts are deliberately not used, so materials never mix with a blog or news
 * if one is added later.
 *
 * The "material_category" taxonomy holds the categories of the "Where to dispose?" page.
 * The archive (archive-material.php) replaces a separate hub page:
 * a new article with a category appears in the list by itself, with no manual editing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_register_material_cpt() {

	$labels = array(
		'name'          => __( 'Materials', 'recycle-helper' ),
		'singular_name' => __( 'Material', 'recycle-helper' ),
		'add_new_item'  => __( 'Add material', 'recycle-helper' ),
		'edit_item'     => __( 'Edit material', 'recycle-helper' ),
		'all_items'     => __( 'All materials', 'recycle-helper' ),
		'search_items'  => __( 'Search materials', 'recycle-helper' ),
		'menu_name'     => __( 'Materials', 'recycle-helper' ),
	);

	register_post_type(
		'material',
		array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => true, // archive-material.php is the "Where to dispose?" hub
			'show_in_rest' => true, // needed by Gutenberg and the REST API (search and AI read data from here)
			'menu_icon'    => 'dashicons-recycle',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'rewrite'      => array( 'slug' => 'materials' ), // URLs like /materials/plastic/
		)
	);
}
add_action( 'init', 'rh_register_material_cpt' );

function rh_register_material_taxonomy() {

	$labels = array(
		'name'          => __( 'Editorial categories / related materials', 'recycle-helper' ),
		'singular_name' => __( 'Content category', 'recycle-helper' ),
		'all_items'     => __( 'All content categories', 'recycle-helper' ),
	);

	register_taxonomy(
		'material_category',
		array( 'material', 'search_result' ),
		array(
			'labels'       => $labels,
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'material-category' ),
		)
	);
}
add_action( 'init', 'rh_register_material_taxonomy' );

function rh_register_material_category_meta() {
	register_term_meta(
		'material_category',
		'_rh_material_category_key',
		array(
			'type'              => 'string',
			'single'            => true,
			'sanitize_callback' => 'sanitize_key',
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'rh_register_material_category_meta' );

/**
 * Material categories are now a filter on the single "Where to dispose?" page,
 * not separate public duplicate pages.
 */
function rh_redirect_material_category_archives() {
	if ( ! is_tax( 'material_category' ) ) {
		return;
	}

	$term = get_queried_object();

	if ( ! $term instanceof WP_Term ) {
		return;
	}

	$category_key = rh_get_material_category_key( $term );
	$redirect_url = $category_key ? add_query_arg( 'category', $category_key, get_post_type_archive_link( 'material' ) ) : get_post_type_archive_link( 'material' );

	wp_safe_redirect( $redirect_url, 301 );
	exit;
}
add_action( 'template_redirect', 'rh_redirect_material_category_archives' );

/**
 * Default set of categories for the single "Where to dispose?" page.
 */
function rh_get_default_material_categories() {
	return array(
		'plastic'            => __( 'Plastic', 'recycle-helper' ),
		'metal'              => __( 'Metal', 'recycle-helper' ),
		'paper'              => __( 'Paper and cardboard', 'recycle-helper' ),
		'glass'              => __( 'Glass', 'recycle-helper' ),
		'food-waste'         => __( 'Food waste', 'recycle-helper' ),
		'deposit'            => __( 'Deposit', 'recycle-helper' ),
		'hazardous'          => __( 'Hazardous waste', 'recycle-helper' ),
		'electronics'        => __( 'Electronics and appliances', 'recycle-helper' ),
		'textile'            => __( 'Textiles', 'recycle-helper' ),
		'bulky'              => __( 'Bulky items', 'recycle-helper' ),
		'cooking-oil'        => __( 'Cooking oil', 'recycle-helper' ),
		'construction-waste' => __( 'Construction waste', 'recycle-helper' ),
	);
}

/**
 * One list of drop-off methods for ACF, the catalog filter and the cards.
 */
function rh_get_material_dropoff_methods() {
	return array(
		'machine'        => __( 'Machine', 'recycle-helper' ),
		'store-pharmacy' => __( 'Shop/pharmacy', 'recycle-helper' ),
		'site'           => __( 'Site', 'recycle-helper' ),
		'network'        => __( 'Separate network of points', 'recycle-helper' ),
	);
}

/**
 * Returns the stable internal category key, shared by all languages.
 */
function rh_get_material_category_key( $term ) {
	if ( is_numeric( $term ) ) {
		$term = get_term( (int) $term, 'material_category' );
	}

	if ( ! $term instanceof WP_Term ) {
		return '';
	}

	$default_categories = rh_get_default_material_categories();
	$key                = get_term_meta( $term->term_id, '_rh_material_category_key', true );

	if ( isset( $default_categories[ $key ] ) ) {
		return $key;
	}

	if ( isset( $default_categories[ $term->slug ] ) ) {
		return $term->slug;
	}

	if ( function_exists( 'pll_get_term_translations' ) ) {
		$translations = pll_get_term_translations( $term->term_id );

		if ( is_array( $translations ) ) {
			foreach ( $translations as $translation_id ) {
				$translation_key = get_term_meta( (int) $translation_id, '_rh_material_category_key', true );

				if ( isset( $default_categories[ $translation_key ] ) ) {
					return $translation_key;
				}
			}
		}
	}

	return '';
}

/**
 * Adds missing categories and updates the names of existing slugs.
 */
function rh_sync_default_material_categories() {
	foreach ( rh_get_default_material_categories() as $slug => $name ) {
		$term = term_exists( $slug, 'material_category' );

		if ( ! $term ) {
			$created_term = wp_insert_term( $name, 'material_category', array( 'slug' => $slug ) );

			if ( ! is_wp_error( $created_term ) && ! empty( $created_term['term_id'] ) ) {
				update_term_meta( (int) $created_term['term_id'], '_rh_material_category_key', $slug );
			}

			continue;
		}

		$term_id       = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
		$existing_term = get_term( $term_id, 'material_category' );

		update_term_meta( $term_id, '_rh_material_category_key', $slug );

		if ( $existing_term instanceof WP_Term && $existing_term->name !== $name ) {
			wp_update_term( $term_id, 'material_category', array( 'name' => $name ) );
		}
	}
}

/**
 * Removes only known old manual terms. Unknown new terms are left alone:
 * they may be translations created by the multilingual plugin.
 */
function rh_delete_legacy_material_categories() {
	$legacy_slugs = array(
		'%d0%b1%d1%83%d1%82%d1%8b%d0%bb%d0%ba%d0%b8',
		'%d0%bf%d0%bb%d0%b0%d1%81%d1%82%d0%b8%d0%ba',
	);
	$terms        = get_terms(
		array(
			'taxonomy'   => 'material_category',
			'hide_empty' => false,
			'slug'       => $legacy_slugs,
		)
	);

	if ( is_wp_error( $terms ) ) {
		return;
	}

	foreach ( $terms as $term ) {
		if ( $term->count > 0 ) {
			continue;
		}

		wp_delete_term( $term->term_id, 'material_category' );
	}
}

function rh_create_default_material_categories() {
	rh_sync_default_material_categories();
}
add_action( 'after_switch_theme', 'rh_create_default_material_categories' );

/**
 * On an already active theme, syncs the new list once without reactivation.
 */
function rh_migrate_default_material_categories() {
	$migration_version = 4;

	if ( (int) get_option( 'rh_material_category_migration_version', 0 ) >= $migration_version ) {
		return;
	}

	rh_sync_default_material_categories();
	rh_delete_legacy_material_categories();
	update_option( 'rh_material_category_migration_version', $migration_version );
}
add_action( 'init', 'rh_migrate_default_material_categories', 20 );

/**
 * Returns categories in product order, not alphabetically.
 */
function rh_get_material_category_terms() {
	$args = array(
		'taxonomy'   => 'material_category',
		'hide_empty' => false,
	);
	$terms = get_terms( $args );

	// The categories exist in WordPress only in Russian. On /lt/ and /en/ Polylang hides them,
	// so the category chips and filters disappeared: take them from all languages instead.
	if ( ! is_wp_error( $terms ) && empty( $terms ) ) {
		$terms = get_terms( $args + array( 'lang' => '' ) );
	}

	if ( is_wp_error( $terms ) ) {
		return $terms;
	}

	$default_labels = rh_get_default_material_categories();
	$default_order  = array_flip( array_keys( $default_labels ) );
	$current_lang   = function_exists( 'rh_get_current_language_slug' ) ? rh_get_current_language_slug() : 'ru';
	$seen_keys      = array();
	$terms          = array_values(
		array_filter(
			$terms,
			static function ( $term ) use ( $default_order, &$seen_keys ) {
				$key = rh_get_material_category_key( $term );

				if ( ! isset( $default_order[ $key ] ) || isset( $seen_keys[ $key ] ) ) {
					return false;
				}

				$seen_keys[ $key ] = true;

				return true;
			}
		)
	);

	// Names are stored in Russian: outside the Russian version show the theme's translated name.
	if ( 'ru' !== $current_lang ) {
		foreach ( $terms as $i => $term ) {
			$key = rh_get_material_category_key( $term );

			if ( isset( $default_labels[ $key ] ) ) {
				$terms[ $i ]       = clone $term;
				$terms[ $i ]->name = $default_labels[ $key ];
			}
		}
	}

	usort(
		$terms,
		static function ( $a, $b ) use ( $default_order ) {
			$a_key   = rh_get_material_category_key( $a );
			$b_key   = rh_get_material_category_key( $b );
			$a_order = $default_order[ $a_key ] ?? PHP_INT_MAX;
			$b_order = $default_order[ $b_key ] ?? PHP_INT_MAX;

			if ( $a_order === $b_order ) {
				return strcasecmp( $a->name, $b->name );
			}

			return $a_order <=> $b_order;
		}
	);

	return $terms;
}

/**
 * Turns Cyrillic material slugs into Latin ones, so URLs do not become %d0...
 */
function rh_latinize_slug( $text ) {
	$text = rawurldecode( $text );

	$map = array(
		'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e',
		'ж' => 'zh', 'з' => 'z', 'и' => 'i', 'й' => 'j', 'к' => 'k', 'л' => 'l', 'м' => 'm',
		'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u',
		'ф' => 'f', 'х' => 'h', 'ц' => 'c', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'shch',
		'ы' => 'y', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya', 'ь' => '', 'ъ' => '',
		'А' => 'a', 'Б' => 'b', 'В' => 'v', 'Г' => 'g', 'Д' => 'd', 'Е' => 'e', 'Ё' => 'e',
		'Ж' => 'zh', 'З' => 'z', 'И' => 'i', 'Й' => 'j', 'К' => 'k', 'Л' => 'l', 'М' => 'm',
		'Н' => 'n', 'О' => 'o', 'П' => 'p', 'Р' => 'r', 'С' => 's', 'Т' => 't', 'У' => 'u',
		'Ф' => 'f', 'Х' => 'h', 'Ц' => 'c', 'Ч' => 'ch', 'Ш' => 'sh', 'Щ' => 'shch',
		'Ы' => 'y', 'Э' => 'e', 'Ю' => 'yu', 'Я' => 'ya', 'Ь' => '', 'Ъ' => '',
	);

	$text = strtr( $text, $map );
	$text = strtolower( $text );
	$text = preg_replace( '/[^a-z0-9]+/', '-', $text );
	$text = trim( $text, '-' );

	return $text ? substr( $text, 0, 80 ) : 'material';
}

/**
 * After the URL structure changed, refreshes rewrite rules once and updates existing
 * materials with Cyrillic slugs. Manual Latin slugs are left as they are.
 */
function rh_migrate_material_urls() {
	$migration_version = 1;

	if ( (int) get_option( 'rh_material_url_migration_version', 0 ) >= $migration_version ) {
		return;
	}

	$materials = get_posts(
		array(
			'post_type'      => 'material',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);

	foreach ( $materials as $material_id ) {
		$current_slug = get_post_field( 'post_name', $material_id );

		if ( ! preg_match( '/%|[^\x00-\x7F]/', $current_slug ) ) {
			continue;
		}

		$base_slug = rh_latinize_slug( get_the_title( $material_id ) );
		$new_slug  = wp_unique_post_slug( $base_slug, $material_id, get_post_status( $material_id ), 'material', 0 );

		wp_update_post(
			array(
				'ID'        => $material_id,
				'post_name' => $new_slug,
			)
		);
	}

	flush_rewrite_rules( false );
	update_option( 'rh_material_url_migration_version', $migration_version );
}
add_action( 'init', 'rh_migrate_material_urls', 20 );

/**
 * Suggests a Latin slug right away for new materials with a Russian title.
 * An editor's manual Latin slug is never changed.
 */
function rh_normalize_material_insert_slug( $data, $postarr ) {
	$normalized_post_types = array( 'material', 'search_result' );

	if ( ! in_array( $data['post_type'] ?? '', $normalized_post_types, true ) ) {
		return $data;
	}

	$current_slug = $data['post_name'] ?? '';

	if ( $current_slug && ! preg_match( '/%|[^\x00-\x7F]/', $current_slug ) ) {
		return $data;
	}

	$source = $current_slug ? $current_slug : ( $data['post_title'] ?? '' );

	if ( $source ) {
		$data['post_name'] = rh_latinize_slug( $source );
	}

	return $data;
}
add_filter( 'wp_insert_post_data', 'rh_normalize_material_insert_slug', 10, 2 );
