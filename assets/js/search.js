document.addEventListener('DOMContentLoaded', function () {
	var bar = document.querySelector('[data-search-bar]');
	if (!bar) return;

	var input = bar.querySelector('[data-search-input]');
	var submitBtn = bar.querySelector('[data-search-submit]');
	var clearBtn = bar.querySelector('[data-search-clear]');
	var photoBtn = bar.querySelector('[data-search-photo]');
	var barcodeBtn = bar.querySelector('[data-search-barcode]');
	var loadingScreen = document.querySelector('[data-search-loading]');
	var errorEl = document.querySelector('[data-search-error]');

	function clearSearchError() {
		if (!errorEl) return;

		errorEl.textContent = '';
		errorEl.hidden = true;
	}

	function showSearchError(message) {
		if (!errorEl) return;

		errorEl.textContent = message;
		errorEl.hidden = false;
	}

	function closeSearchSpotlight() {
		document.body.classList.remove('is-search-spotlight');

		document.querySelectorAll('.rh-search-spotlight-overlay').forEach(function (overlay) {
			overlay.classList.remove('is-active');
		});
	}

	function showLoadingScreen() {
		closeSearchSpotlight();
		document.body.classList.add('is-search-loading');

		if (loadingScreen) {
			loadingScreen.setAttribute('aria-hidden', 'false');
		}
	}

	function hideLoadingScreen() {
		document.body.classList.remove('is-search-loading');

		if (loadingScreen) {
			loadingScreen.setAttribute('aria-hidden', 'true');
		}
	}

	function setLoading(isLoading, query, previousValue) {
		bar.classList.toggle('is-loading', isLoading);
		input.readOnly = isLoading;

		if (isLoading) {
			showLoadingScreen();
			bar.classList.remove('is-result');
			var rhI18n = (window.rhSearchConfig && rhSearchConfig.i18n) || {};
		input.value = query ? (rhI18n.analyzingQuery || 'Анализируем «%s»...').replace('%s', query) : (rhI18n.analyzing || 'Анализируем...');
			return;
		}

		hideLoadingScreen();

		if (typeof previousValue === 'string') {
			input.value = previousValue;
		}
	}

	function submitSearch(mode, payload) {
		if (bar.classList.contains('is-loading')) return;

		var query = payload || '';
		var previousValue = input.value;

		clearSearchError();
		setLoading(true, query, previousValue);

		var body = new FormData();
		body.append('query', query);
		body.append('mode', mode);

		fetch(rhSearchConfig.restUrl, {
			method: 'POST',
			headers: { 'X-WP-Nonce': rhSearchConfig.nonce },
			body: body,
		})
			.then(function (res) {
				if (!res.ok) {
					throw new Error('Search request failed');
				}

				return res.json();
			})
			.then(function (data) {
				if (data.redirectUrl) {
					window.location.href = data.redirectUrl;
					return;
				}

				var url = new URL(rhSearchConfig.resultUrl || '/result/', window.location.origin);
				url.searchParams.set('q', data.item || query || '');
				url.searchParams.set('confidence', data.confidence || 'high');
				if (data.resultKey) {
					url.searchParams.set('key', data.resultKey);
				}
				window.location.href = url.toString();
			})
			.catch(function () {
				setLoading(false, null, previousValue);
				showSearchError(((window.rhSearchConfig && rhSearchConfig.i18n) || {}).searchError || 'Не получилось выполнить поиск. Попробуйте ещё раз.');
			});
	}

	if (submitBtn) {
		submitBtn.addEventListener('click', function () {
			if (input.value.trim()) {
				submitSearch('text', input.value.trim());
			}
		});
	}

	input.addEventListener('keydown', function (e) {
		if (e.key === 'Enter' && input.value.trim()) {
			submitSearch('text', input.value.trim());
		}
	});

	input.addEventListener('input', clearSearchError);

	if (clearBtn) {
		clearBtn.addEventListener('click', function () {
			input.value = '';
			input.readOnly = false;
			bar.classList.remove('is-result', 'is-loading');
			clearSearchError();
			input.focus();
		});
	}

	window.addEventListener('pageshow', function () {
		bar.classList.remove('is-loading');
		input.readOnly = false;
		hideLoadingScreen();
	});

	if (photoBtn) {
		photoBtn.addEventListener('click', function () {
			// Camera flow will be connected after the consent and capture screens are finalized.
		});
	}

	if (barcodeBtn) {
		barcodeBtn.addEventListener('click', function () {
			// Barcode flow will be connected after the scanner state is finalized.
		});
	}
});
