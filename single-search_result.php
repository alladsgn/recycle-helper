<?php
/**
 * Search Result Template — узкая редакционная страница предмета.
 */

get_header();

if ( ! function_exists( 'rh_search_result_field' ) ) {
	function rh_search_result_field( $name, $fallback = '' ) {
		if ( function_exists( 'get_field' ) ) {
			$value = get_field( $name );

			if ( '' !== (string) $value ) {
				return $value;
			}
		}

		return $fallback;
	}
}

if ( ! function_exists( 'rh_search_result_lines' ) ) {
	function rh_search_result_lines( $value ) {
		$lines = preg_split( '/[\r\n]+/', (string) $value );

		if ( ! is_array( $lines ) ) {
			return array();
		}

		return array_values( array_filter( array_map( 'trim', $lines ) ) );
	}
}

if ( ! function_exists( 'rh_search_result_rows' ) ) {
	function rh_search_result_rows( $value ) {
		return array_map(
			static function ( $line ) {
				return array_map( 'trim', explode( '|', $line ) );
			},
			rh_search_result_lines( $value )
		);
	}
}

if ( ! function_exists( 'rh_search_result_text' ) ) {
	function rh_search_result_text( $key, $lang = '' ) {
		$lang = function_exists( 'rh_normalize_map_language' ) ? rh_normalize_map_language( $lang ) : ( $lang ?: 'ru' );
		$texts = array(
			'actions_give_sell' => array(
				'ru' => 'Отдать или продать',
				'lt' => 'Atiduoti arba parduoti',
				'en' => 'Give away or sell',
				'uk' => 'Віддати або продати',
			),
			'actions_generic' => array(
				'ru' => 'Что можно сделать',
				'lt' => 'Ką galima padaryti',
				'en' => 'What you can do',
				'uk' => 'Що можна зробити',
			),
			'dispose' => array(
				'ru' => 'Куда сдать или выбросить',
				'lt' => 'Kur priduoti arba išmesti',
				'en' => 'Where to drop off or dispose',
				'uk' => 'Куди здати або викинути',
			),
			'map_cta' => array(
				'ru' => 'Показать на карте',
				'lt' => 'Rodyti žemėlapyje',
				'en' => 'Show on map',
				'uk' => 'Показати на карті',
			),
			'recycle_special_collection' => array(
				'ru' => 'Сдать на специальный сбор',
				'lt' => 'Priduoti specialiam surinkimui',
				'en' => 'Take to a special collection point',
				'uk' => 'Здати до спеціального пункту збору',
			),
			'recycle_container' => array(
				'ru' => 'Сдать в контейнер',
				'lt' => 'Priduoti į konteinerį',
				'en' => 'Take to a recycling container',
				'uk' => 'Здати в контейнер',
			),
			'recycle_drop_off' => array(
				'ru' => 'Сдать в пункт приёма',
				'lt' => 'Priduoti į surinkimo punktą',
				'en' => 'Take to a drop-off point',
				'uk' => 'Здати до пункту прийому',
			),
			'open_site' => array(
				'ru' => 'Открыть сайт',
				'lt' => 'Atidaryti svetainę',
				'en' => 'Open website',
				'uk' => 'Відкрити сайт',
			),
			'variant' => array(
				'ru' => 'Вариант',
				'lt' => 'Variantas',
				'en' => 'Option',
				'uk' => 'Варіант',
			),
			'no_variant_route' => array(
				'ru' => 'Для этого типа лампы пока нет подтверждённого маршрута.',
				'lt' => 'Šiam lemputės tipui dar nėra patvirtinto maršruto.',
				'en' => 'There is no verified route for this lamp type yet.',
				'uk' => 'Для цього типу лампи поки немає підтвердженого маршруту.',
			),
		);

		return $texts[ $key ][ $lang ] ?? $texts[ $key ]['ru'] ?? '';
	}
}

if ( ! function_exists( 'rh_search_result_action_label' ) ) {
	function rh_search_result_action_label( $action, $lang = '' ) {
		$action = strtoupper( sanitize_key( (string) $action ) );
		$action = str_replace( '-', '_', $action );

		if ( 'GIVE_AWAY' === $action && function_exists( 'rh_action_option_text' ) ) {
			return rh_action_option_text( 'give_away', $lang );
		}

		if ( 'SELL' === $action && function_exists( 'rh_action_option_text' ) ) {
			return rh_action_option_text( 'sell', $lang );
		}

		$actions = function_exists( 'rh_get_action_codes' ) ? rh_get_action_codes() : array();

		return $actions[ $action ] ?? $action;
	}
}

if ( ! function_exists( 'rh_search_result_disposal_route_action_title' ) ) {
	function rh_search_result_disposal_route_action_title( $route, $lang = '' ) {
		$route = (array) $route;
		$action = strtoupper( sanitize_key( (string) ( $route['action'] ?? 'RECYCLE' ) ) );
		$action = str_replace( '-', '_', $action );

		if ( 'RECYCLE' === $action ) {
			$point_type = sanitize_key( (string) ( $route['map_point_type'] ?? '' ) );

			if ( 'container' === $point_type ) {
				return rh_search_result_text( 'recycle_container', $lang );
			}

			if ( 'site' === $point_type ) {
				return rh_search_result_text( 'recycle_drop_off', $lang );
			}

			return rh_search_result_text( 'recycle_special_collection', $lang );
		}

		$label = rh_search_result_action_label( $action, $lang );

		return '' !== $label ? $label : rh_search_result_text( 'variant', $lang );
	}
}

