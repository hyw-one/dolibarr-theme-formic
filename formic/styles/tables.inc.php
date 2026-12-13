<?php
if (!defined('ISLOADEDBYSTEELSHEET')) {
	exit;
}
?>
body#mainbody table.liste td,
body#mainbody table.noborder td,
body#mainbody table.border td,
body#mainbody table.tableforfield td,
body#mainbody table.tagtable td,
body#mainbody tr.oddeven td,
body#mainbody tr.pair td,
body#mainbody tr.impair td {
	border-color: var(--formic-line-soft) !important;
}

body#mainbody table.border:not(.liste) > tbody > tr > td {
	padding-bottom: 5px !important;
	padding-top: 5px !important;
}

body#mainbody table.border:not(.liste) {
	box-sizing: border-box !important;
	padding: 0 !important;
}

body#mainbody table.liste td.opacitylow,
body#mainbody table.noborder td.opacitylow,
body#mainbody table.border td.opacitylow,
body#mainbody table.tagtable td.opacitylow,
body#mainbody tr.oddeven td.opacitylow,
body#mainbody tr.pair td.opacitylow,
body#mainbody tr.impair td.opacitylow {
	opacity: 1 !important;
	color: var(--formic-muted) !important;
}

body#mainbody table.liste tr,
body#mainbody table.noborder tr,
body#mainbody table.border tr,
body#mainbody table.tableforfield tr,
body#mainbody table.tagtable tr,
body#mainbody tr.oddeven,
body#mainbody tr.pair,
body#mainbody tr.impair {
	border-color: var(--formic-line-soft) !important;
}

body#mainbody tr.oddeven,
body#mainbody tr.impair,
body#mainbody .tagtr.oddeven,
body#mainbody .tagtr.impair,
body#mainbody table.liste > tbody > tr:nth-child(even):not(.liste_titre):not(.nooddeven):not(.liste_total),
body#mainbody table.noborder > tbody > tr:nth-child(even):not(.liste_titre):not(.nooddeven):not(.liste_total) {
	background: var(--colorbacklineimpair2) !important;
	background-color: var(--colorbacklineimpair2) !important;
	color: var(--oddevencolor) !important;
}

body#mainbody tr.pair,
body#mainbody .tagtr.pair,
body#mainbody table.liste > tbody > tr:nth-child(odd):not(.liste_titre):not(.nooddeven):not(.liste_total),
body#mainbody table.noborder > tbody > tr:nth-child(odd):not(.liste_titre):not(.nooddeven):not(.liste_total) {
	background: var(--colorbacklinepair2) !important;
	background-color: var(--colorbacklinepair2) !important;
	color: var(--oddevencolor) !important;
}

body#mainbody tr.oddeven > td:not(.liste_titre),
body#mainbody tr.pair > td:not(.liste_titre),
body#mainbody tr.impair > td:not(.liste_titre),
body#mainbody .tagtr.oddeven > .tagtd:not(.liste_titre),
body#mainbody .tagtr.pair > .tagtd:not(.liste_titre),
body#mainbody .tagtr.impair > .tagtd:not(.liste_titre),
body#mainbody table.liste > tbody > tr:not(.liste_titre):not(.nooddeven):not(.liste_total) > td:not(.liste_titre),
body#mainbody table.noborder > tbody > tr:not(.liste_titre):not(.nooddeven):not(.liste_total) > td:not(.liste_titre) {
	background: inherit !important;
	background-color: inherit !important;
}

body#mainbody:not(.bodyforlist):not(.bodytakepos):not(.bodylogin) #id-right .fiche :is(.div-table-responsive, .div-table-responsive-no-min):has(> :is(table.liste.noborder, table.tagtable.liste.noborder, table.noborder.centpercent:not(.noshadow):not(.nomarginbottom):not(.cal_month):not(.cal_pannel), table.noborder.allwidth:not(.noshadow):not(.nomarginbottom), .tagtable.tableforcontact)) {
	-webkit-overflow-scrolling: touch;
	border-radius: var(--formic-table-radius) !important;
	box-sizing: border-box !important;
	max-width: 100% !important;
	min-width: 0 !important;
	overflow-x: auto !important;
	overflow-y: hidden;
	width: 100% !important;
}

