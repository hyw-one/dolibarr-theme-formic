// Run against the local, seeded Dolibarr test installation.
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

const baseURL = process.env.FORMIC_TEST_URL || 'http://127.0.0.1:18090';
assert.equal(new URL(baseURL).hostname, '127.0.0.1', 'Browser tests require a local test server');

async function checkContrast(locator, minimumCount) {
	const results = await locator.evaluateAll(elements => {
		function rgb(value) {
			return value.match(/[\d.]+/g).map(Number);
		}
		function luminance(values) {
			const [r, g, b] = values.map(v => v / 255).map(v =>
				v <= 0.04045 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4);
			return 0.2126 * r + 0.7152 * g + 0.0722 * b;
		}
		function background(el) {
			if (!el) return [255, 255, 255];
			const [r, g, b, a = 1] = rgb(getComputedStyle(el).backgroundColor);
			if (a === 1) return [r, g, b];
			const behind = background(el.parentElement);
			return [r, g, b].map((v, i) => v * a + behind[i] * (1 - a));
		}
		return elements.map(el => {
			const fg = luminance(rgb(getComputedStyle(el).color));
			const bg = luminance(background(el));
			return [el.innerText || el.value, (Math.max(fg, bg) + 0.05) / (Math.min(fg, bg) + 0.05)];
		});
	});
	assert.ok(results.length >= minimumCount, 'Missing elements for contrast check');
	for (const [label, ratio] of results) assert.ok(ratio >= 4.5, label + ' contrast ' + ratio);
}

async function pixelDifference(page, first, second) {
	return page.evaluate(async images => {
		const [a, b] = await Promise.all(images.map(async data => {
			const image = new Image();
			image.src = 'data:image/png;base64,' + data;
			await image.decode();
			const canvas = document.createElement('canvas');
			canvas.width = image.width;
			canvas.height = image.height;
			const context = canvas.getContext('2d');
			context.drawImage(image, 0, 0);
			return context.getImageData(0, 0, image.width, image.height);
		}));
		if (a.width !== b.width || a.height !== b.height) return 1;
		let changed = 0;
		for (let i = 0; i < a.data.length; i += 4) {
			for (let j = i; j < i + 4; j++) {
				if (Math.abs(a.data[j] - b.data[j]) > 2) {
					changed++;
					break;
				}
			}
		}
		return changed / (a.width * a.height);
	}, [first.toString('base64'), second.toString('base64')]);
}

