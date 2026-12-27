<?php
/**
 * Dropdown menu contents (opens when the hamburger button is clicked).
 * Hidden by default in CSS (.rh-header__dropdown), shown by the .is-open class from JS.
 */
$rh_menu_texts = array(
	'dispose'          => __( 'Where to dispose?', 'recycle-helper' ),
	'map'              => __( 'Map', 'recycle-helper' ),
	'container_colors' => __( 'Container colors', 'recycle-helper' ),
	'bottle_deposit'   => __( 'Bottle deposit', 'recycle-helper' ),
	'about'            => __( 'About', 'recycle-helper' ),
	'contacts'         => __( 'Contacts', 'recycle-helper' ),
	'legal'            => __( 'Legal information', 'recycle-helper' ),
);

?>
<div id="rh-header-dropdown" class="rh-header__dropdown" hidden>
	<a href="<?php echo esc_url( rh_localized_url( '/materials/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['dispose'] ); ?></a>
	<a href="<?php echo esc_url( rh_localized_url( '/map/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['map'] ); ?></a>
	<a href="<?php echo esc_url( rh_localized_url( '/container-colors/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['container_colors'] ); ?></a>
	<a href="<?php echo esc_url( rh_localized_url( '/bottle-deposit/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['bottle_deposit'] ); ?></a>

	<hr>

	<a href="<?php echo esc_url( rh_localized_url( '/about/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['about'] ); ?></a>
	<a href="<?php echo esc_url( rh_localized_url( '/contacts/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['contacts'] ); ?></a>
	<a href="<?php echo esc_url( rh_localized_url( '/legal/' ) ); ?>"><?php echo esc_html( $rh_menu_texts['legal'] ); ?></a>
</div>