body#mainbody:not(.bodyforlist):not(.bodytakepos):not(.bodylogin) #id-right .fiche :is(.div-table-responsive, .div-table-responsive-no-min) > :is(table.liste.noborder, table.tagtable.liste.noborder, table.noborder.centpercent:not(.noshadow):not(.nomarginbottom):not(.cal_month):not(.cal_pannel), table.noborder.allwidth:not(.noshadow):not(.nomarginbottom), .tagtable.tableforcontact) {
	margin-bottom: 16px !important;
	max-width: none !important;
	min-width: 100% !important;
}

body#mainbody :is(div.tagtable.tableforfield, div.table-border.tableforfield) {
	background: var(--formic-surface) !important;
	box-shadow: none !important;
	box-sizing: border-box !important;
	color: var(--formic-text) !important;
	padding: 1px 10px !important;
}

body#mainbody :is(div.tagtable.tableforfield, div.table-border.tableforfield) > .tagtr {
	background: var(--formic-surface) !important;
	border-color: var(--formic-line-soft) !important;
	color: var(--formic-text) !important;
}

body#mainbody :is(div.tagtable.tableforfield, div.table-border.tableforfield) > .tagtr > .tagtd {
	background: var(--formic-surface) !important;
	border-color: var(--formic-line-soft) !important;
	color: var(--formic-text) !important;
	padding: 5px 8px 5px 10px !important;
}

body#mainbody :is(.boxhalfleft, .boxhalfright, .fichehalfleft, .fichehalfright) > .box.divboxtable.boxdraggable:empty,
body#mainbody :is(.boxhalfleft, .boxhalfright, .fichehalfleft, .fichehalfright) > .box.divboxtable.boxdraggable[id="boxto_A"],
body#mainbody :is(.boxhalfleft, .boxhalfright, .fichehalfleft, .fichehalfright) > .box.divboxtable.boxdraggable[id="boxto_B"] {
	background: transparent !important;
	border-color: transparent !important;
	box-shadow: none !important;
}

@media screen and (max-width: 767px) {
	/* Keep the list controls in flow while the data table scrolls independently. */
	body#mainbody.bodyforlist #id-right table.table-fiche-title,
	body#mainbody.bodyforlist #id-right table.table-fiche-title > tbody {
		display: block;
		width: 100%;
	}

	body#mainbody.bodyforlist #id-right table.table-fiche-title tr.toptitle {
		align-items: center;
		display: flex;
		flex-wrap: wrap;
		height: auto;
		row-gap: var(--formic-space-sm);
	}

	body#mainbody.bodyforlist #id-right table.table-fiche-title tr.toptitle > td {
		box-sizing: border-box;
		max-width: 100%;
		min-width: 0;
	}

	body#mainbody.bodyforlist #id-right table.table-fiche-title .col-title {
		flex: 1 1 70%;
		overflow-wrap: anywhere;
	}

	body#mainbody.bodyforlist #id-right table.table-fiche-title :is(.col-center, .col-right) {
		flex: 1 1 auto;
		white-space: normal;
		height: auto !important;
	}

	body#mainbody.bodyforlist #id-right table.table-fiche-title .select2-container {
		max-width: 100% !important;
		min-width: 0 !important;
	}

	body#mainbody.bodyforlist #id-right table.table-fiche-title :is(.col-right, .pagination, .pagination ul, .pagination li) {
		float: none;
		height: auto !important;
		max-width: 100%;
	}

	body#mainbody.bodyforlist #id-right .divsearchfield {
		box-sizing: border-box;
		margin-inline: 0;
		max-width: 100%;
	}

	body#mainbody.bodyforlist #id-right .divsearchfield :is([class^="multiselectarray"], .select2-container, .select2-selection) {
		box-sizing: border-box;
		max-width: 100% !important;
		min-width: 0 !important;
	}

	body#mainbody.bodyforlist #id-right table.table-fiche-title :is(.pagination ul, .paginationafterarrows) {
		align-items: center;
		display: flex;
		flex-wrap: wrap;
		justify-content: flex-end;
	}
}

