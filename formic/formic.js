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
			var outline = style.getPropertyValue('--formic-focus-outline').trim() || '#69b1ff';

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

	function ready() {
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
