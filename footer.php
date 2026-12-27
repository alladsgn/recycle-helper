	</main><!-- .rh-main opened in header.php -->

<?php
$region_name                 = rh_get_region_value( 'region_name' );
$region_in                   = rh_get_region_value( 'region_in' );
$region_adjective_government = rh_get_region_value( 'region_adjective_government' );
$rh_footer_texts             = array(
	'loading_title'    => __( 'Recognizing the item…', 'recycle-helper' ),
	'loading_text'     => __( 'This usually takes a few seconds', 'recycle-helper' ),
	'brand'            => sprintf( __( 'We help you work out where to recycle, dispose of, give away or hand in items %s.', 'recycle-helper' ), $region_in ),
	'sections'         => __( 'Sections', 'recycle-helper' ),
	'dispose'          => __( 'Where to dispose?', 'recycle-helper' ),
	'map'              => __( 'Map', 'recycle-helper' ),
	'container_colors' => __( 'Container colors', 'recycle-helper' ),
	'bottle_deposit'   => __( 'Bottle deposit', 'recycle-helper' ),
	'city'             => __( 'City', 'recycle-helper' ),
	'city_name'        => $region_name,
	'popular'          => __( 'Popular', 'recycle-helper' ),
	'batteries'        => __( 'Batteries and accumulators', 'recycle-helper' ),
	'bulbs'            => __( 'Light bulbs', 'recycle-helper' ),
	'electronics'      => __( 'Electronics', 'recycle-helper' ),
	'clothes'          => __( 'Clothes', 'recycle-helper' ),
	'bulky'            => __( 'Bulky waste', 'recycle-helper' ),
	'deposit_bottle'   => __( 'Plastic bottle with deposit', 'recycle-helper' ),
	'about'            => __( 'About', 'recycle-helper' ),
	'about_us'         => __( 'About us', 'recycle-helper' ),
	'report_error'     => __( 'Report an error', 'recycle-helper' ),
	'contact'          => __( 'Contact us', 'recycle-helper' ),
	'legal_label'      => __( 'Legal information', 'recycle-helper' ),
	'legal'            => __( 'Legal information', 'recycle-helper' ),
	'privacy'          => __( 'Privacy policy', 'recycle-helper' ),
	'cookies'          => __( 'Cookie policy', 'recycle-helper' ),
	'cookie_settings'  => __( 'Cookie settings', 'recycle-helper' ),
	'rules'            => __( 'Terms of use', 'recycle-helper' ),
	'sources'          => __( 'Data sources', 'recycle-helper' ),
	'copyright'        => sprintf( __( 'A volunteer project. Not an official resource of the %s municipality or VASA; the information comes from open sources and may differ from current data.', 'recycle-helper' ), $region_adjective_government ),
);

?>

