<?php
/**
 * Базовая настройка темы: поддержка возможностей WP, меню, подключение стилей/скриптов.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Возможности темы.
 */
function rh_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Меню — соответствуют пунктам, которые сейчас в шапке и футере в Figma.
	register_nav_menus(
		array(
			'primary' => __( 'Главное меню (в выпадающем списке)', 'recycle-helper' ),
			'footer'  => __( 'Футер', 'recycle-helper' ),
		)
	);
}
add_action( 'after_setup_theme', 'rh_theme_setup' );

/**
 * Возвращает URL внутри текущего языка Polylang.
 */
function rh_get_current_language_slug( $lang = '' ) {
	$lang = strtolower( sanitize_key( (string) $lang ) );

	if ( 'ua' === $lang ) {
		$lang = 'uk';
	}

	if ( in_array( $lang, array( 'ru', 'lt', 'en', 'uk' ), true ) ) {
		return $lang;
	}

	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$request_path = parse_url( $request_uri, PHP_URL_PATH );

	if ( is_string( $request_path ) && preg_match( '#^/(ru|lt|en|uk)(?:/|$)#', $request_path, $matches ) ) {
		return $matches[1];
	}

	$query_lang = get_query_var( 'lang' );
	$query_lang = strtolower( sanitize_key( (string) $query_lang ) );

	if ( 'ua' === $query_lang ) {
		$query_lang = 'uk';
	}

	if ( in_array( $query_lang, array( 'ru', 'lt', 'en', 'uk' ), true ) ) {
		return $query_lang;
	}

	if ( function_exists( 'pll_current_language' ) ) {
		$pll_lang = strtolower( sanitize_key( (string) pll_current_language( 'slug' ) ) );

		if ( 'ua' === $pll_lang ) {
			$pll_lang = 'uk';
		}

		if ( in_array( $pll_lang, array( 'ru', 'lt', 'en', 'uk' ), true ) ) {
			return $pll_lang;
		}
	}

	$locale_lang = strtolower( substr( (string) get_locale(), 0, 2 ) );

	if ( 'ua' === $locale_lang ) {
		$locale_lang = 'uk';
	}

	if ( in_array( $locale_lang, array( 'ru', 'lt', 'en', 'uk' ), true ) ) {
		return $locale_lang;
	}

	return 'ru';
}

function rh_localized_url( $path = '/', $lang = '' ) {
	$lang = rh_get_current_language_slug( $lang );

	// Every language lives in its own folder (/ru/, /lt/, /en/, /uk/). The address is built directly,
	// because Polylang's home URL can point to another language when a page has no translation.
	if ( function_exists( 'pll_home_url' ) ) {
		return untrailingslashit( (string) get_option( 'home' ) ) . '/' . $lang . '/' . ltrim( $path, '/' );
	}

	return home_url( $path );
}

function rh_normalize_map_language( $lang = '' ) {
	return rh_get_current_language_slug( $lang );
}

function rh_get_map_ui_texts( $lang = '' ) {
	$lang  = rh_normalize_map_language( $lang );
	$texts = array(
		'ru' => array(
			'pointFallbackTitle' => 'Пункт приёма',
			'loadingTitle'       => 'Загружаем точки...',
			'emptyTitle'         => 'Пока нет точек на карте',
			'emptyText'          => 'Мы подготовили карту и фильтры. Когда появятся проверенные адреса, они отобразятся здесь.',
			'errorTitle'         => 'Не получилось загрузить точки',
			'errorText'          => 'Обновите страницу или попробуйте позже.',
			'depositSoonTitle'   => 'Депозит-автоматы: скоро',
			'depositSoonText'    => 'Данных по тароматам пока нет. Категория останется на карте и появится здесь после подключения источника.',
			'tilesMissingText'   => 'Базовая карта появится после загрузки PMTiles-файла Литвы.',
			'mapUnavailableTitle'=> 'Карта временно недоступна',
			'mapUnavailableText' => 'Не удалось загрузить библиотеку карты. Список точек появится здесь, когда подключение восстановится.',
			'materialsFilterLabel' => 'Что можно сдать',
			'materialsAll'       => 'Все материалы',
			'materialsMore'      => 'Ещё %d',
			'materialsReset'     => 'Сбросить',
			'materialsApply'     => 'Применить',
			'openPointOnMapLabel' => 'Показать на карте',
			'nearbyFilterLabel' => 'Рядом со мной',
			'locateButton'      => 'Показать рядом',
			'locateButtonLoading' => 'Определяем...',
			'locateSuccess'     => 'Список отсортирован по расстоянию.',
			'locateDenied'      => 'Геолокация не включена.',
			'locateUnavailable' => 'Не удалось определить местоположение.',
			'locateInsecure'    => 'Геолокация работает только на HTTPS. Откройте карту через https://recycle.local.',
			'nearbyMaterialStatus' => 'Ближайшие пункты для {material}: {distance} от вас.',
			'listSummary'       => 'Показаны ближайшие {shown} из {total}.',
			'pointTypeFilterLabel' => 'Тип пункта',
			'pointTypeAll'       => 'Все типы',
			'pointTypeContainer' => 'Контейнерные площадки',
			'pointTypeDeposit'   => 'Депозитные автоматы',
			'pointTypeHazardous' => 'Пункты опасных отходов (EMP)',
		),
		'lt' => array(
			'pointFallbackTitle' => 'Priėmimo punktas',
			'loadingTitle'       => 'Įkeliami punktai...',
			'emptyTitle'         => 'Žemėlapyje kol kas nėra punktų',
			'emptyText'          => 'Žemėlapis ir filtrai paruošti. Patikrinti adresai bus rodomi čia.',
			'errorTitle'         => 'Nepavyko įkelti punktų',
			'errorText'          => 'Atnaujinkite puslapį arba bandykite vėliau.',
			'depositSoonTitle'   => 'Taromatai: netrukus',
			'depositSoonText'    => 'Taromatų duomenų kol kas nėra. Kategorija liks žemėlapyje ir atsiras čia prijungus šaltinį.',
			'tilesMissingText'   => 'Bazinis žemėlapis atsiras įkėlus Lietuvos PMTiles failą.',
			'mapUnavailableTitle'=> 'Žemėlapis laikinai nepasiekiamas',
			'mapUnavailableText' => 'Nepavyko įkelti žemėlapio bibliotekos. Punktų sąrašas atsiras čia atkūrus ryšį.',
			'materialsFilterLabel' => 'Ką galima atiduoti',
			'materialsAll'       => 'Visos medžiagos',
			'materialsMore'      => 'Dar %d',
			'materialsReset'     => 'Išvalyti',
			'materialsApply'     => 'Taikyti',
			'openPointOnMapLabel' => 'Rodyti žemėlapyje',
			'nearbyFilterLabel' => 'Šalia manęs',
			'locateButton'      => 'Rodyti netoliese',
			'locateButtonLoading' => 'Nustatoma...',
			'locateSuccess'     => 'Sąrašas surikiuotas pagal atstumą.',
			'locateDenied'      => 'Geolokacija neįjungta.',
			'locateUnavailable' => 'Nepavyko nustatyti vietos.',
			'locateInsecure'    => 'Geolokacija veikia tik per HTTPS. Atidarykite žemėlapį per https://recycle.local.',
			'nearbyMaterialStatus' => 'Artimiausi punktai: {material}, {distance} nuo jūsų.',
			'listSummary'       => 'Rodomi artimiausi {shown} iš {total}.',
			'pointTypeFilterLabel' => 'Punkto tipas',
			'pointTypeAll'       => 'Visi tipai',
			'pointTypeContainer' => 'Konteinerių aikštelės',
			'pointTypeDeposit'   => 'Taromatai',
			'pointTypeHazardous' => 'Pavojingų atliekų punktai (EMP)',
		),
		'en' => array(
			'pointFallbackTitle' => 'Collection point',
			'loadingTitle'       => 'Loading points...',
			'emptyTitle'         => 'No points on the map yet',
			'emptyText'          => 'The map and filters are ready. Verified addresses will appear here.',
			'errorTitle'         => 'Could not load points',
			'errorText'          => 'Refresh the page or try again later.',
			'depositSoonTitle'   => 'Deposit machines: coming soon',
			'depositSoonText'    => 'Deposit machine data is not available yet. This category will stay on the map and appear here after the source is connected.',
			'tilesMissingText'   => 'The base map will appear after the Lithuania PMTiles file is loaded.',
			'mapUnavailableTitle'=> 'Map temporarily unavailable',
			'mapUnavailableText' => 'Could not load the map library. The point list will appear here when the connection is restored.',
			'materialsFilterLabel' => 'What can be dropped off',
			'materialsAll'       => 'All materials',
			'materialsMore'      => 'More %d',
			'materialsReset'     => 'Reset',
			'materialsApply'     => 'Apply',
			'openPointOnMapLabel' => 'Show on map',
			'nearbyFilterLabel' => 'Near me',
			'locateButton'      => 'Show nearby',
			'locateButtonLoading' => 'Locating...',
			'locateSuccess'     => 'The list is sorted by distance.',
			'locateDenied'      => 'Location access is not enabled.',
			'locateUnavailable' => 'Could not determine your location.',
			'locateInsecure'    => 'Location works only over HTTPS. Open the map at https://recycle.local.',
			'nearbyMaterialStatus' => 'Nearest points for {material}: {distance} from you.',
			'listSummary'       => 'Showing nearest {shown} of {total}.',
			'pointTypeFilterLabel' => 'Point type',
			'pointTypeAll'       => 'All types',
			'pointTypeContainer' => 'Container sites',
			'pointTypeDeposit'   => 'Deposit machines',
			'pointTypeHazardous' => 'Hazardous waste points (EMP)',
		),
		'uk' => array(
			'pointFallbackTitle' => 'Пункт прийому',
			'loadingTitle'       => 'Завантажуємо точки...',
			'emptyTitle'         => 'Поки що на карті немає точок',
			'emptyText'          => 'Ми підготували карту і фільтри. Коли з’являться перевірені адреси, вони відобразяться тут.',
			'errorTitle'         => 'Не вдалося завантажити точки',
			'errorText'          => 'Оновіть сторінку або спробуйте пізніше.',
			'depositSoonTitle'   => 'Депозитні автомати: незабаром',
			'depositSoonText'    => 'Даних про таромати поки немає. Категорія залишиться на карті й з’явиться тут після підключення джерела.',
			'tilesMissingText'   => 'Базова карта з’явиться після завантаження PMTiles-файлу Литви.',
			'mapUnavailableTitle'=> 'Карта тимчасово недоступна',
			'mapUnavailableText' => 'Не вдалося завантажити бібліотеку карти. Список точок з’явиться тут, коли підключення відновиться.',
			'materialsFilterLabel' => 'Що можна здати',
			'materialsAll'       => 'Усі матеріали',
			'materialsMore'      => 'Ще %d',
			'materialsReset'     => 'Скинути',
			'materialsApply'     => 'Застосувати',
			'openPointOnMapLabel' => 'Показати на карті',
			'nearbyFilterLabel' => 'Поруч зі мною',
			'locateButton'      => 'Показати поруч',
			'locateButtonLoading' => 'Визначаємо...',
			'locateSuccess'     => 'Список відсортовано за відстанню.',
			'locateDenied'      => 'Геолокацію не увімкнено.',
			'locateUnavailable' => 'Не вдалося визначити місцезнаходження.',
			'locateInsecure'    => 'Геолокація працює тільки через HTTPS. Відкрийте карту через https://recycle.local.',
			'nearbyMaterialStatus' => 'Найближчі пункти для {material}: {distance} від вас.',
			'listSummary'       => 'Показано найближчі {shown} з {total}.',
			'pointTypeFilterLabel' => 'Тип пункту',
			'pointTypeAll'       => 'Усі типи',
			'pointTypeContainer' => 'Контейнерні майданчики',
			'pointTypeDeposit'   => 'Депозитні автомати',
			'pointTypeHazardous' => 'Пункти небезпечних відходів (EMP)',
		),
	);

	return $texts[ $lang ];
}

