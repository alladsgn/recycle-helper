<?php
/**
 * Содержимое выпадающего меню (открывается по клику на гамбургер).
 * Скрыто по умолчанию через CSS (.rh-header__dropdown), показывается JS-классом .is-open.
 */
$rh_menu_lang  = function_exists( 'rh_get_current_language_slug' ) ? rh_get_current_language_slug() : 'ru';
$rh_menu_texts = array(
	'dispose'          => __( 'Куда выбросить?', 'recycle-helper' ),
	'map'              => __( 'Карта', 'recycle-helper' ),
	'container_colors' => __( 'Цвета контейнеров', 'recycle-helper' ),
	'bottle_deposit'   => __( 'Сдать бутылки', 'recycle-helper' ),
	'about'            => __( 'О проекте', 'recycle-helper' ),
	'contacts'         => __( 'Контакты', 'recycle-helper' ),
	'legal'            => __( 'Правовая информация', 'recycle-helper' ),
);

if ( 'en' === $rh_menu_lang ) {
	$rh_menu_texts = array(
		'dispose'          => 'Where to dispose?',
		'map'              => 'Map',
		'container_colors' => 'Container colors',
		'bottle_deposit'   => 'Bottle deposit',
		'about'            => 'About',
		'contacts'         => 'Contacts',
		'legal'            => 'Legal information',
	);
}
?>
<div id="rh-header-dropdown" class="rh-header__dropdown" hidden>
	<a href="<?php echo esc_url( get_post_type_archive_link( 'material' ) ); ?>"><?php echo esc_html( $rh_menu_texts['dispose'] ); ?></a>
	<a href="<?php echo esc_url( rh_localized_url( '/map/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['map'] ); ?></a>
	<a href="<?php echo esc_url( rh_localized_url( '/container-colors/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['container_colors'] ); ?></a>
	<a href="<?php echo esc_url( rh_localized_url( '/bottle-deposit/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['bottle_deposit'] ); ?></a>

	<hr>

	<a href="<?php echo esc_url( rh_localized_url( '/about/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['about'] ); ?></a>
	<a href="<?php echo esc_url( rh_localized_url( '/contacts/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['contacts'] ); ?></a>
	<a href="<?php echo esc_url( rh_localized_url( '/legal/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['legal'] ); ?></a>
</div>