body#mainbody tr.oddeven:hover:not(.nohover) td,
body#mainbody tr.pair:hover:not(.nohover) td,
body#mainbody tr.impair:hover:not(.nohover) td {
	background: var(--colorbacklinepairhover) !important;
}

body#mainbody table.liste > tbody > tr.row-with-select:has(input.checkforselect[type="checkbox"]:checked) > td:not(.liste_titre),
body#mainbody tr.highlight td,
body#mainbody tr.rowselected td,
body#mainbody tr.selected td,
body#mainbody tr.oddeven.selected td {
	--formic-row-link: var(--formic-selected-link);
	background: var(--colorbacklinepairchecked) !important;
	box-shadow: inset 0 -2px var(--formic-accent) !important;
	border-color: var(--formic-accent) !important;
}

/* Limit density changes to list data. Embedded detail tables retain their own metrics. */
<?php $formicCompact = getDolGlobalString('THEME_FORMIC_DENSITY') === 'compact'; ?>
:root {
	--formic-density: <?php echo $formicCompact ? 'compact' : 'standard'; ?>;
	--formic-row-padding: <?php echo $formicCompact ? 'var(--formic-space-sm)' : 'var(--formic-space-md)'; ?>;
}

:root[data-formic-density="compact"] {
	--formic-row-padding: var(--formic-space-sm);
}

:root[data-formic-density="standard"] {
	--formic-row-padding: var(--formic-space-md);
}

body#mainbody.bodyforlist table.liste > tbody > tr:is(.oddeven, .pair, .impair, .row-with-select, .liste_total):not(.trkanban) > td {
	height: auto;
	padding: var(--formic-row-padding) var(--formic-space-sm);
	line-height: var(--formic-line-height);
}

body#mainbody.bodyforlist table.liste tr.liste_titre_filter > td:not(.actioncolumn) {
	padding-inline: var(--formic-space-sm);
}

body#mainbody.bodyforlist table.liste tr.liste_titre_filter input.hasDatepicker {
	margin-block: 2px;
}

body#mainbody :is(table.liste, table.noborder) th:is(.liste_titre, .liste_titre_sel) {
	padding: var(--formic-space-md) var(--formic-space-sm);
	font-weight: 600;
}

body#mainbody :is(table.liste, table.noborder) th.liste_titre a:not(.badge, .btnTitle) {
	color: var(--colortexttitle) !important;
	font-weight: 600;
}

body#mainbody :is(table.liste, table.noborder) th.liste_titre_sel a,
body#mainbody :is(table.liste, table.noborder) th.liste_titre a:is(:hover, :focus-visible):not(.badge, .btnTitle) {
	color: var(--formic-accent) !important;
}

body#mainbody :is(table.liste, table.noborder, table.border) :is(td.right, .amount, .amountneg, .amountpos) {
	font-variant-numeric: tabular-nums;
}

body#mainbody.bodyforlist table.liste > tbody > tr:last-child > td[colspan]:only-child > span.opacitymedium:only-child {
	display: block;
	text-align: center;
	padding-block: var(--formic-space-xxl);
	opacity: 1;
}

body#mainbody .formic-tools {
	display: inline-flex;
	margin-inline-start: var(--formic-space-sm);
	vertical-align: middle;
	gap: var(--formic-space-xs);
}

body#mainbody table.table-fiche-title .titre .formic-selection-count {
	font-size: var(--formic-font-caption);
	font-weight: 400;
	color: var(--formic-accent);
	white-space: nowrap;
}