function rh_get_map_material_config( $lang = '' ) {
	$lang   = rh_normalize_map_language( $lang );
	$labels = array(
		'ru' => array(
			'MKA'     => array( 'label' => 'Смешанные', 'full_label' => 'Смешанные коммунальные отходы' ),
			'PAPER'   => array( 'label' => 'Бумага и картон', 'full_label' => 'Бумага и картон' ),
			'PACKAGING' => array( 'label' => 'Пластик, металл и упаковка', 'full_label' => 'Пластик, металл и комбинированная упаковка' ),
			'STIKL'   => array( 'label' => 'Стекло', 'full_label' => 'Стеклянная упаковка' ),
			'FOOD'    => array( 'label' => 'Пищевые отходы', 'full_label' => 'Пищевые отходы' ),
			'TEXTILE' => array( 'label' => 'Текстиль', 'full_label' => 'Текстиль' ),
			'COOKING_OIL' => array( 'label' => 'Пищевое масло', 'full_label' => 'Пищевое масло' ),
			'CONSTRUCTION' => array( 'label' => 'Строительные отходы', 'full_label' => 'Строительные отходы' ),
			'METAL' => array( 'label' => 'Металл', 'full_label' => 'Металлические отходы и изделия' ),
			'LAMPS' => array( 'label' => 'Лампочки', 'full_label' => 'Люминесцентные и ртутьсодержащие лампы' ),
			'BULKY' => array( 'label' => 'Крупногабаритные отходы', 'full_label' => 'Крупногабаритные отходы' ),
			'REUSE' => array( 'label' => 'Отдать вещи', 'full_label' => 'Повторное использование' ),
			'GREEN' => array( 'label' => 'Зелёные отходы', 'full_label' => 'Садовые и зелёные отходы' ),
			'ELECTRONICS' => array( 'label' => 'Электроника', 'full_label' => 'Электроника и бытовая техника' ),
			'BATTERIES' => array( 'label' => 'Батарейки и аккумуляторы', 'full_label' => 'Батарейки и аккумуляторы' ),
			'HAZARDOUS' => array( 'label' => 'Опасные отходы', 'full_label' => 'Бытовые опасные отходы' ),
			'TIRES' => array( 'label' => 'Шины', 'full_label' => 'Использованные шины' ),
		),
		'lt' => array(
			'MKA'     => array( 'label' => 'Mišrios', 'full_label' => 'Mišrios komunalinės atliekos' ),
			'PAPER'   => array( 'label' => 'Popierius ir kartonas', 'full_label' => 'Popierius ir kartonas' ),
			'PACKAGING' => array( 'label' => 'Plastikas, metalas ir pakuotės', 'full_label' => 'Plastiko, metalo ir kombinuotos pakuotės' ),
			'STIKL'   => array( 'label' => 'Stiklas', 'full_label' => 'Stiklo pakuotės' ),
			'FOOD'    => array( 'label' => 'Maisto atliekos', 'full_label' => 'Maisto atliekos' ),
			'TEXTILE' => array( 'label' => 'Tekstilė', 'full_label' => 'Tekstilė' ),
			'COOKING_OIL' => array( 'label' => 'Maistinis aliejus', 'full_label' => 'Maistinis aliejus' ),
			'CONSTRUCTION' => array( 'label' => 'Statybinės atliekos', 'full_label' => 'Statybinės atliekos' ),
			'METAL' => array( 'label' => 'Metalas', 'full_label' => 'Metalo atliekos ir gaminiai' ),
			'LAMPS' => array( 'label' => 'Lempos', 'full_label' => 'Dienos šviesos ir gyvsidabrio turinčios lempos' ),
			'BULKY' => array( 'label' => 'Didelių gabaritų atliekos', 'full_label' => 'Didelių gabaritų atliekos' ),
			'REUSE' => array( 'label' => 'Atiduoti daiktus', 'full_label' => 'Pakartotinis daiktų naudojimas' ),
			'GREEN' => array( 'label' => 'Žaliosios atliekos', 'full_label' => 'Žaliosios ir sodo atliekos' ),
			'ELECTRONICS' => array( 'label' => 'Elektronika', 'full_label' => 'Elektros ir elektroninė įranga' ),
			'BATTERIES' => array( 'label' => 'Baterijos ir akumuliatoriai', 'full_label' => 'Baterijos ir akumuliatoriai' ),
			'HAZARDOUS' => array( 'label' => 'Pavojingosios atliekos', 'full_label' => 'Pavojingosios atliekos' ),
			'TIRES' => array( 'label' => 'Padangos', 'full_label' => 'Naudotos padangos' ),
		),
		'en' => array(
			'MKA'     => array( 'label' => 'Mixed waste', 'full_label' => 'Mixed municipal waste' ),
			'PAPER'   => array( 'label' => 'Paper and cardboard', 'full_label' => 'Paper and cardboard' ),
			'PACKAGING' => array( 'label' => 'Plastic, metal and packaging', 'full_label' => 'Plastic, metal and composite packaging' ),
			'STIKL'   => array( 'label' => 'Glass', 'full_label' => 'Glass packaging' ),
			'FOOD'    => array( 'label' => 'Food waste', 'full_label' => 'Food waste' ),
			'TEXTILE' => array( 'label' => 'Textiles', 'full_label' => 'Textiles' ),
			'COOKING_OIL' => array( 'label' => 'Cooking oil', 'full_label' => 'Cooking oil' ),
			'CONSTRUCTION' => array( 'label' => 'Construction waste', 'full_label' => 'Construction waste' ),
			'METAL' => array( 'label' => 'Metal', 'full_label' => 'Metal waste and items' ),
			'LAMPS' => array( 'label' => 'Light bulbs', 'full_label' => 'Fluorescent and mercury-containing lamps' ),
			'BULKY' => array( 'label' => 'Bulky waste', 'full_label' => 'Bulky waste' ),
			'REUSE' => array( 'label' => 'Give items away', 'full_label' => 'Reuse' ),
			'GREEN' => array( 'label' => 'Green waste', 'full_label' => 'Garden and green waste' ),
			'ELECTRONICS' => array( 'label' => 'Electronics', 'full_label' => 'Electrical and electronic equipment' ),
			'BATTERIES' => array( 'label' => 'Batteries', 'full_label' => 'Batteries and accumulators' ),
			'HAZARDOUS' => array( 'label' => 'Hazardous waste', 'full_label' => 'Household hazardous waste' ),
			'TIRES' => array( 'label' => 'Tires', 'full_label' => 'Used tires' ),
		),
		'uk' => array(
			'MKA'     => array( 'label' => 'Змішані', 'full_label' => 'Змішані комунальні відходи' ),
			'PAPER'   => array( 'label' => 'Папір і картон', 'full_label' => 'Папір і картон' ),
			'PACKAGING' => array( 'label' => 'Пластик, метал і упаковка', 'full_label' => 'Пластик, метал і комбінована упаковка' ),
			'STIKL'   => array( 'label' => 'Скло', 'full_label' => 'Скляна упаковка' ),
			'FOOD'    => array( 'label' => 'Харчові відходи', 'full_label' => 'Харчові відходи' ),
			'TEXTILE' => array( 'label' => 'Текстиль', 'full_label' => 'Текстиль' ),
			'COOKING_OIL' => array( 'label' => 'Харчова олія', 'full_label' => 'Харчова олія' ),
			'CONSTRUCTION' => array( 'label' => 'Будівельні відходи', 'full_label' => 'Будівельні відходи' ),
			'METAL' => array( 'label' => 'Метал', 'full_label' => 'Металеві відходи та вироби' ),
			'LAMPS' => array( 'label' => 'Лампочки', 'full_label' => 'Люмінесцентні та ртутьвмісні лампи' ),
			'BULKY' => array( 'label' => 'Великогабаритні відходи', 'full_label' => 'Великогабаритні відходи' ),
			'REUSE' => array( 'label' => 'Віддати речі', 'full_label' => 'Повторне використання' ),
			'GREEN' => array( 'label' => 'Зелені відходи', 'full_label' => 'Садові та зелені відходи' ),
			'ELECTRONICS' => array( 'label' => 'Електроніка', 'full_label' => 'Електроніка та побутова техніка' ),
			'BATTERIES' => array( 'label' => 'Батарейки та акумулятори', 'full_label' => 'Батарейки та акумулятори' ),
			'HAZARDOUS' => array( 'label' => 'Небезпечні відходи', 'full_label' => 'Побутові небезпечні відходи' ),
			'TIRES' => array( 'label' => 'Шини', 'full_label' => 'Використані шини' ),
		),
	);
	$visuals = array(
		'MKA'     => array(
			'color'      => '#4b5563',
			'background' => '#f3f4f6',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/garbage-can.svg' ),
		),
		'PAPER'   => array(
			'color'      => '#2563eb',
			'background' => '#dbeafe',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/paper.svg' ),
		),
		'PACKAGING' => array(
			'color'      => '#ffc222',
			'background' => '#fef3c7',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/plastic.svg' ),
		),
		'STIKL'   => array(
			'color'      => '#18a84f',
			'background' => '#dcfce7',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/glass.svg' ),
		),
		'FOOD'    => array(
			'color'      => '#f97316',
			'background' => '#ffedd5',
			'icon_url'   => '',
			'show_filter' => false,
		),
		'TEXTILE' => array(
			'color'      => '#7c3aed',
			'background' => '#ede9fe',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/textile.svg' ),
			'show_filter' => true,
		),
		'COOKING_OIL' => array(
			'color'      => '#b45309',
			'background' => '#fef3c7',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/cooking-oil.svg' ),
			'show_filter' => true,
		),
		'CONSTRUCTION' => array(
			'color'      => '#78716c',
			'background' => '#e7e5e4',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/construction.svg' ),
			'show_filter' => true,
		),
		'METAL' => array(
			'color'      => '#64748b',
			'background' => '#e2e8f0',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/iron-can.svg' ),
			'show_filter' => true,
		),
		'LAMPS' => array(
			'color'      => '#b91c1c',
			'background' => '#fee2e2',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/hazardous.svg' ),
			'show_filter' => true,
		),
		'BULKY' => array(
			'color'      => '#c2410c',
			'background' => '#fed7aa',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/bulky.svg' ),
			'show_filter' => true,
		),
		'REUSE' => array(
			'color'      => '#0b876d',
			'background' => '#ccfbf1',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/reuse.svg' ),
			'show_filter' => true,
		),
		'GREEN' => array(
			'color'      => '#6b8e23',
			'background' => '#ecfccb',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/green.svg' ),
			'show_filter' => true,
		),
		'ELECTRONICS' => array(
			'color'      => '#0891b2',
			'background' => '#cffafe',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/electronics.svg' ),
			'show_filter' => true,
		),
		'BATTERIES' => array(
			'color'      => '#4f46e5',
			'background' => '#e0e7ff',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/batteries.svg' ),
			'show_filter' => true,
		),
		'HAZARDOUS' => array(
			'color'      => '#b91c1c',
			'background' => '#fee2e2',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/hazardous.svg' ),
			'show_filter' => true,
		),
		'TIRES' => array(
			'color'      => '#334155',
			'background' => '#e2e8f0',
			'icon_url'   => rh_get_versioned_theme_asset_url( 'assets/img/map-icons/tires.svg' ),
			'show_filter' => true,
		),
	);
	$config  = array();

	foreach ( array( 'MKA', 'PAPER', 'PACKAGING', 'STIKL', 'FOOD', 'TEXTILE', 'COOKING_OIL', 'CONSTRUCTION', 'METAL', 'LAMPS', 'REUSE', 'BULKY', 'ELECTRONICS', 'BATTERIES', 'HAZARDOUS', 'TIRES', 'GREEN' ) as $code ) {
		$config[ $code ] = array_merge(
			array(
				'code'       => $code,
				'label'      => $labels[ $lang ][ $code ]['label'],
				'full_label' => $labels[ $lang ][ $code ]['full_label'],
				'show_filter' => true,
			),
			$visuals[ $code ]
		);
	}

	return $config;
}

