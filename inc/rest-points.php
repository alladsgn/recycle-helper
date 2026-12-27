<?php
/**
 * REST endpoint /wp-json/recycle/v1/points
 *
 * Returns published points for the map.
 * Internal import fields are not included in the public JSON.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_register_points_route() {
	register_rest_route(
		'recycle/v1',
		'/points',
		array(
			'methods'             => 'GET',
			'callback'            => 'rh_handle_points_request',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'rh_register_points_route' );

function rh_handle_points_request( WP_REST_Request $request ) {
	$category = sanitize_key( $request->get_param( 'category' ) );
	$lang     = rh_normalize_map_language( $request->get_param( 'lang' ) );
	$material = rh_normalize_map_material_code( $request->get_param( 'material' ), $lang );
	$compact  = rest_sanitize_boolean( $request->get_param( 'compact' ) );
	$ids      = rh_parse_map_point_ids_param( $request->get_param( 'ids' ) );
	$jurisdiction = function_exists( 'rh_normalize_jurisdiction_slug' )
		? rh_normalize_jurisdiction_slug( $request->get_param( 'jurisdiction' ) )
		: rh_get_region_value( 'region_key', 'vilnius' );

	if ( 'all' === $category ) {
		$category = '';
	}

	$points = $ids ? rh_get_map_points_by_ids( $ids, $lang, $jurisdiction ) : rh_get_map_points( $category, $lang, $jurisdiction );

	if ( ! is_array( $points ) ) {
		$points = array();
	}

	if ( $category ) {
		$points = array_values(
			array_filter(
				$points,
				static function ( $point ) use ( $category ) {
					return isset( $point['category'] ) && $point['category'] === $category;
				}
			)
		);
	}

	if ( $material ) {
		$points = array_values(
			array_filter(
				$points,
				static function ( $point ) use ( $material ) {
					return in_array( $material, (array) ( $point['material_codes'] ?? array() ), true );
				}
			)
		);
	}

	if ( $compact ) {
		$points = rh_compact_public_map_points( $points );
	}

	return rest_ensure_response( $points );
}

function rh_parse_map_point_ids_param( $value ) {
	if ( is_array( $value ) ) {
		$items = $value;
	} else {
		$items = preg_split( '/[\s,]+/', (string) $value );
	}

	return array_values(
		array_filter(
			array_unique( array_map( 'absint', is_array( $items ) ? $items : array() ) )
		)
	);
}

function rh_compact_public_map_points( $points ) {
	return array_values(
		array_map(
			static function ( $point ) {
				$compact = array(
					'id'             => $point['id'] ?? null,
					'title'          => $point['title'] ?? '',
					'address'        => $point['address'] ?? '',
					'lat'            => $point['lat'] ?? null,
					'lng'            => $point['lng'] ?? null,
					'category'       => $point['category'] ?? '',
					'category_label' => $point['category_label'] ?? '',
					'source_label'   => $point['source_label'] ?? '',
					'hours'          => $point['hours'] ?? '',
					'note'           => $point['note'] ?? '',
					'material_codes' => $point['material_codes'] ?? array(),
				);

				if ( empty( $compact['material_codes'] ) && ! empty( $point['materials'] ) ) {
					$compact['materials'] = $point['materials'];
				}

				return array_filter(
					$compact,
					static function ( $value ) {
						return '' !== $value && array() !== $value && null !== $value;
					}
				);
			},
			is_array( $points ) ? $points : array()
		)
	);
}

function rh_get_map_points_cache_key( $category, $lang, $region_key, $jurisdiction = '' ) {
	return 'rh_map_points_' . md5(
		wp_json_encode(
			array(
				'category' => (string) $category,
				'lang'     => rh_normalize_map_language( $lang ),
				'region'   => (string) $region_key,
				'jurisdiction' => (string) $jurisdiction,
				'schema'   => 'public-map-v2',
			)
		)
	);
}

function rh_get_map_points( $category = '', $lang = '', $jurisdiction = '' ) {
	$lang          = rh_normalize_map_language( $lang );
	$allowed_types = function_exists( 'rh_get_point_types' ) ? array_keys( rh_get_point_types() ) : array();
	$jurisdiction  = function_exists( 'rh_normalize_jurisdiction_slug' )
		? rh_normalize_jurisdiction_slug( $jurisdiction )
		: rh_get_region_value( 'region_key', 'vilnius' );

	if ( $category && ! in_array( $category, $allowed_types, true ) ) {
		return array();
	}

	$region_key = rh_get_region_value( 'region_key', 'vilnius' );
	$cache_key  = rh_get_map_points_cache_key( $category, $lang, $region_key, $jurisdiction );
	$cached     = get_transient( $cache_key );

	if ( is_array( $cached ) ) {
		return apply_filters( 'rh_map_points', $cached, $category );
	}

	$points = array();

	foreach ( rh_get_public_map_point_records( $category, $jurisdiction ) as $post_id => $record ) {
		$point = rh_prepare_map_point_from_meta(
			$post_id,
			$record['title'],
			$record['meta'],
			$lang
		);

		if ( ! empty( $point ) ) {
			$points[] = $point;
		}
	}

	set_transient( $cache_key, $points, 12 * HOUR_IN_SECONDS );

	return apply_filters( 'rh_map_points', $points, $category );
}

function rh_normalize_map_material_code( $code, $lang = '' ) {
	$code = strtoupper( sanitize_key( (string) $code ) );

	if ( '' === $code ) {
		return '';
	}

	$materials = function_exists( 'rh_get_map_material_config' ) ? rh_get_map_material_config( $lang ) : array();

	return isset( $materials[ $code ] ) ? $code : '';
}

function rh_get_map_points_by_material_code( $code, $lang = '', $limit = 0, $jurisdiction = '' ) {
	$lang = rh_normalize_map_language( $lang );
	$code = rh_normalize_map_material_code( $code, $lang );

	if ( '' === $code ) {
		return array();
	}

	$points = array_values(
		array_filter(
			rh_get_map_points( '', $lang, $jurisdiction ),
			static function ( $point ) use ( $code ) {
				return in_array( $code, (array) ( $point['material_codes'] ?? array() ), true );
			}
		)
	);

	$limit = (int) $limit;

	if ( $limit > 0 ) {
		$points = array_slice( $points, 0, $limit );
	}

	return $points;
}

function rh_get_map_points_by_ids( $ids, $lang = '', $jurisdiction = '' ) {
	$lang         = rh_normalize_map_language( $lang );
	$jurisdiction = function_exists( 'rh_normalize_jurisdiction_slug' )
		? rh_normalize_jurisdiction_slug( $jurisdiction )
		: rh_get_region_value( 'region_key', 'vilnius' );
	$points       = array();

	foreach ( rh_parse_map_point_ids_param( $ids ) as $post_id ) {
		if ( 'rh_point' !== get_post_type( $post_id ) || 'publish' !== get_post_status( $post_id ) ) {
			continue;
		}

		if ( function_exists( 'rh_post_matches_jurisdiction' ) && ! rh_post_matches_jurisdiction( $post_id, $jurisdiction ) ) {
			continue;
		}

		$point = rh_prepare_map_point( $post_id, $lang );

		if ( ! empty( $point ) ) {
			$points[] = $point;
		}
	}

	return $points;
}

function rh_get_public_map_point_meta_keys() {
	return array(
		'point_lat',
		'point_lng',
		'point_type',
		'point_source',
		'point_address',
		'point_materials',
		'point_provider',
		'point_hours',
		'point_note',
		'point_source_url',
		'point_verified_at',
		'point_region_key',
	);
}

function rh_get_public_map_point_records( $category, $region_key ) {
	global $wpdb;

	$meta_keys         = rh_get_public_map_point_meta_keys();
	$meta_placeholders = implode( ', ', array_fill( 0, count( $meta_keys ), '%s' ) );
	$params            = array_merge(
		array(
			'point_region_key',
			'point_type',
		),
		$meta_keys,
		array(
			'rh_point',
			'publish',
			(string) $region_key,
		)
	);
	$category_sql      = '';

	if ( $category ) {
		$category_sql = ' AND type_meta.meta_value = %s';
		$params[]     = $category;
	}

	$sql = "
		SELECT p.ID, p.post_title, point_meta.meta_key, point_meta.meta_value
		FROM {$wpdb->posts} AS p
		LEFT JOIN {$wpdb->postmeta} AS region_meta
			ON region_meta.post_id = p.ID
			AND region_meta.meta_key = %s
		LEFT JOIN {$wpdb->postmeta} AS type_meta
			ON type_meta.post_id = p.ID
			AND type_meta.meta_key = %s
		LEFT JOIN {$wpdb->postmeta} AS point_meta
			ON point_meta.post_id = p.ID
			AND point_meta.meta_key IN ( {$meta_placeholders} )
		WHERE p.post_type = %s
			AND p.post_status = %s
			AND (
				region_meta.meta_id IS NULL
				OR region_meta.meta_value = ''
				OR region_meta.meta_value = %s
			)
			{$category_sql}
		ORDER BY p.post_title ASC, p.ID ASC
	";

	$rows    = $wpdb->get_results( $wpdb->prepare( $sql, $params ), ARRAY_A );
	$records = array();

	foreach ( $rows as $row ) {
		$post_id = (int) $row['ID'];

		if ( ! isset( $records[ $post_id ] ) ) {
			$records[ $post_id ] = array(
				'title' => (string) $row['post_title'],
				'meta'  => array(),
			);
		}

		if ( ! empty( $row['meta_key'] ) && ! array_key_exists( $row['meta_key'], $records[ $post_id ]['meta'] ) ) {
			$records[ $post_id ]['meta'][ $row['meta_key'] ] = $row['meta_value'];
		}
	}

	return $records;
}

function rh_public_map_point_source_is_allowed( $source ) {
	$source = sanitize_key( (string) $source );

	return true;
}

function rh_prepare_map_point( $post_id, $lang = '' ) {
	$lang = rh_normalize_map_language( $lang );
	$meta = array();

	foreach ( rh_get_public_map_point_meta_keys() as $meta_key ) {
		$meta[ $meta_key ] = rh_get_point_meta_field( $meta_key, $post_id );
	}

	return rh_prepare_map_point_from_meta( $post_id, get_the_title( $post_id ), $meta, $lang );
}

function rh_prepare_map_point_from_meta( $post_id, $post_title, $meta, $lang = '' ) {
	$lang = rh_normalize_map_language( $lang );
	$lat = rh_get_point_meta_array_field( $meta, 'point_lat' );
	$lng = rh_get_point_meta_array_field( $meta, 'point_lng' );

	if ( ! is_numeric( $lat ) || ! is_numeric( $lng ) ) {
		return array();
	}

	$type = sanitize_key( rh_get_point_meta_array_field( $meta, 'point_type' ) );
	$types = function_exists( 'rh_get_point_types' ) ? rh_get_point_types() : array();

	if ( ! isset( $types[ $type ] ) ) {
		$type = 'container';
	}

	$source          = sanitize_key( rh_get_point_meta_array_field( $meta, 'point_source' ) );

	if ( ! rh_public_map_point_source_is_allowed( $source ) ) {
		return array();
	}

	$provider        = rh_get_point_meta_array_field( $meta, 'point_provider' );
	$source_label    = rh_public_point_source_label( $source, $provider, $lang );
	$public_address  = rh_simplify_public_point_address( rh_get_point_meta_array_field( $meta, 'point_address' ) );
	$category_label  = rh_public_point_category_label( $type, $types, $lang );
	$public_title    = rh_public_point_title( $post_id, $category_label, $public_address, $post_title );
	$raw_materials   = rh_get_point_meta_array_field( $meta, 'point_materials' );

	$point = array(
		'id'          => (int) $post_id,
		'title'       => $public_title,
		'address'     => $public_address,
		'lat'         => (float) $lat,
		'lng'         => (float) $lng,
		'category'    => $type,
		'category_label' => $category_label,
		'provider'    => $source_label,
		'source_label' => $source_label,
		'hours'       => rh_get_point_meta_array_field( $meta, 'point_hours' ),
		'note'        => rh_get_point_meta_array_field( $meta, 'point_note' ),
		'materials'   => rh_public_point_materials( $raw_materials, $lang ),
		'material_codes' => rh_public_point_material_codes( $raw_materials ),
		'source_url'  => esc_url_raw( rh_get_point_meta_array_field( $meta, 'point_source_url' ) ),
		'verified_at' => rh_get_point_meta_array_field( $meta, 'point_verified_at' ),
		'region'      => rh_get_point_meta_array_field( $meta, 'point_region_key' ),
	);

	return array_filter(
		$point,
		static function ( $value ) {
			return '' !== $value && array() !== $value && null !== $value;
		}
	);
}

function rh_public_point_title( $post_id, $fallback_title, $public_address = '', $raw_title = null ) {
	$title = trim( wp_strip_all_tags( null === $raw_title ? get_the_title( $post_id ) : $raw_title ) );

	if ( '' === $title || 'Auto Draft' === $title ) {
		return $fallback_title;
	}

	if ( 0 === stripos( $title, 'VASA container site:' ) ) {
		return $fallback_title;
	}

	if ( $public_address && $title === $public_address ) {
		return $fallback_title;
	}

	return $title;
}

function rh_simplify_public_point_address( $address ) {
	$address = trim( preg_replace( '/\s+/', ' ', (string) $address ) );

	if ( '' === $address ) {
		return '';
	}

	$short = $address;
	$short = preg_replace( '/\s+Vilniaus\s+m\.\s+(?:[\p{L}\p{M}\-]+\s+){0,4}[\p{L}\p{M}\-]+\s+sen\.\s+Vilniaus\s+m\.\s+sav\.?$/iu', '', $short );
	$short = preg_replace( '/\s+Vilniaus\s+m\.\s+sav\.?$/iu', '', $short );
	$short = preg_replace( '/\s+Vilniaus\s+m\.?$/iu', '', $short );
	$short = preg_replace( '/\s+(?:[\p{L}\p{M}\-]+\s+){0,4}[\p{L}\p{M}\-]+\s+sen\.?$/iu', '', $short );
	$short = preg_replace( '/\s+Vilniaus\s+m\.\s+(?:[\p{L}\p{M}\-]+\s*){1,4}$/iu', '', $short );
	$short = trim( preg_replace( '/\s+/', ' ', (string) $short ) );

	if ( '' === $short || $short === $address ) {
		return $address;
	}

	if ( ! preg_match( '/\b(?:g|pr|al|pl|skg|tak|kel)\.\s*\d/iu', $short ) ) {
		return $address;
	}

	return $short;
}

function rh_public_point_material_codes( $value ) {
	$source_to_code = array(
		'MKA - mixed municipal waste'            => 'MKA',
		'PAPER - paper/cardboard packaging'     => 'PAPER',
		'PACKAGING - plastic/metal/combined packaging' => 'PACKAGING',
		'PLASTIC - plastic/PET packaging'       => 'PACKAGING',
		'POP-PET - paper/plastic/PET packaging' => array( 'PAPER', 'PACKAGING' ),
		'STIKL - glass packaging'               => 'STIKL',
		'FOOD - food waste'                     => 'FOOD',
		'TEXTILE - textile waste'               => 'TEXTILE',
		'COOKING_OIL - cooking oil'             => 'COOKING_OIL',
		'CONSTRUCTION - construction waste'     => 'CONSTRUCTION',
		'METAL - metal waste and items'         => 'METAL',
		'LAMPS - fluorescent and mercury-containing lamps' => 'LAMPS',
		'BULKY - bulky waste'                  => 'BULKY',
		'REUSE - reusable items'                => 'REUSE',
		'GREEN - garden and green waste'        => 'GREEN',
		'ELECTRONICS - electrical and electronic equipment' => 'ELECTRONICS',
		'BATTERIES - batteries and accumulators' => 'BATTERIES',
		'HAZARDOUS - household hazardous waste' => 'HAZARDOUS',
		'TIRES - used tires'                    => 'TIRES',
		'MKA'                                   => 'MKA',
		'PAPER'                                 => 'PAPER',
		'PACKAGING'                             => 'PACKAGING',
		'PLASTIC'                               => 'PACKAGING',
		'POP-PET'                               => array( 'PAPER', 'PACKAGING' ),
		'STIKL'                                 => 'STIKL',
		'FOOD'                                  => 'FOOD',
		'TEXTILE'                               => 'TEXTILE',
		'COOKING_OIL'                           => 'COOKING_OIL',
		'CONSTRUCTION'                          => 'CONSTRUCTION',
		'METAL'                                 => 'METAL',
		'LAMPS'                                 => 'LAMPS',
		'BULKY'                                 => 'BULKY',
		'REUSE'                                 => 'REUSE',
		'GREEN'                                 => 'GREEN',
		'ELECTRONICS'                           => 'ELECTRONICS',
		'BATTERIES'                             => 'BATTERIES',
		'HAZARDOUS'                             => 'HAZARDOUS',
		'TIRES'                                 => 'TIRES',
	);
	$allowed_order  = array( 'MKA', 'PAPER', 'PACKAGING', 'STIKL', 'FOOD', 'TEXTILE', 'COOKING_OIL', 'CONSTRUCTION', 'METAL', 'LAMPS', 'REUSE', 'BULKY', 'ELECTRONICS', 'BATTERIES', 'HAZARDOUS', 'TIRES', 'GREEN' );
	$found          = array();

	foreach ( rh_parse_point_lines( $value ) as $material ) {
		if ( isset( $source_to_code[ $material ] ) ) {
			foreach ( (array) $source_to_code[ $material ] as $code ) {
				$found[ $code ] = true;
			}
		}
	}

	return array_values(
		array_filter(
			$allowed_order,
			static function ( $code ) use ( $found ) {
				return isset( $found[ $code ] );
			}
		)
	);
}

function rh_public_point_materials( $value, $lang = '' ) {
	$lang = rh_normalize_map_language( $lang );
	$materials = array();

	foreach ( rh_parse_point_lines( $value ) as $material ) {
		foreach ( rh_public_point_material_labels( $material, $lang ) as $label ) {
			if ( '' !== trim( (string) $label ) ) {
				$materials[ $label ] = true;
			}
		}
	}

	return array_keys( $materials );
}

function rh_public_point_material_labels( $material, $lang = '' ) {
	$material = trim( (string) $material );
	$lang     = rh_normalize_map_language( $lang );
	$legacy_to_codes = array(
		'POP-PET - paper/plastic/PET packaging' => array( 'PAPER', 'PACKAGING' ),
		'POP-PET'                               => array( 'PAPER', 'PACKAGING' ),
	);

	if ( isset( $legacy_to_codes[ $material ] ) ) {
		return array_map(
			static function ( $code ) use ( $lang ) {
				return rh_public_point_material_label( $code, $lang );
			},
			$legacy_to_codes[ $material ]
		);
	}

	return array( rh_public_point_material_label( $material, $lang ) );
}

function rh_public_point_material_label( $material, $lang = '' ) {
	$material = trim( (string) $material );
	$lang     = rh_normalize_map_language( $lang );
	$source_to_code = array(
		'MKA - mixed municipal waste'            => 'MKA',
		'MKA'                                   => 'MKA',
		'PAPER - paper/cardboard packaging'     => 'PAPER',
		'PAPER'                                 => 'PAPER',
		'PACKAGING - plastic/metal/combined packaging' => 'PACKAGING',
		'PACKAGING'                             => 'PACKAGING',
		'PLASTIC - plastic/PET packaging'       => 'PACKAGING',
		'PLASTIC'                               => 'PACKAGING',
		'STIKL - glass packaging'               => 'STIKL',
		'STIKL'                                 => 'STIKL',
		'FOOD - food waste'                     => 'FOOD',
		'FOOD'                                  => 'FOOD',
		'TEXTILE - textile waste'               => 'TEXTILE',
		'TEXTILE'                               => 'TEXTILE',
		'COOKING_OIL - cooking oil'             => 'COOKING_OIL',
		'COOKING_OIL'                           => 'COOKING_OIL',
		'CONSTRUCTION - construction waste'     => 'CONSTRUCTION',
		'CONSTRUCTION'                          => 'CONSTRUCTION',
		'METAL - metal waste and items'         => 'METAL',
		'METAL'                                 => 'METAL',
		'LAMPS - fluorescent and mercury-containing lamps' => 'LAMPS',
		'LAMPS'                                 => 'LAMPS',
		'BULKY - bulky waste'                  => 'BULKY',
		'BULKY'                                 => 'BULKY',
		'REUSE - reusable items'                => 'REUSE',
		'REUSE'                                 => 'REUSE',
		'GREEN - garden and green waste'        => 'GREEN',
		'GREEN'                                 => 'GREEN',
		'ELECTRONICS - electrical and electronic equipment' => 'ELECTRONICS',
		'ELECTRONICS'                           => 'ELECTRONICS',
		'BATTERIES - batteries and accumulators' => 'BATTERIES',
		'BATTERIES'                             => 'BATTERIES',
		'HAZARDOUS - household hazardous waste' => 'HAZARDOUS',
		'HAZARDOUS'                             => 'HAZARDOUS',
		'TIRES - used tires'                    => 'TIRES',
		'TIRES'                                 => 'TIRES',
	);
	$legacy_to_codes = array(
		'POP-PET - paper/plastic/PET packaging' => array( 'PAPER', 'PACKAGING' ),
		'POP-PET'                               => array( 'PAPER', 'PACKAGING' ),
	);
	$labels = array(
		'MKA' => array(
			'ru' => 'Смешанные коммунальные отходы',
			'lt' => 'Mišrios komunalinės atliekos',
			'en' => 'Mixed municipal waste',
			'uk' => 'Змішані комунальні відходи',
		),
		'PAPER' => array(
			'ru' => 'Бумага и картон',
			'lt' => 'Popierius ir kartonas',
			'en' => 'Paper and cardboard',
			'uk' => 'Папір і картон',
		),
		'PACKAGING' => array(
			'ru' => 'Пластик, металл и комбинированная упаковка',
			'lt' => 'Plastiko, metalo ir kombinuotos pakuotės',
			'en' => 'Plastic, metal and composite packaging',
			'uk' => 'Пластик, метал і комбінована упаковка',
		),
		'STIKL' => array(
			'ru' => 'Стеклянная упаковка',
			'lt' => 'Stiklo pakuotės',
			'en' => 'Glass packaging',
			'uk' => 'Скляна упаковка',
		),
		'FOOD' => array(
			'ru' => 'Пищевые отходы',
			'lt' => 'Maisto atliekos',
			'en' => 'Food waste',
			'uk' => 'Харчові відходи',
		),
		'TEXTILE' => array(
			'ru' => 'Текстиль',
			'lt' => 'Tekstilė',
			'en' => 'Textiles',
			'uk' => 'Текстиль',
		),
		'COOKING_OIL' => array(
			'ru' => 'Пищевое масло',
			'lt' => 'Maistinis aliejus',
			'en' => 'Cooking oil',
			'uk' => 'Харчова олія',
		),
		'CONSTRUCTION' => array(
			'ru' => 'Строительные отходы',
			'lt' => 'Statybinės atliekos',
			'en' => 'Construction waste',
			'uk' => 'Будівельні відходи',
		),
		'METAL' => array(
			'ru' => 'Металлические отходы и изделия',
			'lt' => 'Metalo atliekos ir gaminiai',
			'en' => 'Metal waste and items',
			'uk' => 'Металеві відходи та вироби',
		),
		'LAMPS' => array(
			'ru' => 'Люминесцентные и ртутьсодержащие лампы',
			'lt' => 'Dienos šviesos ir gyvsidabrio turinčios lempos',
			'en' => 'Fluorescent and mercury-containing lamps',
			'uk' => 'Люмінесцентні та ртутьвмісні лампи',
		),
		'BULKY' => array(
			'ru' => 'Крупногабаритные отходы',
			'lt' => 'Didelių gabaritų atliekos',
			'en' => 'Bulky waste',
			'uk' => 'Великогабаритні відходи',
		),
		'REUSE' => array(
			'ru' => 'Повторное использование',
			'lt' => 'Pakartotinis daiktų naudojimas',
			'en' => 'Reuse',
			'uk' => 'Повторне використання',
		),
		'GREEN' => array(
			'ru' => 'Зелёные отходы',
			'lt' => 'Žaliosios atliekos',
			'en' => 'Green waste',
			'uk' => 'Зелені відходи',
		),
		'ELECTRONICS' => array(
			'ru' => 'Электроника',
			'lt' => 'Elektronika',
			'en' => 'Electronics',
			'uk' => 'Електроніка',
		),
		'BATTERIES' => array(
			'ru' => 'Батарейки и аккумуляторы',
			'lt' => 'Baterijos ir akumuliatoriai',
			'en' => 'Batteries',
			'uk' => 'Батарейки та акумулятори',
		),
		'HAZARDOUS' => array(
			'ru' => 'Опасные отходы',
			'lt' => 'Pavojingosios atliekos',
			'en' => 'Hazardous waste',
			'uk' => 'Небезпечні відходи',
		),
		'TIRES' => array(
			'ru' => 'Шины',
			'lt' => 'Padangos',
			'en' => 'Tires',
			'uk' => 'Шини',
		),
	);
	if ( isset( $legacy_to_codes[ $material ] ) ) {
		return implode(
			', ',
			array_map(
				static function ( $code ) use ( $labels, $lang ) {
					return $labels[ $code ][ $lang ];
				},
				$legacy_to_codes[ $material ]
			)
		);
	}

	$code = $source_to_code[ $material ] ?? '';

	if ( $code && isset( $labels[ $code ][ $lang ] ) ) {
		return $labels[ $code ][ $lang ];
	}

	return $material;
}

function rh_public_point_category_label( $type, $types, $lang = '' ) {
	$lang = rh_normalize_map_language( $lang );
	$key  = sanitize_key( $type ) . '_category';

	$label = rh_public_map_label( $key, $lang );

	if ( '' !== $label ) {
		return $label;
	}

	return $type;
}

function rh_public_point_source_label( $source, $provider, $lang = '' ) {
	$lang = rh_normalize_map_language( $lang );

	if ( 'vasa' === $source || 'VASA' === strtoupper( (string) $provider ) ) {
		return rh_public_map_label( 'vasa_source', $lang );
	}

	if ( 'atvr' === $source ) {
		return rh_public_map_label( 'atvr_source', $lang );
	}

	if ( 'vilnius_gis' === $source ) {
		return rh_public_map_label( 'vilnius_gis_source', $lang );
	}

	if ( 'vaatc' === $source ) {
		return rh_public_map_label( 'vaatc_source', $lang );
	}

	return trim( (string) $provider );
}

function rh_public_map_label( $key, $lang = '' ) {
	$lang   = rh_normalize_map_language( $lang );
	$labels = array(
		'container_category' => array(
			'ru' => 'Контейнерная площадка',
			'lt' => 'Konteinerių aikštelė',
			'en' => 'Container site',
			'uk' => 'Контейнерний майданчик',
		),
		'deposit_category' => array(
			'ru' => 'Депозитный автомат',
			'lt' => 'Taromatas',
			'en' => 'Deposit machine',
			'uk' => 'Депозитний автомат',
		),
		'hazardous_category' => array(
			'ru' => 'Опасные отходы / EMP',
			'lt' => 'Pavojingos atliekos / EMP',
			'en' => 'Hazardous waste / EMP',
			'uk' => 'Небезпечні відходи / EMP',
		),
		'store_category' => array(
			'ru' => 'Магазин или аптека',
			'lt' => 'Parduotuvė arba vaistinė',
			'en' => 'Store or pharmacy',
			'uk' => 'Магазин або аптека',
		),
		'site_category' => array(
			'ru' => 'Пункт приёма',
			'lt' => 'Priėmimo punktas',
			'en' => 'Drop-off point',
			'uk' => 'Пункт прийому',
		),
		'network_category' => array(
			'ru' => 'Отдельная сеть точек',
			'lt' => 'Atskiras punktų tinklas',
			'en' => 'Dedicated collection network',
			'uk' => 'Окрема мережа пунктів',
		),
		'vasa_source' => array(
			'ru' => 'По данным VASA',
			'lt' => 'Pagal VASA duomenis',
			'en' => 'Based on VASA data',
			'uk' => 'За даними VASA',
		),
		'atvr_source' => array(
			'ru' => 'По данным ATVR',
			'lt' => 'Pagal ATVR duomenis',
			'en' => 'Based on ATVR data',
			'uk' => 'За даними ATVR',
		),
		'vilnius_gis_source' => array(
			'ru' => 'По данным Vilnius GIS',
			'lt' => 'Pagal Vilnius GIS duomenis',
			'en' => 'Based on Vilnius GIS data',
			'uk' => 'За даними Vilnius GIS',
		),
		'vaatc_source' => array(
			'ru' => 'По данным VAATC / Vilnius',
			'lt' => 'Pagal VAATC / Vilniaus duomenis',
			'en' => 'Based on VAATC / Vilnius data',
			'uk' => 'За даними VAATC / Vilnius',
		),
	);

	return $labels[ $key ][ $lang ] ?? '';
}

function rh_get_point_field( $field_name, $post_id ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $field_name, $post_id );

		if ( null !== $value && false !== $value && '' !== $value ) {
			return is_string( $value ) ? trim( $value ) : $value;
		}
	}

	return trim( (string) get_post_meta( $post_id, $field_name, true ) );
}

function rh_get_point_meta_field( $field_name, $post_id ) {
	$value = get_post_meta( $post_id, $field_name, true );

	if ( is_string( $value ) ) {
		return trim( $value );
	}

	return $value;
}

function rh_get_point_meta_array_field( $meta, $field_name ) {
	if ( ! is_array( $meta ) || ! array_key_exists( $field_name, $meta ) ) {
		return '';
	}

	$value = $meta[ $field_name ];

	if ( is_string( $value ) ) {
		return trim( $value );
	}

	return $value;
}

function rh_clear_map_points_cache() {
	global $wpdb;

	$transient_like = $wpdb->esc_like( '_transient_rh_map_points_' ) . '%';
	$timeout_like   = $wpdb->esc_like( '_transient_timeout_rh_map_points_' ) . '%';

	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
			$transient_like,
			$timeout_like
		)
	);
}

function rh_clear_map_points_cache_on_post_change( $post_id ) {
	if ( 'rh_point' !== get_post_type( $post_id ) ) {
		return;
	}

	rh_clear_map_points_cache();
}
add_action( 'save_post_rh_point', 'rh_clear_map_points_cache_on_post_change' );
add_action( 'before_delete_post', 'rh_clear_map_points_cache_on_post_change' );
add_action( 'trashed_post', 'rh_clear_map_points_cache_on_post_change' );
add_action( 'untrashed_post', 'rh_clear_map_points_cache_on_post_change' );

function rh_clear_map_points_cache_on_point_meta_change( $meta_id, $object_id, $meta_key ) {
	if ( 0 !== strpos( (string) $meta_key, 'point_' ) ) {
		return;
	}

	if ( 'rh_point' !== get_post_type( $object_id ) ) {
		return;
	}

	rh_clear_map_points_cache();
}
add_action( 'added_post_meta', 'rh_clear_map_points_cache_on_point_meta_change', 10, 3 );
add_action( 'updated_post_meta', 'rh_clear_map_points_cache_on_point_meta_change', 10, 3 );
add_action( 'deleted_post_meta', 'rh_clear_map_points_cache_on_point_meta_change', 10, 3 );

function rh_parse_point_lines( $value ) {
	if ( ! is_string( $value ) || '' === trim( $value ) ) {
		return array();
	}

	return array_values(
		array_filter(
			array_map( 'trim', preg_split( '/\r\n|\r|\n|,/', $value ) )
		)
	);
}
