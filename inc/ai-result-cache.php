<?php
/**
 * Cached AI Result State data.
 *
 * This file keeps the storage shape stable while the real Vertex AI call is not wired yet.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RH_AI_RESULT_SCHEMA_VERSION', 1 );
define( 'RH_AI_RESULT_PROMPT_VERSION', 'mock-v3' );
define( 'RH_AI_RESULT_CACHE_TTL', 120 * DAY_IN_SECONDS );

function rh_ai_result_normalize_key( $query ) {
	$normalized = function_exists( 'rh_search_normalize_text' ) ? rh_search_normalize_text( $query ) : sanitize_title( $query );

	if ( '' === $normalized ) {
		return '';
	}

	if ( function_exists( 'rh_search_tokens' ) && function_exists( 'rh_search_stem_token' ) ) {
		$tokens = array_map( 'rh_search_stem_token', rh_search_tokens( $normalized ) );
		$tokens = array_values( array_filter( array_unique( $tokens ) ) );

		if ( $tokens ) {
			return implode( ' ', $tokens );
		}
	}

	return $normalized;
}

function rh_ai_result_transient_key( $normalized_key ) {
	return 'rh_ai_result_' . md5( $normalized_key );
}

function rh_ai_result_cache_index() {
	$index = get_option( 'rh_ai_result_cache_index', array() );

	return is_array( $index ) ? $index : array();
}

function rh_ai_result_update_cache_index( $normalized_key, $transient_key ) {
	$index                    = rh_ai_result_cache_index();
	$index[ $normalized_key ] = array(
		'transientKey' => $transient_key,
		'updatedAt'    => current_time( 'mysql' ),
	);

	update_option( 'rh_ai_result_cache_index', $index, false );
}

function rh_ai_result_delete_cache( $normalized_key ) {
	$normalized_key = rh_ai_result_normalize_key( $normalized_key );

	if ( '' === $normalized_key ) {
		return false;
	}

	delete_transient( rh_ai_result_transient_key( $normalized_key ) );

	$index = rh_ai_result_cache_index();
	unset( $index[ $normalized_key ] );
	update_option( 'rh_ai_result_cache_index', $index, false );

	return true;
}

function rh_ai_result_infer_category_key( $query ) {
	$normalized = function_exists( 'rh_search_normalize_text' ) ? rh_search_normalize_text( $query ) : sanitize_title( $query );
	$tokens     = function_exists( 'rh_search_tokens' ) ? rh_search_tokens( $normalized ) : array_filter( explode( ' ', $normalized ) );
	$stems      = function_exists( 'rh_search_stem_token' ) ? array_map( 'rh_search_stem_token', $tokens ) : $tokens;
	$rules      = array(
		'hazardous'          => array( 'краск', 'хим', 'ртут', 'градусник', 'лекар', 'аэрозол' ),
		'electronics'        => array( 'электр', 'кабел', 'заряд', 'телефон', 'ламп', 'провод' ),
		'deposit'            => array( 'депозит', 'бутыл', 'банк', 'тар' ),
		'plastic'            => array( 'пластик', 'пакет', 'пленк', 'упаковк' ),
		'paper'              => array( 'бумаг', 'картон', 'газет', 'коробк' ),
		'glass'              => array( 'стекл', 'баночк' ),
		'textile'            => array( 'одежд', 'ткан', 'обув', 'текстил' ),
		'food-waste'         => array( 'ед', 'пищ', 'органик', 'овощ', 'фрукт' ),
		'cooking-oil'        => array( 'масл', 'фритюр' ),
		'construction-waste' => array( 'строй', 'бетон', 'плитк', 'ремонт' ),
	);

	foreach ( $rules as $category_key => $needles ) {
		foreach ( $needles as $needle ) {
			foreach ( $stems as $stem ) {
				if ( $stem === $needle || 0 === strpos( $stem, $needle ) ) {
					return $category_key;
				}
			}
		}
	}

	return 'bulky';
}

function rh_ai_result_category_label( $category_key ) {
	$categories = function_exists( 'rh_get_default_material_categories' ) ? rh_get_default_material_categories() : array();

	return $categories[ $category_key ] ?? __( 'Material', 'recycle-helper' );
}

function rh_ai_result_mock_response( $query, $normalized_key ) {
	$category_key = rh_ai_result_infer_category_key( $query );

	return array(
		'schemaVersion' => RH_AI_RESULT_SCHEMA_VERSION,
		'promptVersion' => RH_AI_RESULT_PROMPT_VERSION,
		'normalizedKey' => $normalized_key,
		'sourceQuery'   => (string) $query,
		'category'      => array(
			'key'   => $category_key,
			'label' => rh_ai_result_category_label( $category_key ),
		),
		'warningText'   => __( '🤖 AI answer, not checked by a person. Check the rules of the collection point before you go.', 'recycle-helper' ),
		'options'       => array(
			array(
				'type'          => 'primary',
				'dropoffMethod' => 'site',
				'dropoffLabel'  => __( 'Site', 'recycle-helper' ),
				'badge'         => __( 'Recommended', 'recycle-helper' ),
				'title'         => __( 'Collection point or specialized site', 'recycle-helper' ),
				'text'          => __( 'Choose a point that accepts this type of item and check its conditions before you go.', 'recycle-helper' ),
			),
			array(
				'type'          => 'secondary',
				'dropoffMethod' => 'network',
				'dropoffLabel'  => __( 'Separate network of points', 'recycle-helper' ),
				'badge'         => __( 'Also suitable', 'recycle-helper' ),
				'title'         => __( 'Specialized collection network', 'recycle-helper' ),
				'text'          => __( 'If the item does not go in ordinary containers, look for dedicated collection points for this category.', 'recycle-helper' ),
			),
		),
		'generatedAt'   => current_time( 'mysql' ),
	);
}

function rh_ai_result_get_or_create( $query ) {
	$normalized_key = rh_ai_result_normalize_key( $query );

	if ( '' === $normalized_key ) {
		return null;
	}

	$transient_key = rh_ai_result_transient_key( $normalized_key );
	$cached        = get_transient( $transient_key );

	if (
		is_array( $cached )
		&& (int) ( $cached['schemaVersion'] ?? 0 ) === RH_AI_RESULT_SCHEMA_VERSION
		&& ( $cached['promptVersion'] ?? '' ) === RH_AI_RESULT_PROMPT_VERSION
	) {
		$cached['cacheHit'] = true;
		return $cached;
	}

	$result             = rh_ai_result_mock_response( $query, $normalized_key );
	$result['cacheHit'] = false;

	set_transient( $transient_key, $result, RH_AI_RESULT_CACHE_TTL );
	rh_ai_result_update_cache_index( $normalized_key, $transient_key );

	return $result;
}

function rh_ai_result_get_category_term_ids( $category_key ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'material_category',
			'hide_empty' => false,
		)
	);

	if ( is_wp_error( $terms ) ) {
		return array();
	}

	$term_ids = array();

	foreach ( $terms as $term ) {
		$term_key = function_exists( 'rh_get_material_category_key' ) ? rh_get_material_category_key( $term ) : $term->slug;

		if ( $category_key === $term_key ) {
			$term_ids[] = (int) $term->term_id;
		}
	}

	return $term_ids;
}

function rh_ai_result_get_read_also_posts( $category_key ) {
	$term_ids = rh_ai_result_get_category_term_ids( $category_key );

	if ( ! $term_ids ) {
		return array();
	}

	$article_links = get_posts(
		array(
			'post_type'        => 'material',
			'post_status'      => 'publish',
			'posts_per_page'   => 1,
			'suppress_filters' => false,
			'tax_query'        => array(
				array(
					'taxonomy' => 'material_category',
					'field'    => 'term_id',
					'terms'    => $term_ids,
				),
			),
		)
	);

	$template_links = get_posts(
		array(
			'post_type'        => 'search_result',
			'post_status'      => 'publish',
			'posts_per_page'   => 2,
			'suppress_filters' => false,
			'tax_query'        => array(
				array(
					'taxonomy' => 'material_category',
					'field'    => 'term_id',
					'terms'    => $term_ids,
				),
			),
		)
	);

	return array_merge( $article_links, $template_links );
}

function rh_register_ai_result_cache_routes() {
	register_rest_route(
		'recycle/v1',
		'/ai-result-cache/reset',
		array(
			'methods'             => 'POST',
			'callback'            => 'rh_handle_ai_result_cache_reset',
			'permission_callback' => static function () {
				return current_user_can( 'manage_options' );
			},
		)
	);
}
add_action( 'rest_api_init', 'rh_register_ai_result_cache_routes' );

function rh_handle_ai_result_cache_reset( WP_REST_Request $request ) {
	$key = sanitize_text_field( $request->get_param( 'key' ) );

	if ( ! rh_ai_result_delete_cache( $key ) ) {
		return new WP_Error( 'rh_ai_cache_empty_key', __( 'Cache key is missing', 'recycle-helper' ), array( 'status' => 400 ) );
	}

	return rest_ensure_response(
		array(
			'deleted' => true,
			'key'     => rh_ai_result_normalize_key( $key ),
		)
	);
}