function rh_get_map_material_config_for_js( $lang = '' ) {
	$materials = array();

	foreach ( rh_get_map_material_config( $lang ) as $code => $material ) {
		$materials[ $code ] = array(
			'code'       => $material['code'],
			'label'      => $material['label'],
			'fullLabel'  => $material['full_label'],
			'color'      => $material['color'],
			'background' => $material['background'],
			'iconUrl'    => $material['icon_url'],
			'showFilter' => (bool) $material['show_filter'],
		);
	}

	return $materials;
}

function rh_get_versioned_theme_asset_url( $relative_path ) {
	$relative_path = ltrim( (string) $relative_path, '/' );
	$url           = get_theme_file_uri( $relative_path );
	$path          = get_theme_file_path( $relative_path );

	if ( file_exists( $path ) ) {
		$url = add_query_arg( 'ver', (int) filemtime( $path ), $url );
	}

	return esc_url_raw( wp_make_link_relative( $url ) );
}

function rh_get_map_marker_image_config() {
	return array(
		'fallback'                         => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-fallback.svg' ),
		'MKA'                              => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-mka.svg' ),
		'PAPER'                            => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-paper.svg' ),
		'PACKAGING'                        => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-packaging.svg' ),
		'STIKL'                            => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-stikl.svg' ),
		'TEXTILE'                          => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-textile.svg' ),
		'COOKING_OIL'                      => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-cooking-oil.svg' ),
		'CONSTRUCTION'                     => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-construction.svg' ),
		'METAL'                            => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-fallback.svg' ),
		'LAMPS'                            => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-fallback.svg' ),
		'BULKY'                            => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-bulky.svg' ),
		'REUSE'                            => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-reuse.svg' ),
		'GREEN'                            => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-green.svg' ),
		'ELECTRONICS'                      => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-electronics.svg' ),
		'BATTERIES'                        => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-batteries.svg' ),
		'HAZARDOUS'                        => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-hazardous.svg' ),
		'TIRES'                            => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-tires.svg' ),
		'ELECTRONICS|BATTERIES'            => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-electronics-batteries.svg' ),
		'BATTERIES|ELECTRONICS'            => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-electronics-batteries.svg' ),
		'BULKY|REUSE'                      => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-bulky-reuse.svg' ),
		'REUSE|BULKY'                      => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-bulky-reuse.svg' ),
		'REUSE|BULKY|ELECTRONICS'          => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-bulky-reuse-electronics.svg' ),
		'BULKY|REUSE|ELECTRONICS|BATTERIES' => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-bulky-reuse-electronics-batteries.svg' ),
		'REUSE|BULKY|ELECTRONICS|BATTERIES' => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-bulky-reuse-electronics-batteries.svg' ),
		'MKA|PAPER'                        => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-mka-paper.svg' ),
		'MKA|PACKAGING'                    => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-mka-packaging.svg' ),
		'MKA|STIKL'                        => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-mka-stikl.svg' ),
		'PAPER|PACKAGING'                  => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-paper-packaging.svg' ),
		'PAPER|STIKL'                      => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-paper-stikl.svg' ),
		'PACKAGING|STIKL'                  => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-packaging-stikl.svg' ),
		'MKA|PAPER|PACKAGING'              => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-mka-paper-packaging.svg' ),
		'MKA|PAPER|STIKL'                  => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-mka-paper-stikl.svg' ),
		'MKA|PACKAGING|STIKL'              => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-mka-packaging-stikl.svg' ),
		'PAPER|PACKAGING|STIKL'            => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-paper-packaging-stikl.svg' ),
		'MKA|PAPER|PACKAGING|STIKL'        => rh_get_versioned_theme_asset_url( 'assets/img/map-markers/marker-mka-paper-packaging-stikl.svg' ),
	);
}

