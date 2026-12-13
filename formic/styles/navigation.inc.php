<?php
if (!defined('ISLOADEDBYSTEELSHEET')) {
	exit;
}
?>
body#mainbody #id-top {
	background: var(--colorbackhmenu1) !important;
	border-bottom: 1px solid var(--formic-topbar-divider) !important;
	box-shadow: 0 1px 0 rgba(0, 0, 0, 0.02) !important;
}

body#mainbody #id-top li.tmenu,
body#mainbody #id-top li.tmenusel {
	background: transparent !important;
	background-image: none !important;
	border-radius: 0 !important;
	margin-left: 6px !important;
	min-width: max-content !important;
	width: auto !important;
}

body#mainbody #id-top li.tmenu div.tmenucenter,
body#mainbody #id-top li.tmenusel div.tmenucenter {
	border: 1px solid transparent !important;
	border-radius: var(--formic-radius-sm) !important;
	box-sizing: border-box !important;
	box-shadow: none !important;
	display: flex !important;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	max-width: none !important;
	min-height: 46px;
	min-width: 52px;
	overflow: visible !important;
	padding: 3px 8px !important;
	position: relative;
	transition: background-color var(--formic-motion) ease, border-color var(--formic-motion) ease, color var(--formic-motion) ease;
	width: max-content !important;
}

body#mainbody #id-top :is(li.tmenu, li.tmenusel) div.tmenucenter:has(> a.tmenulabel[href]) {
	cursor: pointer;
}

body#mainbody #id-top :is(li.tmenu, li.tmenusel) div.tmenucenter > a.tmenulabel[href] {
	align-items: flex-end;
	box-sizing: border-box !important;
	<?php if (!in_array(getDolGlobalInt('THEME_TOPMENU_DISABLE_IMAGE'), array(2, 3, 4), true)) { ?>
	display: flex !important;
	<?php } ?>
	justify-content: center;
	min-height: 18px;
	padding: 0 !important;
	position: relative;
	width: auto !important;
}

body#mainbody #id-top :is(li.tmenu, li.tmenusel) div.tmenucenter > a.tmenuimage {
	align-items: center;
	box-sizing: border-box !important;
	display: flex !important;
	height: 25px !important;
	justify-content: center;
	min-height: 25px;
	position: relative;
	width: 100% !important;
}

body#mainbody #id-top :is(li.tmenu, li.tmenusel) div.tmenucenter > a.tmenuimage > .topmenuimage {
	left: auto !important;
	margin-left: auto !important;
	margin-right: auto !important;
	position: static !important;
	right: auto !important;
	transform: none !important;
}

body#mainbody #id-top li.tmenu :is(a, span, div.mainmenu, .mainmenuaspan, .tmenuimage, .tmenulabel),
body#mainbody #id-top li.tmenusel :is(a, span, div.mainmenu, .mainmenuaspan, .tmenuimage, .tmenulabel),
body#mainbody #id-top li.tmenu:hover :is(a, span, div.mainmenu, .mainmenuaspan, .tmenuimage, .tmenulabel),
body#mainbody #id-top li.tmenusel:hover :is(a, span, div.mainmenu, .mainmenuaspan, .tmenuimage, .tmenulabel) {
	background: transparent !important;
	background-color: transparent !important;
	background-image: none !important;
	box-shadow: none !important;
}

body#mainbody #id-top li.tmenu:not(.nohover):hover div.tmenucenter {
	background: var(--formic-neutral-hover-bg) !important;
	border-color: var(--formic-line-soft) !important;
}

body#mainbody #id-top li.tmenusel div.tmenucenter {
	background: var(--formic-accent-soft) !important;
	border-color: transparent !important;
}

body#mainbody #id-top a.tmenuimage,
body#mainbody #id-top a.tmenulabel,
body#mainbody #id-top a.tmenulabel .mainmenuaspan {
	color: var(--colortextbackhmenu) !important;
	max-width: none !important;
	overflow: visible !important;
	text-overflow: clip !important;
	white-space: nowrap !important;
	width: auto !important;
}

body#mainbody #id-top li.tmenu:not(.nohover):hover a.tmenuimage,
body#mainbody #id-top li.tmenu:not(.nohover):hover a.tmenulabel {
	color: var(--colortextbackhmenu) !important;
}

