<?php
/**
 * Поля для CPT «material», через плагин Advanced Custom Fields (бесплатная версия достаточно).
 * Этот файл подключается из functions.php только если ACF уже установлен и активирован —
 * поставьте плагин первым делом, иначе поля просто не появятся в админке.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	return;
}

if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page(
		array(
			'page_title' => 'Региональные настройки',
			'menu_title' => 'Регион',
			'menu_slug'  => 'rh-region-settings',
			'capability' => 'manage_options',
			'redirect'   => false,
		)
	);
}

function rh_acf_map_material_code_choices() {
	$choices   = array();
	$materials = function_exists( 'rh_get_map_material_config' ) ? rh_get_map_material_config( 'ru' ) : array();

	foreach ( $materials as $code => $material ) {
		$choices[ $code ] = sprintf( '%s — %s', $code, $material['label'] ?? $code );
	}

	return $choices;
}

acf_add_local_field_group(
	array(
		'key'      => 'group_region_settings',
		'title'    => 'Регион — настройки сайта',
		'fields'   => array(
			array(
				'key'           => 'field_region_message',
				'label'         => 'Как это работает',
				'name'          => '',
				'type'          => 'message',
				'message'       => 'Сейчас сайт остаётся про Вильнюс. Эти поля нужны, чтобы все региональные тексты брались из одного места и позже сайт можно было масштабировать.',
				'new_lines'     => 'wpautop',
				'esc_html'      => 0,
			),
			array(
				'key'           => 'field_country_code',
				'label'         => 'Код страны',
				'name'          => 'country_code',
				'type'          => 'text',
				'default_value' => 'LT',
			),
			array(
				'key'           => 'field_country_name',
				'label'         => 'Страна — именительный падеж',
				'name'          => 'country_name',
				'type'          => 'text',
				'default_value' => 'Литва',
			),
			array(
				'key'           => 'field_country_name_genitive',
				'label'         => 'Страна — родительный падеж',
				'name'          => 'country_name_genitive',
				'type'          => 'text',
				'default_value' => 'Литвы',
			),
			array(
				'key'           => 'field_country_name_prepositional',
				'label'         => 'Страна — предложный падеж',
				'name'          => 'country_name_prepositional',
				'type'          => 'text',
				'default_value' => 'Литве',
			),
			array(
				'key'           => 'field_country_in',
				'label'         => 'Страна — с предлогом',
				'name'          => 'country_in',
				'type'          => 'text',
				'default_value' => 'в Литве',
			),
			array(
				'key'           => 'field_region_key',
				'label'         => 'Ключ региона',
				'name'          => 'region_key',
				'type'          => 'text',
				'default_value' => 'vilnius',
			),
			array(
				'key'           => 'field_region_name',
				'label'         => 'Регион — именительный падеж',
				'name'          => 'region_name',
				'type'          => 'text',
				'default_value' => 'Вильнюс',
			),
			array(
				'key'           => 'field_region_name_genitive',
				'label'         => 'Регион — родительный падеж',
				'name'          => 'region_name_genitive',
				'type'          => 'text',
				'default_value' => 'Вильнюса',
			),
			array(
				'key'           => 'field_region_name_prepositional',
				'label'         => 'Регион — предложный падеж',
				'name'          => 'region_name_prepositional',
				'type'          => 'text',
				'default_value' => 'Вильнюсе',
			),
			array(
				'key'           => 'field_region_in',
				'label'         => 'Регион — с предлогом',
				'name'          => 'region_in',
				'type'          => 'text',
				'default_value' => 'в Вильнюсе',
			),
			array(
				'key'           => 'field_region_adjective_government',
				'label'         => 'Прилагательное для самоуправления',
				'name'          => 'region_adjective_government',
				'type'          => 'text',
				'default_value' => 'Вильнюсского',
			),
			array(
				'key'           => 'field_map_center_lat',
				'label'         => 'Центр карты — широта',
				'name'          => 'map_center_lat',
				'type'          => 'text',
				'default_value' => '54.6872',
			),
			array(
				'key'           => 'field_map_center_lng',
				'label'         => 'Центр карты — долгота',
				'name'          => 'map_center_lng',
				'type'          => 'text',
				'default_value' => '25.2797',
			),
			array(
				'key'           => 'field_region_container_cards',
				'label'         => 'Карточки контейнеров',
				'name'          => 'region_container_cards',
				'type'          => 'textarea',
				'instructions'  => 'Одна карточка в строке: key | заголовок | текст. Ключи: yellow, green, blue, orange, black. Если оставить пустым, используются дефолтные карточки Вильнюса.',
				'default_value' => "yellow | Жёлтый контейнер | Упаковка: пластик, металл, тетрапак и упаковочный пенопласт\ngreen | Зелёный контейнер | Стеклянные бутылки и банки без депозитного знака\nblue | Синий контейнер | Бумага и картон без ламинации\norange | Оранжевый пакет | Пищевые отходы, если во дворе есть такой сбор\nblack | Чёрный контейнер | Смешанные бытовые отходы, которые не подходят для переработки",
				'rows'          => 7,
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'options_page',
					'operator' => '==',
					'value'    => 'rh-region-settings',
				),
			),
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'rh_region',
				),
			),
		),
	)
);

acf_add_local_field_group(
	array(
		'key'      => 'group_point',
		'title'    => 'Пункт приема — данные карты',
		'fields'   => array(
			array(
				'key'       => 'field_point_message',
				'label'     => 'Публичные данные',
				'name'      => '',
				'type'      => 'message',
				'message'   => 'Заполняйте только проверенные публичные данные. На карту попадут опубликованные пункты с широтой и долготой.',
				'new_lines' => 'wpautop',
				'esc_html'  => 0,
			),
			array(
				'key'      => 'field_point_address',
				'label'    => 'Адрес',
				'name'     => 'point_address',
				'type'     => 'text',
				'required' => 1,
			),
			array(
				'key'          => 'field_point_lat',
				'label'        => 'Latitude',
				'name'         => 'point_lat',
				'type'         => 'number',
				'instructions' => 'Например: 54.6872',
				'required'     => 1,
				'step'         => 'any',
			),
			array(
				'key'          => 'field_point_lng',
				'label'        => 'Longitude',
				'name'         => 'point_lng',
				'type'         => 'number',
				'instructions' => 'Например: 25.2797',
				'required'     => 1,
				'step'         => 'any',
			),
			array(
				'key'           => 'field_point_type',
				'label'         => 'Тип точки',
				'name'          => 'point_type',
				'type'          => 'select',
				'choices'       => function_exists( 'rh_get_point_types' ) ? rh_get_point_types() : array(),
				'default_value' => 'container',
				'return_format' => 'value',
				'required'      => 1,
			),
			array(
				'key'          => 'field_point_materials',
				'label'        => 'Что принимает',
				'name'         => 'point_materials',
				'type'         => 'textarea',
				'instructions' => 'Один материал в строке или через запятую: пластик, стекло, батарейки.',
				'rows'         => 4,
			),
			array(
				'key'   => 'field_point_provider',
				'label' => 'Оператор / provider',
				'name'  => 'point_provider',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_point_hours',
				'label' => 'Часы работы',
				'name'  => 'point_hours',
				'type'  => 'textarea',
				'rows'  => 3,
			),
			array(
				'key'   => 'field_point_note',
				'label' => 'Комментарий / условия',
				'name'  => 'point_note',
				'type'  => 'textarea',
				'rows'  => 3,
			),
			array(
				'key'   => 'field_point_source_url',
				'label' => 'Source URL',
				'name'  => 'point_source_url',
				'type'  => 'url',
			),
			array(
				'key'            => 'field_point_verified_at',
				'label'          => 'Дата проверки',
				'name'           => 'point_verified_at',
				'type'           => 'date_picker',
				'display_format' => 'd.m.Y',
				'return_format'  => 'Y-m-d',
				'first_day'      => 1,
			),
			array(
				'key'           => 'field_point_region_key',
				'label'         => 'Ключ региона',
				'name'          => 'point_region_key',
				'type'          => 'text',
				'instructions'  => 'Пока используйте vilnius. Пустое значение считается нейтральным fallback для текущего региона.',
				'default_value' => function_exists( 'rh_get_region_value' ) ? rh_get_region_value( 'region_key', 'vilnius' ) : 'vilnius',
			),
			array(
				'key'          => 'field_point_source',
				'label'        => 'Источник импорта',
				'name'         => 'point_source',
				'type'         => 'select',
				'choices'      => array(
					'manual' => 'Ручной ввод',
					'vasa'   => 'VASA',
					'atvr'   => 'ATVR / GPAIS',
					'epa'    => 'EPA',
				),
				'allow_null'   => 1,
				'return_format'=> 'value',
			),
			array(
				'key'   => 'field_point_import_id',
				'label' => 'ID строки в источнике',
				'name'  => 'point_import_id',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_point_import_reason',
				'label' => 'Причина включения',
				'name'  => 'point_import_reason',
				'type'  => 'textarea',
				'rows'  => 3,
			),
			array(
				'key'   => 'field_point_imported_at',
				'label' => 'Дата импорта',
				'name'  => 'point_imported_at',
				'type'  => 'text',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'rh_point',
				),
			),
		),
	)
);

acf_add_local_field_group(
	array(
		'key'      => 'group_material',
		'title'    => 'Материал — детали',
		'fields'   => array(
			array(
				'key'   => 'field_tldr',
				'label' => 'Коротко: главное (TL;DR)',
				'name'  => 'tldr',
				'type'  => 'wysiwyg',
				'instructions' => 'Обычный список из 3-5 пунктов — галочки добавляются стилями сайта автоматически.',
			),
			array(
				'key'   => 'field_tip',
				'label' => 'Подсказка (💡)',
				'name'  => 'tip',
				'type'  => 'textarea',
			),
			array(
				'key'          => 'field_search_keywords',
				'label'        => 'Ключевые слова и синонимы для поиска',
				'name'         => 'search_keywords',
				'type'         => 'textarea',
				'instructions' => 'По одному варианту в строке или через запятую: батарейка, батарейки, пальчиковая батарейка.',
			),
			array(
				'key'      => 'field_container_color',
				'label'    => 'Цвет контейнера',
				'name'     => 'container_color',
				'type'     => 'select',
				'choices'  => array(
					'yellow' => 'Жёлтый',
					'green'  => 'Зелёный',
					'blue'   => 'Синий',
					'orange' => 'Оранжевый',
					'black'  => 'Чёрный (смешанные)',
					'none'   => 'Сдать отдельно',
				),
				'default_value' => 'none',
				'return_format' => 'value',
			),
			array(
				'key'           => 'field_dropoff_method',
				'label'         => 'Способ сдачи',
				'name'          => 'dropoff_method',
				'type'          => 'select',
				'instructions'  => 'Заполняйте только для материалов без контейнера.',
				'choices'       => function_exists( 'rh_get_material_dropoff_methods' ) ? rh_get_material_dropoff_methods() : array(),
				'allow_null'    => 1,
				'return_format' => 'value',
			),
			array(
				'key'   => 'field_ai_confidence_note',
				'label' => 'Заметка про точность ИИ (опционально)',
				'name'  => 'ai_confidence_note',
				'type'  => 'text',
				'instructions' => 'Например: «ИИ может путать с обычной банкой — проверьте маркировку».',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'material',
				),
			),
		),
	)
);

acf_add_local_field_group(
	array(
		'key'      => 'group_search_result',
		'title'    => 'EDITORIAL / SEO — публичный текст страницы',
		'fields'   => array(
			array(
				'key'          => 'field_search_result_keywords',
				'label'        => 'Ключевые слова и синонимы для поиска',
				'name'         => 'search_keywords',
				'type'         => 'textarea',
				'instructions' => 'Редакционные синонимы для поиска по этой локализованной странице. По одному варианту в строке или через запятую.',
			),
			array(
				'key'          => 'field_search_result_warning_title',
				'label'        => 'Предупреждение — заголовок',
				'name'         => 'warning_title',
				'type'         => 'text',
				'instructions' => 'Например: Требует особой утилизации.',
			),
			array(
				'key'          => 'field_search_result_warning_text',
				'label'        => 'Предупреждение — текст',
				'name'         => 'warning_text',
				'type'         => 'textarea',
			),
			array(
				'key'          => 'field_search_result_accepts',
				'label'        => 'Важные условия — принимают',
				'name'         => 'accepts',
				'type'         => 'textarea',
				'instructions' => 'Один пункт в строке.',
			),
			array(
				'key'          => 'field_search_result_rejects',
				'label'        => 'Важные условия — не принимают',
				'name'         => 'rejects',
				'type'         => 'textarea',
				'instructions' => 'Один пункт в строке.',
			),
			array(
				'key'          => 'field_search_result_tips',
				'label'        => 'Важные условия — полезно знать',
				'name'         => 'tips',
				'type'         => 'textarea',
				'instructions' => 'Один пункт в строке.',
			),
			array(
				'key'          => 'field_search_result_faq',
				'label'        => 'FAQ',
				'name'         => 'faq_items',
				'type'         => 'textarea',
				'instructions' => 'Один вопрос в строке: Вопрос | Ответ.',
			),
			array(
				'key'          => 'field_search_result_note',
				'label'        => 'Редакционная заметка (опционально)',
				'name'         => 'editorial_note',
				'type'         => 'textarea',
				'instructions' => 'Внутренняя заметка для редакции. На сайте не выводится автоматически.',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'search_result',
				),
			),
		),
	)
);

acf_add_local_field_group(
	array(
		'key'      => 'group_search_result_advanced_legacy',
		'title'    => 'ADVANCED / LEGACY — обычно не редактировать вручную',
		'fields'   => array(
			array(
				'key'           => 'field_search_result_map_material_code',
				'label'         => 'Legacy map_material_code',
				'name'          => 'map_material_code',
				'type'          => 'select',
				'instructions'  => 'Старый fallback для карты. Для новых страниц используйте material в LOCAL RULES / disposal_routes.',
				'choices'       => rh_acf_map_material_code_choices(),
				'allow_null'    => 1,
				'return_format' => 'value',
			),
			array(
				'key'          => 'field_search_result_disposal_options',
				'label'        => 'Legacy disposal_options',
				'name'         => 'disposal_options',
				'type'         => 'textarea',
				'instructions' => 'Старый текстовый fallback: Название | Метка | Текст. Для новых страниц используйте LOCAL RULES / disposal_routes.',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'search_result',
				),
			),
		),
	)
);
