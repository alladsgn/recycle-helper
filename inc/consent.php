<?php
/**
 * Cookie consent and photo upload consent UI.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_get_ga_measurement_id() {
	$measurement_id = defined( 'RH_GA_MEASUREMENT_ID' ) ? RH_GA_MEASUREMENT_ID : '';

	return apply_filters( 'rh_ga_measurement_id', $measurement_id );
}

function rh_consent_head_script() {
	$measurement_id = rh_get_ga_measurement_id();
	?>
	<script>
	(function () {
		var measurementId = <?php echo wp_json_encode( $measurement_id ); ?>;

		function readConsentCookie() {
			var match = document.cookie.match(/(?:^|;\s*)cookie_consent=([^;]+)/);
			if (!match) return null;

			try {
				return JSON.parse(decodeURIComponent(match[1]));
			} catch (e) {
				return null;
			}
		}

		window.rhLoadAnalytics = function () {
			if (!measurementId || window.rhAnalyticsLoaded) return;

			window.rhAnalyticsLoaded = true;
			window.dataLayer = window.dataLayer || [];
			window.gtag = window.gtag || function () { window.dataLayer.push(arguments); };
			window.gtag('js', new Date());
			window.gtag('config', measurementId);

			var script = document.createElement('script');
			script.async = true;
			script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(measurementId);
			document.head.appendChild(script);
		};

		var consent = readConsentCookie();
		if (consent && consent.analytics === true) {
			window.rhLoadAnalytics();
		}
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'rh_consent_head_script', 0 );

function rh_enqueue_consent_assets() {
	wp_enqueue_script( 'rh-consent', RH_THEME_URI . '/assets/js/consent.js', array(), rh_asset_version( 'assets/js/consent.js' ), true );
	wp_enqueue_script( 'rh-photo-consent', RH_THEME_URI . '/assets/js/photo-consent.js', array( 'rh-search' ), rh_asset_version( 'assets/js/photo-consent.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'rh_enqueue_consent_assets', 20 );

function rh_consent_footer_markup() {
	$privacy_url = rh_localized_url( '/legal/#privacy' );
	$lang        = function_exists( 'rh_get_current_language_slug' ) ? rh_get_current_language_slug() : 'ru';
	$texts       = array(
		'cookies_title'       => __( 'Мы используем cookies', 'recycle-helper' ),
		'cookies_text'        => __( 'Необходимые — всегда включены. Аналитические — только с вашего согласия.', 'recycle-helper' ),
		'close_necessary'     => __( 'Закрыть и оставить только необходимые cookies', 'recycle-helper' ),
		'accept_all'          => __( 'Принять все', 'recycle-helper' ),
		'necessary_only'      => __( 'Только необходимые', 'recycle-helper' ),
		'customize'           => __( 'Настроить', 'recycle-helper' ),
		'settings_title'      => __( 'Настройки cookies', 'recycle-helper' ),
		'necessary_title'     => __( 'Необходимые', 'recycle-helper' ),
		'necessary_text'      => __( 'Обеспечивают работу сайта. Без них сайт не будет работать корректно.', 'recycle-helper' ),
		'always_active'       => __( 'Всегда активны', 'recycle-helper' ),
		'months_12'           => __( '12 мес.', 'recycle-helper' ),
		'consent_cookie_text' => __( 'Сохраняет ваш выбор настроек, чтобы не спрашивать при каждом визите.', 'recycle-helper' ),
		'session'             => __( 'Сессия', 'recycle-helper' ),
		'session_text'        => __( 'Поддерживает сессию при навигации по страницам. Удаляется при закрытии браузера.', 'recycle-helper' ),
		'analytics_title'     => __( 'Аналитические', 'recycle-helper' ),
		'analytics_text'      => __( 'Помогают улучшать сайт: считать визиты и популярные страницы. Google Analytics может использовать технические идентификаторы браузера. Используются только с вашего согласия.', 'recycle-helper' ),
		'months_24'           => __( '24 мес.', 'recycle-helper' ),
		'ga_text'             => __( 'Google Analytics. Считает визиты и популярные страницы. Сервер в США. Google сертифицирован по EU-U.S. Data Privacy Framework.', 'recycle-helper' ),
		'hours_24'            => __( '24 ч.', 'recycle-helper' ),
		'gid_text'            => __( 'Отличает уникальных посетителей в течение одного дня.', 'recycle-helper' ),
		'privacy_link'        => __( 'Политика конфиденциальности ↗', 'recycle-helper' ),
		'save'                => __( 'Сохранить', 'recycle-helper' ),
		'photo_title'         => __( 'Как мы используем фото', 'recycle-helper' ),
		'photo_decline'       => __( 'Не загружать фото', 'recycle-helper' ),
		'photo_intro'         => __( 'Ваше фото анализируется ИИ-алгоритмом только для определения предмета.', 'recycle-helper' ),
		'photo_meta'          => __( 'Удаляем GPS и все метаданные из фото до отправки.', 'recycle-helper' ),
		'photo_storage'       => __( 'Не сохраняем фото после показа результата.', 'recycle-helper' ),
		'photo_provider'      => __( 'Передаём фото ИИ-провайдеру только для распознавания предмета. Подробности — в Политике конфиденциальности.', 'recycle-helper' ),
		'photo_region'        => __( 'Фото обрабатывается на серверах в ЕС (Vertex AI, европейский регион) — без международной передачи данных.', 'recycle-helper' ),
		'photo_private'       => __( 'Не загружайте фото людей, документов, адресов, номеров машин и других личных данных.', 'recycle-helper' ),
		'photo_accuracy'      => __( 'Результат создаётся автоматически и может быть неточным.', 'recycle-helper' ),
		'photo_accept'        => __( 'Продолжить с фото', 'recycle-helper' ),
	);

	if ( 'en' === $lang ) {
		$texts = array(
			'cookies_title'       => 'We use cookies',
			'cookies_text'        => 'Necessary cookies are always on. Analytics cookies are used only with your consent.',
			'close_necessary'     => 'Close and keep only necessary cookies',
			'accept_all'          => 'Accept all',
			'necessary_only'      => 'Necessary only',
			'customize'           => 'Customize',
			'settings_title'      => 'Cookie settings',
			'necessary_title'     => 'Necessary',
			'necessary_text'      => 'Required for the site to work correctly.',
			'always_active'       => 'Always active',
			'months_12'           => '12 months',
			'consent_cookie_text' => 'Stores your cookie settings so we do not ask on every visit.',
			'session'             => 'Session',
			'session_text'        => 'Keeps the session while you navigate the site. Removed when the browser is closed.',
			'analytics_title'     => 'Analytics',
			'analytics_text'      => 'Help improve the site by counting visits and popular pages. Used only with your consent.',
			'months_24'           => '24 months',
			'ga_text'             => 'Google Analytics. Counts visits and popular pages. Google is certified under the EU-U.S. Data Privacy Framework.',
			'hours_24'            => '24 hours',
			'gid_text'            => 'Distinguishes unique visitors during one day.',
			'privacy_link'        => 'Privacy policy',
			'save'                => 'Save',
			'photo_title'         => 'How we use photos',
			'photo_decline'       => 'Do not upload a photo',
			'photo_intro'         => 'Your photo is analyzed by AI only to identify the item.',
			'photo_meta'          => 'We remove GPS and metadata before sending the image.',
			'photo_storage'       => 'We do not store the photo after showing the result.',
			'photo_provider'      => 'We send the photo to the AI provider only for item recognition. See the Privacy policy for details.',
			'photo_region'        => 'Photos are processed on EU servers (Vertex AI, European region).',
			'photo_private'       => 'Do not upload photos of people, documents, addresses, car numbers or other personal data.',
			'photo_accuracy'      => 'The result is generated automatically and may be inaccurate.',
			'photo_accept'        => 'Continue with photo',
		);
	}
	?>
	<div class="rh-cookie-banner" data-cookie-banner hidden>
		<div class="rh-cookie-banner__content">
			<div>
				<h2><?php echo esc_html( $texts['cookies_title'] ); ?></h2>
				<p><?php echo esc_html( $texts['cookies_text'] ); ?></p>
			</div>
			<button type="button" class="rh-modal-close rh-cookie-banner__close" data-cookie-necessary aria-label="<?php echo esc_attr( $texts['close_necessary'] ); ?>">
				<img src="<?php echo esc_url( RH_THEME_URI . '/assets/img/close.svg' ); ?>" alt="">
			</button>
		</div>
		<div class="rh-cookie-banner__actions">
			<button type="button" class="rh-btn rh-btn--primary" data-cookie-accept-all><?php echo esc_html( $texts['accept_all'] ); ?></button>
			<button type="button" class="rh-btn rh-btn--secondary" data-cookie-necessary><?php echo esc_html( $texts['necessary_only'] ); ?></button>
			<button type="button" class="rh-btn rh-btn--ghost" data-cookie-customize><?php echo esc_html( $texts['customize'] ); ?></button>
		</div>
	</div>

	<div class="rh-modal-layer" data-cookie-modal hidden>
		<div class="rh-modal-backdrop" data-cookie-modal-backdrop></div>
		<section class="rh-consent-modal" role="dialog" aria-modal="true" aria-labelledby="rh-cookie-settings-title">
			<header class="rh-consent-modal__header">
				<h2 id="rh-cookie-settings-title"><?php echo esc_html( $texts['settings_title'] ); ?></h2>
				<button type="button" class="rh-modal-close" data-cookie-modal-close aria-label="<?php echo esc_attr( $texts['close_necessary'] ); ?>">
					<img src="<?php echo esc_url( RH_THEME_URI . '/assets/img/close.svg' ); ?>" alt="">
				</button>
			</header>

			<div class="rh-consent-modal__section">
				<div class="rh-consent-modal__head">
					<div>
						<h3><?php echo esc_html( $texts['necessary_title'] ); ?></h3>
						<p><?php echo esc_html( $texts['necessary_text'] ); ?></p>
					</div>
					<div class="rh-consent-modal__toggle-col">
						<span class="rh-switch is-on is-locked" aria-hidden="true"><span></span></span>
						<span><?php echo esc_html( $texts['always_active'] ); ?></span>
					</div>
				</div>

				<div class="rh-cookie-list">
					<div class="rh-cookie-list__item">
						<div><strong>cookie_consent</strong><span><?php echo esc_html( $texts['months_12'] ); ?></span></div>
						<p><?php echo esc_html( $texts['consent_cookie_text'] ); ?></p>
					</div>
					<div class="rh-cookie-list__item">
						<div><strong>session</strong><span><?php echo esc_html( $texts['session'] ); ?></span></div>
						<p><?php echo esc_html( $texts['session_text'] ); ?></p>
					</div>
				</div>
			</div>

			<div class="rh-consent-modal__section">
				<div class="rh-consent-modal__head">
					<div>
						<h3><?php echo esc_html( $texts['analytics_title'] ); ?></h3>
						<p><?php echo esc_html( $texts['analytics_text'] ); ?></p>
					</div>
					<button type="button" class="rh-switch" role="switch" aria-checked="false" data-cookie-analytics-toggle>
						<span></span>
					</button>
				</div>

				<div class="rh-cookie-list">
					<div class="rh-cookie-list__item">
						<div><strong>_ga, _ga_*</strong><span><?php echo esc_html( $texts['months_24'] ); ?></span></div>
						<p><?php echo esc_html( $texts['ga_text'] ); ?></p>
					</div>
					<div class="rh-cookie-list__item">
						<div><strong>_gid</strong><span><?php echo esc_html( $texts['hours_24'] ); ?></span></div>
						<p><?php echo esc_html( $texts['gid_text'] ); ?></p>
					</div>
				</div>
			</div>

			<footer class="rh-consent-modal__footer">
				<a href="<?php echo esc_url( $privacy_url ); ?>"><?php echo esc_html( $texts['privacy_link'] ); ?></a>
				<div>
					<button type="button" class="rh-btn rh-btn--secondary" data-cookie-necessary><?php echo esc_html( $texts['necessary_only'] ); ?></button>
					<button type="button" class="rh-btn rh-btn--primary" data-cookie-save><?php echo esc_html( $texts['save'] ); ?></button>
				</div>
			</footer>
		</section>
	</div>

	<div class="rh-modal-layer" data-photo-consent-modal hidden>
		<div class="rh-modal-backdrop"></div>
		<section class="rh-photo-consent" role="dialog" aria-modal="true" aria-labelledby="rh-photo-consent-title">
			<header class="rh-photo-consent__header">
				<h2 id="rh-photo-consent-title"><?php echo esc_html( $texts['photo_title'] ); ?></h2>
				<button type="button" class="rh-modal-close" data-photo-consent-decline aria-label="<?php echo esc_attr( $texts['photo_decline'] ); ?>">
					<img src="<?php echo esc_url( RH_THEME_URI . '/assets/img/close.svg' ); ?>" alt="">
				</button>
			</header>
			<div class="rh-photo-consent__body">
				<p><?php echo esc_html( $texts['photo_intro'] ); ?></p>
				<ul>
					<li><?php echo esc_html( $texts['photo_meta'] ); ?></li>
					<li><?php echo esc_html( $texts['photo_storage'] ); ?></li>
					<li><?php echo esc_html( $texts['photo_provider'] ); ?></li>
					<li><?php echo esc_html( $texts['photo_region'] ); ?></li>
					<li><?php echo esc_html( $texts['photo_private'] ); ?></li>
					<li><?php echo esc_html( $texts['photo_accuracy'] ); ?></li>
				</ul>
			</div>
			<footer class="rh-photo-consent__footer">
				<button type="button" class="rh-btn rh-btn--secondary" data-photo-consent-decline><?php echo esc_html( $texts['photo_decline'] ); ?></button>
				<button type="button" class="rh-btn rh-btn--primary" data-photo-consent-accept><?php echo esc_html( $texts['photo_accept'] ); ?></button>
			</footer>
		</section>
	</div>
	<?php
}
add_action( 'wp_footer', 'rh_consent_footer_markup', 20 );