body#mainbody #id-top li.tmenusel a.tmenuimage,
body#mainbody #id-top li.tmenusel a.tmenulabel,
body#mainbody #id-top li.tmenusel a.tmenulabel .mainmenuaspan {
	color: var(--formic-accent) !important;
}

body#mainbody #id-top a.tmenuimage :is(.fa, .fas, .far, .fab)[class*="fa-"]::before,
body#mainbody #id-top a.tmenuimage[class*="fa-"]::before {
	<?php if (!getDolGlobalString('THEME_MENU_COLORLOGO')) { ?>
	color: currentColor !important;
	<?php } ?>
	font-size: 22px !important;
	height: 22px !important;
	line-height: 22px !important;
	width: 22px !important;
}

body#mainbody #id-left,
body#mainbody #id-left .blockvmenu,
body#mainbody #id-left .blockvmenupair,
body#mainbody #id-left .blockvmenuimpair,
body#mainbody #id-left .blockvmenufirst,
body#mainbody #id-left .blockvmenulast {
	background: var(--colorbackvmenu1) !important;
	border-color: var(--formic-line-soft) !important;
}

@media only screen and (min-width: <?php echo $formicMenuExpandedMinWidth; ?>px) {
	body#mainbody:not(.bodylogin):not(.poslist) #id-container:has(#id-left) {
		min-height: calc(100vh - 51px);
		position: relative;
	}

	body#mainbody:not(.bodylogin):not(.poslist) #id-container:has(#id-left)::before {
		background: var(--colorbackvmenu1);
		border-<?php print $right; ?>: 0;
		bottom: 0;
		box-sizing: border-box;
		content: "";
		<?php print $left; ?>: 0;
		pointer-events: none;
		position: absolute;
		top: 0;
		width: <?php echo $leftmenuwidth + 20; ?>px;
		z-index: 0;
	}

	body#mainbody:not(.bodylogin) #id-left,
	body#mainbody:not(.bodylogin) #id-right {
		position: relative;
		z-index: 1;
	}

	body#mainbody:not(.bodylogin) #id-left {
		min-height: calc(100vh - 60px);
	}

	body#mainbody:not(.bodylogin) #id-left > .vmenu {
		min-height: calc(100vh - 80px);
	}

	body#mainbody:not(.bodyforlist):not(.bodytakepos):not(.bodylogin) #id-right .fiche :is(.boxhalfleft, .boxhalfright, .fichehalfleft, .fichehalfright) > .box.divboxtable.boxdraggable:has(> table.boxtable) {
		-webkit-overflow-scrolling: touch;
		box-sizing: border-box !important;
		max-width: 100% !important;
		overflow-x: auto !important;
	}

	body#mainbody:not(.bodyforlist):not(.bodytakepos):not(.bodylogin) #id-right .fiche :is(.boxhalfleft, .boxhalfright, .fichehalfleft, .fichehalfright) > .box.divboxtable.boxdraggable > table.boxtable {
		max-width: none !important;
		min-width: 100% !important;
	}
}

body#mainbody #id-left {
	--formic-menu-item-height: var(--formic-control-height-lg);
}

@media only screen and (min-width: <?php echo max(768, $formicMenuExpandedMinWidth); ?>px) and (pointer: fine) {
	body#mainbody #id-left {
		--formic-menu-item-height: var(--formic-control-height);
	}
}

body#mainbody #id-left .vmenu_titre,
body#mainbody #id-left .menu_titre {
	background: transparent !important;
	border-color: transparent !important;
	color: var(--formic-muted) !important;
	font-weight: 600;
	padding: 2px 0 !important;
}

body#mainbody #id-left :is(.menu_titre, .vmenu_titre):not(:has(> a.vmenu)) {
	align-items: center;
	border-radius: var(--formic-radius-sm) !important;
	box-sizing: border-box !important;
	color: var(--formic-text) !important;
	display: flex !important;
	gap: var(--formic-space-sm);
	line-height: 1.25 !important;
	margin: 4px 8px 0 !important;
	max-width: 100%;
	min-height: var(--formic-menu-item-height);
	padding: 4px 10px 4px 4px !important;
	width: calc(100% - 16px) !important;
}

