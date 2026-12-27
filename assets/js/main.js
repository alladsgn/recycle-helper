document.addEventListener('DOMContentLoaded', function () {
	var HERO_ROTATING_WORDS = ['take', 'drop off', 'sell', 'give away', 'return']; // fallback; the page passes translated words in data-hero-words

	// Open/close the dropdown menu when the hamburger button is clicked.
	var menuBtn = document.querySelector('.rh-header__menu-btn');
	var dropdown = document.getElementById('rh-header-dropdown');
	var languageSelect = document.querySelector('[data-language-select]');
	var languageToggle = languageSelect ? languageSelect.querySelector('.rh-header__language-toggle') : null;
	var languageMenu = languageSelect ? languageSelect.querySelector('.rh-header__language-menu') : null;
	var heroWord = document.querySelector('[data-hero-word-rotator]');
	var heroWordText = document.querySelector('[data-hero-word-text]');
	var heroWordMeasure = document.querySelector('[data-hero-word-measure]');
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
	var categoryRail = document.querySelector('[data-header-categories]');
	var categoryTrack = categoryRail ? categoryRail.querySelector('[data-header-categories-track]') : null;
	var categoryPrev = categoryRail ? categoryRail.querySelector('[data-header-categories-prev]') : null;
	var categoryNext = categoryRail ? categoryRail.querySelector('[data-header-categories-next]') : null;
	var searchSpotlightTriggers = document.querySelectorAll('[data-search-spotlight-trigger]');
	var header = document.querySelector('.rh-header');
	var searchBar = document.querySelector('[data-search-bar]');
	var searchInput = searchBar ? searchBar.querySelector('[data-search-input]') : null;
	var searchSpotlightOverlay = null;
	var searchSpotlightFocusTimer = null;

	function initActionTabs() {
		document.querySelectorAll('[data-action-tabs]').forEach(function (tabs) {
			var tabButtons = Array.prototype.slice.call(tabs.querySelectorAll('[data-action-tab]'));
			var panels = Array.prototype.slice.call(tabs.querySelectorAll('.rh-action-tab-panel'));

			if (tabButtons.length < 2 || panels.length < 2) {
				return;
			}

			function activateTab(nextButton, shouldFocus) {
				var panelId = nextButton.getAttribute('aria-controls');

				tabButtons.forEach(function (button) {
					var isActive = button === nextButton;
					button.classList.toggle('is-active', isActive);
					button.setAttribute('aria-selected', isActive ? 'true' : 'false');
					button.setAttribute('tabindex', isActive ? '0' : '-1');
				});

				panels.forEach(function (panel) {
					var isActive = panel.id === panelId;
					panel.classList.toggle('is-active', isActive);
					panel.hidden = !isActive;
				});

				if (shouldFocus) {
					nextButton.focus();
				}
			}

			tabs.classList.add('is-enhanced');
			tabButtons.forEach(function (button, index) {
				button.setAttribute('tabindex', index === 0 ? '0' : '-1');
				button.addEventListener('click', function () {
					activateTab(button, false);
				});
				button.addEventListener('keydown', function (event) {
					var nextIndex = index;

					if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
						nextIndex = (index + 1) % tabButtons.length;
					} else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
						nextIndex = (index - 1 + tabButtons.length) % tabButtons.length;
					} else if (event.key === 'Home') {
						nextIndex = 0;
					} else if (event.key === 'End') {
						nextIndex = tabButtons.length - 1;
					} else {
						return;
					}

					event.preventDefault();
					activateTab(tabButtons[nextIndex], true);
				});
			});
			activateTab(tabButtons[0], false);
		});
	}

	function initMapAnchorScroll() {
		document.querySelectorAll('[data-scroll-to-map]').forEach(function (link) {
			link.addEventListener('click', function (event) {
				var targetId = link.getAttribute('href');
				var target = targetId ? document.querySelector(targetId) : null;

				if (!target) {
					return;
				}

				event.preventDefault();
				target.scrollIntoView({
					behavior: reduceMotion.matches ? 'auto' : 'smooth',
					block: 'start',
				});

				if (target.hasAttribute('tabindex')) {
					target.focus({ preventScroll: true });
				}
			});
		});
	}

	function initSearchVariantSelector() {
		document.querySelectorAll('[data-search-variant-selector]').forEach(function (selector) {
			var buttons = Array.prototype.slice.call(selector.querySelectorAll('[data-search-variant-button]'));
			var template = selector.closest('.rh-search-template');
			var results = template ? template.querySelector('[data-search-variant-results]') : null;
			var panels = results ? Array.prototype.slice.call(results.querySelectorAll('[data-search-variant-panel]')) : [];

			if (buttons.length < 2 || !results || panels.length < 2) {
				return;
			}

			function activateVariant(nextButton, shouldFocus) {
				var variant = nextButton.getAttribute('data-variant') || '';

				buttons.forEach(function (button) {
					var isActive = button === nextButton;
					button.classList.toggle('is-active', isActive);
					button.setAttribute('aria-checked', isActive ? 'true' : 'false');
					button.setAttribute('tabindex', isActive ? '0' : '-1');
				});

				panels.forEach(function (panel) {
					var isActive = panel.getAttribute('data-search-variant-panel') === variant;
					panel.classList.toggle('is-active', isActive);
					panel.hidden = !isActive;
				});

				results.setAttribute('data-selected-variant', variant);

				if (shouldFocus) {
					nextButton.focus();
				}

				window.setTimeout(function () {
					window.dispatchEvent(new Event('resize'));
				}, 0);
			}

			buttons.forEach(function (button, index) {
				button.addEventListener('click', function () {
					activateVariant(button, false);
				});

				button.addEventListener('keydown', function (event) {
					var nextIndex = index;

					if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
						nextIndex = (index + 1) % buttons.length;
					} else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
						nextIndex = (index - 1 + buttons.length) % buttons.length;
					} else if (event.key === 'Home') {
						nextIndex = 0;
					} else if (event.key === 'End') {
						nextIndex = buttons.length - 1;
					} else {
						return;
					}

					event.preventDefault();
					activateVariant(buttons[nextIndex], true);
				});
			});

			activateVariant(buttons.find(function (button) {
				return button.classList.contains('is-active');
			}) || buttons[0], false);
		});
	}

	function getHeroWordWidth(word) {
		var styles = window.getComputedStyle(heroWord);
		heroWordMeasure.textContent = word;

		return Math.ceil(
			heroWordMeasure.getBoundingClientRect().width +
			parseFloat(styles.paddingLeft) +
			parseFloat(styles.paddingRight)
		);
	}

	function setHeroWordWidth(word) {
		heroWord.style.width = getHeroWordWidth(word) + 'px';
	}

	function initHeroWordRotator() {
		if (!heroWord || !heroWordText || !heroWordMeasure || HERO_ROTATING_WORDS.length < 2) {
			return;
		}

		if (heroWord.dataset.heroWords) {
			try {
				var customWords = JSON.parse(heroWord.dataset.heroWords);
				if (Array.isArray(customWords) && customWords.length > 1) {
					HERO_ROTATING_WORDS = customWords;
				}
			} catch (error) {}
		}

		var currentIndex = Math.max(0, HERO_ROTATING_WORDS.indexOf(heroWordText.textContent.trim()));
		setHeroWordWidth(HERO_ROTATING_WORDS[currentIndex]);

		window.addEventListener('resize', function () {
			setHeroWordWidth(HERO_ROTATING_WORDS[currentIndex]);
		});

		window.setInterval(function () {
			currentIndex = (currentIndex + 1) % HERO_ROTATING_WORDS.length;
			var nextWord = HERO_ROTATING_WORDS[currentIndex];

			if (reduceMotion.matches) {
				heroWordText.textContent = nextWord;
				setHeroWordWidth(nextWord);
				return;
			}

			heroWord.classList.add('is-changing');
			setHeroWordWidth(nextWord);

			window.setTimeout(function () {
				heroWordText.textContent = nextWord;
				heroWord.classList.remove('is-changing');
			}, 150);
		}, 2200);
	}

	if (document.fonts && document.fonts.ready) {
		document.fonts.ready.then(initHeroWordRotator);
	} else {
		initHeroWordRotator();
	}

	initActionTabs();
	initSearchVariantSelector();
	initMapAnchorScroll();

	function updateCategoryRail() {
		if (!categoryRail || !categoryTrack || !categoryPrev || !categoryNext) {
			return;
		}

		var maxScroll = categoryTrack.scrollWidth - categoryTrack.clientWidth;
		var hasOverflow = maxScroll > 1;
		var canScrollLeft = hasOverflow && categoryTrack.scrollLeft > 1;
		var canScrollRight = hasOverflow && categoryTrack.scrollLeft < maxScroll - 1;

		categoryRail.classList.toggle('has-scroll-left', canScrollLeft);
		categoryRail.classList.toggle('has-scroll-right', canScrollRight);
		categoryPrev.hidden = !canScrollLeft;
		categoryNext.hidden = !canScrollRight;
	}

	function scrollCategoryRail(direction) {
		if (!categoryTrack) {
			return;
		}

		categoryTrack.scrollBy({
			left: Math.max(240, categoryTrack.clientWidth * 0.75) * direction,
			behavior: reduceMotion.matches ? 'auto' : 'smooth',
		});
	}

	if (categoryRail && categoryTrack && categoryPrev && categoryNext) {
		categoryPrev.addEventListener('click', function () {
			scrollCategoryRail(-1);
		});

		categoryNext.addEventListener('click', function () {
			scrollCategoryRail(1);
		});

		categoryTrack.addEventListener('scroll', updateCategoryRail, { passive: true });
		window.addEventListener('resize', updateCategoryRail);

		if (window.ResizeObserver) {
			new ResizeObserver(updateCategoryRail).observe(categoryTrack);
		}

		updateCategoryRail();
		window.setTimeout(updateCategoryRail, 100);
	}

	function getSearchSpotlightOverlay() {
		if (searchSpotlightOverlay) {
			return searchSpotlightOverlay;
		}

		searchSpotlightOverlay = document.createElement('div');
		searchSpotlightOverlay.className = 'rh-search-spotlight-overlay';
		searchSpotlightOverlay.setAttribute('aria-hidden', 'true');
		document.body.appendChild(searchSpotlightOverlay);

		searchSpotlightOverlay.addEventListener('click', closeSearchSpotlight);

		return searchSpotlightOverlay;
	}

	function closeSearchSpotlight() {
		if (searchSpotlightFocusTimer) {
			window.clearTimeout(searchSpotlightFocusTimer);
			searchSpotlightFocusTimer = null;
		}

		document.body.classList.remove('is-search-spotlight');

		if (searchSpotlightOverlay) {
			searchSpotlightOverlay.classList.remove('is-active');
		}

		if (document.activeElement === searchInput) {
			searchInput.blur();
		}
	}

	function openSearchSpotlight() {
		if (!header || !searchInput) {
			return;
		}

		var overlay = getSearchSpotlightOverlay();
		var scrollBehavior = reduceMotion.matches ? 'auto' : 'smooth';
		var scrollRoot = document.scrollingElement || document.documentElement;

		document.body.classList.add('is-search-spotlight');
		overlay.classList.add('is-active');

		window.setTimeout(function () {
			scrollRoot.scrollTo({
				top: 0,
				behavior: scrollBehavior,
			});

			if (reduceMotion.matches) {
				scrollRoot.scrollTop = 0;
				document.body.scrollTop = 0;
			}
		}, 80);

		if (searchSpotlightFocusTimer) {
			window.clearTimeout(searchSpotlightFocusTimer);
		}

		searchSpotlightFocusTimer = window.setTimeout(function () {
			if (window.scrollY > 4) {
				scrollRoot.scrollTop = 0;
				document.body.scrollTop = 0;
				window.scrollTo(0, 0);
			}

			searchInput.focus();
			searchSpotlightFocusTimer = null;
		}, reduceMotion.matches ? 120 : 750);
	}

	searchSpotlightTriggers.forEach(function (searchSpotlightTrigger) {
		searchSpotlightTrigger.addEventListener('click', function (e) {
			e.preventDefault();
			searchSpotlightTrigger.blur();
			openSearchSpotlight();
		});
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && document.body.classList.contains('is-search-spotlight')) {
			closeSearchSpotlight();
		}
	});

	function closeLanguageMenu() {
		if (!languageToggle || !languageMenu) {
			return;
		}

		languageMenu.setAttribute('hidden', '');
		languageToggle.setAttribute('aria-expanded', 'false');
	}

	if (languageToggle && languageMenu) {
		languageToggle.addEventListener('click', function () {
			var isOpen = !languageMenu.hasAttribute('hidden');

			if (isOpen) {
				closeLanguageMenu();
				return;
			}

			if (dropdown && menuBtn) {
				dropdown.setAttribute('hidden', '');
				menuBtn.setAttribute('aria-expanded', 'false');
			}

			languageMenu.removeAttribute('hidden');
			languageToggle.setAttribute('aria-expanded', 'true');
		});

		languageMenu.addEventListener('click', function (e) {
			var selectedOption = e.target.closest('.rh-header__language-option');

			if (!selectedOption) {
				return;
			}

			if (selectedOption.classList.contains('is-active')) {
				closeLanguageMenu();
				return;
			}

			var selectedUrl = selectedOption.getAttribute('data-language-url');

			if (selectedUrl && selectedUrl !== window.location.href) {
				window.location.href = selectedUrl;
				return;
			}

			closeLanguageMenu();
		});
	}

	if (menuBtn && dropdown) {
		menuBtn.addEventListener('click', function () {
			var isOpen = !dropdown.hasAttribute('hidden');
			if (isOpen) {
				dropdown.setAttribute('hidden', '');
				menuBtn.setAttribute('aria-expanded', 'false');
			} else {
				closeLanguageMenu();
				dropdown.removeAttribute('hidden');
				menuBtn.setAttribute('aria-expanded', 'true');
			}
		});

		// A click outside the menu closes it (same behaviour as the search overlay).
		document.addEventListener('click', function (e) {
			if (!dropdown.contains(e.target) && !menuBtn.contains(e.target)) {
				dropdown.setAttribute('hidden', '');
				menuBtn.setAttribute('aria-expanded', 'false');
			}

			if (languageSelect && !languageSelect.contains(e.target)) {
				closeLanguageMenu();
			}
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') {
				dropdown.setAttribute('hidden', '');
				menuBtn.setAttribute('aria-expanded', 'false');
				closeLanguageMenu();
			}
		});
	}
});