function rh_get_map_page_texts( $lang = '' ) {
	$lang  = rh_normalize_map_language( $lang );
	$texts = array(
		'ru' => array(
			'breadcrumbs_label' => 'Хлебные крошки',
			'home'              => 'Главная',
			'map'               => 'Карта',
			'title'             => 'Карта пунктов приёма',
			'subtitle'          => 'Контейнеры, депозитные тароматы и пункты приёма отходов в Вильнюсе.',
			'filter_all'        => 'Все',
			'filter_container'  => 'Контейнеры',
			'filter_deposit'    => 'Депозит-автоматы',
			'soon'              => 'Скоро',
			'filter_hazardous'  => 'Опасные отходы (EMP)',
			'attribution'       => 'Источники данных: VASA, Vilniaus miesto savivaldybė / Vilnius GIS и ATVR. Открытые данные обработаны и адаптированы для recycle.lt.',
			'more'              => 'Подробнее',
			'suggest_title'     => 'Не нашли пункт рядом?',
			'suggest_text'      => 'Мы растим базу вместе с пользователями. Предложите адрес — мы проверим и добавим его на карту.',
			'suggest_button'    => 'Предложить пункт',
			'suggest_note'      => 'База точек пополняется постепенно. Перед поездкой проверяйте условия приёма у оператора.',
		),
		'lt' => array(
			'breadcrumbs_label' => 'Navigacijos kelias',
			'home'              => 'Pradžia',
			'map'               => 'Žemėlapis',
			'title'             => 'Priėmimo punktų žemėlapis',
			'subtitle'          => 'Konteineriai, taromatai ir atliekų priėmimo punktai Vilniuje.',
			'filter_all'        => 'Visi',
			'filter_container'  => 'Konteineriai',
			'filter_deposit'    => 'Taromatai',
			'soon'              => 'Netrukus',
			'filter_hazardous'  => 'Pavojingos atliekos (EMP)',
			'attribution'       => 'Duomenų šaltiniai: VASA, Vilniaus miesto savivaldybė / Vilnius GIS ir ATVR. Atviri duomenys apdoroti ir pritaikyti recycle.lt.',
			'more'              => 'Plačiau',
			'suggest_title'     => 'Neradote punkto netoliese?',
			'suggest_text'      => 'Duomenų bazę pildome kartu su naudotojais. Pasiūlykite adresą — patikrinsime ir pridėsime jį į žemėlapį.',
			'suggest_button'    => 'Pasiūlyti punktą',
			'suggest_note'      => 'Punktų bazė pildoma palaipsniui. Prieš vykdami patikrinkite priėmimo sąlygas pas operatorių.',
		),
		'en' => array(
			'breadcrumbs_label' => 'Breadcrumbs',
			'home'              => 'Home',
			'map'               => 'Map',
			'title'             => 'Collection Points Map',
			'subtitle'          => 'Containers, deposit machines and waste collection points in Vilnius.',
			'filter_all'        => 'All',
			'filter_container'  => 'Containers',
			'filter_deposit'    => 'Deposit machines',
			'soon'              => 'Soon',
			'filter_hazardous'  => 'Hazardous waste (EMP)',
			'attribution'       => 'Data sources: VASA, Vilniaus miesto savivaldybė / Vilnius GIS and ATVR. Open data are processed and adapted for recycle.lt.',
			'more'              => 'More details',
			'suggest_title'     => 'Missing a nearby point?',
			'suggest_text'      => 'We are growing the database together with users. Suggest an address — we will check it and add it to the map.',
			'suggest_button'    => 'Suggest a point',
			'suggest_note'      => 'The point database is being expanded gradually. Check acceptance conditions with the operator before visiting.',
		),
		'uk' => array(
			'breadcrumbs_label' => 'Навігаційний шлях',
			'home'              => 'Головна',
			'map'               => 'Карта',
			'title'             => 'Карта пунктів прийому',
			'subtitle'          => 'Контейнери, депозитні автомати та пункти прийому відходів у Вільнюсі.',
			'filter_all'        => 'Усі',
			'filter_container'  => 'Контейнери',
			'filter_deposit'    => 'Депозитні автомати',
			'soon'              => 'Незабаром',
			'filter_hazardous'  => 'Небезпечні відходи (EMP)',
			'attribution'       => 'Джерела даних: VASA, Vilniaus miesto savivaldybė / Vilnius GIS та ATVR. Відкриті дані оброблено й адаптовано для recycle.lt.',
			'more'              => 'Докладніше',
			'suggest_title'     => 'Не знайшли пункт поруч?',
			'suggest_text'      => 'Ми поповнюємо базу разом із користувачами. Запропонуйте адресу — ми перевіримо її й додамо на карту.',
			'suggest_button'    => 'Запропонувати пункт',
			'suggest_note'      => 'База точок поповнюється поступово. Перед поїздкою перевіряйте умови прийому в оператора.',
		),
	);

	return $texts[ $lang ];
}