body#mainbody #id-left :is(.menu_titre, .vmenu_titre):not(:has(> a.vmenu)) > :is(span.vmenu, span.vmenudisabled) {
	align-items: center;
	background: transparent !important;
	border: 0 !important;
	box-sizing: border-box !important;
	color: inherit !important;
	display: flex !important;
	gap: var(--formic-space-sm);
	line-height: 1.25 !important;
	margin: 0 !important;
	padding: 0 !important;
	width: auto !important;
}

body#mainbody #id-left :is(.menu_titre, .vmenu_titre):not(:has(> a.vmenu)) > :is(span.vmenu, span.vmenudisabled) :is(.paddingright, .paddingleft) {
	padding-left: 0 !important;
	padding-right: 0 !important;
}

body#mainbody #id-left :is(.menu_titre, .vmenu_titre):not(:has(> a.vmenu)) > span.vmenudisabled {
	color: var(--formic-muted) !important;
}

body#mainbody #id-left .menu_top {
	display: none !important;
}

body#mainbody #id-left .menu_contenu {
	line-height: 0 !important;
	padding: 1px 0 !important;
}

body#mainbody #id-left .menu_contenu > br {
	display: none !important;
}

body#mainbody #id-left .menu_contenu:not(:has(> a)) {
	background: transparent !important;
	border-color: transparent !important;
	box-sizing: border-box !important;
	color: var(--formic-muted) !important;
	font-size: 0.92em;
	font-weight: 600;
	line-height: 1.25 !important;
	margin: 6px 8px 2px !important;
	min-height: 24px;
	padding: 3px 10px !important;
	width: calc(100% - 16px) !important;
}

body#mainbody #id-left a.vmenu,
body#mainbody #id-left .menu_titre > a.vmenu,
body#mainbody #id-left .vmenu_titre > a.vmenu,
body#mainbody #id-left .menu_contenu > a {
	border-radius: var(--formic-radius-sm) !important;
	box-sizing: border-box !important;
	color: var(--formic-text) !important;
	display: flex !important;
	align-items: center;
	gap: var(--formic-space-sm);
	line-height: 1.25 !important;
	margin: 0 8px !important;
	max-width: 100%;
	min-height: var(--formic-menu-item-height);
	padding: 4px 10px !important;
	transition: background-color var(--formic-motion) ease, color var(--formic-motion) ease;
	width: calc(100% - 16px) !important;
}

body#mainbody #id-left :is(a[aria-current="page"], a.vsmenu.sel, .menu_contenu .vsmenusel) {
	background: var(--formic-accent-soft) !important;
	color: var(--formic-accent) !important;
	font-weight: 500;
}

body#mainbody #id-left :is(.menu_titre, .vmenu_titre) > a.vmenu {
	padding-left: 4px !important;
}

body#mainbody #id-left .menu_contenu > a[href*="search_status="],
body#mainbody #id-left .menu_contenu > a[href*="search_fk_statut="],
body#mainbody #id-left .menu_contenu > a[href*="status="],
body#mainbody #id-left .menu_contenu > a[href*="statut="]:not([href*="statut=-1%2C1"]),
body#mainbody #id-left .menu_contenu > a[href*="filter="],
body#mainbody #id-left .menu_contenu > a[href*="filtert="],
body#mainbody #id-left .menu_contenu > a[href*="list_det.php"],
body#mainbody #id-left .menu_contenu_societe_list > a[href*="type="],
body#mainbody #id-left .menu_contenu_societe_card > a[href*="type="],
body#mainbody #id-left .menu_contenu_contact_list > a[href*="type="],
body#mainbody #id-left .menu_contenu[class*="menu_contenu_accountancy_journal_"] > a {
	margin: 0 8px 0 24px !important;
	width: calc(100% - 32px) !important;
}

body#mainbody #id-left a.vmenu:hover,
body#mainbody #id-left .menu_titre:hover > a.vmenu,
body#mainbody #id-left .vmenu_titre:hover > a.vmenu,
body#mainbody #id-left .menu_contenu > a:hover,
body#mainbody #id-left .menu_contenu:hover > a,
body#mainbody #id-left .menu_contenu > a:focus {
	background: var(--formic-neutral-hover-bg) !important;
	color: var(--formic-accent) !important;
	text-decoration: none !important;
}

body#mainbody #id-left :is(.pictofixedwidth[class*="fa-"], .fa[class*="fa-"], .fas[class*="fa-"], .far[class*="fa-"], .fab[class*="fa-"])::before {
	font-size: var(--formic-icon-size) !important;
	line-height: 18px !important;
}
