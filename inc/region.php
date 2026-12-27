<?php
/**
 * Regional defaults and helpers.
 *
 * The public site still targets Vilnius. This layer keeps region-specific
 * wording and container rules in one place so future regions do not require
 * hunting through templates.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_register_region_post_type() {
	$use_options_page = function_exists( 'acf_add_options_page' );

	register_post_type(
		'rh_region',
		array(
			'labels'       => array(
				'name'          => __( 'Regions', 'recycle-helper' ),
				'singular_name' => __( 'Region', 'recycle-helper' ),
				'add_new_item'  => __( 'Add region', 'recycle-helper' ),
				'edit_item'     => __( 'Edit region', 'recycle-helper' ),
			),
			'public'       => false,
			'show_ui'      => ! $use_options_page,
			'show_in_menu' => ! $use_options_page,
			'menu_icon'    => 'dashicons-location-alt',
			'supports'     => array( 'title' ),
			'capability_type' => 'page',
		)
	);
}
add_action( 'init', 'rh_register_region_post_type' );

function rh_get_default_container_color_cards() {
	return array(
		array(
			'key'        => 'yellow',
			'class'      => 'rh-container-card--yellow',
			'icon_class' => 'rh-container-card__icon--yellow',
			'title'      => __( 'Yellow container', 'recycle-helper' ),
			'text'       => __( 'Packaging: plastic, metal, Tetra Pak and packaging foam', 'recycle-helper' ),
		),
		array(
			'key'        => 'green',
			'class'      => 'rh-container-card--green',
			'icon_class' => 'rh-container-card__icon--green',
			'title'      => __( 'Green container', 'recycle-helper' ),
			'text'       => __( 'Glass bottles and jars without the deposit mark', 'recycle-helper' ),
		),
		array(
			'key'        => 'blue',
			'class'      => 'rh-container-card--blue',
			'icon_class' => 'rh-container-card__icon--blue',
			'title'      => __( 'Blue container', 'recycle-helper' ),
			'text'       => __( 'Paper and cardboard, not laminated', 'recycle-helper' ),
		),
		array(
			'key'        => 'orange',
			'class'      => 'rh-container-card--orange',
			'icon_class' => 'rh-container-card__icon--orange',
			'title'      => __( 'Orange bag', 'recycle-helper' ),
			'text'       => __( 'Food waste, if your yard has this collection', 'recycle-helper' ),
		),
		array(
			'key'        => 'black',
			'class'      => 'rh-container-card--black',
			'icon_class' => 'rh-container-card__icon--black',
			'title'      => __( 'Black container', 'recycle-helper' ),
			'text'       => __( 'Mixed household waste that can\'t be recycled', 'recycle-helper' ),
		),
	);
}

function rh_get_default_region_settings() {
	return array(
		'country_code'                 => 'LT',
		'country_name'                 => _x( 'Lithuania', 'country name', 'recycle-helper' ),
		'country_name_genitive'        => _x( 'Lithuania', 'country name, genitive', 'recycle-helper' ),
		'country_name_prepositional'   => _x( 'Lithuania', 'country name, locative', 'recycle-helper' ),
		'country_in'                   => __( 'in Lithuania', 'recycle-helper' ),
		'region_key'                   => 'vilnius',
		'region_name'                  => _x( 'Vilnius', 'city name', 'recycle-helper' ),
		'region_name_genitive'         => _x( 'Vilnius', 'city name, genitive', 'recycle-helper' ),
		'region_name_prepositional'    => _x( 'Vilnius', 'city name, locative', 'recycle-helper' ),
		'region_in'                    => __( 'in Vilnius', 'recycle-helper' ),
		'region_adjective_government'  => __( 'Vilnius city', 'recycle-helper' ),
		'map_center_lat'               => '54.6872',
		'map_center_lng'               => '25.2797',
		'container_cards'              => rh_get_default_container_color_cards(),
	);
}

function rh_get_region_container_meta() {
	return array(
		'yellow' => array(
			'class'      => 'rh-container-card--yellow',
			'icon_class' => 'rh-container-card__icon--yellow',
		),
		'green'  => array(
			'class'      => 'rh-container-card--green',
			'icon_class' => 'rh-container-card__icon--green',
		),
		'blue'   => array(
			'class'      => 'rh-container-card--blue',
			'icon_class' => 'rh-container-card__icon--blue',
		),
		'orange' => array(
			'class'      => 'rh-container-card--orange',
			'icon_class' => 'rh-container-card__icon--orange',
		),
		'black'  => array(
			'class'      => 'rh-container-card--black',
			'icon_class' => 'rh-container-card__icon--black',
		),
	);
}

function rh_parse_region_container_cards( $raw_value ) {
	if ( ! is_string( $raw_value ) || '' === trim( $raw_value ) ) {
		return array();
	}

	$cards = array();
	$meta  = rh_get_region_container_meta();
	$lines = preg_split( '/\r\n|\r|\n/', $raw_value );

	foreach ( $lines as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );

		if ( count( $parts ) < 3 || empty( $meta[ $parts[0] ] ) ) {
			continue;
		}

		$cards[] = array(
			'key'        => $parts[0],
			'class'      => $meta[ $parts[0] ]['class'],
			'icon_class' => $meta[ $parts[0] ]['icon_class'],
			'title'      => $parts[1],
			'text'       => $parts[2],
		);
	}

	return $cards;
}

function rh_get_current_region() {
	static $region = null;

	if ( null !== $region ) {
		return $region;
	}

	$region = rh_get_default_region_settings();

	if ( ! function_exists( 'get_field' ) ) {
		return $region;
	}

	$field_sources = array( 'option' );
	$region_posts  = get_posts(
		array(
			'post_type'        => 'rh_region',
			'post_status'      => 'publish',
			'posts_per_page'   => 1,
			'orderby'          => 'menu_order title',
			'order'            => 'ASC',
			'suppress_filters' => false,
		)
	);

	if ( ! empty( $region_posts ) && '' !== trim( (string) get_field( 'region_key', $region_posts[0]->ID ) ) ) {
		$field_sources[] = $region_posts[0]->ID;
	}

	$scalar_fields = array(
		'country_code',
		'country_name',
		'country_name_genitive',
		'country_name_prepositional',
		'country_in',
		'region_key',
		'region_name',
		'region_name_genitive',
		'region_name_prepositional',
		'region_in',
		'region_adjective_government',
		'map_center_lat',
		'map_center_lng',
	);

	foreach ( $field_sources as $field_source ) {
		foreach ( $scalar_fields as $field_name ) {
			$value = get_field( $field_name, $field_source );

			if ( is_string( $value ) && '' !== trim( $value ) ) {
				$region[ $field_name ] = trim( $value );
			}
		}

		$container_cards = rh_parse_region_container_cards( (string) get_field( 'region_container_cards', $field_source ) );

		if ( ! empty( $container_cards ) ) {
			$region['container_cards'] = $container_cards;
		}
	}

	return $region;
}

function rh_get_region_value( $key, $fallback = '' ) {
	$region = rh_get_current_region();

	if ( isset( $region[ $key ] ) && ! is_array( $region[ $key ] ) && '' !== (string) $region[ $key ] ) {
		return (string) $region[ $key ];
	}

	return $fallback;
}

function rh_get_container_color_cards() {
	$region = rh_get_current_region();

	if ( ! empty( $region['container_cards'] ) && is_array( $region['container_cards'] ) ) {
		return $region['container_cards'];
	}

	return rh_get_default_container_color_cards();
}
