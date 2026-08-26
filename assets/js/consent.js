(function () {
	var CONSENT_COOKIE = 'cookie_consent';
	var YEAR_IN_DAYS = 365;

	function getCookie(name) {
		var match = document.cookie.match(new RegExp('(?:^|;\\s*)' + name + '=([^;]+)'));
		return match ? match[1] : null;
	}

	function readConsent() {
		var raw = getCookie(CONSENT_COOKIE);
		if (!raw) return null;

		try {
			return JSON.parse(decodeURIComponent(raw));
		} catch (e) {
			return null;
		}
	}

	function writeConsent(analytics) {
		var expires = new Date();
		expires.setDate(expires.getDate() + YEAR_IN_DAYS);

		var value = encodeURIComponent(JSON.stringify({
			necessary: true,
			analytics: analytics === true,
		}));
		var secure = window.location.protocol === 'https:' ? '; Secure' : '';

		document.cookie = CONSENT_COOKIE + '=' + value + '; expires=' + expires.toUTCString() + '; path=/; SameSite=Lax' + secure;
	}

	document.addEventListener('DOMContentLoaded', function () {
		var banner = document.querySelector('[data-cookie-banner]');
		var modal = document.querySelector('[data-cookie-modal]');
		var analyticsToggle = document.querySelector('[data-cookie-analytics-toggle]');
		var settingsLinks = document.querySelectorAll('[data-open-cookie-settings]');
		var lastFocused = null;

		function setAnalyticsToggle(enabled) {
			if (!analyticsToggle) return;

			analyticsToggle.classList.toggle('is-on', enabled);
			analyticsToggle.setAttribute('aria-checked', enabled ? 'true' : 'false');
		}

		function closeBanner() {
			if (banner) banner.hidden = true;
		}

		function openSettings() {
			var consent = readConsent();
			lastFocused = document.activeElement;
			setAnalyticsToggle(consent ? consent.analytics === true : false);

			if (modal) {
				modal.hidden = false;
				document.body.classList.add('is-modal-open');
				var closeBtn = modal.querySelector('[data-cookie-modal-close]');
				if (closeBtn) closeBtn.focus();
			}
		}

		function closeSettings() {
			if (modal) modal.hidden = true;
			document.body.classList.remove('is-modal-open');

			if (lastFocused && typeof lastFocused.focus === 'function') {
				lastFocused.focus();
			}
		}

		function applyConsent(analytics) {
			writeConsent(analytics);
			closeBanner();
			closeSettings();

			if (analytics && typeof window.rhLoadAnalytics === 'function') {
				window.rhLoadAnalytics();
			}
		}

		if (!readConsent() && banner) {
			banner.hidden = false;
		}

		document.addEventListener('click', function (e) {
			if (e.target.closest('[data-cookie-accept-all]')) {
				e.preventDefault();
				applyConsent(true);
				return;
			}

			if (e.target.closest('[data-cookie-necessary]') || e.target.closest('[data-cookie-modal-close]')) {
				e.preventDefault();
				applyConsent(false);
				return;
			}

			if (e.target.closest('[data-cookie-customize]')) {
				e.preventDefault();
				closeBanner();
				openSettings();
				return;
			}

			if (e.target.closest('[data-cookie-save]')) {
				e.preventDefault();
				applyConsent(analyticsToggle && analyticsToggle.classList.contains('is-on'));
			}
		});

		if (analyticsToggle) {
			analyticsToggle.addEventListener('click', function () {
				setAnalyticsToggle(!analyticsToggle.classList.contains('is-on'));
			});
		}

		settingsLinks.forEach(function (settingsLink) {
			settingsLink.addEventListener('click', function (e) {
				e.preventDefault();
				openSettings();
			});
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && modal && !modal.hidden) {
				applyConsent(false);
			}
		});
	});
})();
