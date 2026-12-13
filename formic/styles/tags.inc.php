<?php
if (!defined('ISLOADEDBYSTEELSHEET')) {
	exit;
}
?>
body#mainbody .badge,
body#mainbody .badge-status,
body#mainbody .badgeneutral,
body#mainbody span.badgeneutral {
	align-items: center;
	display: inline-flex;
	font-weight: 500 !important;
	gap: 4px;
	min-height: 18px;
	padding: 2px 7px !important;
	vertical-align: middle;
}

body#mainbody .badge {
	border-radius: var(--formic-radius-sm) !important;
}

/* Widget and module headings use the same plain badges for counts and more links. */
body#mainbody :is(.liste_titre, .box_titre) .badge:not(.nochangebackground, [class*="badge-"]) {
	background-color: var(--formic-heading-badge-bg);
	color: var(--formic-heading-badge-text);
}

body#mainbody .badge-status,
body#mainbody .badgeneutral,
body#mainbody span.badgeneutral {
	border-style: solid !important;
	border-width: 1px !important;
	border-radius: var(--formic-radius-sm) !important;
}

body#mainbody .badgeneutral,
body#mainbody span.badgeneutral {
	border-color: var(--formic-line-soft) !important;
}

body#mainbody .badge.badge-status:not(.badge-dot, :empty) {
	font-size: var(--formic-font-caption);
	line-height: 18px;
	padding: 0 7px !important;
}

body#mainbody .badge-dot.badge-status {
	border-radius: 50% !important;
	box-sizing: border-box !important;
	display: inline-block !important;
	height: 14px !important;
	min-height: 14px !important;
	min-width: 14px !important;
	padding: 0 !important;
	vertical-align: middle;
	width: 14px !important;
}

body#mainbody .badge-dot.badge-status0,
body#mainbody .badge-dot.badge-status5 {
	background: transparent !important;
	border: 2px dashed var(--formic-dot-color) !important;
}

body#mainbody .badge-dot.badge-status2,
body#mainbody .badge-dot.badge-status6 {
	background: var(--formic-dot-color) !important;
	border: 1px solid var(--formic-dot-color) !important;
}

body#mainbody .badge-dot.badge-status9 {
	background: linear-gradient(45deg, transparent 42%, var(--formic-dot-color) 42% 58%, transparent 58%) !important;
	border: 2px solid var(--formic-dot-color) !important;
}

body#mainbody .badge-dot.badge-status1,
body#mainbody .badge-dot.badge-status1b,
body#mainbody .badge-dot.badge-status3 {
	background: rgba(255, 211, 138, 0.32) !important;
	border: 1px solid rgba(255, 211, 138, 0.46) !important;
}

body#mainbody .badge-dot.badge-status4,
body#mainbody .badge-dot.badge-status4b,
body#mainbody .badge-dot.badge-status7,
body#mainbody .badge-dot.badge-status11 {
	background: rgba(48, 209, 88, 0.32) !important;
	border: 1px solid rgba(48, 209, 88, 0.48) !important;
}

body#mainbody .badge-dot.badge-status8,
body#mainbody .badge-dot.badge-status10 {
	background: rgba(255, 180, 180, 0.3) !important;
	border: 1px solid rgba(255, 180, 180, 0.44) !important;
}

body#mainbody .badge .fa,
body#mainbody .badge-status .fa,
body#mainbody .badgeneutral .fa {
	font-size: 12px !important;
	line-height: 12px !important;
	margin: 0 !important;
	vertical-align: -1px;
}

/* The same status codes have different meanings in other modules and linked tables. */
@supports (color: light-dark(white, black)) {
	:root {
		--formic-tag-neutral-bg: light-dark(#fafafa, #262626);
		--formic-tag-neutral-line: light-dark(#d9d9d9, #595959);
		--formic-tag-neutral-text: light-dark(#595959, #d9d9d9);
	}

	body.mod-order .badge-status1 {
		--order-fill: light-dark(#e6fffb, #112f2c);
		--order-line: light-dark(#87e8de, #206d64);
		--order-text: light-dark(#145a55, #5cdbd3);
	}

	body.mod-order .badge-status4 {
		--order-fill: light-dark(#e6f4ff, #112545);
		--order-line: light-dark(#91caff, #1554ad);
		--order-text: light-dark(#094cb1, #91caff);
	}

	body.mod-order .badge-status6 {
		--order-fill: light-dark(#f6ffed, #162312);
		--order-line: light-dark(#b7eb8f, #306317);
		--order-text: light-dark(#25651b, #95de64);
	}

	body#mainbody.mod-order:not([class*="colorblind-"]) :is(.page-list .row-with-select > td, .page-card .statusref) > .badge-status:is(.badge-status0, .badge-status1, .badge-status4, .badge-status6, .badge-status9):not(.badge-dot, :empty) {
		background: var(--order-fill, var(--formic-tag-neutral-bg)) !important;
		border-color: var(--order-line, var(--formic-tag-neutral-line)) !important;
		color: var(--order-text, var(--formic-tag-neutral-text)) !important;
	}
}

body#mainbody.mod-order :is(.page-list .row-with-select > td, .page-card .statusref) > .badge-status0 {
	border-style: dashed !important;
}