function rh_get_sources_page_texts( $lang = '' ) {
	$lang  = rh_normalize_map_language( $lang );
	$texts = array(
		'ru' => array(
			'breadcrumbs_label'      => 'Хлебные крошки',
			'home'                   => 'Главная',
			'title'                  => 'Источники данных',
			'subtitle'               => 'Какие открытые данные используются для карты пунктов приёма и как они адаптируются для recycle.lt.',
			'map_heading'            => 'Карта пунктов приёма',
			'map_intro'              => 'Для карты используются открытые данные VASA, Vilniaus miesto savivaldybė / Vilnius GIS и ATVR. Ниже указаны используемые наборы, их официальные источники и условия использования.',
			'datasets_heading'       => 'Наборы данных',
			'vasa_title'             => 'VASA — Vilniaus atliekų sistemos administratorius',
			'vasa_description'       => 'Контейнерные площадки и данные о раздельном сборе отходов в Вильнюсе.',
			'vilnius_gis_title'      => 'Vilniaus miesto savivaldybė / Vilnius GIS — Tekstilės surinkimo konteineriai',
			'vilnius_gis_description'=> 'Официальные адреса и координаты контейнеров для сбора текстиля в Вильнюсе.',
			'dekui_title'            => 'Vilniaus miesto savivaldybė / Vilnius GIS — Dėk-ui (dalijimosi daiktais stotelės)',
			'dekui_description'      => 'Данные Vilnius GIS о станциях обмена вещами Dėk-ui дополнительно сверяются с актуальной информацией Vilniaus miesto savivaldybė и VAATC / DĖK’ui.',
			'dekui_station_map'      => 'Актуальная карта станций DĖK’ui',
			'bulky_title'            => 'Vilniaus miesto savivaldybė / Vilnius GIS — Didelių gabaritų surinkimo aikštelės',
			'bulky_description'      => 'Площадки приёма крупногабаритных отходов в Вильнюсе.',
			'atvr_green_title'       => 'Aplinkos apsaugos agentūra / ATVR — PatvirtintaAtlieka',
			'atvr_green_description' => 'Данные государственного регистра площадок по обращению с отходами и разрешённых видов отходов. Используются для проверки принимаемых категорий на отдельных подтверждённых площадках.',
			'license_heading'        => 'Лицензия и использование',
			'license_intro_before'   => 'Все перечисленные выше открытые наборы данных используются на условиях ',
			'license_intro_after'    => '. Названия наборов ведут на их официальные источники. Данные обработаны и адаптированы для recycle.lt.',
			'license_scope'          => 'Лицензия относится к используемым открытым данным и не распространяется автоматически на собственный контент recycle.lt.',
			'endorsement_disclaimer' => 'Использование открытых данных не означает, что их поставщики поддерживают или одобряют recycle.lt.',
			'adaptation_heading'     => 'Адаптация',
			'adaptation_intro'       => 'Исходные данные очищаются, нормализуются и объединяются в физические точки приёма. Несколько контейнеров, расположенных в одном месте, могут отображаться на карте как одна площадка с несколькими категориями отходов.',
			'adaptation_vasa'        => 'Для данных VASA исключаются индивидуальные контейнеры и записи, которые не подходят под правила публичной карты.',
			'adaptation_textile'     => 'Для текстильных контейнеров используются официальные адреса и координаты Vilnius GIS. Несколько текстильных контейнеров по одному адресу и в одной географической точке могут объединяться в одну точку карты.',
			'adaptation_dekui'       => 'Для станций Dėk-ui используются открытые данные Vilnius GIS и актуальные официальные данные Vilniaus miesto savivaldybė / VAATC. Устаревшие записи GIS сохраняются в истории источников, но не отображаются как действующие пункты повторного использования.',
			'adaptation_bulky'       => 'Для площадок крупногабаритных отходов Polygon из Vilnius GIS преобразуется в representative point. Физически совпадающие площадки Dėk-ui и Didelių gabaritų объединяются в одну точку карты с несколькими услугами.',
			'adaptation_green'       => 'Для данных ATVR используются только подтверждённые публичные площадки из локально проверенных snapshot; остальные найденные записи автоматически не добавляются.',
			'adaptation_categories'  => 'Исходные технические категории преобразуются в понятные пользователю категории recycle.lt. Источник каждой точки сохраняется.',
			'updates_heading'        => 'Обновления данных',
			'vasa_update'            => 'VASA — последнее обновление: %s.',
			'textile_update'         => 'Vilnius GIS, текстиль — данные импортированы: %s.',
			'textile_update_pending' => 'Vilnius GIS, текстиль — дата будет указана после фактического импорта.',
			'dekui_update'           => 'Dėk-ui — данные сверены: %s.',
			'dekui_update_pending'   => 'Vilnius GIS, Dėk-ui — дата получения будет указана после фактической загрузки данных.',
			'bulky_update'           => 'Vilnius GIS, крупногабаритные отходы — данные импортированы: %s.',
			'bulky_update_pending'   => 'Vilnius GIS, крупногабаритные отходы — дата будет указана после фактического импорта.',
			'atvr_green_update'      => 'ATVR / VAATC — данные импортированы: %s.',
			'atvr_green_update_pending' => 'ATVR / VAATC — дата будет указана после фактического импорта.',
			'no_import_date'         => 'дата пока не указана',
		),
		'lt' => array(
			'breadcrumbs_label'      => 'Navigacijos kelias',
			'home'                   => 'Pradžia',
			'title'                  => 'Duomenų šaltiniai',
			'subtitle'               => 'Kokie atvirieji duomenys naudojami priėmimo punktų žemėlapiui ir kaip jie pritaikomi recycle.lt.',
			'map_heading'            => 'Priėmimo punktų žemėlapis',
			'map_intro'              => 'Žemėlapyje naudojami VASA, Vilniaus miesto savivaldybės / Vilnius GIS ir ATVR atvirieji duomenys. Toliau pateikiami naudojami rinkiniai, jų oficialūs šaltiniai ir naudojimo sąlygos.',
			'datasets_heading'       => 'Duomenų rinkiniai',
			'vasa_title'             => 'VASA — Vilniaus atliekų sistemos administratorius',
			'vasa_description'       => 'Konteinerių aikštelės ir rūšiuojamojo atliekų surinkimo duomenys Vilniuje.',
			'vilnius_gis_title'      => 'Vilniaus miesto savivaldybė / Vilnius GIS — Tekstilės surinkimo konteineriai',
			'vilnius_gis_description'=> 'Oficialūs tekstilės surinkimo konteinerių adresai ir koordinatės Vilniuje.',
			'dekui_title'            => 'Vilniaus miesto savivaldybė / Vilnius GIS — Dėk-ui (dalijimosi daiktais stotelės)',
			'dekui_description'      => 'Vilnius GIS duomenys apie Dėk-ui dalijimosi daiktais stoteles papildomai tikrinami pagal aktualią Vilniaus miesto savivaldybės ir VAATC / DĖK’ui informaciją.',
			'dekui_station_map'      => 'Aktualus DĖK’ui stotelių žemėlapis',
			'bulky_title'            => 'Vilniaus miesto savivaldybė / Vilnius GIS — Didelių gabaritų surinkimo aikštelės',
			'bulky_description'      => 'Didelių gabaritų atliekų surinkimo aikštelės Vilniuje.',
			'atvr_green_title'       => 'Aplinkos apsaugos agentūra / ATVR — PatvirtintaAtlieka',
			'atvr_green_description' => 'Valstybinio atliekų tvarkymo vietų registro ir leidžiamų atliekų rūšių duomenys. Naudojami priimamoms kategorijoms tikrinti atskirose patvirtintose aikštelėse.',
			'license_heading'        => 'Licencija ir naudojimas',
			'license_intro_before'   => 'Visi aukščiau išvardyti atvirųjų duomenų rinkiniai naudojami pagal ',
			'license_intro_after'    => ' sąlygas. Rinkinių pavadinimai veda į jų oficialius šaltinius. Duomenys apdoroti ir pritaikyti recycle.lt.',
			'license_scope'          => 'Licencija taikoma naudojamiems atviriesiems duomenims ir automatiškai netaikoma pačiam recycle.lt turiniui.',
			'endorsement_disclaimer' => 'Atvirųjų duomenų naudojimas nereiškia, kad jų teikėjai palaiko ar patvirtina recycle.lt.',
			'adaptation_heading'     => 'Duomenų pritaikymas',
			'adaptation_intro'       => 'Pradiniai duomenys valomi, normalizuojami ir jungiami į fizinius priėmimo taškus. Keli vienoje vietoje esantys konteineriai žemėlapyje gali būti rodomi kaip viena aikštelė su keliomis atliekų kategorijomis.',
			'adaptation_vasa'        => 'VASA duomenyse atmetami individualūs konteineriai ir įrašai, kurie neatitinka viešo žemėlapio taisyklių.',
			'adaptation_textile'     => 'Tekstilės konteineriams naudojami oficialūs Vilnius GIS adresai ir koordinatės. Keli tekstilės konteineriai tuo pačiu adresu ir toje pačioje geografinėje vietoje gali būti sujungti į vieną žemėlapio tašką.',
			'adaptation_dekui'       => 'Dėk-ui stotelėms naudojami Vilnius GIS atvirieji duomenys ir aktualūs oficialūs Vilniaus miesto savivaldybės / VAATC duomenys. Pasenę GIS įrašai išsaugomi šaltinių istorijoje, bet nerodomi kaip veikiančios pakartotinio naudojimo vietos.',
			'adaptation_bulky'       => 'Didelių gabaritų aikštelių Polygon geometrija iš Vilnius GIS paverčiama reprezentaciniu tašku. Fiziškai sutampančios Dėk-ui ir Didelių gabaritų aikštelės sujungiamos į vieną žemėlapio tašką su keliomis paslaugomis.',
			'adaptation_green'       => 'ATVR duomenims naudojamos tik patvirtintos viešos aikštelės iš lokaliai patikrintų snapshot; kiti rasti įrašai automatiškai nepridedami.',
			'adaptation_categories'  => 'Techninės šaltinių kategorijos paverčiamos naudotojams suprantamomis recycle.lt kategorijomis. Kiekvieno taško duomenų šaltinis išsaugomas.',
			'updates_heading'        => 'Duomenų atnaujinimai',
			'vasa_update'            => 'VASA — paskutinis atnaujinimas: %s.',
			'textile_update'         => 'Vilnius GIS, tekstilė — duomenys importuoti: %s.',
			'textile_update_pending' => 'Vilnius GIS, tekstilė — data bus nurodyta po faktinio importo.',
			'dekui_update'           => 'Dėk-ui — duomenys patikrinti: %s.',
			'dekui_update_pending'   => 'Vilnius GIS, Dėk-ui — gavimo data bus nurodyta po faktinio duomenų atsisiuntimo.',
			'bulky_update'           => 'Vilnius GIS, didelių gabaritų atliekos — duomenys importuoti: %s.',
			'bulky_update_pending'   => 'Vilnius GIS, didelių gabaritų atliekos — data bus nurodyta po faktinio importo.',
			'atvr_green_update'      => 'ATVR / VAATC — duomenys importuoti: %s.',
			'atvr_green_update_pending' => 'ATVR / VAATC — data bus nurodyta po faktinio importo.',
			'no_import_date'         => 'data dar nenurodyta',
		),
		'en' => array(
			'breadcrumbs_label'      => 'Breadcrumbs',
			'home'                   => 'Home',
			'title'                  => 'Data Sources',
			'subtitle'               => 'Which open datasets are used for the collection points map and how they are adapted for recycle.lt.',
			'map_heading'            => 'Collection Points Map',
			'map_intro'              => 'The map uses open data from VASA, Vilniaus miesto savivaldybė / Vilnius GIS and ATVR. The datasets, official sources and terms of use are listed below.',
			'datasets_heading'       => 'Datasets',
			'vasa_title'             => 'VASA — Vilniaus atliekų sistemos administratorius',
			'vasa_description'       => 'Container sites and separate waste collection data in Vilnius.',
			'vilnius_gis_title'      => 'Vilniaus miesto savivaldybė / Vilnius GIS — Tekstilės surinkimo konteineriai',
			'vilnius_gis_description'=> 'Official addresses and coordinates of textile collection containers in Vilnius.',
			'dekui_title'            => 'Vilniaus miesto savivaldybė / Vilnius GIS — Dėk-ui (dalijimosi daiktais stotelės)',
			'dekui_description'      => 'Vilnius GIS data for Dėk-ui item-sharing stations is additionally checked against current information from Vilniaus miesto savivaldybė and VAATC / DĖK’ui.',
			'dekui_station_map'      => 'Current DĖK’ui station map',
			'bulky_title'            => 'Vilniaus miesto savivaldybė / Vilnius GIS — Didelių gabaritų surinkimo aikštelės',
			'bulky_description'      => 'Bulky waste collection sites in Vilnius.',
			'atvr_green_title'       => 'Aplinkos apsaugos agentūra / ATVR — PatvirtintaAtlieka',
			'atvr_green_description' => 'State register data for waste management facilities and permitted waste types. Used to verify accepted categories at selected confirmed public facilities.',
			'license_heading'        => 'License and Use',
			'license_intro_before'   => 'All open datasets listed above are used under ',
			'license_intro_after'    => '. Dataset names link to their official sources. The data has been processed and adapted for recycle.lt.',
			'license_scope'          => 'The license applies to the open data used here and does not automatically apply to recycle.lt’s own content.',
			'endorsement_disclaimer' => 'Use of open data does not imply endorsement of recycle.lt by the data providers.',
			'adaptation_heading'     => 'Adaptation',
			'adaptation_intro'       => 'Source data is cleaned, normalized and grouped into physical collection points. Several containers located in the same place may appear on the map as one site with multiple waste categories.',
			'adaptation_vasa'        => 'For VASA data, individual containers and records that do not fit the public map rules are excluded.',
			'adaptation_textile'     => 'For textile containers, official Vilnius GIS addresses and coordinates are used. Several textile containers at the same address and geographic point may be grouped into one map point.',
			'adaptation_dekui'       => 'For Dėk-ui stations, open Vilnius GIS data and current official Vilniaus miesto savivaldybė / VAATC data are used. Stale GIS records are kept in source history, but are not shown as active reuse points.',
			'adaptation_bulky'       => 'For bulky waste sites, Vilnius GIS Polygon geometry is converted to a representative point. Physically matching Dėk-ui and bulky waste sites are merged into one map point with multiple services.',
			'adaptation_green'       => 'For ATVR data, only confirmed public facilities from locally checked snapshots are used; other discovered records are not added automatically.',
			'adaptation_categories'  => 'Technical source categories are converted into user-friendly recycle.lt categories. The source of each point is preserved.',
			'updates_heading'        => 'Data Updates',
			'vasa_update'            => 'VASA — last update: %s.',
			'textile_update'         => 'Vilnius GIS, textile — data imported: %s.',
			'textile_update_pending' => 'Vilnius GIS, textile — the date will be shown after the actual import.',
			'dekui_update'           => 'Dėk-ui — data verified: %s.',
			'dekui_update_pending'   => 'Vilnius GIS, Dėk-ui — the retrieval date will be shown after the data is actually downloaded.',
			'bulky_update'           => 'Vilnius GIS, bulky waste — data imported: %s.',
			'bulky_update_pending'   => 'Vilnius GIS, bulky waste — the date will be shown after the actual import.',
			'atvr_green_update'      => 'ATVR / VAATC — data imported: %s.',
			'atvr_green_update_pending' => 'ATVR / VAATC — the date will be shown after the actual import.',
			'no_import_date'         => 'date not specified yet',
		),
		'uk' => array(
			'breadcrumbs_label'      => 'Навігаційний шлях',
			'home'                   => 'Головна',
			'title'                  => 'Джерела даних',
			'subtitle'               => 'Які відкриті дані використовуються для карти пунктів прийому і як вони адаптуються для recycle.lt.',
			'map_heading'            => 'Карта пунктів прийому',
			'map_intro'              => 'Для карти використовуються відкриті дані VASA, Vilniaus miesto savivaldybė / Vilnius GIS та ATVR. Нижче вказані використані набори, їхні офіційні джерела та умови використання.',
			'datasets_heading'       => 'Набори даних',
			'vasa_title'             => 'VASA — Vilniaus atliekų sistemos administratorius',
			'vasa_description'       => 'Контейнерні майданчики та дані про роздільний збір відходів у Вільнюсі.',
			'vilnius_gis_title'      => 'Vilniaus miesto savivaldybė / Vilnius GIS — Tekstilės surinkimo konteineriai',
			'vilnius_gis_description'=> 'Офіційні адреси та координати контейнерів для збору текстилю у Вільнюсі.',
			'dekui_title'            => 'Vilniaus miesto savivaldybė / Vilnius GIS — Dėk-ui (dalijimosi daiktais stotelės)',
			'dekui_description'      => 'Дані Vilnius GIS про станції обміну речами Dėk-ui додатково звіряються з актуальною інформацією Vilniaus miesto savivaldybė та VAATC / DĖK’ui.',
			'dekui_station_map'      => 'Актуальна карта станцій DĖK’ui',
			'bulky_title'            => 'Vilniaus miesto savivaldybė / Vilnius GIS — Didelių gabaritų surinkimo aikštelės',
			'bulky_description'      => 'Пункти прийому великогабаритних відходів у Вільнюсі.',
			'atvr_green_title'       => 'Aplinkos apsaugos agentūra / ATVR — PatvirtintaAtlieka',
			'atvr_green_description' => 'Дані державного реєстру майданчиків поводження з відходами та дозволених видів відходів. Використовуються для перевірки прийманих категорій на окремих підтверджених майданчиках.',
			'license_heading'        => 'Ліцензія та використання',
			'license_intro_before'   => 'Усі перелічені вище відкриті набори даних використовуються на умовах ',
			'license_intro_after'    => '. Назви наборів ведуть на їхні офіційні джерела. Дані оброблено й адаптовано для recycle.lt.',
			'license_scope'          => 'Ліцензія стосується використаних відкритих даних і не поширюється автоматично на власний контент recycle.lt.',
			'endorsement_disclaimer' => 'Використання відкритих даних не означає, що їхні постачальники підтримують або схвалюють recycle.lt.',
			'adaptation_heading'     => 'Адаптація',
			'adaptation_intro'       => 'Початкові дані очищуються, нормалізуються та об’єднуються у фізичні пункти прийому. Кілька контейнерів, розташованих в одному місці, можуть відображатися на карті як один майданчик із кількома категоріями відходів.',
			'adaptation_vasa'        => 'Для даних VASA виключаються індивідуальні контейнери та записи, які не відповідають правилам публічної карти.',
			'adaptation_textile'     => 'Для текстильних контейнерів використовуються офіційні адреси та координати Vilnius GIS. Кілька текстильних контейнерів за однією адресою і в одній географічній точці можуть об’єднуватися в одну точку карти.',
			'adaptation_dekui'       => 'Для станцій Dėk-ui використовуються відкриті дані Vilnius GIS та актуальні офіційні дані Vilniaus miesto savivaldybė / VAATC. Застарілі записи GIS зберігаються в історії джерел, але не показуються як чинні пункти повторного використання.',
			'adaptation_bulky'       => 'Для майданчиків великогабаритних відходів Polygon з Vilnius GIS перетворюється на репрезентативну точку. Фізично збіжні майданчики Dėk-ui та Didelių gabaritų об’єднуються в одну точку карти з кількома послугами.',
			'adaptation_green'       => 'Для даних ATVR використовуються лише підтверджені публічні майданчики з локально перевірених snapshot; інші знайдені записи автоматично не додаються.',
			'adaptation_categories'  => 'Технічні категорії джерел перетворюються на зрозумілі для користувача категорії recycle.lt. Джерело кожної точки зберігається.',
			'updates_heading'        => 'Оновлення даних',
			'vasa_update'            => 'VASA — останнє оновлення: %s.',
			'textile_update'         => 'Vilnius GIS, текстиль — дані імпортовано: %s.',
			'textile_update_pending' => 'Vilnius GIS, текстиль — дату буде вказано після фактичного імпорту.',
			'dekui_update'           => 'Dėk-ui — дані звірено: %s.',
			'dekui_update_pending'   => 'Vilnius GIS, Dėk-ui — дату отримання буде вказано після фактичного завантаження даних.',
			'bulky_update'           => 'Vilnius GIS, великогабаритні відходи — дані імпортовано: %s.',
			'bulky_update_pending'   => 'Vilnius GIS, великогабаритні відходи — дату буде вказано після фактичного імпорту.',
			'atvr_green_update'      => 'ATVR / VAATC — дані імпортовано: %s.',
			'atvr_green_update_pending' => 'ATVR / VAATC — дату буде вказано після фактичного імпорту.',
			'no_import_date'         => 'дату ще не вказано',
		),
	);

	return $texts[ $lang ];
}

