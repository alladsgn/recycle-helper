(function () {
	var SESSION_KEY = 'camera_consent_given';

	function hasPhotoConsent() {
		try {
			return window.sessionStorage.getItem(SESSION_KEY) === 'true';
		} catch (e) {
			return false;
		}
	}

	function savePhotoConsent() {
		try {
			window.sessionStorage.setItem(SESSION_KEY, 'true');
		} catch (e) {}
	}

	document.addEventListener('DOMContentLoaded', function () {
		var modal = document.querySelector('[data-photo-consent-modal]');
		var photoInput = document.querySelector('[data-search-photo-input]');
		var lastFocused = null;

		function closeModal() {
			if (modal) modal.hidden = true;
			document.body.classList.remove('is-modal-open');

			if (lastFocused && typeof lastFocused.focus === 'function') {
				lastFocused.focus();
			}
		}

		function continuePhotoFlow() {
			savePhotoConsent();
			closeModal();

			if (photoInput) {
				photoInput.click();
			}

			document.dispatchEvent(new CustomEvent('rh:photo-consent-accepted'));
		}

		function openModal() {
			if (!modal) return;

			lastFocused = document.activeElement;
			modal.hidden = false;
			document.body.classList.add('is-modal-open');

			var acceptBtn = modal.querySelector('[data-photo-consent-accept]');
			if (acceptBtn) acceptBtn.focus();
		}

		document.addEventListener('click', function (e) {
			var photoBtn = e.target.closest('[data-search-photo]');
			if (!photoBtn) return;

			e.preventDefault();
			e.stopImmediatePropagation();

			if (hasPhotoConsent()) {
				if (photoInput) {
					photoInput.click();
				}
				document.dispatchEvent(new CustomEvent('rh:photo-consent-accepted'));
				return;
			}

			openModal();
		}, true);

		document.addEventListener('click', function (e) {
			if (e.target.closest('[data-photo-consent-accept]')) {
				e.preventDefault();
				continuePhotoFlow();
				return;
			}

			if (e.target.closest('[data-photo-consent-decline]')) {
				e.preventDefault();
				closeModal();
			}
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && modal && !modal.hidden) {
				closeModal();
			}
		});
	});
})();
