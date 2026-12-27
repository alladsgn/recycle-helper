	</main><!-- .rh-main opened in header.php -->

<?php
$region_name                 = rh_get_region_value( 'region_name' );
$region_in                   = rh_get_region_value( 'region_in' );
$region_adjective_government = rh_get_region_value( 'region_adjective_government' );
$rh_footer_lang              = function_exists( 'rh_get_current_language_slug' ) ? rh_get_current_language_slug() : 'ru';
$rh_footer_texts             = array(
	'loading_title'    => __( 'Распознаём предмет…', 'recycle-helper' ),
	'loading_text'     => __( 'Обычно это занимает несколько секунд', 'recycle-helper' ),
	'brand'            => sprintf( __( 'Помогаем понять, куда сдать, выбросить, отдать или переработать вещи %s.', 'recycle-helper' ), $region_in ),
	'sections'         => __( 'Разделы', 'recycle-helper' ),
	'dispose'          => __( 'Куда выбросить?', 'recycle-helper' ),
	'map'              => __( 'Карта', 'recycle-helper' ),
	'container_colors' => __( 'Цвета контейнеров', 'recycle-helper' ),
	'bottle_deposit'   => __( 'Сдать бутылки', 'recycle-helper' ),
	'city'             => __( 'Город', 'recycle-helper' ),
	'city_name'        => $region_name,
	'popular'          => __( 'Популярное', 'recycle-helper' ),
	'batteries'        => __( 'Батарейки и аккумуляторы', 'recycle-helper' ),
	'bulbs'            => __( 'Лампочки', 'recycle-helper' ),
	'electronics'      => __( 'Электроника', 'recycle-helper' ),
	'clothes'          => __( 'Одежда', 'recycle-helper' ),
	'bulky'            => __( 'Крупногабаритные отходы', 'recycle-helper' ),
	'deposit_bottle'   => __( 'Пластиковая бутылка с залогом', 'recycle-helper' ),
	'about'            => __( 'О проекте', 'recycle-helper' ),
	'about_us'         => __( 'О нас', 'recycle-helper' ),
	'report_error'     => __( 'Сообщить об ошибке', 'recycle-helper' ),
	'contact'          => __( 'Связаться', 'recycle-helper' ),
	'legal_label'      => __( 'Правовая информация', 'recycle-helper' ),
	'legal'            => __( 'Правовая информация', 'recycle-helper' ),
	'privacy'          => __( 'Политика конфиденциальности', 'recycle-helper' ),
	'cookies'          => __( 'Политика cookies', 'recycle-helper' ),
	'cookie_settings'  => __( 'Настройки cookies', 'recycle-helper' ),
	'rules'            => __( 'Правила использования', 'recycle-helper' ),
	'sources'          => __( 'Источники данных', 'recycle-helper' ),
	'copyright'        => sprintf( __( 'Волонтёрский проект. Не является официальным ресурсом %s самоуправления или VASA; информация собрана из открытых источников и может отличаться от актуальных данных.', 'recycle-helper' ), $region_adjective_government ),
);

if ( 'en' === $rh_footer_lang ) {
	$rh_footer_texts = array(
		'loading_title'    => 'Recognizing the item...',
		'loading_text'     => 'This usually takes a few seconds',
		'brand'            => 'Helping people understand where to recycle, dispose of, donate or reuse things in Vilnius.',
		'sections'         => 'Sections',
		'dispose'          => 'Where to dispose?',
		'map'              => 'Map',
		'container_colors' => 'Container colors',
		'bottle_deposit'   => 'Bottle deposit',
		'city'             => 'City',
		'city_name'        => 'Vilnius',
		'popular'          => 'Popular',
		'batteries'        => 'Batteries and accumulators',
		'bulbs'            => 'Light bulbs',
		'electronics'      => 'Electronics',
		'clothes'          => 'Clothes',
		'bulky'            => 'Bulky waste',
		'deposit_bottle'   => 'Deposit plastic bottle',
		'about'            => 'About',
		'about_us'         => 'About us',
		'report_error'     => 'Report an issue',
		'contact'          => 'Contact',
		'legal_label'      => 'Legal information',
		'legal'            => 'Legal information',
		'privacy'          => 'Privacy policy',
		'cookies'          => 'Cookie policy',
		'cookie_settings'  => 'Cookie settings',
		'rules'            => 'Terms of use',
		'sources'          => 'Data sources',
		'copyright'        => 'Volunteer project. It is not an official resource of Vilnius municipality or VASA; information is collected from open sources and may differ from current data.',
	);
}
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
