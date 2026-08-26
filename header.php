<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
$rh_default_language_options = array(
	array(
		'code'    => 'ru',
		'label'   => 'RU',
		'url'     => rh_localized_url( '/' ),
		'current' => true,
	),
);
$rh_language_options         = $rh_default_language_options;

if ( function_exists( 'pll_the_languages' ) ) {
	$rh_polylang_languages = pll_the_languages( array( 'raw' => true ) );
	$rh_detected_language  = function_exists( 'rh_get_current_language_slug' ) ? rh_get_current_language_slug() : '';

	if ( is_array( $rh_polylang_languages ) && ! empty( $rh_polylang_languages ) ) {
		$rh_language_options = array_values(
			array_map(
				static function ( $language ) use ( $rh_detected_language ) {
					return array(
						'code'    => $language['slug'],
						'label'   => strtoupper( $language['slug'] ),
						'url'     => $language['url'],
						'current' => $rh_detected_language ? $rh_detected_language === $language['slug'] : ! empty( $language['current_lang'] ),
					);
				},
				$rh_polylang_languages
			)
		);
	}
}

$rh_language_options = apply_filters( 'rh_language_options', $rh_language_options );

if ( empty( $rh_language_options ) || ! is_array( $rh_language_options ) ) {
	$rh_language_options = $rh_default_language_options;
}

$rh_current_language = '';
foreach ( $rh_language_options as $rh_language ) {
	if ( ! empty( $rh_language['current'] ) ) {
		$rh_current_language = $rh_language['code'];
		break;
	}
}

if ( '' === $rh_current_language ) {
	$rh_current_language               = $rh_language_options[0]['code'];
	$rh_language_options[0]['current'] = true;
}

$rh_header_texts = array(
	'language_select' => __( 'Выбор языка', 'recycle-helper' ),
	'categories_prev' => __( 'Прокрутить категории назад', 'recycle-helper' ),
	'categories_label' => __( 'Популярные категории', 'recycle-helper' ),
	'categories_next' => __( 'Прокрутить категории вперёд', 'recycle-helper' ),
);

if ( 'en' === $rh_current_language ) {
	$rh_header_texts = array(
		'language_select' => 'Language selector',
		'categories_prev' => 'Scroll categories back',
		'categories_label' => 'Popular categories',
		'categories_next' => 'Scroll categories forward',
	);
}
?>

<header class="rh-header">
	<div class="rh-header__row-1">
		<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>" class="rh-header__logo">
			<img src="<?php echo esc_url( RH_THEME_URI . '/assets/img/menu-logo-ru.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="rh-header__logo-icon">
		</a>

		<div class="rh-header__search-group">
			<?php get_template_part( 'template-parts/header-search-bar' ); ?>
		</div>

		<div class="rh-header__actions">
			<div class="rh-header__language" data-language-select>
				<button class="rh-header__language-toggle" type="button" aria-expanded="false" aria-haspopup="listbox" aria-label="<?php echo esc_attr( $rh_header_texts['language_select'] ); ?>">
					<span><?php echo esc_html( strtoupper( $rh_current_language ) ); ?></span>
				</button>
				<ul class="rh-header__language-menu" role="listbox" hidden>
					<?php foreach ( $rh_language_options as $rh_language ) : ?>
						<li role="presentation">
							<button
								class="rh-header__language-option<?php echo ! empty( $rh_language['current'] ) ? ' is-active' : ''; ?>"
								type="button"
								role="option"
								aria-selected="<?php echo ! empty( $rh_language['current'] ) ? 'true' : 'false'; ?>"
								data-language-code="<?php echo esc_attr( $rh_language['code'] ); ?>"
								data-language-url="<?php echo esc_url( $rh_language['url'] ); ?>"
							>
								<?php echo esc_html( $rh_language['label'] ); ?>
							</button>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<button class="rh-header__menu-btn" aria-expanded="false" aria-controls="rh-header-dropdown">
				<span></span>
			</button>
		</div>
	</div>

	<?php get_template_part( 'template-parts/header-menu-dropdown' ); ?>

	<div class="rh-header__categories-shell" data-header-categories>
		<button class="rh-header__categories-button rh-header__categories-button--prev" type="button" data-header-categories-prev aria-label="<?php echo esc_attr( $rh_header_texts['categories_prev'] ); ?>" hidden>
			<span aria-hidden="true"></span>
		</button>

		<nav class="rh-header__categories" data-header-categories-track aria-label="<?php echo esc_attr( $rh_header_texts['categories_label'] ); ?>">
			<?php
			$categories = function_exists( 'rh_get_material_category_terms' ) ? rh_get_material_category_terms() : get_terms( array( 'taxonomy' => 'material_category', 'hide_empty' => false ) );
			if ( ( is_wp_error( $categories ) || empty( $categories ) ) && 'en' === $rh_current_language ) {
				$categories = get_terms(
					array(
						'taxonomy'   => 'material_category',
						'hide_empty' => false,
						'lang'       => '',
					)
				);
			}

			$rh_category_labels_en = array(
				'paper'              => 'Paper and cardboard',
				'deposit'            => 'Deposit',
				'bulky'              => 'Bulky waste',
				'metal'              => 'Metal',
				'hazardous'          => 'Hazardous waste',
				'cooking-oil'        => 'Cooking oil',
				'food-waste'         => 'Food waste',
				'plastic'            => 'Plastic',
				'glass'              => 'Glass',
				'construction-waste' => 'Construction waste',
				'textile'            => 'Textiles',
				'electronics'        => 'Electronics',
			);

			if ( ! is_wp_error( $categories ) ) :
				foreach ( $categories as $cat ) :
					$category_key = function_exists( 'rh_get_material_category_key' ) ? rh_get_material_category_key( $cat ) : $cat->slug;
					$category_url = 'deposit' === $category_key ? rh_localized_url( '/bottle-deposit/' ) : add_query_arg( 'category', $category_key, get_post_type_archive_link( 'material' ) );
					$category_label = 'en' === $rh_current_language && isset( $rh_category_labels_en[ $cat->slug ] ) ? $rh_category_labels_en[ $cat->slug ] : $cat->name;
					?>
					<a href="<?php echo esc_url( $category_url ); ?>" class="rh-chip">
						<?php echo esc_html( $category_label ); ?>
					</a>
				<?php
				endforeach;
			endif;
			?>
		</nav>

		<button class="rh-header__categories-button rh-header__categories-button--next" type="button" data-header-categories-next aria-label="<?php echo esc_attr( $rh_header_texts['categories_next'] ); ?>" hidden>
			<span aria-hidden="true"></span>
		</button>
	</div>
</header>

<main class="rh-main">
