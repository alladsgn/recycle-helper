/**
 * Collection points map. Data comes from /wp-json/recycle/v1/points.
 */
document.addEventListener('DOMContentLoaded', function () {
	var config = window.rhPointsConfig || {};
	var roots = Array.prototype.slice.call(document.querySelectorAll('[data-map-component]'));
	if (!roots.length) return;

	roots.forEach(function (root, index) {
		initMapComponent(root, index);
	});

	function initMapComponent(root, index) {
		var mapEl = root.querySelector('[data-map-container]');
		var listEl = root.querySelector('[data-points-list]');
		if (!mapEl || !listEl) return;

		function sameOriginUrl(url) {
			if (!url) return '';

			try {
				return new URL(url, window.location.origin).toString();
			} catch (error) {
				return url;
			}
		}

		var center = config.center || { lat: 54.6872, lng: 25.2797 };
		var restUrl = sameOriginUrl(config.restUrl || '/wp-json/recycle/v1/points');
		var materialsConfig = config.materials || {};
		var pointTypesConfig = config.pointTypes || {};
		var markerImages = config.markerImages || {};
		var sourceId = 'rh-points-' + index;
		var userLocationSourceId = 'rh-user-location-' + index;
		var userAccuracyLayerId = 'rh-user-location-accuracy-' + index;
		var userLocationLayerId = 'rh-user-location-point-' + index;
		var markerLayerId = 'rh-point-markers-' + index;
		var clusterLayerId = 'rh-point-clusters-' + index;
		var clusterCountLayerId = 'rh-point-cluster-count-' + index;
		var map;
		var popup;
		var loadedPoints = [];
		var currentFilteredPoints = [];
		var visiblePointsById = new Map();
		var selectedPointId = null;
		var userLocation = null;
		var mapFitRequestId = 0;
		var listLimit = 30;
		var nearbyListLimit = 15;
		var nearbyMapFitLimit = 5;
		var nearbyPreferenceKey = 'rhMapNearbyEnabled';
		var currentCategory = normalizeCategory(root.dataset.defaultCategory);
		var currentMaterial = normalizeMaterial(root.dataset.defaultMaterial);
		var lockMaterial = root.dataset.lockMaterial === 'true';
		var explicitPointIds = String(root.dataset.explicitPointIds || '').split(',').map(function (id) {
			return id.trim();
		}).filter(function (id, index, ids) {
			return id && /^\d+$/.test(id) && ids.indexOf(id) === index;
		});
		var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		var materialOrder = ['MKA', 'PAPER', 'PACKAGING', 'STIKL', 'FOOD', 'TEXTILE', 'COOKING_OIL', 'CONSTRUCTION', 'REUSE', 'BULKY', 'ELECTRONICS', 'BATTERIES', 'HAZARDOUS', 'TIRES', 'GREEN'].filter(function (code) {
			return Object.prototype.hasOwnProperty.call(materialsConfig, code);
		});
		var markerImageIds = Object.keys(markerImages).reduce(function (ids, key) {
			var normalizedKey = key.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
			ids[key] = 'rh-marker-' + (normalizedKey || 'fallback');
			return ids;
		}, {});
		var dynamicMarkerImageIds = {};
		var pointTypeSelect = root.querySelector('[data-point-type-select]');
		var locateButton = root.querySelector('[data-locate-button]');
		var locateButtonLabel = root.querySelector('[data-location-switch-text]');
		var locationStatus = root.querySelector('[data-location-status]');
		var materialFiltersRoot = root.querySelector('[data-material-filters]');
		var materialButtons = Array.prototype.slice.call(root.querySelectorAll('[data-material-filters] [data-material-filter]'));
		var moreFilter = root.querySelector('[data-material-more]');
		var moreToggle = moreFilter ? moreFilter.querySelector('[data-material-more-toggle]') : null;
		var moreMenu = moreFilter ? moreFilter.querySelector('[data-material-more-menu]') : null;
		var moreOptionInputs = moreFilter ? Array.prototype.slice.call(moreFilter.querySelectorAll('[data-material-more-option]')) : [];
		var moreApplyButton = moreFilter ? moreFilter.querySelector('[data-material-more-apply]') : null;
		var moreResetButton = moreFilter ? moreFilter.querySelector('[data-material-more-reset]') : null;

		function text(key, fallback) {
			return config[key] || fallback;
		}

		function normalizeCategory(category) {
			if (category === 'all') return 'all';

			return Object.prototype.hasOwnProperty.call(pointTypesConfig, category) ? category : 'all';
		}

		function normalizeMaterial(material) {
			if (material === 'all') return 'all';
			return Object.prototype.hasOwnProperty.call(materialsConfig, material) ? material : 'all';
		}

		function clearList() {
			listEl.replaceChildren();
			listEl.scrollTop = 0;
		}

		function pointId(point) {
			return point && point.id !== undefined && point.id !== null ? String(point.id) : '';
		}

		function setLocationStatus(message) {
			if (locationStatus) {
				locationStatus.textContent = message || '';
			}
		}

		function setNearbyPreference(enabled) {
			try {
				if (enabled) {
					window.localStorage.setItem(nearbyPreferenceKey, '1');
				} else {
					window.localStorage.removeItem(nearbyPreferenceKey);
				}
			} catch (error) {
				// Storage can be unavailable in private modes; the map still works without persistence.
			}
		}

		function hasNearbyPreference() {
			try {
				return window.localStorage.getItem(nearbyPreferenceKey) === '1';
			} catch (error) {
				return false;
			}
		}

		function setLocateButtonText(label) {
			if (locateButtonLabel) {
				locateButtonLabel.textContent = label;
			} else if (locateButton && label) {
				locateButton.setAttribute('aria-label', label);
			}
		}

		function setNearbySwitchState(active, label, disabled) {
			if (!locateButton) return;

			locateButton.classList.toggle('is-active', Boolean(active));
			locateButton.setAttribute('aria-checked', active ? 'true' : 'false');
			locateButton.disabled = Boolean(disabled);
			setLocateButtonText(label || text('locateButton', 'Show nearby'));
		}

		function moreMenuIsOpen() {
			return Boolean(moreMenu && !moreMenu.hasAttribute('hidden'));
		}

		function materialIsMoreSelection(material) {
			return moreOptionInputs.some(function (input) {
				return input.value === material;
			});
		}

		function syncMoreFilterState() {
			if (!moreToggle) return;

			var isMoreSelection = materialIsMoreSelection(currentMaterial);
			moreToggle.classList.toggle('is-selected', isMoreSelection);
			moreToggle.setAttribute('aria-pressed', isMoreSelection ? 'true' : 'false');

			moreOptionInputs.forEach(function (input) {
				input.checked = input.value === currentMaterial;
			});
		}

		function setMoreMenuOpen(open) {
			if (!moreToggle || !moreMenu) return;

			if (open) {
				syncMoreFilterState();
				moreMenu.removeAttribute('hidden');
				if (materialFiltersRoot) {
					materialFiltersRoot.classList.add('has-open-more');
					materialFiltersRoot.style.setProperty('--rh-material-more-menu-offset', (moreMenu.offsetHeight + 8) + 'px');
				}
			} else {
				moreMenu.setAttribute('hidden', '');
				if (materialFiltersRoot) {
					materialFiltersRoot.classList.remove('has-open-more');
					materialFiltersRoot.style.removeProperty('--rh-material-more-menu-offset');
				}
			}

			moreToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		}

		function setCurrentMaterial(material, options) {
			var nextMaterial = normalizeMaterial(material || 'all');
			if (lockMaterial && nextMaterial !== currentMaterial) return;

			currentMaterial = nextMaterial;
			updateActiveMaterialButtons();
			setLocationStatus('');
			mapFitRequestId += 1;

			if (map) {
				map.stop();
			}

			if (!options || !options.keepMenuOpen) {
				setMoreMenuOpen(false);
			}

			applyFilters({ fitToResults: currentMaterial !== 'all' });
		}

		function renderMessage(title, messageText) {
			var message = document.createElement('div');
			message.className = 'rh-points-empty';

			var heading = document.createElement('h3');
			heading.textContent = title;
			message.appendChild(heading);

			if (messageText) {
				var paragraph = document.createElement('p');
				paragraph.textContent = messageText;
				message.appendChild(paragraph);
			}

			clearList();
			listEl.appendChild(message);
		}

		function renderListSummary(shown, total) {
			if (!total) return;

			var summary = document.createElement('div');
			summary.className = 'rh-points-list-summary';
			summary.textContent = text('listSummary', 'Showing nearest {shown} of {total}.')
				.replace('{shown}', shown)
				.replace('{total}', total);
			listEl.appendChild(summary);
		}

		function restoreActiveCard() {
			if (!selectedPointId) return;

			var card = findPointCard(selectedPointId);
			if (!card) return;

			card.classList.add('rh-point-card--active');
			card.setAttribute('aria-current', 'true');
		}

		function renderPointList(points, preparedListPoints) {
			clearList();

			var listPoints = Array.isArray(preparedListPoints) ? preparedListPoints : getListPoints(points);
			renderListSummary(listPoints.length, points.length);

			listPoints.forEach(function (point) {
				renderPoint(point);
			});

			restoreActiveCard();
			return listPoints;
		}

		function normalizeMaterialCodes(codes) {
			if (!Array.isArray(codes)) return [];

			return materialOrder.filter(function (code) {
				return codes.indexOf(code) !== -1;
			});
		}

		function markerKeyFromCodes(codes) {
			var normalized = normalizeMaterialCodes(codes);
			if (!normalized.length) return 'fallback';

			return 'sectors:' + normalized.join('|');
		}

		function markerImageIdFromCodes(codes) {
			var key = markerKeyFromCodes(codes);

			if (Object.prototype.hasOwnProperty.call(markerImageIds, key)) {
				return markerImageIds[key];
			}

			if (key.indexOf('sectors:') === 0) {
				return ensureSectorMarkerImage(key, key.replace('sectors:', '').split('|'));
			}

			return markerImageIds.fallback || 'rh-marker-fallback';
		}

		function materialColor(code) {
			return materialsConfig[code] && materialsConfig[code].color ? materialsConfig[code].color : '#0b876d';
		}

		function parseHexColor(color) {
			var normalized = String(color || '').trim().replace(/^#/, '');

			if (normalized.length === 3) {
				normalized = normalized.split('').map(function (part) {
					return part + part;
				}).join('');
			}

			if (!/^[0-9a-f]{6}$/i.test(normalized)) return null;

			return {
				r: parseInt(normalized.slice(0, 2), 16),
				g: parseInt(normalized.slice(2, 4), 16),
				b: parseInt(normalized.slice(4, 6), 16),
			};
		}

		function blendHexColor(color, target, amount) {
			var from = parseHexColor(color);
			var to = parseHexColor(target);
			if (!from || !to) return color;

			function channel(start, end) {
				return Math.round(start + ((end - start) * amount));
			}

			return 'rgb(' + [
				channel(from.r, to.r),
				channel(from.g, to.g),
				channel(from.b, to.b),
			].join(', ') + ')';
		}

		function materialGradient(ctx, code, cx, cy, radius) {
			var color = materialColor(code);
			var gradient = ctx.createRadialGradient(cx, cy, 1.8, cx, cy, radius);
			gradient.addColorStop(0, blendHexColor(color, '#ffffff', 0.46));
			gradient.addColorStop(0.38, blendHexColor(color, '#ffffff', 0.18));
			gradient.addColorStop(1, color);

			return gradient;
		}

		function drawSectorMarkerImage(codes) {
			var pixelRatio = 2;
			var width = 40;
			var height = 48;
			var canvas = document.createElement('canvas');
			canvas.width = width * pixelRatio;
			canvas.height = height * pixelRatio;

			var ctx = canvas.getContext('2d');
			ctx.scale(pixelRatio, pixelRatio);

			ctx.save();
			ctx.shadowColor = 'rgba(17, 24, 39, 0.26)';
			ctx.shadowBlur = 3.5;
			ctx.shadowOffsetY = 2.5;
			ctx.fillStyle = '#ffffff';
			ctx.beginPath();
			ctx.moveTo(20, 46);
			ctx.bezierCurveTo(18.7, 42.5, 15.8, 38.2, 12.4, 34.9);
			ctx.bezierCurveTo(6, 31.8, 2, 25.4, 2, 18.2);
			ctx.bezierCurveTo(2, 8.2, 10.1, 0.6, 20, 0.6);
			ctx.bezierCurveTo(29.9, 0.6, 38, 8.2, 38, 18.2);
			ctx.bezierCurveTo(38, 25.4, 34, 31.8, 27.6, 34.9);
			ctx.bezierCurveTo(24.2, 38.2, 21.3, 42.5, 20, 46);
			ctx.closePath();
			ctx.fill();
			ctx.restore();

			var cx = 20;
			var cy = 18;
			var radius = 15.2;
			var startAngle = -Math.PI / 2;
			var sectorAngle = (Math.PI * 2) / codes.length;

			ctx.save();
			ctx.beginPath();
			ctx.arc(cx, cy, radius, 0, Math.PI * 2);
			ctx.clip();

			codes.forEach(function (code, index) {
				var from = startAngle + (sectorAngle * index);
				var to = from + sectorAngle;

				ctx.beginPath();
				ctx.moveTo(cx, cy);
				ctx.arc(cx, cy, radius + 0.25, from, to);
				ctx.closePath();
				ctx.fillStyle = materialGradient(ctx, code, cx, cy, radius);
				ctx.fill();
			});
			ctx.restore();

			if (codes.length > 1) {
				ctx.strokeStyle = '#ffffff';
				ctx.lineWidth = 1.8;
				ctx.lineCap = 'round';
				for (var i = 0; i < codes.length; i += 1) {
					var angle = startAngle + (sectorAngle * i);
					ctx.beginPath();
					ctx.moveTo(cx, cy);
					ctx.lineTo(cx + Math.cos(angle) * radius, cy + Math.sin(angle) * radius);
					ctx.stroke();
				}
			}

			ctx.beginPath();
			ctx.arc(cx, cy, 3.7, 0, Math.PI * 2);
			ctx.fillStyle = '#ffffff';
			ctx.fill();

			return {
				width: canvas.width,
				height: canvas.height,
				data: ctx.getImageData(0, 0, canvas.width, canvas.height).data,
				pixelRatio: pixelRatio,
			};
		}

		function ensureSectorMarkerImage(key, codes) {
			if (Object.prototype.hasOwnProperty.call(dynamicMarkerImageIds, key)) {
				return dynamicMarkerImageIds[key];
			}

			var imageId = 'rh-marker-' + key.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
			dynamicMarkerImageIds[key] = imageId;

			if (map && !map.hasImage(imageId)) {
				var image = drawSectorMarkerImage(codes);
				map.addImage(imageId, { width: image.width, height: image.height, data: image.data }, { pixelRatio: image.pixelRatio });
			}

			return imageId;
		}

		function getMaterialFallbackText(point) {
			return Array.isArray(point.materials) ? point.materials.join(', ') : '';
		}

		function renderMaterialBadges(point) {
			var codes = normalizeMaterialCodes(point.material_codes);
			var fallback = getMaterialFallbackText(point);

			if (!codes.length && !fallback) return null;

			if (!codes.length) {
				var fallbackText = document.createElement('p');
				fallbackText.className = 'rh-point-card__materials';
				fallbackText.textContent = fallback;
				return fallbackText;
			}

			var list = document.createElement('div');
			list.className = 'rh-material-badges';

			codes.forEach(function (code) {
				var material = materialsConfig[code] || {};
				var badge = document.createElement('span');
				badge.className = 'rh-material-badge';
				badge.dataset.materialCode = code;
				badge.style.setProperty('--rh-material-color', material.color || '#0b876d');
				badge.style.setProperty('--rh-material-bg', material.background || '#f3f4f6');

				if (material.iconUrl) {
					var icon = document.createElement('img');
					icon.className = 'rh-material-badge__icon';
					icon.src = material.iconUrl;
					icon.alt = '';
					icon.setAttribute('aria-hidden', 'true');
					badge.appendChild(icon);
				} else {
					var dot = document.createElement('span');
					dot.className = 'rh-material-badge__dot';
					dot.setAttribute('aria-hidden', 'true');
					badge.appendChild(dot);
				}

				var label = document.createElement('span');
				label.textContent = material.label || code;
				badge.appendChild(label);
				list.appendChild(badge);
			});

			return list;
		}

		function renderPoint(point) {
			var card = document.createElement('article');
			card.className = 'rh-point-card';
			card.dataset.pointId = pointId(point);
			card.setAttribute('role', 'button');
			card.setAttribute('tabindex', '0');

			var accessibleTitle = point.title || point.address || text('pointFallbackTitle', 'Collection point');
			card.setAttribute('aria-label', text('openPointOnMapLabel', 'Show on map') + ': ' + accessibleTitle);

			var row = document.createElement('div');
			row.className = 'rh-point-card__row';

			var body = document.createElement('div');

			var title = document.createElement('h4');
			title.textContent = point.title || text('pointFallbackTitle', 'Collection point');
			body.appendChild(title);

			var categoryText = point.category_label || point.category;
			if (categoryText && categoryText !== title.textContent) {
				var meta = document.createElement('span');
				meta.className = 'rh-point-card__meta';
				meta.textContent = categoryText;
				body.appendChild(meta);
			}

			if (point.address && point.address !== point.title) {
				var address = document.createElement('p');
				address.className = 'rh-point-card__address';
				address.textContent = point.address;
				body.appendChild(address);
			}

			if (Number.isFinite(Number(point.distance_m))) {
				var distance = document.createElement('span');
				distance.className = 'rh-point-card__distance';
				distance.textContent = formatDistance(Number(point.distance_m));
				body.appendChild(distance);
			}

			var badges = renderMaterialBadges(point);
			if (badges) {
				body.appendChild(badges);
			}

			if (point.source_label || point.provider) {
				var source = document.createElement('span');
				source.className = 'rh-point-card__hours';
				source.textContent = point.source_label || point.provider;
				body.appendChild(source);
			}

			if (point.hours) {
				var hours = document.createElement('span');
				hours.className = 'rh-point-card__hours';
				hours.textContent = point.hours;
				body.appendChild(hours);
			}

			if (point.note) {
				var note = document.createElement('p');
				note.className = 'rh-point-card__note';
				note.textContent = point.note;
				body.appendChild(note);
			}

			row.appendChild(body);
			card.appendChild(row);
			listEl.appendChild(card);
		}

		function validPoint(point) {
			return point && Number.isFinite(Number(point.lat)) && Number.isFinite(Number(point.lng));
		}

		function distanceMeters(from, point) {
			var earthRadius = 6371000;
			var toRadians = Math.PI / 180;
			var fromLat = Number(from.lat) * toRadians;
			var pointLat = Number(point.lat) * toRadians;
			var deltaLat = (Number(point.lat) - Number(from.lat)) * toRadians;
			var deltaLng = (Number(point.lng) - Number(from.lng)) * toRadians;
			var haversine = Math.sin(deltaLat / 2) * Math.sin(deltaLat / 2) +
				Math.cos(fromLat) * Math.cos(pointLat) * Math.sin(deltaLng / 2) * Math.sin(deltaLng / 2);

			return 2 * earthRadius * Math.asin(Math.sqrt(haversine));
		}

		function formatDistance(meters) {
			if (!Number.isFinite(meters)) return '';
			if (meters < 1000) {
				return Math.max(1, Math.round(meters)) + ' m';
			}

			var kilometers = meters / 1000;
			return (kilometers < 10 ? kilometers.toFixed(1) : Math.round(kilometers)).replace('.', ',') + ' km';
		}

		function sortPointsByLocation(points) {
			if (!userLocation) {
				return points.slice();
			}

			return points.map(function (point) {
				var copy = Object.assign({}, point);
				copy.distance_m = distanceMeters(userLocation, point);
				return copy;
			}).sort(function (a, b) {
				return a.distance_m - b.distance_m;
			});
		}

		function sortPointsByMapCenter(points) {
			if (!map || typeof map.getCenter !== 'function') {
				return points.slice();
			}

			var mapCenter = map.getCenter();
			var reference = {
				lat: Number(mapCenter.lat),
				lng: Number(mapCenter.lng),
			};

			return points.slice().sort(function (a, b) {
				return distanceMeters(reference, a) - distanceMeters(reference, b);
			});
		}

		function getListPoints(points) {
			var sortedPoints = userLocation ? sortPointsByLocation(points) : sortPointsByMapCenter(points);
			var limit = userLocation ? nearbyListLimit : listLimit;

			return sortedPoints.slice(0, limit);
		}

		function pointsToFeatureCollection(points) {
			return {
				type: 'FeatureCollection',
				features: points.filter(validPoint).map(function (point) {
					var codes = normalizeMaterialCodes(point.material_codes);

					return {
						type: 'Feature',
						geometry: {
							type: 'Point',
							coordinates: [Number(point.lng), Number(point.lat)],
						},
						properties: {
							id: pointId(point),
							title: point.title || text('pointFallbackTitle', 'Collection point'),
							address: point.address || '',
							category: point.category || '',
							category_label: point.category_label || point.category || '',
							provider: point.provider || '',
							source_label: point.source_label || point.provider || '',
							hours: point.hours || '',
							note: point.note || '',
							materials: Array.isArray(point.materials) ? point.materials.join(', ') : '',
							material_codes: codes.join('|'),
							marker_key: markerKeyFromCodes(codes),
							marker_image_id: markerImageIdFromCodes(codes),
						},
					};
				}),
			};
		}

		function closePopup() {
			if (!popup) return;

			var currentPopup = popup;
			popup = null;
			currentPopup.remove();
		}

		function findPointCard(pointIdValue) {
			if (!pointIdValue) return null;

			return Array.prototype.slice.call(listEl.querySelectorAll('.rh-point-card[data-point-id]')).find(function (card) {
				return String(card.dataset.pointId || '') === String(pointIdValue);
			}) || null;
		}

		function clearSelectedPoint() {
			selectedPointId = null;

			Array.prototype.slice.call(listEl.querySelectorAll('.rh-point-card--active')).forEach(function (card) {
				card.classList.remove('rh-point-card--active');
				card.removeAttribute('aria-current');
			});
		}

		function scrollPointCardIntoView(card) {
			if (!card || listEl.scrollHeight <= listEl.clientHeight + 1) return;
			if (!window.matchMedia || !window.matchMedia('(min-width: 901px)').matches) return;

			var listRect = listEl.getBoundingClientRect();
			var cardRect = card.getBoundingClientRect();
			var targetTop = listEl.scrollTop + (cardRect.top - listRect.top) - ((listEl.clientHeight - card.offsetHeight) / 2);

			listEl.scrollTo({
				top: Math.max(0, targetTop),
				behavior: prefersReducedMotion ? 'auto' : 'smooth',
			});
		}

		function setActivePoint(pointIdValue, options) {
			clearSelectedPoint();

			var id = String(pointIdValue || '');
			var card = findPointCard(id);
			selectedPointId = id || null;

			if (!card) return;

			card.classList.add('rh-point-card--active');
			card.setAttribute('aria-current', 'true');

			if (options && options.scroll) {
				scrollPointCardIntoView(card);
			}
		}

		function buildPointPopupHtml(point) {
			var title = point.title || text('pointFallbackTitle', 'Collection point');
			var html = '<div class="rh-map-popup"><strong class="rh-map-popup__title">' + escapeHtml(title) + '</strong>';
			var categoryText = point.category_label || point.category;
			var popupLines = [];

			if (categoryText && categoryText !== title) {
				popupLines.push(categoryText);
			}

			popupLines.forEach(function (line) {
				html += '<div class="rh-map-popup__line">' + escapeHtml(line) + '</div>';
			});

			if (point.address && point.address !== title) {
				html += '<div class="rh-map-popup__line rh-map-popup__address">' + escapeHtml(point.address) + '</div>';
			}

			html += materialBadgesHtml(
				Array.isArray(point.material_codes) ? point.material_codes.join('|') : point.material_codes,
				getMaterialFallbackText(point)
			);

			if (point.source_label || point.provider) {
				html += '<div class="rh-map-popup__source">' + escapeHtml(point.source_label || point.provider) + '</div>';
			}

			html += '</div>';

			return html;
		}

		function openPointPopup(point, coordinates) {
			if (!map || !validPoint(point)) return;

			var pointCoordinates = coordinates || [Number(point.lng), Number(point.lat)];
			closePopup();

			var nextPopup = new maplibregl.Popup({ closeButton: true })
				.setLngLat(pointCoordinates)
				.setHTML(buildPointPopupHtml(point))
				.addTo(map);

			nextPopup.on('close', function () {
				if (popup !== nextPopup) return;

				popup = null;
				clearSelectedPoint();
			});

			popup = nextPopup;
		}

		function moveMapToPoint(point) {
			if (!map || !validPoint(point)) return;

			map.easeTo({
				center: [Number(point.lng), Number(point.lat)],
				zoom: Math.max(map.getZoom(), 16),
				duration: prefersReducedMotion ? 0 : 600,
			});
		}

		function selectPoint(point, options) {
			if (!point || !validPoint(point)) return;

			setActivePoint(pointId(point), { scroll: Boolean(options && options.scrollList) });
			openPointPopup(point);

			if (options && options.moveMap) {
				moveMapToPoint(point);
			}
		}

		function isInteractiveTarget(target) {
			return target && target.closest && Boolean(target.closest('a, button, input, select, textarea'));
		}

		function openPointFromCard(card) {
			if (!card) return;

			var point = visiblePointsById.get(String(card.dataset.pointId || ''));
			selectPoint(point, { moveMap: true, scrollList: false });
		}

		function bindListEvents() {
			listEl.addEventListener('click', function (event) {
				if (isInteractiveTarget(event.target)) return;

				var card = event.target.closest('.rh-point-card[data-point-id]');
				if (!card || !listEl.contains(card)) return;

				openPointFromCard(card);
			});

			listEl.addEventListener('keydown', function (event) {
				if (event.key !== 'Enter' && event.key !== ' ') return;
				if (isInteractiveTarget(event.target)) return;

				var card = event.target.closest('.rh-point-card[data-point-id]');
				if (!card || !listEl.contains(card)) return;

				if (event.key === ' ') {
					event.preventDefault();
				}

				openPointFromCard(card);
			});
		}

		function setMapPoints(points) {
			if (!map || !map.getSource(sourceId)) return;

			map.getSource(sourceId).setData(pointsToFeatureCollection(points));
		}

		function userLocationFeatureCollection() {
			if (!userLocation) {
				return {
					type: 'FeatureCollection',
					features: [],
				};
			}

			return {
				type: 'FeatureCollection',
				features: [
					{
						type: 'Feature',
						geometry: {
							type: 'Point',
							coordinates: [Number(userLocation.lng), Number(userLocation.lat)],
						},
						properties: {
							accuracy: Number(userLocation.accuracy) || 0,
						},
					},
				],
			};
		}

		function updateUserLocationLayer() {
			if (!map || !map.getSource(userLocationSourceId)) return;

			map.getSource(userLocationSourceId).setData(userLocationFeatureCollection());
		}

		function moveUserLocationLayersToTop() {
			if (!map) return;

			[userAccuracyLayerId, userLocationLayerId].forEach(function (layerId) {
				if (map.getLayer(layerId)) {
					map.moveLayer(layerId);
				}
			});
		}

		function createBaseStyle() {
			var tileUrl = sameOriginUrl(config.pmtilesUrl || '');
			var hasTiles = Boolean(config.pmtilesAvailable && tileUrl);
			var style = {
				version: 8,
				glyphs: config.glyphsUrl || 'https://protomaps.github.io/basemaps-assets/fonts/{fontstack}/{range}.pbf',
				sprite: config.spriteUrl || 'https://protomaps.github.io/basemaps-assets/sprites/v4/light',
				sources: {},
				layers: [
					{
						id: 'rh-map-background',
						type: 'background',
						paint: { 'background-color': '#edf6f1' },
					},
				],
			};

			if (!hasTiles) {
				return style;
			}

			style.sources.protomaps = {
				type: 'vector',
				url: 'pmtiles://' + tileUrl,
				attribution: config.mapAttribution || '© OpenStreetMap contributors',
			};

			if (window.protomaps_themes_base && typeof window.protomaps_themes_base.default === 'function') {
				style.layers = style.layers.concat(window.protomaps_themes_base.default('protomaps', 'light', config.lang || 'en'));
			}

			return style;
		}

		function addMapNotice() {
			if (config.pmtilesAvailable || mapEl.querySelector('.rh-map-notice')) return;

			var notice = document.createElement('div');
			notice.className = 'rh-map-notice';
			notice.textContent = text('tilesMissingText', 'The base map will appear after the PMTiles file is loaded.');
			mapEl.appendChild(notice);
		}

		function loadMarkerImage(imageId, url, done) {
			if (!url || map.hasImage(imageId)) {
				done();
				return;
			}

			var image = new Image(40, 48);
			image.onload = function () {
				if (!map.hasImage(imageId)) {
					map.addImage(imageId, image);
				}
				done();
			};
			image.onerror = done;
			image.src = url;
		}

		function loadMarkerImages(done) {
			var entries = Object.keys(markerImageIds).map(function (key) {
				return {
					key: key,
					imageId: markerImageIds[key],
					url: sameOriginUrl(markerImages[key] || ''),
				};
			});
			var remaining = entries.length;

			if (!remaining) {
				done();
				return;
			}

			entries.forEach(function (entry) {
				loadMarkerImage(entry.imageId, entry.url, function () {
					remaining -= 1;
					if (!remaining) {
						done();
					}
				});
			});
		}

		function addMarkerLayer() {
			if (map.getLayer(markerLayerId)) return;

			map.addLayer({
				id: markerLayerId,
				type: 'symbol',
				source: sourceId,
				filter: ['!', ['has', 'point_count']],
				layout: {
					'icon-image': ['get', 'marker_image_id'],
					'icon-anchor': 'bottom',
					'icon-size': 1.18,
					'icon-allow-overlap': true,
				},
			});

			moveUserLocationLayersToTop();
		}

		function initPointLayers(done) {
			if (map.getSource(sourceId)) {
				done();
				return;
			}

			map.addSource(sourceId, {
				type: 'geojson',
				data: pointsToFeatureCollection([]),
				cluster: true,
				clusterMaxZoom: 14,
				clusterRadius: 48,
			});

			map.addSource(userLocationSourceId, {
				type: 'geojson',
				data: userLocationFeatureCollection(),
			});

			map.addLayer({
				id: clusterLayerId,
				type: 'circle',
				source: sourceId,
				filter: ['has', 'point_count'],
				paint: {
					'circle-color': '#0b876d',
					'circle-radius': ['step', ['get', 'point_count'], 18, 50, 24, 150, 30],
					'circle-stroke-color': '#ffffff',
					'circle-stroke-width': 3,
				},
			});

			map.addLayer({
				id: clusterCountLayerId,
				type: 'symbol',
				source: sourceId,
				filter: ['has', 'point_count'],
				layout: {
					'text-field': ['get', 'point_count_abbreviated'],
					'text-size': 13,
				},
				paint: { 'text-color': '#ffffff' },
			});

			map.addLayer({
				id: userAccuracyLayerId,
				type: 'circle',
				source: userLocationSourceId,
				paint: {
					'circle-radius': 20,
					'circle-color': 'rgba(43, 115, 255, .14)',
					'circle-stroke-color': 'rgba(43, 115, 255, .22)',
					'circle-stroke-width': 1,
				},
			});

			map.addLayer({
				id: userLocationLayerId,
				type: 'circle',
				source: userLocationSourceId,
				paint: {
					'circle-radius': 7,
					'circle-color': '#2b73ff',
					'circle-stroke-color': '#ffffff',
					'circle-stroke-width': 3,
				},
			});

			loadMarkerImages(function () {
				addMarkerLayer();
				bindMapEvents();
				done();
			});
		}

		function bindMapEvents() {
			if (map.__rhPointEventsBound) return;
			map.__rhPointEventsBound = true;

			map.on('click', clusterLayerId, function (event) {
				var features = map.queryRenderedFeatures(event.point, { layers: [clusterLayerId] });
				var clusterId = features[0] && features[0].properties.cluster_id;
				var source = map.getSource(sourceId);
				if (!source || clusterId === undefined) return;

				source.getClusterExpansionZoom(clusterId, function (error, zoom) {
					if (error) return;
					map.easeTo({ center: features[0].geometry.coordinates, zoom: zoom });
				});
			});

			map.on('click', markerLayerId, function (event) {
				var feature = event.features && event.features[0];
				if (!feature) return;

				var props = feature.properties || {};
				var point = visiblePointsById.get(String(props.id || ''));

				if (!point) return;

				setActivePoint(pointId(point), { scroll: true });
				openPointPopup(point, feature.geometry.coordinates);
			});

			[clusterLayerId, markerLayerId].forEach(function (layerId) {
				map.on('mouseenter', layerId, function () {
					map.getCanvas().style.cursor = 'pointer';
				});
				map.on('mouseleave', layerId, function () {
					map.getCanvas().style.cursor = '';
				});
			});
		}

		function materialBadgesHtml(rawCodes, fallbackText) {
			var codes = normalizeMaterialCodes(typeof rawCodes === 'string' && rawCodes ? rawCodes.split('|') : []);
			var html = '';

			if (!codes.length) {
				return fallbackText ? '<div class="rh-map-popup__line">' + escapeHtml(fallbackText) + '</div>' : '';
			}

			html += '<div class="rh-material-badges rh-material-badges--popup">';
			codes.forEach(function (code) {
				var material = materialsConfig[code] || {};
				html += '<span class="rh-material-badge" data-material-code="' + escapeHtml(code) + '" style="--rh-material-color: ' + escapeHtml(material.color || '#0b876d') + '; --rh-material-bg: ' + escapeHtml(material.background || '#f3f4f6') + ';">';
				if (material.iconUrl) {
					html += '<img class="rh-material-badge__icon" src="' + escapeHtml(material.iconUrl) + '" alt="" aria-hidden="true">';
				} else {
					html += '<span class="rh-material-badge__dot" aria-hidden="true"></span>';
				}
				html += '<span>' + escapeHtml(material.label || code) + '</span></span>';
			});
			html += '</div>';

			return html;
		}

		function escapeHtml(value) {
			return String(value).replace(/[&<>"']/g, function (char) {
				return {
					'&': '&amp;',
					'<': '&lt;',
					'>': '&gt;',
					'"': '&quot;',
					"'": '&#039;',
				}[char];
			});
		}

		function materialMatches(point) {
			if (currentMaterial === 'all') return true;

			return normalizeMaterialCodes(point.material_codes).indexOf(currentMaterial) !== -1;
		}

		function focusMapOnUserLocation() {
			if (!map || !userLocation) return;

			map.easeTo({
				center: [Number(userLocation.lng), Number(userLocation.lat)],
				zoom: Math.max(map.getZoom(), 17),
				duration: prefersReducedMotion ? 0 : 650,
			});
		}

		function materialLabel(code) {
			var material = materialsConfig[code] || {};
			return material.label || material.fullLabel || code;
		}

		function nearbyFallbackZoom(distance) {
			if (!Number.isFinite(distance)) return 14;
			if (distance <= 250) return 16;
			if (distance <= 700) return 15;
			if (distance <= 1500) return 14.2;
			if (distance <= 3500) return 13.2;
			if (distance <= 7000) return 12.2;
			if (distance <= 15000) return 11.2;

			return 10;
		}

		function pointIsVisibleOnMap(point) {
			if (!map || !validPoint(point) || typeof map.project !== 'function') return false;

			var projected = map.project([Number(point.lng), Number(point.lat)]);
			var inset = 56;
			var width = mapEl.clientWidth || 0;
			var height = mapEl.clientHeight || 0;

			return projected.x >= inset &&
				projected.y >= inset &&
				projected.x <= width - inset &&
				projected.y <= height - inset;
		}

		function fallbackFocusNearbyPoint(point, distance, duration) {
			if (!map || !userLocation || !validPoint(point)) return;

			var center = [
				(Number(userLocation.lng) + Number(point.lng)) / 2,
				(Number(userLocation.lat) + Number(point.lat)) / 2,
			];

			map.stop();
			map.easeTo({
				center: center,
				zoom: nearbyFallbackZoom(distance),
				duration: prefersReducedMotion ? 0 : duration,
			});
		}

		function focusMapOnNearbyMaterialPoint(point, distance, requestId, duration) {
			if (requestId !== mapFitRequestId || !map || !userLocation || !validPoint(point)) return;

			var targetCenter = [Number(point.lng), Number(point.lat)];
			var targetZoom = nearbyFallbackZoom(distance);

			if (Number.isFinite(distance) && distance > 15000 && typeof maplibregl !== 'undefined' && maplibregl.LngLatBounds && typeof map.cameraForBounds === 'function') {
				var bounds = new maplibregl.LngLatBounds();
				bounds.extend([Number(userLocation.lng), Number(userLocation.lat)]);
				bounds.extend(targetCenter);

				var camera = map.cameraForBounds(bounds, {
					padding: {
						top: 90,
						right: 90,
						bottom: 90,
						left: 90,
					},
					maxZoom: 10,
				});

				if (camera && camera.center) {
					targetCenter = camera.center;
					targetZoom = Math.min(Number(camera.zoom) || targetZoom, 10);
				}
			}

			map.stop();
			map.easeTo({
				center: targetCenter,
				zoom: targetZoom,
				duration: prefersReducedMotion ? 0 : duration,
			});

			window.setTimeout(function () {
				if (requestId !== mapFitRequestId || pointIsVisibleOnMap(point)) return;

				map.stop();
				map.jumpTo({
					center: targetCenter,
					zoom: targetZoom,
				});
			}, duration ? duration + 80 : 80);
		}

		function focusMapOnNearbyFilteredPoints(points) {
			if (!map || !userLocation || !points.length) return;

			var nearestPoints = points.slice(0, nearbyMapFitLimit);
			var nearestPoint = nearestPoints[0];
			var nearestDistance = Number(nearestPoints[0] && nearestPoints[0].distance_m);
			var requestId = mapFitRequestId + 1;
			mapFitRequestId = requestId;

			if (Number.isFinite(nearestDistance) && currentMaterial !== 'all') {
				setLocationStatus(
					text('nearbyMaterialStatus', 'Nearest points for {material}: {distance} from you.')
						.replace('{material}', materialLabel(currentMaterial))
						.replace('{distance}', formatDistance(nearestDistance))
				);
			} else if (Number.isFinite(nearestDistance)) {
				setLocationStatus(text('locateSuccess', 'The list is sorted by distance.'));
			}

			if (currentMaterial !== 'all') {
				mapFitRequestId = requestId;
				focusMapOnNearbyMaterialPoint(nearestPoint, nearestDistance, requestId, 650);
				return;
			}

			if (typeof maplibregl === 'undefined' || !maplibregl.LngLatBounds) {
				moveMapToPoint(nearestPoints[0]);
				return;
			}

			function fitNearbyBounds(duration) {
				if (requestId !== mapFitRequestId || !map || !userLocation) return;

				var bounds = new maplibregl.LngLatBounds();
				bounds.extend([Number(userLocation.lng), Number(userLocation.lat)]);

				nearestPoints.forEach(function (point) {
					if (validPoint(point)) {
						bounds.extend([Number(point.lng), Number(point.lat)]);
					}
				});

				map.stop();
				var options = {
					padding: {
						top: 90,
						right: 90,
						bottom: 90,
						left: 90,
					},
					maxZoom: 16,
					duration: prefersReducedMotion ? 0 : duration,
				};

				if (typeof map.cameraForBounds === 'function') {
					var camera = map.cameraForBounds(bounds, options);
					if (camera && camera.center) {
						map.easeTo(Object.assign({}, camera, { duration: options.duration }));
						return;
					}
				}

				map.fitBounds(bounds, options);
			}

			fitNearbyBounds(700);
			window.setTimeout(function () {
				if (requestId !== mapFitRequestId) return;

				if (!pointIsVisibleOnMap(nearestPoint)) {
					fallbackFocusNearbyPoint(nearestPoint, nearestDistance, 0);
					return;
				}

				fitNearbyBounds(0);
			}, 120);
		}

		function focusMapOnFilteredPoints(points) {
			if (!map || userLocation || !points.length) return;

			var requestId = mapFitRequestId + 1;
			mapFitRequestId = requestId;

			function fitFilteredPoints(duration) {
				if (requestId !== mapFitRequestId || !map || userLocation) return;

				if (points.length === 1) {
					map.stop();
					map.easeTo({
						center: [Number(points[0].lng), Number(points[0].lat)],
						zoom: Math.max(map.getZoom(), 16),
						duration: prefersReducedMotion ? 0 : duration,
					});
					return;
				}

				if (typeof maplibregl === 'undefined' || !maplibregl.LngLatBounds) {
					map.stop();
					map.easeTo({
						center: [Number(points[0].lng), Number(points[0].lat)],
						zoom: Math.max(map.getZoom(), 16),
						duration: prefersReducedMotion ? 0 : duration,
					});
					return;
				}

				var bounds = new maplibregl.LngLatBounds();

				points.forEach(function (point) {
					if (validPoint(point)) {
						bounds.extend([Number(point.lng), Number(point.lat)]);
					}
				});

				var options = {
					padding: {
						top: 80,
						right: 80,
						bottom: 80,
						left: 80,
					},
					maxZoom: 15,
					duration: prefersReducedMotion ? 0 : duration,
				};

				map.stop();
				if (typeof map.cameraForBounds === 'function') {
					var camera = map.cameraForBounds(bounds, options);
					if (camera && camera.center) {
						map.easeTo(Object.assign({}, camera, { duration: options.duration }));
						return;
					}
				}

				map.fitBounds(bounds, options);
			}

			window.requestAnimationFrame(function () {
				fitFilteredPoints(650);
			});
			window.setTimeout(function () {
				fitFilteredPoints(0);
			}, 140);
		}

		function locateUser() {
			if (!window.isSecureContext) {
				setNearbySwitchState(false, text('locateButton', 'Show nearby'), false);
				setLocationStatus(text('locateInsecure', 'Location works only over HTTPS. Open the map at https://recycle.local.'));
				return;
			}

			if (!navigator.geolocation) {
				setNearbySwitchState(false, text('locateButton', 'Show nearby'), false);
				setLocationStatus(text('locateUnavailable', 'Could not determine your location.'));
				return;
			}

			setNearbySwitchState(false, text('locateButtonLoading', 'Locating...'), true);
			setLocationStatus('');

			navigator.geolocation.getCurrentPosition(
				function (position) {
					userLocation = {
						lat: position.coords.latitude,
						lng: position.coords.longitude,
						accuracy: position.coords.accuracy,
					};

					updateUserLocationLayer();
					setNearbyPreference(true);
					setNearbySwitchState(true, text('locateButton', 'Show nearby'), false);
					applyFilters();
					if (currentMaterial === 'all') {
						setLocationStatus(text('locateSuccess', 'The list is sorted by distance.'));
					}
				},
				function (error) {
					var message = error && error.code === error.PERMISSION_DENIED
						? text('locateDenied', 'Location access is not enabled.')
						: text('locateUnavailable', 'Could not determine your location.');

					setLocationStatus(message);
					if (error && error.code === error.PERMISSION_DENIED) {
						setNearbyPreference(false);
					}
					setNearbySwitchState(false, text('locateButton', 'Show nearby'), false);
				},
				{
					enableHighAccuracy: true,
					timeout: 10000,
					maximumAge: 60000,
				}
			);
		}

		function disableNearbyMode() {
			userLocation = null;
			setNearbyPreference(false);
			updateUserLocationLayer();
			setLocationStatus('');
			setNearbySwitchState(false, text('locateButton', 'Show nearby'), false);
			applyFilters();
		}

		function restoreNearbyModeIfAllowed() {
			if (!hasNearbyPreference() || userLocation || !window.isSecureContext || !navigator.geolocation) return;
			if (!navigator.permissions || typeof navigator.permissions.query !== 'function') return;

			navigator.permissions.query({ name: 'geolocation' })
				.then(function (permission) {
					if (!permission || permission.state !== 'granted') return;
					if (!hasNearbyPreference() || userLocation) return;

					locateUser();
				})
				.catch(function () {});
		}

		function toggleNearbyMode() {
			if (userLocation) {
				disableNearbyMode();
				return;
			}

			locateUser();
		}

		function applyFilters(options) {
			closePopup();
			clearSelectedPoint();
			visiblePointsById.clear();

			if (currentCategory === 'deposit') {
				currentFilteredPoints = [];
				setMapPoints([]);
				renderMessage(text('depositSoonTitle', 'Deposit machines: coming soon'), text('depositSoonText', 'Deposit machine data is not available yet.'));
				return;
			}

			var filteredPoints = loadedPoints.filter(materialMatches);
			renderPoints(filteredPoints, options);
		}

		function renderPoints(points, options) {
			visiblePointsById.clear();

			var validPoints = points.filter(validPoint);
			currentFilteredPoints = validPoints;
			setMapPoints(validPoints);

			if (!validPoints.length) {
				renderMessage(text('emptyTitle', 'No points on the map yet'), text('emptyText', 'Verified addresses will appear here.'));
				return;
			}

			validPoints.forEach(function (point) {
				var id = pointId(point);
				if (id) {
					visiblePointsById.set(id, point);
				}
			});

			var listPoints = getListPoints(validPoints);

			if (userLocation) {
				focusMapOnNearbyFilteredPoints(listPoints);
			}

			renderPointList(validPoints, listPoints);

			if (options && options.fitToResults) {
				focusMapOnFilteredPoints(validPoints);
			}
		}

		function loadPoints(category) {
			currentCategory = normalizeCategory(category || 'all');
			updatePointTypeControls();

			if (currentCategory === 'deposit') {
				loadedPoints = [];
				applyFilters();
				return;
			}

			var url = new URL(restUrl, window.location.origin);
			if (currentCategory && currentCategory !== 'all') {
				url.searchParams.set('category', currentCategory);
			}
			if (currentMaterial && currentMaterial !== 'all') {
				url.searchParams.set('material', currentMaterial);
			}
			if (config.lang) {
				url.searchParams.set('lang', config.lang);
			}
			if (explicitPointIds.length) {
				url.searchParams.set('ids', explicitPointIds.join(','));
			}
			url.searchParams.set('compact', '1');

			renderMessage(text('loadingTitle', 'Loading points...'), '');

			fetch(url)
				.then(function (res) {
					if (!res.ok) {
						throw new Error('Points request failed');
					}

					return res.json();
				})
				.then(function (points) {
					loadedPoints = Array.isArray(points) ? points : [];
					applyFilters({ fitToResults: currentMaterial !== 'all' });
				})
				.catch(function () {
					loadedPoints = [];
					currentFilteredPoints = [];
					setMapPoints([]);
					closePopup();
					clearSelectedPoint();
					renderMessage(text('errorTitle', 'Could not load points'), text('errorText', 'Refresh the page or try again later.'));
				});
		}

		function initMap() {
			if (typeof maplibregl === 'undefined' || typeof pmtiles === 'undefined') {
				renderMessage(text('mapUnavailableTitle', 'Map temporarily unavailable'), text('mapUnavailableText', 'Could not load the map library. The point list will appear here when the connection is restored.'));
				return;
			}

			if (!window.rhPmtilesProtocolAdded) {
				var protocol = new pmtiles.Protocol();
				maplibregl.addProtocol('pmtiles', protocol.tile);
				window.rhPmtilesProtocolAdded = true;
			}

			map = new maplibregl.Map({
				container: mapEl,
				style: createBaseStyle(),
				center: [Number(center.lng), Number(center.lat)],
				zoom: 12,
				attributionControl: true,
			});

			map.addControl(new maplibregl.NavigationControl({ showCompass: false }), 'top-right');

			map.on('load', function () {
				initPointLayers(function () {
					addMapNotice();
					loadPoints(currentCategory);
				});
			});

			map.on('moveend', function () {
				if (userLocation || !currentFilteredPoints.length) return;

				renderPointList(currentFilteredPoints);
			});
		}

		function updateActiveMaterialButtons() {
			materialButtons.forEach(function (button) {
				var isActive = (button.dataset.materialFilter || 'all') === currentMaterial;
				button.classList.toggle('rh-material-chip--active', isActive);
				button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
			});
			syncMoreFilterState();
		}

		function updatePointTypeControls() {
			if (pointTypeSelect) {
				pointTypeSelect.value = currentCategory;
			}
		}

		updateActiveMaterialButtons();
		updatePointTypeControls();
		setNearbySwitchState(false, text('locateButton', 'Show nearby'), false);
		bindListEvents();
		initMap();
		restoreNearbyModeIfAllowed();

		materialButtons.forEach(function (btn) {
			if (lockMaterial && (btn.dataset.materialFilter || 'all') !== currentMaterial) {
				btn.disabled = true;
			}

			btn.addEventListener('click', function () {
				if (lockMaterial && (btn.dataset.materialFilter || 'all') !== currentMaterial) return;
				setCurrentMaterial(btn.dataset.materialFilter || 'all');
			});
		});

		if (moreToggle) {
			if (lockMaterial && !materialIsMoreSelection(currentMaterial)) {
				moreToggle.disabled = true;
			}

			moreToggle.addEventListener('click', function () {
				if (moreToggle.classList.contains('is-selected')) {
					setCurrentMaterial('all');
					return;
				}

				setMoreMenuOpen(!moreMenuIsOpen());
			});
		}

		moreOptionInputs.forEach(function (input) {
			input.addEventListener('change', function () {
				if (!input.checked) return;

				moreOptionInputs.forEach(function (otherInput) {
					if (otherInput !== input) {
						otherInput.checked = false;
					}
				});
			});
		});

		if (moreApplyButton) {
			moreApplyButton.addEventListener('click', function () {
				var checkedInput = moreOptionInputs.find(function (input) {
					return input.checked;
				});

				setCurrentMaterial(checkedInput ? checkedInput.value : 'all');
			});
		}

		if (moreResetButton) {
			moreResetButton.addEventListener('click', function () {
				setCurrentMaterial('all');
			});
		}

		if (moreFilter) {
			document.addEventListener('click', function (event) {
				if (!moreMenuIsOpen() || moreFilter.contains(event.target)) return;

				setMoreMenuOpen(false);
				syncMoreFilterState();
			});

			document.addEventListener('keydown', function (event) {
				if (event.key !== 'Escape' || !moreMenuIsOpen()) return;

				setMoreMenuOpen(false);
				moreToggle.focus();
				syncMoreFilterState();
			});
		}

		if (pointTypeSelect) {
			pointTypeSelect.addEventListener('change', function () {
				loadPoints(pointTypeSelect.value);
			});
		}

		if (locateButton) {
			locateButton.addEventListener('click', toggleNearbyMode);
		}
	}
});