if ( ! function_exists( 'rh_search_result_mode_label' ) ) {
	function rh_search_result_mode_label( $mode, $point_count = 0, $lang = '' ) {
		$mode = strtoupper( sanitize_key( (string) $mode ) );
		$mode = str_replace( '-', '_', $mode );

		if ( 'ONLINE' === $mode && function_exists( 'rh_action_option_text' ) ) {
			return rh_action_option_text( 'online', $lang );
		}

		if ( $point_count > 0 && function_exists( 'rh_action_option_text' ) ) {
			return sprintf( rh_action_option_text( 'points', $lang ), (int) $point_count );
		}

		$modes = function_exists( 'rh_get_action_mode_codes' ) ? rh_get_action_mode_codes() : array();

		return $modes[ $mode ] ?? $mode;
	}
}

if ( ! function_exists( 'rh_search_result_action_provider_cards' ) ) {
	function rh_search_result_action_provider_cards( $matched_options, $lang = '', $action_filter = '' ) {
		$cards = array();
		$action_filter = strtoupper( sanitize_key( (string) $action_filter ) );
		$action_filter = str_replace( '-', '_', $action_filter );

		foreach ( (array) $matched_options as $action_group ) {
			if ( ! is_array( $action_group ) ) {
				continue;
			}

			foreach ( $action_group as $options_group ) {
				foreach ( (array) $options_group as $option ) {
					if ( empty( $option['id'] ) ) {
						continue;
					}

					$action = strtoupper( sanitize_key( (string) ( $option['action'] ?? '' ) ) );
					$action = str_replace( '-', '_', $action );
					$mode   = strtoupper( sanitize_key( (string) ( $option['mode'] ?? '' ) ) );

					if ( '' !== $action_filter && $action !== $action_filter ) {
						continue;
					}

					$key = ! empty( $option['provider_id'] ) ? 'provider-' . (int) $option['provider_id'] : 'option-' . (int) $option['id'];

					if ( ! isset( $cards[ $key ] ) ) {
						$cards[ $key ] = array(
							'provider_name' => $option['provider_name'] ?: get_the_title( $option['id'] ),
							'summary'       => $option['provider_summary'] ?? '',
							'url'           => $option['url'] ?? '',
							'actions'       => array(),
							'modes'         => array(),
							'point_count'   => 0,
							'map_eligible'  => false,
						);
					}

					if ( '' !== $action ) {
						$cards[ $key ]['actions'][ $action ] = rh_search_result_action_label( $action, $lang );
					}

					if ( '' !== $mode ) {
						$cards[ $key ]['modes'][ $mode ] = rh_search_result_mode_label( $mode, (int) ( $option['point_count'] ?? 0 ), $lang );
					}

					$cards[ $key ]['point_count'] += (int) ( $option['point_count'] ?? 0 );
					$cards[ $key ]['map_eligible'] = $cards[ $key ]['map_eligible'] || ! empty( $option['map_eligible'] );

					if ( empty( $cards[ $key ]['url'] ) && ! empty( $option['url'] ) ) {
						$cards[ $key ]['url'] = $option['url'];
					}
				}
			}
		}

		foreach ( $cards as $key => $card ) {
			if ( $card['point_count'] > 0 ) {
				$cards[ $key ]['modes'] = array_merge(
					array( 'POINTS' => rh_search_result_mode_label( 'DROP_OFF', $card['point_count'], $lang ) ),
					array_filter(
						$card['modes'],
						static function ( $mode_key ) {
							return 'DROP_OFF' !== $mode_key;
						},
						ARRAY_FILTER_USE_KEY
					)
				);
			}
		}

		return array_values( $cards );
	}
}

if ( ! function_exists( 'rh_search_result_action_section_title' ) ) {
	function rh_search_result_action_section_title( $provider_cards, $lang = '' ) {
		$actions = array();

		foreach ( $provider_cards as $card ) {
			foreach ( array_keys( $card['actions'] ?? array() ) as $action ) {
				$actions[ $action ] = true;
			}
		}

		if ( isset( $actions['GIVE_AWAY'], $actions['SELL'] ) && 2 === count( $actions ) ) {
			return rh_search_result_text( 'actions_give_sell', $lang );
		}

		if ( 1 === count( $actions ) ) {
			return rh_search_result_action_label( key( $actions ), $lang );
		}

		return rh_search_result_text( 'actions_generic', $lang );
	}
}

if ( ! function_exists( 'rh_search_result_status_label' ) ) {
	function rh_search_result_status_label( $status, $lang = '' ) {
		$statuses = function_exists( 'rh_get_disposal_route_status_config' ) ? rh_get_disposal_route_status_config( $lang ) : array();

		return $statuses[ $status ]['label'] ?? rh_search_result_text( 'variant', $lang );
	}
}

