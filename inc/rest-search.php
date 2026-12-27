<?php
/**
 * REST-эндпоинт /wp-json/recycle/v1/search
 *
 * Смысл существования этого файла: ключ Claude API живёт только здесь, на сервере.
 * Браузер шлёт запрос СЮДА (на свой же сайт), а уже отсюда PHP стучится в Anthropic —
 * так ключ никогда не появляется в исходном коде страницы.
 *
 * Сейчас это заглушка: возвращает тестовый ответ, чтобы фронтенд можно было
 * собирать и тестировать уже сейчас, не дожидаясь настоящей интеграции с API.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_register_search_route() {
	register_rest_route(
		'recycle/v1',
		'/search',
		array(
			'methods'             => 'POST',
			'callback'            => 'rh_handle_search_request',
			'permission_callback' => '__return_true', // публичный эндпоинт, без входа в аккаунт
		)
	);
}
add_action( 'rest_api_init', 'rh_register_search_route' );

function rh_search_normalize_text( $text ) {
	$text = wp_strip_all_tags( (string) $text );
	$text = str_replace( 'ё', 'е', $text );
	$text = function_exists( 'mb_strtolower' ) ? mb_strtolower( $text, 'UTF-8' ) : strtolower( $text );
	$text = preg_replace( '/[^\p{L}\p{N}]+/u', ' ', $text );
	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );

	return $text;
}

function rh_search_text_length( $text ) {
	return function_exists( 'mb_strlen' ) ? mb_strlen( $text, 'UTF-8' ) : strlen( $text );
}

function rh_search_text_slice( $text, $start, $length = null ) {
	if ( function_exists( 'mb_substr' ) ) {
		return null === $length ? mb_substr( $text, $start, null, 'UTF-8' ) : mb_substr( $text, $start, $length, 'UTF-8' );
	}

	return null === $length ? substr( $text, $start ) : substr( $text, $start, $length );
}

function rh_search_text_ends_with( $text, $ending ) {
	$ending_length = rh_search_text_length( $ending );

	if ( 0 === $ending_length || rh_search_text_length( $text ) <= $ending_length + 3 ) {
		return false;
	}

	return rh_search_text_slice( $text, -$ending_length ) === $ending;
}

function rh_search_stem_token( $token ) {
	$token   = rh_search_normalize_text( $token );
	$endings = array( 'иями', 'ями', 'ами', 'ого', 'ему', 'ыми', 'ими', 'ая', 'яя', 'ое', 'ее', 'ые', 'ие', 'ой', 'ей', 'ам', 'ям', 'ах', 'ях', 'ом', 'ем', 'ов', 'ев', 'а', 'я', 'ы', 'и', 'у', 'ю', 'е' );

	foreach ( $endings as $ending ) {
		if ( rh_search_text_ends_with( $token, $ending ) ) {
			return rh_search_text_slice( $token, 0, rh_search_text_length( $token ) - rh_search_text_length( $ending ) );
		}
	}

	return $token;
}

function rh_search_tokens( $normalized_text ) {
	$tokens = preg_split( '/\s+/u', $normalized_text );

	if ( ! is_array( $tokens ) ) {
		return array();
	}

	return array_values( array_filter( $tokens ) );
}

function rh_search_normalized_text_matches( $normalized_query, $normalized_term ) {
	if ( '' === $normalized_query || '' === $normalized_term ) {
		return false;
	}

	if ( $normalized_query === $normalized_term ) {
		return true;
	}

	if ( preg_match( '/(?:^|\s)' . preg_quote( $normalized_term, '/' ) . '(?:\s|$)/u', $normalized_query ) ) {
		return true;
	}

	$term_tokens = rh_search_tokens( $normalized_term );

	if ( 1 !== count( $term_tokens ) ) {
		return false;
	}

	$term_stem = rh_search_stem_token( $term_tokens[0] );

	foreach ( rh_search_tokens( $normalized_query ) as $query_token ) {
		if ( $term_stem === rh_search_stem_token( $query_token ) ) {
			return true;
		}
	}

	return false;
}

function rh_search_split_keywords( $keywords ) {
	$keywords = (string) $keywords;
	$items    = preg_split( '/[\r\n,]+/', $keywords );

	if ( ! is_array( $items ) ) {
		return array();
	}

	return array_filter( array_map( 'trim', $items ) );
}

function rh_search_get_post_terms( $post_id ) {
	$terms = array(
		get_the_title( $post_id ),
		get_post_field( 'post_name', $post_id ),
	);

	$keywords = get_post_meta( $post_id, 'search_keywords', true );

	foreach ( rh_search_split_keywords( $keywords ) as $keyword ) {
		$terms[] = $keyword;
	}

	return array_unique( array_filter( $terms ) );
}

function rh_search_find_exact_post_match( $query_text, $post_type, $allow_fuzzy = true ) {
	$normalized_query = rh_search_normalize_text( $query_text );

	if ( '' === $normalized_query ) {
		return null;
	}

	$posts = get_posts(
		array(
			'post_type'        => $post_type,
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'suppress_filters' => false,
		)
	);

	foreach ( $posts as $post ) {
		foreach ( rh_search_get_post_terms( $post->ID ) as $term ) {
			$normalized_term = rh_search_normalize_text( $term );
			$is_match        = $allow_fuzzy ? rh_search_normalized_text_matches( $normalized_query, $normalized_term ) : $normalized_query === $normalized_term;

			if ( $is_match ) {
				return $post;
			}
		}
	}

	return null;
}

function rh_search_find_site_page_match( $query_text ) {
	return rh_search_find_exact_post_match( $query_text, 'page', false );
}

function rh_search_redirect_response( $target, $url, $label = '' ) {
	return rest_ensure_response(
		array(
			'action'      => 'redirect',
			'target'      => $target,
			'redirectUrl' => esc_url_raw( $url ),
			'label'       => $label,
		)
	);
}

function rh_handle_search_request( WP_REST_Request $request ) {
	$query_text = sanitize_text_field( $request->get_param( 'query' ) );
	$mode       = sanitize_key( $request->get_param( 'mode' ) ); // text | photo | barcode

	if ( empty( $query_text ) && 'photo' !== $mode ) {
		return new WP_Error( 'rh_empty_query', __( 'Пустой запрос', 'recycle-helper' ), array( 'status' => 400 ) );
	}

	if ( 'text' === $mode ) {
		$site_page = rh_search_find_site_page_match( $query_text );

		if ( $site_page instanceof WP_Post ) {
			return rh_search_redirect_response( 'site_page', get_permalink( $site_page ), get_the_title( $site_page ) );
		}
	}

	$article_page = rh_search_find_exact_post_match( $query_text, 'material' );

	if ( $article_page instanceof WP_Post ) {
		return rh_search_redirect_response( 'article_page', get_permalink( $article_page ), get_the_title( $article_page ) );
	}

	$search_result = rh_search_find_exact_post_match( $query_text, 'search_result' );

	if ( $search_result instanceof WP_Post ) {
		return rh_search_redirect_response( 'search_result_template', get_permalink( $search_result ), get_the_title( $search_result ) );
	}

	$ai_result = function_exists( 'rh_ai_result_get_or_create' ) ? rh_ai_result_get_or_create( $query_text ? $query_text : __( 'предмет с фото', 'recycle-helper' ) ) : null;
	$item      = $ai_result['sourceQuery'] ?? ( $query_text ? $query_text : __( 'предмет с фото', 'recycle-helper' ) );

	return rest_ensure_response(
		array(
			'action'     => 'ai_result',
			'target'     => 'ai_result',
			'recognized' => true,
			'item'       => $item,
			'confidence' => 'high',
			'resultKey'  => $ai_result['normalizedKey'] ?? '',
			'cacheHit'   => (bool) ( $ai_result['cacheHit'] ?? false ),
		)
	);
}