function rh_register_virtual_pages() {
	add_rewrite_rule( '^(ru|lt|en|uk)/result/?$', 'index.php?rh_virtual_page=result&lang=$matches[1]', 'top' );
	add_rewrite_rule( '^result/?$', 'index.php?rh_virtual_page=result', 'top' );
	add_rewrite_rule( '^(ru|lt|en|uk)/map/?$', 'index.php?rh_virtual_page=map&lang=$matches[1]', 'top' );
	add_rewrite_rule( '^map/?$', 'index.php?rh_virtual_page=map', 'top' );
	add_rewrite_rule( '^(ru|lt|en|uk)/sources/?$', 'index.php?rh_virtual_page=sources&lang=$matches[1]', 'top' );
	add_rewrite_rule( '^sources/?$', 'index.php?rh_virtual_page=sources', 'top' );
}
add_action( 'init', 'rh_register_virtual_pages' );

function rh_flush_virtual_page_rewrites() {
	$rewrite_version = 3;

	if ( (int) get_option( 'rh_virtual_page_rewrite_version', 0 ) >= $rewrite_version ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'rh_virtual_page_rewrite_version', $rewrite_version );
}
add_action( 'init', 'rh_flush_virtual_page_rewrites', 30 );

function rh_register_virtual_page_query_vars( $vars ) {
	$vars[] = 'rh_virtual_page';

	return $vars;
}
add_filter( 'query_vars', 'rh_register_virtual_page_query_vars' );

