<?php
/**
 * Строка поиска в шапке. Логика состояний — в assets/js/search.js.
 */
	$rh_search_query     = '';
	$rh_search_is_result = function_exists( 'rh_is_result_page' ) && rh_is_result_page();

	if ( $rh_search_is_result && isset( $_GET['q'] ) ) {
		$rh_search_query = sanitize_text_field( wp_unslash( $_GET['q'] ) );
	}

	$rh_search_bar_class = 'rh-search-bar';

	if ( '' !== $rh_search_query ) {
		$rh_search_bar_class .= ' is-result';
	}

	$rh_search_lang  = function_exists( 'rh_get_current_language_slug' ) ? rh_get_current_language_slug() : 'ru';
	$rh_search_texts = array(
		'placeholder' => __( 'Например: матрас, батарейка...', 'recycle-helper' ),
		'photo'       => __( 'Сфотографировать', 'recycle-helper' ),
		'barcode'     => __( 'Отсканировать штрих-код', 'recycle-helper' ),
		'submit'      => __( 'Найти', 'recycle-helper' ),
		'clear'       => __( 'Очистить поиск', 'recycle-helper' ),
	);

	if ( 'en' === $rh_search_lang ) {
		$rh_search_texts = array(
			'placeholder' => 'Try: mattress, battery...',
			'photo'       => 'Take a photo',
			'barcode'     => 'Scan a barcode',
			'submit'      => 'Search',
			'clear'       => 'Clear search',
		);
	}
?>
<div class="<?php echo esc_attr( $rh_search_bar_class ); ?>" data-search-bar>
	<div class="rh-search-bar__left">
		<span class="rh-search-bar__icon" aria-hidden="true">
			<img src="<?php echo esc_url( RH_THEME_URI . '/assets/img/menu-search-icon.svg' ); ?>" alt="" class="rh-icon-svg">
		</span>
		<input
			type="text"
			class="rh-search-bar__input"
			placeholder="<?php echo esc_attr( $rh_search_texts['placeholder'] ); ?>"
			value="<?php echo esc_attr( $rh_search_query ); ?>"
			data-search-input
		>
	</div>
	<div class="rh-search-bar__icons">
		<button type="button" class="rh-search-bar__icon-btn" data-search-photo aria-label="<?php echo esc_attr( $rh_search_texts['photo'] ); ?>">
			<img src="<?php echo esc_url( RH_THEME_URI . '/assets/img/menu-camera.svg' ); ?>" alt="" class="rh-icon-svg">
		</button>
		<input type="file" accept="image/*" capture="environment" data-search-photo-input hidden>
		<button type="button" class="rh-search-bar__icon-btn" data-search-barcode aria-label="<?php echo esc_attr( $rh_search_texts['barcode'] ); ?>">
			<img src="<?php echo esc_url( RH_THEME_URI . '/assets/img/menu-barcode.svg' ); ?>" alt="" class="rh-icon-svg">
		</button>
		<button type="button" class="rh-search-bar__submit" data-search-submit aria-label="<?php echo esc_attr( $rh_search_texts['submit'] ); ?>">
			<img src="<?php echo esc_url( RH_THEME_URI . '/assets/img/menu-ai2.svg' ); ?>" alt="" class="rh-icon-svg rh-icon-svg--white">
		</button>
	</div>
	<button type="button" class="rh-search-bar__clear" data-search-clear aria-label="<?php echo esc_attr( $rh_search_texts['clear'] ); ?>">
		<img src="<?php echo esc_url( RH_THEME_URI . '/assets/img/close.svg' ); ?>" alt="" class="rh-icon-svg">
	</button>
</div>
<p class="rh-search-error" data-search-error role="status" hidden></p>