body#mainbody button.formic-tool,
body#mainbody .pagination :is(a.paginationprevious, a.paginationnext) {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: var(--formic-control-height);
	height: var(--formic-control-height);
	padding: 0;
	background: var(--formic-surface);
	border: 1px solid var(--formic-line);
	border-radius: var(--formic-radius);
	color: var(--formic-muted);
	box-sizing: border-box;
	cursor: pointer;
	transition: background-color var(--formic-motion), border-color var(--formic-motion);
}

body#mainbody button.formic-tool:is(:hover, [aria-pressed="true"], [aria-expanded="false"]),
body#mainbody .pagination :is(a.paginationprevious, a.paginationnext):hover,
body#mainbody .pagination a.btnTitle.btnTitleSelected {
	color: var(--formic-accent) !important;
	border-color: var(--formic-accent) !important;
	background: var(--formic-accent-soft) !important;
}

/* Dolibarr renders the slash as a text node between list items. Center it
   with the controls instead of aligning each item's text baseline. */
body#mainbody div.pagination > ul:has(> li.pageplusone) {
	display: inline-flex;
	align-items: center;
	vertical-align: middle;
	gap: var(--formic-space-xs);
}

body#mainbody div.pagination > ul:has(> li.pageplusone) > li:is(.paginationcombolimit, .pageplusone, .paginationlastpage, .paginationpage) {
	display: inline-flex;
	align-items: center;
}

body#mainbody .pagination input.pageplusone,
body#mainbody .pagination .paginationlastpage > a {
	box-sizing: border-box;
	height: var(--formic-control-height);
	min-width: var(--formic-control-height);
	margin: 0;
	padding-block: 0;
	text-align: center;
	font-variant-numeric: tabular-nums;
}

body#mainbody .pagination .paginationlastpage > a {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	min-width: var(--formic-control-height-sm);
	padding-inline: var(--formic-space-xs);
}

body#mainbody .formic-density::before {
	content: "";
	width: var(--formic-icon-size);
	height: 12px;
	border-block: 2px solid currentColor;
	background: linear-gradient(currentColor, currentColor) center / 100% 2px no-repeat;
}

body#mainbody .formic-density[aria-pressed="true"]::before {
	height: 8px;
}

body#mainbody .formic-filters::before {
	content: "";
	width: var(--formic-icon-size);
	height: var(--formic-icon-size);
	background: currentColor;
	clip-path: polygon(0 10%,100% 10%,100% 22%,56% 60%,56% 90%,44% 100%,44% 60%,0 22%);
}

body#mainbody .liste_titre_bydiv.formic-collapsed {
	display: none !important;
}

@media screen and (max-width: 767px) {
	body#mainbody.bodyforlist #id-right table.table-fiche-title .formic-mass-idle,
	body#mainbody.bodyforlist #id-right table.table-fiche-title .col-center:has(> .formic-mass-idle:only-child) {
		display: none;
	}

	body#mainbody.bodyforlist #id-right table.table-fiche-title .col-title {
		display: flex;
		flex-wrap: wrap;
		align-items: center;
		justify-content: space-between;
		gap: var(--formic-space-xs);
	}

	body#mainbody.bodyforlist #id-right table.table-fiche-title .col-center {
		order: 1;
		flex-basis: 100%;
	}

	body#mainbody.bodyforlist #id-right table.table-fiche-title .pagination ul {
		gap: var(--formic-space-xs);
	}

	body#mainbody.bodyforlist #id-right table.table-fiche-title .paginationafterarrows {
		order: -1;
	}

	body#mainbody.bodyforlist #id-right table.table-fiche-title .pagination ul:has(> li.pageplusone) > .paginationafterarrows {
		flex-basis: 100%;
		margin-inline: 0;
	}

	body#mainbody.bodyforlist .div-table-responsive > table.liste tr > :first-child:has(input:is(.checkforselect, .checkallactions)) {
		position: sticky;
		inset-inline-start: 0;
		z-index: 1;
		background-color: inherit !important;
	}
}