if ( ! function_exists( 'rh_search_result_legacy_disposal_cards' ) ) {
	function rh_search_result_legacy_disposal_cards( $options, $map_material_code = '', $lang = '' ) {
		$cards = array();

		foreach ( (array) $options as $index => $option ) {
			$title = $option[0] ?? '';
			$text  = $option[2] ?? '';
			$raw_label = $option[1] ?? '';
			$status = 0 === (int) $index ? 'recommended' : 'alternative';
			$label = $raw_label ? $raw_label : rh_search_result_status_label( $status, $lang );

			if ( ! $text && $raw_label ) {
				$text = $raw_label;
				$label = rh_search_result_status_label( $status, $lang );
			}

			if ( '' === $title && '' === $text ) {
				continue;
			}

			$cards[] = array(
				'route_key'          => 'legacy-' . (int) $index,
				'title'              => $title,
				'status'             => $status,
				'status_label'       => $label,
				'description'        => $text,
				'map_material_code'  => $map_material_code,
				'explicit_point_ids' => array(),
				'has_map'            => '' !== $map_material_code,
				'is_legacy'          => true,
			);
		}

		return $cards;
	}
}

if ( ! function_exists( 'rh_search_result_item_code_for_post' ) ) {
	function rh_search_result_item_code_for_post( $post_id ) {
		$item_id = function_exists( 'rh_get_search_result_item_id' ) ? rh_get_search_result_item_id( $post_id ) : 0;

		return ( $item_id && function_exists( 'rh_get_item_code' ) ) ? rh_get_item_code( $item_id ) : '';
	}
}

if ( ! function_exists( 'rh_search_result_variant_label' ) ) {
	function rh_search_result_variant_label( $variant, $lang = '' ) {
		$lang = function_exists( 'rh_normalize_map_language' ) ? rh_normalize_map_language( $lang ) : ( $lang ?: 'ru' );
		$labels = array(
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
				'ru' => 'Накаливания',
				'lt' => 'Kaitrinė',
				'en' => 'Incandescent',
				'uk' => 'Розжарювання',
			),
			'halogen'      => array(
				'ru' => 'Галогенная',
				'lt' => 'Halogeninė',
				'en' => 'Halogen',
				'uk' => 'Галогенна',
			),
		);

		return $labels[ $variant ][ $lang ] ?? $labels[ $variant ]['ru'] ?? $variant;
	}
}

if ( ! function_exists( 'rh_search_result_variant_options' ) ) {
	function rh_search_result_variant_options( $post_id, $lang = '' ) {
		if ( 'light_bulb' !== rh_search_result_item_code_for_post( $post_id ) || ! function_exists( 'rh_get_item_variant_config' ) ) {
			return array();
		}

		$options = array();
		foreach ( array( 'led', 'fluorescent', 'incandescent', 'halogen' ) as $variant ) {
			$options[ $variant ] = array(
				'code'  => $variant,
				'label' => rh_search_result_variant_label( $variant, $lang ),
			);
		}

		return $options;
	}
}

if ( ! function_exists( 'rh_search_result_route_matches_variant' ) ) {
	function rh_search_result_route_matches_variant( $route, $variant = '' ) {
		$variant = function_exists( 'rh_normalize_item_variant_code' ) ? rh_normalize_item_variant_code( $variant ) : sanitize_key( (string) $variant );

		if ( '' === $variant || ! function_exists( 'rh_local_action_model_route_matches_qualifiers' ) ) {
			return true;
		}

		return rh_local_action_model_route_matches_qualifiers( $route, array( 'variant' => array( $variant ) ) );
	}
}