async function test(browser) {
	const page = await browser.newPage({baseURL, viewport: {width: 1440, height: 900}, locale: 'zh-CN', colorScheme: 'light'});
	const primaryBlue = 'rgb(22, 104, 220)';
	const hoverBlue = 'rgb(60, 137, 232)';
	const css = (locator, property) => locator.evaluate((el, key) => getComputedStyle(el)[key], property);
	// PHP's development server processes asset requests serially.
	page.setDefaultTimeout(90000);
	const errors = [];
	page.on('pageerror', e => errors.push(e.message));
	page.on('response', r => {
		if (r.url().includes('/theme/formic/') && r.status() >= 400) errors.push(r.status() + ' ' + r.url());
	});
	async function go(path, mode = 1, waitUntil = 'load') {
		const url = new URL(path, baseURL);
		assert.equal(url.origin, new URL(baseURL).origin);
		url.searchParams.set('THEME_DARKMODEENABLED', mode);
		url.searchParams.set('dol_nocache', 1);
		url.searchParams.set('dol_resetcache', 1);
		assert.equal((await page.goto(url.href, {waitUntil})).status(), 200);
		await page.waitForFunction(() => getComputedStyle(document.documentElement).getPropertyValue('--formic-text'),
			undefined, {polling: 100});
	}
	async function scheme(colorScheme) {
		await page.emulateMedia({colorScheme});
		await page.waitForFunction(dark => (getComputedStyle(document.documentElement).colorScheme === 'dark') === dark, colorScheme === 'dark');
		// Allow CSS foreground and background transitions to settle.
		await page.waitForTimeout(300);
	}

	await page.goto('/');
	await page.fill('#username', process.env.FORMIC_ADMIN_LOGIN || 'admin');
	await page.fill('#password', process.env.FORMIC_ADMIN_PASSWORD || 'admin');
	await page.click('input[type=submit]');
	await page.waitForLoadState('load');
	for (const mode of [0, 1, 2]) {
		const manifest = await page.request.get('/theme/formic/manifest.json.php?THEME_DARKMODEENABLED=' + mode);
		assert.ok(manifest.ok());
		assert.ok((await manifest.json()).name);
	}
	await go('/commande/list.php');
	const rows = page.locator('tr.row-with-select');
	assert.equal(await rows.count(), 5);
	const card = key => rows.filter({hasText: 'FORMIC-' + key}).locator('a[href*="/commande/card.php"]').first().getAttribute('href');
	const draft = await card('DRAFT');
	const validated = await card('VALIDATED');

	const density = page.locator('.formic-density');
	const filters = page.locator('.formic-filters');
	const extra = page.locator('.liste_titre_bydiv').first();
	const list = page.locator('table.liste').filter({has: rows});
	const topEdge = locator => locator.evaluate(el => {
		const style = getComputedStyle(el);
		return [style.borderTopWidth, style.borderTopStyle, style.borderTopColor,
			style.borderTopLeftRadius, style.borderTopRightRadius];
	});
	const rowHeight = () => rows.first().evaluate(row => row.offsetHeight);
	const normal = await rowHeight();
	await density.press('Space');
	assert.equal(await density.getAttribute('aria-pressed'), 'true');
	assert.ok(await rowHeight() < normal);
	const filterEdge = await topEdge(extra);
	const joinedEdge = await topEdge(list);
	assert.equal(joinedEdge[0], '0px');
	assert.notEqual(filterEdge[0], '0px');
	await filters.press('Enter');
	assert.equal(await extra.isVisible(), false);
	assert.equal(await filters.getAttribute('aria-expanded'), 'false');
	assert.deepEqual(await topEdge(list), filterEdge);
	await filters.click();
	assert.ok(await extra.isVisible());
	assert.deepEqual(await topEdge(list), joinedEdge);
	await go('/commande/list.php');
	assert.equal(await density.getAttribute('aria-pressed'), 'true');
	await density.click();
	assert.equal(await rowHeight(), normal);
	assert.ok(await rows.first().locator('td.right').evaluate(cell => getComputedStyle(cell).fontVariantNumeric.includes('tabular-nums')));
	assert.equal(await page.locator('tr.liste_titre_filter input[type=text]').first().evaluate(el => {
		const style = getComputedStyle(el);
		return style.borderTopWidth === '1px' && style.borderTopColor !== getComputedStyle(el.parentElement).backgroundColor;
	}), true);

	// Match the cells Dolibarr uses for negative bank balances.
	await page.evaluate(() => {
		document.querySelector('.fiche').insertAdjacentHTML('beforeend',
			'<table class="liste" id="bank-test"><tbody><tr class="oddeven"><td>1</td><td class="error nowrap right">-1</td></tr></tbody></table>');
	});
	const boxes = rows.locator('input.checkforselect');
	await boxes.first().check();
	await page.mouse.move(0, 0);
	for (const mode of ['light', 'dark']) {
		await scheme(mode);
		await checkContrast(rows.locator('.badge-status0, .badge-status9'), 2);
		// Ant Design preset tags use shade 7, not a custom contrast-adjusted foreground.
		for (const [code, light, dark] of [
			[1, 'rgb(8, 151, 156)', 'rgb(51, 188, 183)'],
			[4, 'rgb(9, 88, 217)', 'rgb(60, 137, 232)'],
			[6, 'rgb(56, 158, 13)', 'rgb(106, 190, 57)'],
		]) {
			assert.equal(await css(rows.locator('.badge-status' + code).first(), 'color'), mode === 'light' ? light : dark);
		}
		const tags = await rows.locator('.badge-status').evaluateAll(tags => tags.map(tag => getComputedStyle(tag).backgroundColor));
		assert.equal(new Set(tags).size, 4, 'Order stages must remain distinguishable');
		await checkContrast(rows.locator('td.right'), 5);
		const colors = await page.locator('#bank-test td').evaluateAll(cells => cells.map(el => getComputedStyle(el).color));
		assert.notEqual(colors[0], colors[1], 'Error cell lost its color');
		const selected = await rows.first().locator('td.right').evaluate(el => getComputedStyle(el).backgroundColor);
		assert.equal(selected, mode === 'light' ? 'rgb(230, 244, 255)' : 'rgb(21, 50, 91)');
		assert.equal(await css(rows.first().locator('a[href*="/commande/card.php"]').first(), 'color'), mode === 'dark' ? primaryBlue : 'rgb(22, 119, 255)');
	}
	await boxes.nth(2).click({modifiers: ['Shift']});
	await page.waitForFunction(() => document.querySelectorAll('input.checkforselect:checked').length === 3 &&
		document.querySelector('.formic-selection-count')?.textContent.includes('3'));
	const all = page.locator('input.checkallactions').first();
	await all.check();
	await page.waitForFunction(() => document.querySelector('.formic-selection-count')?.textContent.includes('5'));
	await all.uncheck();
	await page.waitForFunction(() => document.querySelector('.formic-selection-count')?.textContent === '');
	assert.equal(await page.locator('input.checkforselect:checked').count(), 0);
	console.log('Order amounts, badges, error cells and range selection passed');

	await go('/commande/card.php?action=create&socid=1');
	for (const mode of ['light', 'dark']) {
		await scheme(mode);
		const controls = page.locator('.button-save:visible, .button-cancel:visible');
		const cancel = page.locator('.button-cancel:visible');
		await checkContrast(mode === 'dark' ? controls : cancel, mode === 'dark' ? 2 : 1);
		const backgrounds = await controls.evaluateAll(els => els.map(el => getComputedStyle(el).backgroundColor));
		assert.notEqual(backgrounds[0], backgrounds[1]);
		const save = page.locator('.button-save:visible').first();
		assert.equal(await css(save, 'backgroundColor'), mode === 'dark' ? primaryBlue : 'rgb(22, 119, 255)');
		assert.equal(await css(save, 'color'), 'rgb(255, 255, 255)');
		await save.hover();
		await page.waitForTimeout(300);
		assert.equal(await css(save, 'backgroundColor'), mode === 'dark' ? hoverBlue : 'rgb(64, 150, 255)');
		assert.equal(await css(save, 'color'), 'rgb(255, 255, 255)');
		await checkContrast(cancel, 1);
		await page.mouse.move(0, 0);
	}
	await go(draft);
	assert.equal(await page.locator('.tabsAction .formic-primary[href*="action=validate"]').count(), 1);
	for (const mode of [0, 2]) {
		await go(validated, mode);
		const deletes = page.locator('.butActionDelete:visible');
		assert.ok(await deletes.count() >= 2);
		for (const button of await deletes.all()) {
			const danger = mode === 2 ? 'rgb(220, 68, 70)' : 'rgb(255, 77, 79)';
			assert.equal(await css(button, 'backgroundColor'), mode === 2 ? 'rgb(20, 20, 20)' : 'rgb(255, 255, 255)');
			assert.equal(await css(button, 'borderTopColor'), danger);
			assert.equal(await css(button, 'color'), danger);
		}
		const primary = page.locator('.tabsAction .formic-primary');
		assert.equal(await primary.count(), 1);
		assert.equal(await primary.evaluate(el => el.matches('.dropdown-toggle')), true);
		assert.equal(await page.locator('.tabsAction a:visible').evaluateAll(links =>
			links.filter(el => getComputedStyle(el).backgroundColor === getComputedStyle(document.querySelector('.formic-primary')).backgroundColor).length), 1);
		await primary.press('Enter');
		assert.equal(await primary.getAttribute('aria-expanded'), 'true');
		assert.ok(await page.locator('.tabsAction .dropdown-content a').first().isVisible());
		await primary.press('Escape');
		assert.equal(await primary.getAttribute('aria-expanded'), 'false');
	}
	await go('/societe/card.php?socid=1');
	const tick = page.locator('.clipboardCPTick').first();
	await tick.waitFor({state: 'attached'});
	assert.equal(await tick.isVisible(), false);
	// Exercise the host feedback without modifying the system clipboard.
	const copy = page.locator('.clipboardCPButton').first();
	await page.evaluate(() => { document.execCommand = () => false; });
	await copy.evaluate(el => el.click());
	assert.equal(await tick.isVisible(), false);
	await page.evaluate(() => { document.execCommand = () => true; });
	await copy.evaluate(el => el.click());
	await tick.waitFor({state: 'visible', timeout: 1500});
	await tick.waitFor({state: 'hidden', timeout: 4000});
	await go('/product/card.php?id=1&mainmenu=products');
	assert.ok((await page.locator('body').innerText()).includes('FORMIC-SUPPORT'));
	await scheme('dark');
	assert.equal(await css(page.locator('#id-top li.tmenusel a.tmenulabel').first(), 'color'), primaryBlue);
	assert.equal(await css(page.locator('.tabsElemActive a.tab').first(), 'color'), primaryBlue);
	assert.equal(await css(page.locator('.tabactive').first(), 'borderBottomColor'), primaryBlue);
	assert.equal(await css(page.locator('.fiche a[href*="list.php"]').first(), 'color'), primaryBlue);
	const otherTab = page.locator('.tabsElem:not(.tabsElemActive) a.tab:visible').first();
	await otherTab.hover();
	await page.waitForTimeout(300);
	assert.equal(await css(otherTab, 'color'), hoverBlue);
	await page.mouse.move(0, 0);
	await scheme('light');
	console.log('Actions, clipboard and service access passed');

	// Module overviews use plain table headings rather than dashboard widgets.
	await go('/comm/index.php?mainmenu=commercial');
	const orderBadges = page.locator('.liste_titre a[href*="/commande/list.php"] .badge');
	const neutralDots = page.locator('.badge-dot:is(.badge-status0, .badge-status2, .badge-status5, .badge-status6, .badge-status9)');
	const labels = await orderBadges.allTextContents();
	assert.ok(labels.includes('...') && labels.some(label => /^\d+$/.test(label)));
	for (const mode of ['light', 'dark']) {
		await scheme(mode);
		const light = mode === 'light';
		await checkContrast(orderBadges, 2);
		for (const badge of await orderBadges.all()) {
			assert.equal(await badge.evaluate(el => getComputedStyle(el).backgroundColor),
				light ? 'rgb(240, 240, 240)' : 'rgb(89, 89, 89)');
		}
		const edges = await neutralDots.evaluateAll(dots => dots.map(el => getComputedStyle(el).borderTopColor));
		assert.ok(edges.length && edges.every(color => color === (light ? 'rgb(191, 191, 191)' : 'rgb(166, 166, 166)')));
	}
	console.log('Commercial overview counts, more links and status dots passed');

	// Rich hover tooltips contain status badges and links and must stay readable on an elevated popover.
	await go('/expedition/list.php?leftmenu=sendings');
	const shipmentLink = page.locator('table.liste a[href*="/expedition/card.php"]').first();
	for (const mode of ['light', 'dark']) {
		await scheme(mode);
		await page.mouse.move(0, 0);
		await shipmentLink.hover();
		const tooltip = page.locator('div.ui-tooltip.mytooltip').first();
		await tooltip.waitFor({state: 'visible', timeout: 5000});
		assert.equal(await css(tooltip, 'backgroundColor'), mode === 'light' ? 'rgb(255, 255, 255)' : 'rgb(31, 31, 31)');
		await checkContrast(tooltip.locator('.badge-status'), 1);
	}
	await page.mouse.move(0, 0);
	console.log('Rich tooltip popover and badge contrast passed');

	await scheme('light');
	await go('/commande/index.php?mainmenu=commercial');
	await page.waitForFunction(() => window.Chart?.getChart('canvas_idgraphstatus'));
	const chart = () => page.evaluate(() => {
		const c = Chart.getChart('canvas_idgraphstatus');
		return {
			data: c.data.datasets[0].data,
			raw: c.data.datasets[0].borderColor,
			border: c.getDatasetMeta(0).data.map(a => a.options.borderColor),
			legend: c.legend.legendItems.map(item => item.strokeStyle)
		};
	});
	const original = await chart();
	assert.deepEqual(original.data.map(Number), [1, 1, 1, 1, 1]);
	assert.equal(original.border[0], '#d9d9d9');
	await scheme('dark');
	const dark = await chart();
	assert.equal(dark.border[0], '#3c89e8');
	assert.deepEqual(dark.legend, dark.border);
	assert.deepEqual(dark.raw, original.raw);
	await page.evaluate(() => {
		const makeChart = type => {
			const canvas = document.createElement('canvas');
			document.body.append(canvas);
			return new Chart(canvas, {
				type,
				data: {labels: ['Draft'], datasets: [{data: [1], backgroundColor: ['transparent'], borderColor: ['#abc123']}]},
				options: {animation: false, responsive: false}
			});
		};
		const pie = makeChart('pie');
		const bar = makeChart('bar');
		window.testCharts = {pie, bar};
		pie.data.datasets[0].data[0] = 2;
		pie.update('none');
	});
	const testBorders = () => page.evaluate(() => Object.values(window.testCharts).map(chart =>
		chart.getDatasetMeta(0).data[0].options.borderColor));
	assert.deepEqual(await testBorders(), ['#3c89e8', '#abc123']);
	await page.evaluate(() => {
		const c = Chart.getChart('canvas_idgraphstatus');
		const update = c.update;
		window.testUpdates = 0;
		c.update = function (...args) { window.testUpdates++; return update.apply(this, args); };
		for (let i = 0; i < 10; i++) document.body.appendChild(document.createTextNode(' '));
	});
	await page.waitForTimeout(300);
	assert.equal(await page.evaluate(() => window.testUpdates), 0);
	await scheme('light');
	assert.deepEqual(await chart(), original);
	assert.deepEqual(await testBorders(), ['#abc123', '#abc123']);
	console.log('Chart arcs, legend, source data and redraw checks passed');

	await go(draft);
	const frame = page.locator('iframe.cke_wysiwyg_frame').first();
	await frame.waitFor();
	await frame.evaluate(el => {
		el.contentDocument.body.insertAdjacentHTML('beforeend',
			'<table><tr><td id="amount" style="background:white;color:black">1280</td></tr></table>');
	});
	for (const mode of ['dark', 'light']) {
		await scheme(mode);
		await page.waitForFunction(dark => {
			const doc = document.querySelector('iframe.cke_wysiwyg_frame').contentDocument;
			return doc.querySelectorAll('link[href*="dark-contents.css"]').length === Number(dark) &&
				getComputedStyle(doc.body).backgroundColor === (dark ? 'rgb(20, 20, 20)' : 'rgb(255, 255, 255)');
		}, mode === 'dark');
		assert.equal(await frame.evaluate(el => getComputedStyle(el.contentDocument.getElementById('amount')).color), 'rgb(0, 0, 0)');
	}
	await scheme('dark');
	await page.evaluate(() => {
		const editor = Object.values(CKEDITOR.instances)[0];
		// Run the host's content filter once before comparing the round trip.
		return new Promise(resolve => editor.setData(editor.getData(), {callback: () => resolve()}));
	});
	await page.evaluate(() => {
		const editor = Object.values(CKEDITOR.instances)[0];
		window.testContent = editor.getData();
		editor.execCommand('source');
	});
	await page.waitForFunction(() => Object.values(CKEDITOR.instances)[0].mode === 'source');
	await page.evaluate(() => Object.values(CKEDITOR.instances)[0].execCommand('source'));
	await page.waitForFunction(() => Object.values(CKEDITOR.instances)[0].mode === 'wysiwyg' &&
		document.querySelector('iframe.cke_wysiwyg_frame')?.contentDocument.querySelectorAll('link[href*="dark-contents.css"]').length === 1);
	assert.ok(await page.evaluate(() => Object.values(CKEDITOR.instances)[0].getData() === window.testContent));
	await checkContrast(page.frameLocator('iframe.cke_wysiwyg_frame').first().locator('td').filter({hasText: '1280'}), 1);
	await scheme('light');
	// Wait for the editor itself, independently of other admin page resources.
	await go('/admin/ihm.php?mode=css', 1, 'domcontentloaded');
	await page.waitForFunction(() => document.querySelector('.ace_editor.ace-chrome')?.env?.editor);
	const ace = page.locator('.ace_editor').first();
	await ace.evaluate(el => el.env.editor.setValue('.order-total { color: #0958d9; }', -1));
	await scheme('dark');
	await page.locator('.ace_editor.ace-one-dark').first().waitFor({state: 'attached'});
	await page.waitForFunction(() => document.querySelector('.ace_editor .ace_text-layer')?.textContent.includes('order-total'));
	// A loaded theme can still paint an opaque cursor layer over all code.
	for (const layer of ['.ace_cursor-layer', '.ace_marker-layer', '.ace_text-layer']) {
		const fills = await ace.locator('.ace_content > ' + layer).evaluateAll(els =>
			els.map(el => getComputedStyle(el).backgroundColor));
		assert.ok(fills.length && fills.every(fill => fill === 'rgba(0, 0, 0, 0)'), 'Opaque or missing ACE layer ' + layer);
	}
	await scheme('light');
	await page.locator('.ace_editor.ace-chrome').first().waitFor({state: 'attached'});
	assert.equal(await ace.evaluate(el => el.env.editor.getValue()), '.order-total { color: #0958d9; }');
	console.log('CKEditor and ACE theme round trips passed');

	// Dolibarr's menu breakpoint can fall below the mobile layout threshold.
	await page.setViewportSize({width: 1440, height: 900});
	await go('/compta/facture/list.php?mainmenu=billing&leftmenu=customers_bills_paid&search_status=2');
	const paidInvoices = page.locator('#id-left a[href*="customers_bills_paid"]').first();
	assert.equal(await paidInvoices.evaluate(link => link.offsetHeight), 32);
	for (const width of [767, 390]) {
		await page.setViewportSize({width, height: 900});
		assert.equal(await paidInvoices.evaluate(link => getComputedStyle(link).minHeight), '40px');
	}

	// Five orders at two per page give us first, middle and last page controls.
	for (const number of [0, 1, 2]) {
		await page.setViewportSize({width: 1440, height: 900});
		await go('/commande/list.php?limit=2&page=' + number);
		const pager = page.locator('.table-fiche-title div.pagination > ul').first();
		await pager.locator('.paginationcombolimit .select2-selection').waitFor();
		assert.equal(await pager.locator('input.pageplusone').inputValue(), String(number + 1));
		for (const width of [1440, 390, 320]) {
			await page.setViewportSize({width, height: 900});
			const boxes = await pager.locator('.paginationcombolimit .select2-selection, input.pageplusone, .paginationlastpage a, .paginationpage a')
				.evaluateAll(controls => controls.map(control => {
					const {y, height} = control.getBoundingClientRect();
					return {center: y + height / 2, height};
				}));
			assert.equal(boxes.length, number === 1 ? 5 : 4);
			assert.ok(boxes.every(box => box.height === 32 && Math.abs(box.center - boxes[0].center) <= 0.5),
				'Pagination misaligned at ' + width + 'px ' + JSON.stringify(boxes));
			assert.equal(await page.evaluate(() => document.documentElement.scrollWidth), width);
		}
	}
	console.log('Pagination alignment passed on all three pages');

	for (const path of ['/product/list.php', '/societe/list.php', '/commande/list.php']) {
		await go(path);
		for (const width of [390, 320]) {
			await page.setViewportSize({width, height: 800});
			await page.waitForTimeout(300);
			const create = page.locator('.table-fiche-title .btnTitlePlus');
			assert.ok(await create.count());
			for (const link of await create.all()) {
				await link.click({trial: true});
				const box = await link.boundingBox();
				assert.ok(box.x >= 0 && box.x + box.width <= width, path + ' create button');
			}
			assert.equal(await page.evaluate(() => document.documentElement.scrollWidth), width, path);
			if (path.includes('commande')) {
				const batch = page.locator('#massaction').locator('..');
				assert.equal(await batch.isVisible(), false);
				await boxes.first().check();
				await batch.waitFor({state: 'visible', timeout: 3000});
				await page.locator('.div-table-responsive').first().evaluate(el => { el.scrollLeft = el.scrollWidth; });
				await page.waitForFunction(() => document.querySelector('.formic-selection-count')?.textContent.includes('1'));
				assert.equal(await page.evaluate(() => document.documentElement.scrollWidth), width);
				await boxes.first().uncheck();
				await batch.waitFor({state: 'hidden', timeout: 3000});
			}
		}
	}
	await page.setViewportSize({width: 1050, height: 1200});
	await page.emulateMedia({colorScheme: 'light', reducedMotion: 'reduce'});
	await go('/formic-preview.html');
	const gallery = page.locator('#gallery');
	const field = gallery.locator('input[aria-invalid]');
	assert.equal(await field.evaluate(el => getComputedStyle(el).transitionDuration), '0s');
	assert.notEqual(await field.evaluate(el => getComputedStyle(el).borderColor),
		await gallery.locator('input[readonly]').evaluate(el => getComputedStyle(el).borderColor));
	await page.mouse.move(1, 1);
	const snapshot = () => gallery.screenshot({animations: 'disabled', caret: 'hide'});
	const before = await snapshot();
	await scheme('dark');
	const darkGallery = await snapshot();
	assert.ok(await pixelDifference(page, before, darkGallery) > 0.5, 'Gallery must respond to a palette change');
	await scheme('light');
	const restored = await snapshot();
	if (process.env.FORMIC_SCREENSHOT_DIR) {
		const fs = require('node:fs');
		const dir = process.env.FORMIC_SCREENSHOT_DIR;
		fs.mkdirSync(dir, {recursive: true});
		fs.writeFileSync(dir + '/light.png', before);
		fs.writeFileSync(dir + '/dark.png', darkGallery);
		fs.writeFileSync(dir + '/restored.png', restored);
	}
	const difference = await pixelDifference(page, before, restored);
	assert.ok(difference < 0.0001, 'Light palette failed to restore, fraction of changed pixels ' + difference);
	console.log('Density, filters, action hierarchy, reduced motion and gallery snapshots passed');
	// A browser that blocks site storage must still be able to switch density.
	await page.addInitScript(() => {
		if (location.pathname.endsWith('/formic-preview.html')) Object.defineProperty(window, 'localStorage', {
			get() { throw new DOMException('Storage blocked', 'SecurityError'); }
		});
	});
	await go('/formic-preview.html');
	await density.click();
	assert.equal(await density.getAttribute('aria-pressed'), 'true');

	// Simulate ALLOW_THEME_JS=0 without modifying the host configuration.
	await page.route('**/theme/formic/formic.js*', route => route.fulfill({contentType: 'text/javascript', body: ''}));
	await page.setViewportSize({width: 320, height: 800});
	await go('/commande/list.php');
	assert.equal(await density.count(), 0);
	assert.ok(await extra.isVisible());
	assert.ok(await page.locator('#massaction').locator('..').isVisible());
	await boxes.first().check();
	assert.ok(await boxes.first().isChecked());
	assert.deepEqual(errors, []);
	console.log('Mobile toolbar and scrolling checks passed');
}

(async () => {
	const browser = await chromium.launch({executablePath: process.env.CHROMIUM_EXECUTABLE_PATH,
		args: ['--host-resolver-rules=MAP * ~NOTFOUND, EXCLUDE 127.0.0.1',
			'--proxy-server=http://127.0.0.1:1', '--proxy-bypass-list=127.0.0.1']});
	try {
		await test(browser);
	} finally {
		await browser.close();
	}
})().catch(error => { console.error(error); process.exitCode = 1; });