function rh_load_virtual_page_template( $template ) {
	if ( 'result' === get_query_var( 'rh_virtual_page' ) ) {
		return RH_THEME_DIR . '/page-result.php';
	}

	if ( 'map' === get_query_var( 'rh_virtual_page' ) ) {
		return RH_THEME_DIR . '/page-map.php';
	}

	if ( 'sources' === get_query_var( 'rh_virtual_page' ) ) {
		return RH_THEME_DIR . '/page-sources.php';
	}

	return $template;
}
add_filter( 'template_include', 'rh_load_virtual_page_template' );

function rh_virtual_page_document_title( $title ) {
	if ( 'result' === get_query_var( 'rh_virtual_page' ) ) {
		return __( 'Результат поиска', 'recycle-helper' );
	}

	if ( 'map' === get_query_var( 'rh_virtual_page' ) ) {
		return rh_get_map_page_texts( get_query_var( 'lang' ) )['title'];
	}

	if ( 'sources' === get_query_var( 'rh_virtual_page' ) ) {
		return rh_get_sources_page_texts( get_query_var( 'lang' ) )['title'];
	}

	if ( is_singular( 'search_result' ) ) {
		return sprintf(
			/* translators: %s: recognized item title. */
			__( '%1$s: куда сдать %2$s — Recycle', 'recycle-helper' ),
			get_the_title(),
			rh_get_region_value( 'region_in' )
		);
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'rh_virtual_page_document_title' );

function rh_clean_meta_description( $description, $word_limit = 32 ) {
	$description = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $description, true ) ) );

	if ( '' === $description ) {
		return '';
	}

	return wp_trim_words( $description, $word_limit, '…' );
}

function rh_get_first_paragraph_text( $content ) {
	if ( preg_match( '/<p[^>]*>(.*?)<\/p>/is', (string) $content, $match ) ) {
		return wp_strip_all_tags( $match[1], true );
	}

	return wp_strip_all_tags( (string) $content, true );
}

function rh_get_post_meta_description( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	if ( has_excerpt( $post_id ) ) {
		$description = get_the_excerpt( $post_id );
		return rh_clean_meta_description( $description );
	}

	if ( 'material' === get_post_type( $post_id ) && function_exists( 'get_field' ) ) {
		$tldr = get_field( 'tldr', $post_id );

		if ( '' !== trim( (string) $tldr ) ) {
			return rh_clean_meta_description( $tldr );
		}
	}

	return rh_clean_meta_description( rh_get_first_paragraph_text( apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) ) ) );
}

function rh_get_meta_description() {
	if ( is_singular( array( 'material', 'search_result' ) ) ) {
		return rh_get_post_meta_description();
	}

	if ( is_page_template( 'page-templates/page-tsveta-konteinerov.php' ) || is_page( 'container-colors' ) ) {
		$description = wp_strip_all_tags( get_the_excerpt(), true );

		if ( '' === trim( $description ) ) {
			$description = sprintf(
				/* translators: %s: region name in prepositional case. */
				__( 'В %s пять цветов контейнеров: жёлтый, зелёный, синий, оранжевый и чёрный. Смотрите, куда класть конкретные предметы и что сдавать отдельно.', 'recycle-helper' ),
				rh_get_region_value( 'region_name_prepositional' )
			);
		}
	} elseif ( is_page_template( 'page-templates/page-sdat-butylki.php' ) || is_page( 'bottle-deposit' ) ) {
		$description = wp_strip_all_tags( get_the_excerpt(), true );

		if ( '' === trim( $description ) ) {
			$description = sprintf(
				/* translators: %s: country name in prepositional case. */
				__( 'Как сдать бутылки и банки в %s: где найти депозитный знак, что принимают тароматы, как вернуть залог и где посмотреть точки рядом.', 'recycle-helper' ),
				rh_get_region_value( 'country_name_prepositional' )
			);
		}
	} else {
		$description = is_singular() ? get_the_excerpt() : get_bloginfo( 'description' );
	}

	return rh_clean_meta_description( $description );
}

function rh_meta_description() {
	$description = rh_get_meta_description();

	if ( '' === $description ) {
		return;
	}

	printf(
		'<meta name="description" content="%s">' . "\n",
		esc_attr( $description )
	);
}
add_action( 'wp_head', 'rh_meta_description', 1 );

function rh_get_social_image_url() {
	if ( is_singular( 'search_result' ) && function_exists( 'rh_get_search_result_effective_thumbnail_url' ) ) {
		$image_url = rh_get_search_result_effective_thumbnail_url( get_the_ID(), 'large' );

		if ( $image_url ) {
			return $image_url;
		}
	}

	if ( is_singular() && has_post_thumbnail() ) {
		$image_url = get_the_post_thumbnail_url( get_the_ID(), 'large' );

		if ( $image_url ) {
			return $image_url;
		}
	}

	return get_theme_file_uri( 'assets/img/hero.png' );
}

function rh_social_meta_tags() {
	$description = rh_get_meta_description();
	$title       = wp_get_document_title();
	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	$url         = is_singular() ? get_permalink() : home_url( $request_uri );
	$image_url   = rh_get_social_image_url();
	$type        = is_singular( array( 'material', 'search_result' ) ) ? 'article' : 'website';
	$locale      = get_locale();

	if ( '' === $description ) {
		$description = get_bloginfo( 'description' );
	}

	$tags = array(
		'og:title'           => $title,
		'og:description'     => $description,
		'og:type'            => $type,
		'og:url'             => $url,
		'og:image'           => $image_url,
		'og:locale'          => $locale,
		'twitter:card'       => 'summary_large_image',
		'twitter:title'      => $title,
		'twitter:description'=> $description,
		'twitter:image'      => $image_url,
	);

	foreach ( $tags as $property => $content ) {
		if ( '' === trim( (string) $content ) ) {
			continue;
		}

		$attribute = 0 === strpos( $property, 'twitter:' ) ? 'name' : 'property';

		printf(
			'<meta %1$s="%2$s" content="%3$s">' . "\n",
			esc_attr( $attribute ),
			esc_attr( $property ),
			esc_attr( $content )
		);
	}
}
add_action( 'wp_head', 'rh_social_meta_tags', 5 );

function rh_get_site_organization_schema() {
	return array(
		'@type' => 'Organization',
		'name'  => get_bloginfo( 'name' ),
		'logo'  => array(
			'@type' => 'ImageObject',
			'url'   => get_theme_file_uri( 'assets/img/logo-goeswhere.svg' ),
		),
	);
}

function rh_get_post_article_schema( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	$schema = array(
		'@type'         => 'Article',
		'headline'      => get_the_title( $post_id ),
		'datePublished' => get_the_date( 'c', $post_id ),
		'dateModified'  => get_the_modified_date( 'c', $post_id ),
		'author'        => rh_get_site_organization_schema(),
		'publisher'     => rh_get_site_organization_schema(),
	);

	if ( 'search_result' === get_post_type( $post_id ) && function_exists( 'rh_get_search_result_effective_thumbnail_url' ) ) {
		$image_url = rh_get_search_result_effective_thumbnail_url( $post_id, 'large' );
	} else {
		$image_url = has_post_thumbnail( $post_id ) ? get_the_post_thumbnail_url( $post_id, 'large' ) : '';
	}

	if ( $image_url ) {
		$schema['image'] = array(
			'@type' => 'ImageObject',
			'url'   => $image_url,
		);
	}

	return $schema;
}

