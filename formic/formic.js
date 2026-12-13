(function () {
	'use strict';

	var aceThemes = new WeakMap();
	var originalArcs = new WeakMap();
	var registeredChart;
	var media = window.matchMedia('(prefers-color-scheme: dark)');

	function darkMode() {
		return getComputedStyle(document.documentElement).colorScheme === 'dark';
	}

	function pieLike(chart) {
		return ['doughnut', 'pie', 'polarArea'].indexOf(chart.config.type) !== -1;
	}

	function transparent(color) {
		return typeof color === 'string' && /^(transparent|rgba\([^)]*,\s*0?\.?0+\s*\)|#[0-9a-f]{6}00)$/i.test(color);
	}

	// Chart.js 3 builds fresh legend items on update. Work on the rendered
	// arcs and items only. Dataset values, resolvers and defaults stay intact.
	var chartPlugin = {
		id: 'formicArcColors',
		beforeUpdate: function (chart) {
			if (!pieLike(chart)) return;
			chart.data.datasets.forEach(function (_, index) {
				chart.getDatasetMeta(index).data.forEach(function (arc) {
					var saved = originalArcs.get(arc);
					if (saved && arc.options === saved.themed) arc.options = saved.original;
					originalArcs.delete(arc);
				});
			});
		},
		beforeDraw: function (chart) {
			if (!pieLike(chart) || !darkMode()) return;
			var style = getComputedStyle(document.documentElement);
			var text = style.getPropertyValue('--formic-text').trim() || '#e6e6e6';
			var stroke = style.getPropertyValue('--formic-surface').trim() || '#141414';
			var outline = style.getPropertyValue('--formic-focus-outline').trim() || '#3c89e8';

			chart.data.datasets.forEach(function (_, index) {
				chart.getDatasetMeta(index).data.forEach(function (arc) {
					var options = arc.options;
					if (!options) return;
					// Dolibarr gives draft arcs an empty fill and a meaningful outline.
					var hollow = transparent(options.backgroundColor);
					var border = hollow ? outline : stroke;
					var width = hollow ? 3 : 2;
					if (options.borderColor === border && options.borderWidth === width) return;
					var themed = Object.assign({}, options, {borderColor: border, borderWidth: width});
					originalArcs.set(arc, {original: options, themed: themed});
					arc.options = themed;
				});
			});
			if (chart.legend && chart.legend.legendItems) {
				chart.legend.legendItems.forEach(function (item) {
					var hollow = transparent(item.fillStyle);
					item.strokeStyle = hollow ? outline : stroke;
					item.lineWidth = hollow ? 3 : 2;
					item.fontColor = text;
				});
			}
		}
	};

	function refreshCharts() {
		var Chart = window.Chart;
		if (!Chart || typeof Chart.register !== 'function') return;
		if (registeredChart !== Chart) {
			Chart.register(chartPlugin);
			registeredChart = Chart;
		}
		Object.keys(Chart.instances || {}).forEach(function (key) {
			var chart = Chart.instances[key];
			if (chart.canvas && pieLike(chart)) chart.update('none');
		});
	}

	function applyAce(element) {
		if (!element.isConnected || !window.ace || !element.env || !element.env.editor) return;
		var editor = element.env.editor;
		if (darkMode()) {
			if (!aceThemes.has(editor)) aceThemes.set(editor, editor.getTheme());
			if (editor.getTheme() !== 'ace/theme/one_dark') editor.setTheme('ace/theme/one_dark');
			element.classList.add('formic-ace-dark');
		} else if (aceThemes.has(editor)) {
			editor.setTheme(aceThemes.get(editor));
			aceThemes.delete(editor);
			element.classList.remove('formic-ace-dark');
		}
	}

	function refresh() {
		refreshCharts();
		document.querySelectorAll('.ace_editor').forEach(applyAce);
	}

	var language = document.documentElement.lang.split('-')[0];
	var labels = ({
		zh: ['紧凑行距', '更多筛选', '已选'],
		fr: ['Lignes compactes', 'Filtres supplémentaires', 'Sélection'],
		es: ['Filas compactas', 'Más filtros', 'Selección'],
		de: ['Kompakte Zeilen', 'Weitere Filter', 'Auswahl']
	})[language] || ['Compact rows', 'More filters', 'Selected'];

	function tool(parent, name, label) {
		var button = document.createElement('button');
		button.type = 'button';
		button.className = 'formic-tool formic-' + name;
		button.title = label;
		button.setAttribute('aria-label', label);
		parent.appendChild(button);
		return button;
	}

	function listTools() {
		var title = document.querySelector('body.bodyforlist .table-fiche-title .col-title');
		var form = title && title.closest('form');
		if (!form || !form.querySelector('table.liste')) return;
		var tools = document.createElement('span');
		tools.className = 'formic-tools';
		title.appendChild(tools);
		var density = tool(tools, 'density', labels[0]);
		var root = document.documentElement;
		var key = 'formic.density';
		var saved;
		try { saved = localStorage.getItem(key); } catch (e) { /* Private browsing. */ }
		if (saved === 'standard' || saved === 'compact') root.dataset.formicDensity = saved;
		function compact() {
			return (root.dataset.formicDensity || getComputedStyle(root).getPropertyValue('--formic-density').trim()) === 'compact';
		}
		density.setAttribute('aria-pressed', String(compact()));
		density.addEventListener('click', function () {
			var value = compact() ? 'standard' : 'compact';
			root.dataset.formicDensity = value;
			density.setAttribute('aria-pressed', String(compact()));
			try { localStorage.setItem(key, value); } catch (e) { /* Still applies to this page. */ }
		});

		var extra = form.querySelector('.liste_titre_bydiv');
		if (!extra || !extra.querySelector('.divsearchfield') || !extra.getClientRects().length) return;
		// Dolibarr gives the top border and corners to the visible filter panel.
		var list = form.querySelector('table.liste.listwithfilterbefore');
		var filters = tool(tools, 'filters', labels[1]);
		if (!extra.id) extra.id = 'formic-extra-filters';
		filters.setAttribute('aria-controls', extra.id);
		filters.setAttribute('aria-expanded', 'true');
		function expand(show) {
			extra.classList.toggle('formic-collapsed', !show);
			if (list) list.classList.toggle('listwithfilterbefore', show);
			filters.setAttribute('aria-expanded', String(show));
		}
		filters.addEventListener('click', function () { expand(filters.getAttribute('aria-expanded') !== 'true'); });
		extra.addEventListener('invalid', function () { expand(true); }, true);
	}

	// Leave ambiguous workflows neutral. Match host routes, never text or position.
	function actionBars() {
		document.querySelectorAll('.tabsAction, .tabsActionNoBottom').forEach(function (bar) {
			var toggles = bar.querySelectorAll('.dropdown-holder > a.dropdown-toggle.butAction:not([href]):not(.butActionRefused)');
			toggles.forEach(function (toggle) {
				var holder = toggle.parentElement;
				function sync() { toggle.setAttribute('aria-expanded', String(holder.classList.contains('open'))); }
				toggle.tabIndex = 0;
				toggle.setAttribute('role', 'button');
				sync();
				new MutationObserver(sync).observe(holder, {attributes: true, attributeFilter: ['class']});
				holder.addEventListener('keydown', function (event) {
					if (event.target === toggle && (event.key === 'Enter' || event.key === ' ')) {
						event.preventDefault();
						if (!event.repeat) toggle.click();
					} else if (event.key === 'Escape' && holder.classList.contains('open')) {
						event.preventDefault();
						toggle.click();
						toggle.focus();
					}
				});
			});
			if (!document.body.matches('.mod-order.page-card')) return;
			var candidates = [];
			bar.querySelectorAll('a.butAction[href]:not(.butActionDelete, .butActionRefused, [aria-disabled="true"])').forEach(function (link) {
				var url;
				try { url = new URL(link.href); } catch (e) { return; }
				if (url.origin !== location.origin) return;
				var action = url.searchParams.get('action');
				if (url.pathname.endsWith('/commande/card.php') && action === 'validate' && !link.closest('.dropdown-content')) {
					candidates.push(link);
				}
				if (url.pathname.endsWith('/expedition/shipment.php') ||
					(action === 'create' && url.searchParams.get('origin') === 'commande' && url.pathname.endsWith('/compta/facture/card.php'))) {
					var menu = link.closest('.dropdown-holder');
					var trigger = menu && menu.querySelector('.dropdown-toggle.butAction:not(.butActionRefused)');
					if (trigger && !candidates.includes(trigger)) candidates.push(trigger);
				}
			});
			if (candidates.length === 1) candidates[0].classList.add('formic-primary');
		});
	}

	// Dolibarr also fires synthetic jQuery changes for shift-click ranges.
	function trackSelection() {
		document.querySelectorAll('table.table-fiche-title #massaction').forEach(function (menu) {
			var form = menu.closest('form');
			var title = menu.closest('table').querySelector('.col-title .titre');
			if (!form || !title || !form.querySelector('input.checkforselect')) return;
			var group = menu.parentElement;
			// Only collapse a dedicated mass-action group. Never hide unrelated controls.
			var dedicated = menu.id === 'massaction' && group.matches('.col-center > div') &&
				!group.querySelector('a, button, input:not([type=hidden], .massaction, [name=confirmmassactioninvisible]), select:not(#massaction), textarea');
			var count = document.createElement('span');
			count.className = 'formic-selection-count';
			count.setAttribute('role', 'status');
			title.appendChild(count);
			var pending = false;
			function update() {
				pending = false;
				var checked = form.querySelectorAll('input.checkforselect:enabled:checked').length;
				count.textContent = checked ? ' · ' + labels[2] + ' ' + checked : '';
				if (dedicated) group.classList.toggle('formic-mass-idle', !checked && (!menu.value || menu.value === '0'));
			}
			function queue() {
				if (!pending) window.requestAnimationFrame(update);
				pending = true;
			}
			if (window.jQuery) window.jQuery(form).on('change.formic', 'input[type=checkbox], #massaction', queue);
			form.addEventListener('change', queue);
			window.addEventListener('pageshow', queue);
			form.addEventListener('reset', queue);
			update();
		});
	}

	// Ignore routing metadata, but distinguish filtered list links sharing the same path.
	function markCurrentPage() {
		var menu = document.getElementById('id-left');
		if (!menu || menu.querySelector('[aria-current="page"]')) return;
		var current = new URL(location.href);
		var matches = [];
		var best = -1;
		menu.querySelectorAll('.menu_contenu a[href]').forEach(function (link) {
			if (link.origin !== current.origin || link.pathname !== current.pathname || link.hash) return;
			var params = new URL(link.href).searchParams;
			var keys = Array.from(params.keys()).filter(function (key) {
				return !['mainmenu', 'leftmenu', 'token'].includes(key);
			});
			if (keys.length < best || !keys.every(function (key) { return current.searchParams.get(key) === params.get(key); })) return;
			if (keys.length > best) matches = [];
			best = keys.length;
			matches.push(link);
		});
		if (matches.length === 1) matches[0].setAttribute('aria-current', 'page');
	}

	function ready() {
		markCurrentPage();
		listTools();
		trackSelection();
		actionBars();
		refresh();
		var container = document.getElementById('tmenu_tooltip');
		var active = container && container.querySelector('li.tmenusel');
		if (active && container.scrollWidth > container.clientWidth) {
			active.scrollIntoView({block: 'nearest', inline: 'nearest'});
		}
	}

	// Register before Dolibarr constructs charts. The plugin handles later
	// charts automatically, without scanning the document on every mutation.
	if (window.Chart) refreshCharts();
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ready);
	else ready();
	if (media.addEventListener) media.addEventListener('change', refresh);
	else media.addListener(refresh);

	if (window.MutationObserver) {
		new MutationObserver(function (records) {
			var editors = new Set();
			records.forEach(function (record) {
				record.addedNodes.forEach(function (node) {
					if (node.nodeType !== 1) return;
					if (node.matches('.ace_editor')) editors.add(node);
					if (node.matches('.ace_scroller') && node.parentElement) editors.add(node.parentElement);
					if (node.childElementCount) node.querySelectorAll('.ace_editor').forEach(function (editor) {
						editors.add(editor);
					});
				});
			});
			editors.forEach(applyAce);
		}).observe(document.documentElement, {childList: true, subtree: true});
	}
}());
