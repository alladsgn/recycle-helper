<?php
/**
 * Lithuanian and English interface translations.
 *
 * Theme strings are written in Russian and passed through gettext with the
 * 'recycle-helper' text domain. On /lt/ and /en/ pages this filter replaces
 * them with the text from languages/lt.php or languages/en.php.
 * Admin screens keep the original text.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_translation_map( $lang ) {
	static $maps = array();

	if ( ! in_array( $lang, array( 'lt', 'en' ), true ) ) {
		return array();
	}

	if ( ! isset( $maps[ $lang ] ) ) {
		$file           = RH_THEME_DIR . '/languages/' . $lang . '.php';
		$maps[ $lang ] = is_readable( $file ) ? (array) require $file : array();
	}

	return $maps[ $lang ];
}

function rh_lt_translations() {
	return rh_translation_map( 'lt' );
}

// Interface language for theme strings: 'lt' or 'en', or '' to keep the Russian source text.
function rh_interface_language() {
	static $cached = null;

	if ( null !== $cached ) {
		return $cached;
	}

	if ( is_admin() && ! wp_doing_ajax() ) {
		return '';
	}

	$lang = function_exists( 'rh_get_current_language_slug' ) ? rh_get_current_language_slug() : '';
	$lang = in_array( $lang, array( 'lt', 'en' ), true ) ? $lang : '';

	// The language is final once the main query is parsed; cache from then on.
	if ( did_action( 'parse_query' ) ) {
		$cached = $lang;
	}

	return $lang;
}

function rh_is_lithuanian_request() {
	return 'lt' === rh_interface_language();
}

function rh_translate_interface_text( $translation, $text, $domain ) {
	if ( 'recycle-helper' !== $domain ) {
		return $translation;
	}

	$lang = rh_interface_language();

	if ( '' === $lang ) {
		return $translation;
	}

	$map = rh_translation_map( $lang );

	return isset( $map[ $text ] ) ? $map[ $text ] : $translation;
}
add_filter( 'gettext', 'rh_translate_interface_text', 10, 3 );

function rh_translate_interface_text_with_context( $translation, $text, $context, $domain ) {
	return rh_translate_interface_text( $translation, $text, $domain );
}
add_filter( 'gettext_with_context', 'rh_translate_interface_text_with_context', 10, 4 );

// Page titles stored in WordPress in Russian ("О проекте", "Контакты"…) on /lt/ and /en/ pages.
function rh_translate_page_title( $title, $post_id = 0 ) {
	$lang = rh_interface_language();

	if ( '' === $lang || ! is_string( $title ) ) {
		return $title;
	}

	if ( $post_id && 'page' !== get_post_type( $post_id ) ) {
		return $title;
	}

	$map = rh_translation_map( $lang );

	return isset( $map[ $title ] ) ? $map[ $title ] : $title;
}
add_filter( 'the_title', 'rh_translate_page_title', 10, 2 );
add_filter( 'single_post_title', 'rh_translate_page_title', 10, 1 );

/**
 * Keep the materials catalogue ("Куда выбросить?") inside the visitor's language.
 * WordPress builds this link without the language prefix, so on /lt/ and /en/
 * pages menu items pointed to the Russian catalogue.
 */
function rh_localize_material_archive_link( $link, $post_type ) {
	if ( 'material' !== $post_type || ( is_admin() && ! wp_doing_ajax() ) || ! function_exists( 'rh_localized_url' ) ) {
		return $link;
	}

	return rh_localized_url( '/materials/' );
}
add_filter( 'post_type_archive_link', 'rh_localize_material_archive_link', 999, 2 );

/**
 * Pages that exist only in Russian (contacts, legal, container colours, bottle deposit, about, FAQ).
 * Without a Lithuanian or English copy, /lt/contacts/ ends in a 404 and WordPress redirects the visitor
 * to the Russian page. Here /lt/… and /en/… open the same page while keeping the visitor's language
 * in the address and in the interface. A real translation made in Polylang wins when it exists.
 */
function rh_language_page_slugs() {
	return array( 'contacts', 'legal', 'container-colors', 'bottle-deposit', 'about', 'faq' );
}

function rh_register_language_page_rules() {
	$slugs = implode( '|', array_map( 'preg_quote', rh_language_page_slugs() ) );
	add_rewrite_rule( '^(lt|en|uk)/(' . $slugs . ')/?$', 'index.php?rh_language_page=$matches[2]', 'top' );
	add_rewrite_rule( '^(lt|en|uk)/materials/?$', 'index.php?post_type=material&rh_language_page=materials', 'top' );
}
add_action( 'init', 'rh_register_language_page_rules' );