if ( ! function_exists( 'rh_search_result_build_action_state' ) ) {
	function rh_search_result_build_action_state( $post_id, $lang = '', $variant = '' ) {
		$variant = function_exists( 'rh_normalize_item_variant_code' ) ? rh_normalize_item_variant_code( $variant ) : sanitize_key( (string) $variant );
		$jurisdiction = function_exists( 'rh_get_current_jurisdiction_slug' ) ? rh_get_current_jurisdiction_slug() : '';
		$options = rh_search_result_rows( rh_search_result_field( 'disposal_options' ) );
		$map_material_code = function_exists( 'rh_get_search_result_map_material_code' ) ? rh_get_search_result_map_material_code( $post_id ) : '';
		$action_map_point_ids = function_exists( 'rh_get_search_result_action_map_point_ids' ) ? rh_get_search_result_action_map_point_ids( $post_id ) : array();
		$resolver_model = function_exists( 'rh_get_local_action_model_for_item' )
			? rh_get_local_action_model_for_item(
				array(
					'search_result_id' => $post_id,
					'lang'             => $lang,
					'jurisdiction'     => $jurisdiction,
					'variant'          => $variant,
				)
			)
			: array();
		$route_lookup = function_exists( 'rh_get_local_rule_set_route_lookup' )
			? rh_get_local_rule_set_route_lookup(
				array(
					'search_result_id' => $post_id,
					'jurisdiction'     => $jurisdiction,
				)
			)
			: array();
		$disposal_routes = $route_lookup['routes'] ?? ( function_exists( 'rh_get_search_result_disposal_routes' ) ? rh_get_search_result_disposal_routes( $post_id ) : array() );

		if ( '' !== $variant && ! empty( $resolver_model ) ) {
			$resolver_route_keys = array();
			foreach ( $resolver_model['actions'] ?? array() as $action ) {
				if ( 'disposal_route' === ( $action['source'] ?? '' ) && ! empty( $action['route']['key'] ) ) {
					$resolver_route_keys[ $action['route']['key'] ] = true;
				}
			}

			$disposal_routes = array_values(
				array_filter(
					$disposal_routes,
					static function ( $route ) use ( $resolver_route_keys ) {
						return isset( $resolver_route_keys[ $route['route_key'] ?? '' ] );
					}
				)
			);
		} elseif ( '' !== $variant ) {
			$disposal_routes = array_values(
				array_filter(
					$disposal_routes,
					static function ( $route ) use ( $variant ) {
						return rh_search_result_route_matches_variant( $route, $variant );
					}
				)
			);
		}

		$uses_shared_disposal_routes = 'shared_local_rule_set' === ( $route_lookup['source'] ?? '' );
		$use_legacy_disposal_cards = '' === $variant;
		$disposal_cards  = ( $disposal_routes || $uses_shared_disposal_routes ) ? $disposal_routes : ( $use_legacy_disposal_cards ? rh_search_result_legacy_disposal_cards( $options, $map_material_code, $lang ) : array() );
		$disposal_map_material_code = $map_material_code;
		$disposal_map_point_type = '';
		$disposal_map_point_ids = array();

		foreach ( $disposal_cards as $route ) {
			if ( empty( $route['map_point_type'] ) ) {
				continue;
			}

			if ( ! empty( $route['map_material_code'] ) || ! $disposal_map_material_code ) {
				$disposal_map_material_code = $route['map_material_code'] ?? $disposal_map_material_code;
				$disposal_map_point_type = $route['map_point_type'];
				break;
			}
		}

		if ( ! $disposal_map_material_code ) {
			foreach ( $disposal_cards as $route ) {
				if ( ! empty( $route['map_material_code'] ) ) {
					$disposal_map_material_code = $route['map_material_code'];
					$disposal_map_point_type = $route['map_point_type'] ?? '';
					break;
				}
			}
		}

		if ( ! $disposal_map_material_code && ! $disposal_map_point_type ) {
			foreach ( $disposal_cards as $route ) {
				$disposal_map_point_ids = array_merge( $disposal_map_point_ids, (array) ( $route['explicit_point_ids'] ?? array() ) );
			}
			$disposal_map_point_ids = array_values( array_unique( array_filter( array_map( 'absint', $disposal_map_point_ids ) ) ) );
		}

		$has_disposal_map = function_exists( 'rh_disposal_map_selector_has_public_points' )
			? rh_disposal_map_selector_has_public_points(
				$disposal_map_material_code,
				$disposal_map_point_type,
				$disposal_map_point_ids,
				$lang,
				$jurisdiction
			)
			: ( '' !== $disposal_map_material_code || ! empty( $disposal_map_point_ids ) );
		$show_action_map = ! empty( $action_map_point_ids ) && ! $has_disposal_map;
		$matched_action_options = function_exists( 'rh_get_action_options_for_item' ) ? rh_get_action_options_for_item(
			array(
				'search_result_id' => $post_id,
				'lang'             => $lang,
			)
		) : array();
		$give_away_provider_cards = rh_search_result_action_provider_cards( $matched_action_options, $lang, 'GIVE_AWAY' );
		$sell_provider_cards = rh_search_result_action_provider_cards( $matched_action_options, $lang, 'SELL' );
		$action_sections = array();

		if ( $disposal_cards ) {
			$action_sections[] = array(
				'id'    => 'dispose',
				'label' => rh_search_result_text( 'dispose', $lang ),
				'type'  => 'disposal',
			);
		}

		if ( $give_away_provider_cards ) {
			$action_sections[] = array(
				'id'    => 'give-away',
				'label' => rh_search_result_action_label( 'GIVE_AWAY', $lang ),
				'type'  => 'give_away',
			);
		}

		if ( $sell_provider_cards ) {
			$action_sections[] = array(
				'id'    => 'sell',
				'label' => rh_search_result_action_label( 'SELL', $lang ),
				'type'  => 'sell',
			);
		}

		return compact( 'variant', 'resolver_model', 'map_material_code', 'action_map_point_ids', 'route_lookup', 'disposal_routes', 'uses_shared_disposal_routes', 'disposal_cards', 'disposal_map_material_code', 'disposal_map_point_type', 'disposal_map_point_ids', 'has_disposal_map', 'show_action_map', 'matched_action_options', 'give_away_provider_cards', 'sell_provider_cards', 'action_sections' );
	}
}