function rh_get_breadcrumb_schema( $breadcrumbs ) {
	$items = array();

	foreach ( array_values( $breadcrumbs ) as $index => $breadcrumb ) {
		$item = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => wp_strip_all_tags( $breadcrumb['name'] ?? '' ),
		);

		if ( ! empty( $breadcrumb['url'] ) ) {
			$item['item'] = esc_url_raw( $breadcrumb['url'] );
		}

		$items[] = $item;
	}

	return array(
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $items,
	);
}

function rh_print_json_ld_graph( $graph ) {
	$graph = array_values( array_filter( $graph ) );

	if ( empty( $graph ) ) {
		return;
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	?>
	<script type="application/ld+json">
	<?php echo wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>
	</script>
	<?php
}

function rh_is_result_page() {
	return 'result' === get_query_var( 'rh_virtual_page' ) || is_page( 'result' );
}

function rh_is_map_page() {
	return 'map' === get_query_var( 'rh_virtual_page' ) || is_page_template( 'page-templates/page-karta.php' ) || is_page( 'map' );
}

function rh_should_enqueue_map_assets() {
	if ( rh_is_map_page() || is_front_page() ) {
		return true;
	}

	if ( ! is_singular( 'search_result' ) ) {
		return false;
	}

	return (
		function_exists( 'rh_search_result_has_map_material_code' )
		&& rh_search_result_has_map_material_code()
	) || (
		function_exists( 'rh_search_result_has_disposal_map' )
		&& rh_search_result_has_disposal_map()
	) || (
		function_exists( 'rh_search_result_has_action_map_points' )
		&& rh_search_result_has_action_map_points()
	);
}

function rh_result_page_robots( $robots ) {
	if ( rh_is_result_page() ) {
		$robots['noindex'] = true;
		$robots['nofollow'] = true;
		unset( $robots['index'] );
	}

	return $robots;
}
add_filter( 'wp_robots', 'rh_result_page_robots' );

/**
 * Подключение стилей и скриптов.
 * Отдельные файлы (search.js, map.js) грузим только на тех страницах, где они реально нужны —
 * не тянуть библиотеку карты на страницу «Контакты», например.
 */
function rh_asset_version( $relative_path ) {
	$path = get_theme_file_path( $relative_path );

	if ( file_exists( $path ) ) {
		return (string) filemtime( $path );
	}

	return wp_get_theme()->get( 'Version' );
}

function rh_theme_asset_url( $relative_path ) {
	return preg_replace( '#^https?:#', '', RH_THEME_URI . '/' . ltrim( (string) $relative_path, '/' ) );
}

function rh_enqueue_assets() {
	wp_enqueue_style( 'rh-fonts', 'https://fonts.googleapis.com/css2?family=Unbounded:wght@600&family=Inter+Tight:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'rh-main', RH_THEME_URI . '/assets/css/main.css', array( 'rh-fonts' ), rh_asset_version( 'assets/css/main.css' ) );
	wp_enqueue_script( 'rh-main', RH_THEME_URI . '/assets/js/main.js', array(), rh_asset_version( 'assets/js/main.js' ), true );

	// Строка поиска (шапка) нужна практически везде — грузим всегда.
	wp_enqueue_script( 'rh-search', RH_THEME_URI . '/assets/js/search.js', array(), rh_asset_version( 'assets/js/search.js' ), true );

	// Передаём в JS адрес REST-эндпоинта и nonce для безопасных запросов.
	wp_localize_script(
		'rh-search',
		'rhSearchConfig',
		array(
			'restUrl'   => esc_url_raw( rest_url( 'recycle/v1/search' ) ),
			'resultUrl' => esc_url_raw( rh_localized_url( '/result/' ) ),
			'nonce'     => wp_create_nonce( 'wp_rest' ),
			'i18n'      => array(
				'analyzing'      => __( 'Анализируем...', 'recycle-helper' ),
				'analyzingQuery' => __( 'Анализируем «%s»...', 'recycle-helper' ),
				'searchError'    => __( 'Не получилось выполнить поиск. Попробуйте ещё раз.', 'recycle-helper' ),
			),
		)
	);

	// Карта — только там, где на странице реально есть map-component.
	if ( rh_should_enqueue_map_assets() ) {
		$pmtiles_relative_path = 'assets/maps/lithuania.pmtiles';
		$pmtiles_path          = get_theme_file_path( $pmtiles_relative_path );
		$requested_map_lang    = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : '';
		$requested_map_lang    = $requested_map_lang ? $requested_map_lang : get_query_var( 'lang' );
		$map_lang             = rh_normalize_map_language( $requested_map_lang );
		$map_texts            = rh_get_map_ui_texts( $map_lang );
		$map_materials        = rh_get_map_material_config_for_js( $map_lang );
		$map_point_types      = function_exists( 'rh_get_point_types' ) ? rh_get_point_types() : array();

		wp_enqueue_style( 'maplibre-gl', rh_theme_asset_url( 'assets/lib/map/maplibre-gl-5.24.0.css' ), array(), rh_asset_version( 'assets/lib/map/maplibre-gl-5.24.0.css' ) );
		wp_enqueue_script( 'maplibre-gl', rh_theme_asset_url( 'assets/lib/map/maplibre-gl-5.24.0.js' ), array(), rh_asset_version( 'assets/lib/map/maplibre-gl-5.24.0.js' ), true );
		wp_enqueue_script( 'pmtiles', rh_theme_asset_url( 'assets/lib/map/pmtiles-4.4.1.js' ), array( 'maplibre-gl' ), rh_asset_version( 'assets/lib/map/pmtiles-4.4.1.js' ), true );
		wp_enqueue_script( 'protomaps-themes-base', rh_theme_asset_url( 'assets/lib/map/protomaps-themes-base-4.5.0.js' ), array( 'maplibre-gl' ), rh_asset_version( 'assets/lib/map/protomaps-themes-base-4.5.0.js' ), true );
		wp_enqueue_script( 'rh-map', rh_theme_asset_url( 'assets/js/map.js' ), array( 'maplibre-gl', 'pmtiles', 'protomaps-themes-base' ), rh_asset_version( 'assets/js/map.js' ), true );
		wp_localize_script(
			'rh-map',
			'rhPointsConfig',
			array(
				'restUrl'          => esc_url_raw( wp_make_link_relative( rest_url( 'recycle/v1/points' ) ) ),
				'lang'             => $map_lang,
				'pmtilesUrl'       => esc_url_raw( wp_make_link_relative( get_theme_file_uri( $pmtiles_relative_path ) ) ),
				'pmtilesAvailable' => file_exists( $pmtiles_path ),
				'glyphsUrl'        => 'https://protomaps.github.io/basemaps-assets/fonts/{fontstack}/{range}.pbf',
				'spriteUrl'        => 'https://protomaps.github.io/basemaps-assets/sprites/v4/light',
				'mapAttribution'   => '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
				'materials'        => $map_materials,
				'pointTypes'       => array_map( 'wp_strip_all_tags', $map_point_types ),
				'markerImages'     => rh_get_map_marker_image_config(),
				'center'           => array(
					'lat' => (float) rh_get_region_value( 'map_center_lat', '54.6872' ),
					'lng' => (float) rh_get_region_value( 'map_center_lng', '25.2797' ),
				),
				'pointFallbackTitle' => $map_texts['pointFallbackTitle'],
				'loadingTitle'     => $map_texts['loadingTitle'],
				'emptyTitle'       => $map_texts['emptyTitle'],
				'emptyText'        => $map_texts['emptyText'],
				'errorTitle'       => $map_texts['errorTitle'],
				'errorText'        => $map_texts['errorText'],
				'openPointOnMapLabel' => $map_texts['openPointOnMapLabel'],
				'nearbyFilterLabel' => $map_texts['nearbyFilterLabel'],
				'locateButton'     => $map_texts['locateButton'],
				'locateButtonLoading' => $map_texts['locateButtonLoading'],
				'locateSuccess'    => $map_texts['locateSuccess'],
				'locateDenied'     => $map_texts['locateDenied'],
				'locateUnavailable' => $map_texts['locateUnavailable'],
				'locateInsecure'   => $map_texts['locateInsecure'],
				'nearbyMaterialStatus' => $map_texts['nearbyMaterialStatus'],
				'listSummary'      => $map_texts['listSummary'],
				'depositSoonTitle' => $map_texts['depositSoonTitle'],
				'depositSoonText'  => $map_texts['depositSoonText'],
				'tilesMissingText' => $map_texts['tilesMissingText'],
				'mapUnavailableTitle' => $map_texts['mapUnavailableTitle'],
				'mapUnavailableText' => $map_texts['mapUnavailableText'],
			)
		);
	}

	if ( is_post_type_archive( 'material' ) ) {
		wp_enqueue_script( 'rh-materials', RH_THEME_URI . '/assets/js/materials.js', array(), rh_asset_version( 'assets/js/materials.js' ), true );
	}

}
add_action( 'wp_enqueue_scripts', 'rh_enqueue_assets' );

/**
 * Короткий текст ответа (TL;DR) и другие мелочи мы вынесем в acf-fields.php —
 * этот файл только про базовую настройку темы.
 */
