document.addEventListener('DOMContentLoaded', function () {
	var catalog = document.querySelector('[data-materials-catalog]');
	if (!catalog) return;

	var activeFilters = {
		category: 'all',
		dropoff: 'all',
	};

	var cards = Array.prototype.slice.call(catalog.querySelectorAll('[data-material-card]'));
	var countEl = catalog.querySelector('[data-materials-count]');
	var emptyEl = catalog.querySelector('[data-materials-empty]');
	var urlParams = new URLSearchParams(window.location.search);

	function cardMatches(card) {
		var categories = (card.getAttribute('data-category') || '').split(/\s+/);
		var dropoffMethod = card.getAttribute('data-dropoff-method') || '';
		var categoryMatch = activeFilters.category === 'all' || categories.indexOf(activeFilters.category) !== -1;
		var dropoffMatch = activeFilters.dropoff === 'all' || dropoffMethod === activeFilters.dropoff;

		return categoryMatch && dropoffMatch;
	}

	function applyFilters() {
		var visibleCount = 0;

		cards.forEach(function (card) {
			var isVisible = cardMatches(card);
			card.hidden = !isVisible;

			if (isVisible) {
				visibleCount++;
			}
		});

		if (countEl) {
			countEl.textContent = visibleCount;
		}

		if (emptyEl) {
			emptyEl.hidden = visibleCount > 0;
		}
	}

	catalog.addEventListener('change', function (event) {
		var select = event.target.closest('select[data-filter-group]');
		if (!select || !catalog.contains(select)) return;

		activeFilters[select.getAttribute('data-filter-group')] = select.value;
		applyFilters();
	});

	['category', 'dropoff'].forEach(function (group) {
		var filterValue = urlParams.get(group);
		if (!filterValue) return;

		var select = catalog.querySelector('select[data-filter-group="' + group + '"]');
		if (!select) return;

		var hasOption = Array.prototype.slice.call(select.options).some(function (option) {
			return option.value === filterValue;
		});

		if (hasOption) {
			select.value = filterValue;
			activeFilters[group] = filterValue;
		}
	});

	applyFilters();
});
