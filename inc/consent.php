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
	$texts       = array(
		'cookies_title'       => __( 'We use cookies', 'recycle-helper' ),
		'cookies_text'        => __( 'Necessary cookies are always on. Analytics cookies are used only with your consent.', 'recycle-helper' ),
		'close_necessary'     => __( 'Close and keep only necessary cookies', 'recycle-helper' ),
		'accept_all'          => __( 'Accept all', 'recycle-helper' ),
		'necessary_only'      => __( 'Necessary only', 'recycle-helper' ),
		'customize'           => __( 'Customize', 'recycle-helper' ),
		'settings_title'      => __( 'Cookie settings', 'recycle-helper' ),
		'necessary_title'     => __( 'Necessary', 'recycle-helper' ),
		'necessary_text'      => __( 'They make the site work. Without them the site will not work properly.', 'recycle-helper' ),
		'always_active'       => __( 'Always active', 'recycle-helper' ),
		'months_12'           => __( '12 months', 'recycle-helper' ),
		'consent_cookie_text' => __( 'Saves your settings so we do not ask on every visit.', 'recycle-helper' ),
		'session'             => __( 'Session', 'recycle-helper' ),
		'session_text'        => __( 'Keeps your session while you move between pages. Deleted when you close the browser.', 'recycle-helper' ),
		'analytics_title'     => __( 'Analytics', 'recycle-helper' ),
		'analytics_text'      => __( 'Help us improve the site by counting visits and popular pages. Google Analytics may use technical browser identifiers. Used only with your consent.', 'recycle-helper' ),
		'months_24'           => __( '24 months', 'recycle-helper' ),
		'ga_text'             => __( 'Google Analytics. Counts visits and popular pages. Server in the USA. Google is certified under the EU-U.S. Data Privacy Framework.', 'recycle-helper' ),
		'hours_24'            => __( '24 hours', 'recycle-helper' ),
		'gid_text'            => __( 'Distinguishes unique visitors within one day.', 'recycle-helper' ),
		'privacy_link'        => __( 'Privacy policy ↗', 'recycle-helper' ),
		'save'                => __( 'Save', 'recycle-helper' ),
		'photo_title'         => __( 'How we use your photo', 'recycle-helper' ),
		'photo_decline'       => __( 'Don\'t upload a photo', 'recycle-helper' ),
		'photo_intro'         => __( 'Your photo is analyzed by an AI model only to identify the item.', 'recycle-helper' ),
		'photo_meta'          => __( 'We remove GPS and all other metadata from the photo before sending it.', 'recycle-helper' ),
		'photo_storage'       => __( 'We do not keep the photo after showing the result.', 'recycle-helper' ),
		'photo_provider'      => __( 'We send the photo to an AI provider only to recognise the item. Details are in the Privacy policy.', 'recycle-helper' ),
		'photo_region'        => __( 'The photo is processed on servers in the EU (Vertex AI, European region), with no international data transfer.', 'recycle-helper' ),
		'photo_private'       => __( 'Do not upload photos of people, documents, addresses, license plates or other personal data.', 'recycle-helper' ),
		'photo_accuracy'      => __( 'The result is generated automatically and may be inaccurate.', 'recycle-helper' ),
		'photo_accept'        => __( 'Continue with photo', 'recycle-helper' ),
	);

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