<div class="rh-search-loading" data-search-loading aria-hidden="true">
	<div class="rh-search-loading__inner">
		<div class="rh-search-loading__status" role="status" aria-live="polite">
			<span class="rh-search-loading__spinner" aria-hidden="true"></span>
			<h2><?php echo esc_html( $rh_footer_texts['loading_title'] ); ?></h2>
			<p><?php echo esc_html( $rh_footer_texts['loading_text'] ); ?></p>
		</div>

		<div class="rh-search-loading__skeleton" aria-hidden="true">
			<div class="rh-search-loading__skel rh-search-loading__skel--tag"></div>
			<div class="rh-search-loading__skel rh-search-loading__skel--title"></div>
			<div class="rh-search-loading__skel rh-search-loading__skel--text"></div>
			<div class="rh-search-loading__skel rh-search-loading__skel--text rh-search-loading__skel--short"></div>
			<div class="rh-search-loading__skel rh-search-loading__skel--warning"></div>
			<div class="rh-search-loading__cards">
				<div class="rh-search-loading__card">
					<div class="rh-search-loading__skel rh-search-loading__skel--pill"></div>
					<div class="rh-search-loading__skel rh-search-loading__skel--card-title"></div>
					<div class="rh-search-loading__skel rh-search-loading__skel--card-text"></div>
				</div>
				<div class="rh-search-loading__card">
					<div class="rh-search-loading__skel rh-search-loading__skel--pill"></div>
					<div class="rh-search-loading__skel rh-search-loading__skel--card-title"></div>
					<div class="rh-search-loading__skel rh-search-loading__skel--card-text"></div>
				</div>
				<div class="rh-search-loading__card">
					<div class="rh-search-loading__skel rh-search-loading__skel--pill"></div>
					<div class="rh-search-loading__skel rh-search-loading__skel--card-title"></div>
					<div class="rh-search-loading__skel rh-search-loading__skel--card-text"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<footer class="rh-footer">
	<div class="rh-footer__columns">
		<div class="rh-footer__brand">
			<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>" class="rh-footer__logo">
				<img src="<?php echo esc_url( RH_THEME_URI . '/assets/img/logo-goeswhere.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="190" height="34" loading="lazy">
			</a>
			<p><?php echo esc_html( $rh_footer_texts['brand'] ); ?></p>
		</div>

		<div class="rh-footer__col">
			<h4><?php echo esc_html( $rh_footer_texts['sections'] ); ?></h4>
			<a href="<?php echo esc_url( rh_localized_url( '/materials/' ) ); ?>"><?php echo esc_html( $rh_footer_texts['dispose'] ); ?></a>
			<a href="<?php echo esc_url( rh_localized_url( '/map/' ) ); ?>"><?php echo esc_html( $rh_footer_texts['map'] ); ?></a>
			<a href="<?php echo esc_url( rh_localized_url( '/container-colors/' ) ); ?>"><?php echo esc_html( $rh_footer_texts['container_colors'] ); ?></a>
			<a href="<?php echo esc_url( rh_localized_url( '/bottle-deposit/' ) ); ?>"><?php echo esc_html( $rh_footer_texts['bottle_deposit'] ); ?></a>
		</div>

		<div class="rh-footer__col">
			<h4><?php echo esc_html( $rh_footer_texts['city'] ); ?></h4>
			<span><?php echo esc_html( $rh_footer_texts['city_name'] ); ?></span>
		</div>

		<div class="rh-footer__col">
			<h4><?php echo esc_html( $rh_footer_texts['popular'] ); ?></h4>
			<a href="#"><?php echo esc_html( $rh_footer_texts['batteries'] ); ?></a>
			<a href="#"><?php echo esc_html( $rh_footer_texts['bulbs'] ); ?></a>
			<a href="#"><?php echo esc_html( $rh_footer_texts['electronics'] ); ?></a>
			<a href="#"><?php echo esc_html( $rh_footer_texts['clothes'] ); ?></a>
			<a href="#"><?php echo esc_html( $rh_footer_texts['bulky'] ); ?></a>
			<a href="#"><?php echo esc_html( $rh_footer_texts['deposit_bottle'] ); ?></a>
		</div>

		<div class="rh-footer__col">
			<h4><?php echo esc_html( $rh_footer_texts['about'] ); ?></h4>
			<a href="<?php echo esc_url( rh_localized_url( '/about/' ) ); ?>"><?php echo esc_html( $rh_footer_texts['about_us'] ); ?></a>
			<a href="<?php echo esc_url( rh_localized_url( '/contacts/' ) ); ?>"><?php echo esc_html( $rh_footer_texts['report_error'] ); ?></a>
		</div>

		<div class="rh-footer__col">
			<h4><?php echo esc_html( $rh_footer_texts['contact'] ); ?></h4>
			<a href="mailto:hello@example.com">✉️ hello@example.com</a>
			<div class="rh-footer__social">
				<a href="#" aria-label="Facebook">f</a>
				<a href="#" aria-label="Instagram">i</a>
			</div>
		</div>
	</div>

	<hr class="rh-footer__legal-divider">

	<nav class="rh-footer__legal-row" aria-label="<?php echo esc_attr( $rh_footer_texts['legal_label'] ); ?>">
		<a href="<?php echo esc_url( rh_localized_url( '/legal/' ) ); ?>"><?php echo esc_html( $rh_footer_texts['legal'] ); ?></a>
		<a href="<?php echo esc_url( rh_localized_url( '/legal/#privacy' ) ); ?>"><?php echo esc_html( $rh_footer_texts['privacy'] ); ?></a>
		<a href="<?php echo esc_url( rh_localized_url( '/legal/#cookies' ) ); ?>"><?php echo esc_html( $rh_footer_texts['cookies'] ); ?></a>
		<a href="#" data-open-cookie-settings><?php echo esc_html( $rh_footer_texts['cookie_settings'] ); ?></a>
		<a href="<?php echo esc_url( rh_localized_url( '/legal/#rules' ) ); ?>"><?php echo esc_html( $rh_footer_texts['rules'] ); ?></a>
		<a href="<?php echo esc_url( rh_localized_url( '/legal/#sources' ) ); ?>"><?php echo esc_html( $rh_footer_texts['sources'] ); ?></a>
	</nav>

	<p class="rh-footer__copyright">
		&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php echo esc_html( $rh_footer_texts['copyright'] ); ?>
	</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