if ( ! function_exists( 'rh_search_result_render_action_state' ) ) {
	function rh_search_result_render_action_state( $state, $current_lang = '', $id_suffix = '', $show_empty_fallback = false ) {
		$id_suffix = sanitize_html_class( (string) $id_suffix );
		$action_sections = $state['action_sections'] ?? array();
		$use_action_tabs = count( $action_sections ) > 1;
		$actions_id = 'rh-search-actions' . $id_suffix;
		$disposal_map_id = 'rh-search-disposal-map' . $id_suffix;
		$action_map_id = 'rh-action-options-map' . $id_suffix;
		$disposal_cards = $state['disposal_cards'] ?? array();
		$give_away_provider_cards = $state['give_away_provider_cards'] ?? array();
		$sell_provider_cards = $state['sell_provider_cards'] ?? array();
		$has_disposal_map = ! empty( $state['has_disposal_map'] );
		$show_action_map = ! empty( $state['show_action_map'] );
		$disposal_map_material_code = $state['disposal_map_material_code'] ?? '';
		$disposal_map_point_type = $state['disposal_map_point_type'] ?? '';
		$disposal_map_point_ids = $state['disposal_map_point_ids'] ?? array();
		$action_map_point_ids = $state['action_map_point_ids'] ?? array();
		?>
		<?php if ( $action_sections ) : ?>
			<section class="rh-search-template__section rh-search-template__section--action-tabs" aria-labelledby="<?php echo esc_attr( $actions_id ); ?>">
				<h2 id="<?php echo esc_attr( $actions_id ); ?>"><?php echo esc_html( rh_search_result_text( 'actions_generic', $current_lang ) ); ?></h2>
				<div class="rh-action-tabs<?php echo $use_action_tabs ? '' : ' rh-action-tabs--single'; ?>" data-action-tabs>
					<?php if ( $use_action_tabs ) : ?>
						<div class="rh-action-tabs__list" role="tablist" aria-label="<?php echo esc_attr( rh_search_result_text( 'actions_generic', $current_lang ) ); ?>">
							<?php foreach ( $action_sections as $index => $section ) : ?>
								<?php $tab_id = 'rh-action-tab-' . $section['id'] . $id_suffix; ?>
								<?php $panel_id = 'rh-action-panel-' . $section['id'] . $id_suffix; ?>
								<button
									id="<?php echo esc_attr( $tab_id ); ?>"
									class="rh-action-tabs__tab<?php echo 0 === $index ? ' is-active' : ''; ?>"
									type="button"
									role="tab"
									aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
									aria-controls="<?php echo esc_attr( $panel_id ); ?>"
									data-action-tab
								>
									<?php echo esc_html( $section['label'] ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<div class="rh-action-tabs__panels">
						<?php foreach ( $action_sections as $index => $section ) : ?>
							<?php $tab_id = 'rh-action-tab-' . $section['id'] . $id_suffix; ?>
							<?php $panel_id = 'rh-action-panel-' . $section['id'] . $id_suffix; ?>
							<div
								id="<?php echo esc_attr( $panel_id ); ?>"
								class="rh-action-tab-panel<?php echo 0 === $index ? ' is-active' : ''; ?>"
								role="<?php echo $use_action_tabs ? 'tabpanel' : 'region'; ?>"
								<?php if ( $use_action_tabs ) : ?>
									aria-labelledby="<?php echo esc_attr( $tab_id ); ?>"
								<?php endif; ?>
							>
								<?php if ( ! $use_action_tabs ) : ?>
									<h2><?php echo esc_html( $section['label'] ); ?></h2>
								<?php endif; ?>

								<?php if ( 'disposal' === $section['type'] ) : ?>
									<div class="rh-disposal-options rh-disposal-options--routes">
										<?php foreach ( $disposal_cards as $route ) : ?>
											<?php
											$route_status = $route['status'] ?? 'alternative';
											$route_label  = $route['status_label'] ?? rh_search_result_status_label( $route_status, $current_lang );
											$route_material_code = $route['map_material_code'] ?? '';
											$route_material = ( $route_material_code && function_exists( 'rh_get_map_material_config' ) ) ? ( rh_get_map_material_config( $current_lang )[ $route_material_code ] ?? array() ) : array();
											$route_has_map = ! empty( $route['has_map'] );
											$route_source_url = ! empty( $route['source_url'] ) ? esc_url( $route['source_url'] ) : '';
											$route_verified_at = ( 'verified' === ( $route['verification_status'] ?? '' ) && ! empty( $route['verified_at'] ) ) ? $route['verified_at'] : '';
											$route_title = ! empty( $route['is_legacy'] )
												? ( $route['title'] ?? '' )
												: rh_search_result_disposal_route_action_title( $route, $current_lang );
											$route_description = ! empty( $route['is_legacy'] ) ? ( $route['description'] ?? '' ) : '';
											?>
											<article class="rh-disposal-card rh-disposal-card--route<?php echo 'recommended' === $route_status ? ' is-recommended' : ''; ?>">
												<?php if ( 'recommended' !== $route_status ) : ?>
													<div class="rh-disposal-card__top">
														<?php if ( $route_material ) : ?>
															<span class="rh-disposal-card__material" style="--rh-material-color: <?php echo esc_attr( $route_material['color'] ?? '' ); ?>; --rh-material-bg: <?php echo esc_attr( $route_material['background'] ?? '' ); ?>;">
																<?php if ( ! empty( $route_material['icon_url'] ) ) : ?>
																	<img src="<?php echo esc_url( $route_material['icon_url'] ); ?>" alt="" aria-hidden="true">
																<?php else : ?>
																	<span aria-hidden="true"></span>
																<?php endif; ?>
																<span><?php echo esc_html( $route_material['label'] ?? $route_material_code ); ?></span>
															</span>
														<?php endif; ?>
														<span class="rh-disposal-card__label"><?php echo esc_html( $route_label ); ?></span>
													</div>
												<?php endif; ?>
												<h3><?php echo esc_html( $route_title ); ?></h3>
												<?php if ( '' !== $route_description ) : ?>
													<p><?php echo nl2br( esc_html( $route_description ) ); ?></p>
												<?php endif; ?>
												<?php if ( $route_source_url || $route_verified_at ) : ?>
													<p class="rh-disposal-card__meta">
														<?php if ( $route_source_url ) : ?>
															<a href="<?php echo esc_url( $route_source_url ); ?>" rel="nofollow noopener" target="_blank"><?php esc_html_e( 'Источник', 'recycle-helper' ); ?></a>
														<?php endif; ?>
														<?php if ( $route_verified_at ) : ?>
															<span><?php echo esc_html( sprintf( __( 'Проверено: %s', 'recycle-helper' ), $route_verified_at ) ); ?></span>
														<?php endif; ?>
													</p>
												<?php endif; ?>
												<?php if ( $route_has_map && $has_disposal_map ) : ?>
													<div class="rh-disposal-card__links">
														<a href="#<?php echo esc_attr( $disposal_map_id ); ?>" data-scroll-to-map data-route-material="<?php echo esc_attr( $route_material_code ); ?>"><?php echo esc_html( rh_search_result_text( 'map_cta', $current_lang ) ); ?></a>
													</div>
												<?php endif; ?>
											</article>
										<?php endforeach; ?>
									</div>
								<?php else : ?>
									<?php $cards = 'sell' === $section['type'] ? $sell_provider_cards : $give_away_provider_cards; ?>
									<div class="rh-action-options__list rh-action-options__list--providers">
										<?php foreach ( $cards as $card ) : ?>
											<article class="rh-action-option-card rh-action-option-card--provider">
												<div class="rh-action-option-card__top">
													<h3><?php echo esc_html( $card['provider_name'] ); ?></h3>
												</div>
												<div class="rh-action-option-card__badges" aria-label="<?php esc_attr_e( 'Доступные действия', 'recycle-helper' ); ?>">
													<?php foreach ( $card['modes'] as $mode_label ) : ?>
														<span class="rh-action-option-card__badge rh-action-option-card__badge--mode"><?php echo esc_html( $mode_label ); ?></span>
													<?php endforeach; ?>
													<?php foreach ( $card['actions'] as $action_label ) : ?>
														<span class="rh-action-option-card__badge"><?php echo esc_html( $action_label ); ?></span>
													<?php endforeach; ?>
												</div>
												<?php if ( ! empty( $card['summary'] ) ) : ?>
													<p class="rh-action-option-card__summary"><?php echo esc_html( $card['summary'] ); ?></p>
												<?php endif; ?>
												<div class="rh-action-option-card__links">
													<?php if ( ! empty( $card['map_eligible'] ) && $show_action_map ) : ?>
														<a href="#<?php echo esc_attr( $action_map_id ); ?>" data-scroll-to-map><?php echo esc_html( rh_search_result_text( 'map_cta', $current_lang ) ); ?></a>
													<?php endif; ?>
													<?php if ( ! empty( $card['url'] ) ) : ?>
														<a href="<?php echo esc_url( $card['url'] ); ?>" rel="nofollow noopener" target="_blank"><?php echo esc_html( rh_search_result_text( 'open_site', $current_lang ) ); ?></a>
													<?php endif; ?>
												</div>
											</article>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php elseif ( $show_empty_fallback ) : ?>
			<section class="rh-search-template__section rh-search-template__section--action-tabs" aria-labelledby="<?php echo esc_attr( $actions_id ); ?>">
				<h2 id="<?php echo esc_attr( $actions_id ); ?>"><?php echo esc_html( rh_search_result_text( 'actions_generic', $current_lang ) ); ?></h2>
				<p class="rh-search-template__empty-state"><?php echo esc_html( rh_search_result_text( 'no_variant_route', $current_lang ) ); ?></p>
			</section>
		<?php endif; ?>

		<?php if ( $show_action_map ) : ?>
			<?php
			get_template_part(
				'template-parts/map/map-component',
				null,
				array(
					'component_id'           => $action_map_id,
					'component_aria_label'   => __( 'Карта вариантов действий', 'recycle-helper' ),
					'component_heading'      => __( 'Карта вариантов действий', 'recycle-helper' ),
					'focus_target'           => true,
					'mode'                   => 'map',
					'default_material'       => 'all',
					'default_category'       => 'all',
					'show_material_filters'  => false,
					'show_material_filter_label' => false,
					'show_point_type_filter' => false,
					'lock_material'          => false,
					'explicit_point_ids'     => $action_map_point_ids,
				)
			);
			?>
		<?php endif; ?>

		<?php if ( $has_disposal_map ) : ?>
			<?php
			get_template_part(
				'template-parts/map/map-component',
				null,
				array(
					'component_id'           => $disposal_map_id,
					'component_aria_label'   => __( 'Карта пунктов приёма', 'recycle-helper' ),
					'component_heading'      => __( 'Карта пунктов приёма', 'recycle-helper' ),
					'focus_target'           => true,
					'mode'                   => 'map',
					'default_material'       => $disposal_map_material_code ?: 'all',
					'default_category'       => $disposal_map_point_type ?: 'all',
					'show_material_filters'  => empty( $disposal_map_point_ids ),
					'show_material_filter_label' => false,
					'show_point_type_filter' => false,
					'lock_material'          => false,
					'explicit_point_ids'     => $disposal_map_point_ids,
				)
			);
			?>
		<?php endif; ?>
		<?php
	}
}

while ( have_posts() ) :
	the_post();

	$post_id        = get_the_ID();
	$current_lang   = get_query_var( 'lang' );
	$current_lang   = $current_lang ? $current_lang : ( function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : '' );
	$categories     = get_the_terms( $post_id, 'material_category' );
	$category_ids   = ( $categories && ! is_wp_error( $categories ) ) ? wp_list_pluck( $categories, 'term_id' ) : array();
	$lead           = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 38, '…' );
	$warning_title  = rh_search_result_field( 'warning_title' );
	$warning_text   = rh_search_result_field( 'warning_text' );
	$accepts        = rh_search_result_lines( rh_search_result_field( 'accepts' ) );
	$rejects        = rh_search_result_lines( rh_search_result_field( 'rejects' ) );
	$tips           = rh_search_result_lines( rh_search_result_field( 'tips' ) );
	$variant_options = rh_search_result_variant_options( $post_id, $current_lang );
	$default_variant = $variant_options ? 'led' : '';
	$action_state = rh_search_result_build_action_state( $post_id, $current_lang, $default_variant );
	$variant_states = array();

	if ( $variant_options ) {
		foreach ( array_keys( $variant_options ) as $variant_code ) {
			$variant_states[ $variant_code ] = rh_search_result_build_action_state( $post_id, $current_lang, $variant_code );
		}
	}

	$map_material_code = $action_state['map_material_code'] ?? '';
	$disposal_map_material_code = $action_state['disposal_map_material_code'] ?? '';
	$hero_thumbnail_id = function_exists( 'rh_get_search_result_effective_thumbnail_id' ) ? rh_get_search_result_effective_thumbnail_id( $post_id ) : get_post_thumbnail_id( $post_id );
	$hero_material_code = $disposal_map_material_code ?: $map_material_code;
	$hero_materials = function_exists( 'rh_get_map_material_config' ) ? rh_get_map_material_config( $current_lang ) : array();
	$hero_material = ( $hero_material_code && isset( $hero_materials[ $hero_material_code ] ) ) ? $hero_materials[ $hero_material_code ] : array();

	$faq_items      = rh_search_result_rows( rh_search_result_field( 'faq_items' ) );
	$faq_items      = array_values(
		array_filter(
			$faq_items,
			static function ( $faq_item ) {
				return ! empty( $faq_item[0] ) && ! empty( $faq_item[1] );
			}
		)
	);
	$breadcrumbs    = array(
		array(
			'name' => __( 'Главная', 'recycle-helper' ),
			'url'  => rh_localized_url( '/' ),
		),
		array(
			'name' => __( 'Куда выбросить?', 'recycle-helper' ),
			'url'  => get_post_type_archive_link( 'material' ),
		),
		array(
			'name' => get_the_title(),
			'url'  => get_permalink(),
		),
	);

	$read_also = array();

	if ( $category_ids ) {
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
						'terms'    => $category_ids,
					),
				),
			)
		);

		$related_templates = get_posts(
			array(
				'post_type'        => 'search_result',
				'post_status'      => 'publish',
				'posts_per_page'   => 2,
				'post__not_in'     => array( $post_id ),
				'suppress_filters' => false,
				'tax_query'        => array(
					array(
						'taxonomy' => 'material_category',
						'field'    => 'term_id',
						'terms'    => $category_ids,
					),
				),
			)
		);

		$read_also = array_merge( $article_links, $related_templates );
	}
	?>

	<nav class="rh-breadcrumbs" aria-label="<?php esc_attr_e( 'Хлебные крошки', 'recycle-helper' ); ?>">
		<a href="<?php echo esc_url( $breadcrumbs[0]['url'] ); ?>"><?php echo esc_html( $breadcrumbs[0]['name'] ); ?></a>
		<span aria-hidden="true">→</span>
		<a href="<?php echo esc_url( $breadcrumbs[1]['url'] ); ?>"><?php echo esc_html( $breadcrumbs[1]['name'] ); ?></a>
		<span aria-hidden="true">→</span>
		<span class="is-current"><?php echo esc_html( $breadcrumbs[2]['name'] ); ?></span>
	</nav>

	<article class="rh-search-template">
		<header class="rh-search-template__hero">
			<figure class="rh-search-template__media" aria-hidden="true">
				<?php if ( $hero_thumbnail_id ) : ?>
					<?php echo wp_get_attachment_image( $hero_thumbnail_id, 'medium', false, array( 'class' => 'rh-search-template__image', 'loading' => 'eager' ) ); ?>
				<?php else : ?>
					<span>📷</span>
				<?php endif; ?>
			</figure>

			<div class="rh-search-template__intro">
				<?php if ( $hero_material || ( $categories && ! is_wp_error( $categories ) ) ) : ?>
					<div class="rh-search-template__chips" aria-label="<?php esc_attr_e( 'Категории', 'recycle-helper' ); ?>">
						<?php if ( $hero_material ) : ?>
							<span
								class="rh-material-chip rh-material-chip--active rh-search-template__material-chip"
								data-material-filter="<?php echo esc_attr( $hero_material['code'] ); ?>"
								style="--rh-material-color: <?php echo esc_attr( $hero_material['color'] ); ?>; --rh-material-bg: <?php echo esc_attr( $hero_material['background'] ); ?>;"
							>
								<?php if ( ! empty( $hero_material['icon_url'] ) ) : ?>
									<img class="rh-material-chip__icon" src="<?php echo esc_url( $hero_material['icon_url'] ); ?>" alt="" aria-hidden="true">
								<?php else : ?>
									<span class="rh-material-chip__dot" aria-hidden="true"></span>
								<?php endif; ?>
								<span><?php echo esc_html( $hero_material['label'] ); ?></span>
							</span>
						<?php else : ?>
							<?php foreach ( $categories as $category ) : ?>
								<span class="rh-tag rh-tag--category"><?php echo esc_html( $category->name ); ?></span>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<h1><?php the_title(); ?></h1>

				<?php if ( $lead ) : ?>
					<p><?php echo esc_html( $lead ); ?></p>
				<?php endif; ?>

				<?php if ( $variant_options ) : ?>
					<div class="rh-search-variant-selector" role="radiogroup" aria-label="<?php echo esc_attr( rh_search_result_text( 'variant', $current_lang ) ); ?>" data-search-variant-selector>
						<?php foreach ( $variant_options as $variant ) : ?>
							<button
								class="rh-search-variant-selector__button<?php echo $default_variant === $variant['code'] ? ' is-active' : ''; ?>"
								type="button"
								role="radio"
								aria-checked="<?php echo $default_variant === $variant['code'] ? 'true' : 'false'; ?>"
								tabindex="<?php echo $default_variant === $variant['code'] ? '0' : '-1'; ?>"
								data-search-variant-button
								data-variant="<?php echo esc_attr( $variant['code'] ); ?>"
							>
								<?php echo esc_html( $variant['label'] ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</header>

		<?php if ( $warning_title || $warning_text ) : ?>
			<section class="rh-search-template__warning" <?php echo $warning_title ? 'aria-labelledby="rh-search-warning"' : ''; ?>>
				<span aria-hidden="true">
					<img src="<?php echo esc_url( rh_get_versioned_theme_asset_url( 'assets/img/attention.svg' ) ); ?>" alt="">
				</span>
				<div>
					<?php if ( $warning_title ) : ?>
						<h2 id="rh-search-warning"><?php echo esc_html( $warning_title ); ?></h2>
					<?php endif; ?>
					<?php if ( $warning_text ) : ?>
						<p><?php echo esc_html( $warning_text ); ?></p>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $variant_options ) : ?>
			<div class="rh-search-variant-results" data-search-variant-results data-selected-variant="<?php echo esc_attr( $default_variant ); ?>">
				<?php foreach ( $variant_options as $variant ) : ?>
					<?php $is_active_variant = $default_variant === $variant['code']; ?>
					<div
						class="rh-search-variant-panel<?php echo $is_active_variant ? ' is-active' : ''; ?>"
						data-search-variant-panel="<?php echo esc_attr( $variant['code'] ); ?>"
						data-resolver-variant="<?php echo esc_attr( $variant['code'] ); ?>"
						<?php if ( ! $is_active_variant ) : ?>
							hidden
						<?php endif; ?>
					>
						<?php rh_search_result_render_action_state( $variant_states[ $variant['code'] ] ?? array(), $current_lang, '-' . $variant['code'], true ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<?php rh_search_result_render_action_state( $action_state, $current_lang ); ?>
		<?php endif; ?>

		<?php if ( $accepts || $rejects || $tips ) : ?>
			<section class="rh-search-template__section" aria-labelledby="rh-search-conditions">
				<h2 id="rh-search-conditions"><?php esc_html_e( 'Важные условия', 'recycle-helper' ); ?></h2>
				<div class="rh-condition-grid">
					<?php
					$condition_columns = array(
						array( 'title' => __( 'Принимают', 'recycle-helper' ), 'icon' => '✅', 'items' => $accepts ),
						array( 'title' => __( 'Не принимают', 'recycle-helper' ), 'icon' => '❌', 'items' => $rejects ),
						array( 'title' => __( 'Полезно знать', 'recycle-helper' ), 'icon' => 'ℹ️', 'items' => $tips ),
					);
					?>
					<?php foreach ( $condition_columns as $column ) : ?>
						<?php if ( empty( $column['items'] ) ) { continue; } ?>
						<div class="rh-condition-card">
							<h3><span aria-hidden="true"><?php echo esc_html( $column['icon'] ); ?></span><?php echo esc_html( $column['title'] ); ?></h3>
							<ul>
								<?php foreach ( $column['items'] as $item ) : ?>
									<li><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $faq_items ) : ?>
			<section class="rh-search-template__section rh-search-template__section--muted" aria-labelledby="rh-search-faq">
				<h2 id="rh-search-faq"><?php esc_html_e( 'Частые вопросы', 'recycle-helper' ); ?></h2>
				<div class="rh-faq-list">
					<?php foreach ( $faq_items as $faq_item ) : ?>
						<?php
						$question = $faq_item[0] ?? '';
						$answer   = $faq_item[1] ?? '';

						if ( '' === $question || '' === $answer ) {
							continue;
						}
						?>
						<article>
							<h3><?php echo esc_html( $question ); ?></h3>
							<p><?php echo esc_html( $answer ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $read_also ) : ?>
			<section class="rh-search-template__section" aria-labelledby="rh-search-read-also">
				<h2 id="rh-search-read-also"><?php esc_html_e( 'Читать также', 'recycle-helper' ); ?></h2>
				<div class="rh-materials__grid">
					<?php
					foreach ( $read_also as $related_post ) {
						get_template_part( 'template-parts/material-card', null, array( 'post' => $related_post ) );
					}
					?>
				</div>
			</section>
		<?php endif; ?>

	</article>

	<?php
	$faq_schema_items = array();

	foreach ( $faq_items as $faq_item ) {
		$question = $faq_item[0] ?? '';
		$answer   = $faq_item[1] ?? '';

		if ( '' === $question || '' === $answer ) {
			continue;
		}

		$faq_schema_items[] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( $question ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => wp_strip_all_tags( $answer ),
			),
		);
	}

	rh_print_json_ld_graph(
		array(
			rh_get_post_article_schema( $post_id ),
			rh_get_breadcrumb_schema( $breadcrumbs ),
			$faq_schema_items ? array(
				'@type'      => 'FAQPage',
				'mainEntity' => $faq_schema_items,
			) : null,
		)
	);
endwhile;

get_footer();