function rh_flush_language_page_rules() {
	if ( (int) get_option( 'rh_language_page_rewrite_version', 0 ) >= 2 ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'rh_language_page_rewrite_version', 2 );
}
add_action( 'init', 'rh_flush_language_page_rules', 31 );

function rh_language_page_query_var( $vars ) {
	$vars[] = 'rh_language_page';

	return $vars;
}
add_filter( 'query_vars', 'rh_language_page_query_var' );

function rh_is_language_page_request( $set = null ) {
	static $active = false;

	if ( null !== $set ) {
		$active = (bool) $set;
	}

	return $active;
}

function rh_route_language_page( $query_vars ) {
	if ( empty( $query_vars['rh_language_page'] ) ) {
		return $query_vars;
	}

	$slug = sanitize_title( $query_vars['rh_language_page'] );

	// The catalogue ("Куда выбросить?"): open it in place, without a jump to the Russian address.
	if ( 'materials' === $slug ) {
		rh_is_language_page_request( true );
		unset( $query_vars['rh_language_page'] );

		return $query_vars;
	}

	if ( ! in_array( $slug, rh_language_page_slugs(), true ) ) {
		return $query_vars;
	}

	global $wpdb;

	$page_ids = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_name = %s AND post_type = 'page' AND post_status = 'publish' ORDER BY ID ASC",
			$slug
		)
	);

	if ( empty( $page_ids ) ) {
		return $query_vars;
	}

	$page_id = (int) $page_ids[0];
	$lang    = rh_get_current_language_slug();

	if ( function_exists( 'pll_get_post' ) ) {
		$translated = (int) pll_get_post( $page_id, $lang );

		if ( $translated ) {
			$page_id = $translated;
		}
	}

	rh_is_language_page_request( true );

	return array( 'page_id' => $page_id );
}
add_filter( 'request', 'rh_route_language_page' );

// Stay on /lt/… or /en/…: neither WordPress nor Polylang may send the visitor to the Russian address.
function rh_keep_language_page_url( $redirect_url ) {
	return rh_is_language_page_request() ? false : $redirect_url;
}
add_filter( 'redirect_canonical', 'rh_keep_language_page_url', 20 );
add_filter( 'pll_check_canonical_url', 'rh_keep_language_page_url', 20 );

/**
 * Language switcher: stay on the same page in the other language
 * (/lt/contacts/ → /en/contacts/), instead of jumping to the home page
 * or to the Russian page when Polylang has no translation for it.
 * Single materials and search results keep Polylang's own link.
 */
function rh_language_switcher_same_page( $options ) {
	if ( ! is_array( $options ) || is_singular( array( 'material', 'search_result' ) ) ) {
		return $options;
	}

	$request_uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
	$request_path = (string) parse_url( $request_uri, PHP_URL_PATH );
	$query        = (string) parse_url( $request_uri, PHP_URL_QUERY );
	$path         = preg_replace( '#^/(ru|lt|en|uk)(?=/|$)#', '', $request_path );

	if ( is_404() || '' === trim( $path, '/' ) ) {
		$path = '/';
	}

	foreach ( $options as $i => $option ) {
		if ( empty( $option['code'] ) || ! in_array( $option['code'], array( 'ru', 'lt', 'en', 'uk' ), true ) ) {
			continue;
		}

		$url = rh_localized_url( $path, $option['code'] );

		if ( '' !== $query && '/' !== $path ) {
			$url .= '?' . $query;
		}

		$options[ $i ]['url'] = $url;
	}

	return $options;
}
add_filter( 'rh_language_options', 'rh_language_switcher_same_page' );

// Language list order: Lithuanian first, Russian last, the rest in between.
function rh_language_options_russian_last( $options ) {
	if ( ! is_array( $options ) ) {
		return $options;
	}

	$rank = static function ( $option ) {
		$code = isset( $option['code'] ) ? $option['code'] : '';

		return 'lt' === $code ? 0 : ( 'ru' === $code ? 2 : 1 );
	};

	$indexed = array();

	foreach ( array_values( $options ) as $i => $option ) {
		$indexed[] = array( $rank( $option ), $i, $option );
	}

	usort(
		$indexed,
		static function ( $a, $b ) {
			return array( $a[0], $a[1] ) <=> array( $b[0], $b[1] );
		}
	);

	return array_column( $indexed, 2 );
}
add_filter( 'rh_language_options', 'rh_language_options_russian_last', 20 );
