<?php
if (!defined('ISLOADEDBYSTEELSHEET')) {
	exit;
}
?>
/* Shared TakePOS structure keeps POS aligned with Formic in both light and dark palettes. */
body.bodytakepos,
body.takepossplitphp,
body:not(#mainbody):has(.takepospay),
body:not(#mainbody):has(.calcbutton),
body:not(#mainbody):has(.postablelines) {
	background: var(--formic-bg) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos .container,
body.bodytakepos .row1,
body.bodytakepos .row1withhead,
body.bodytakepos .row2,
body.bodytakepos .row2withhead,
body.bodytakepos :is(.div1, .div2, .div3, .div4, .div5),
body.takepossplitphp :is(.splitsale, .rowsplit, .headersplit),
body:not(#mainbody):has(.takepospay) :is(.center, .div-table-responsive-no-min) {
	background: var(--formic-bg) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos .header,
body.bodytakepos .topnav {
	background: var(--formic-surface) !important;
	border-bottom: 1px solid var(--formic-line-soft) !important;
}

body.bodytakepos .topnav {
	align-items: center !important;
	box-sizing: border-box !important;
	display: flex !important;
	flex-wrap: nowrap !important;
	height: 64px !important;
	min-height: 64px;
	overflow-x: auto !important;
	overflow-y: hidden !important;
	white-space: nowrap;
}

body.bodytakepos .topnav-left,
body.bodytakepos .topnav-right {
	align-items: center !important;
	display: flex !important;
	flex-wrap: nowrap !important;
	float: none !important;
	height: 64px;
	min-width: 0;
}

body.bodytakepos .topnav-left {
	flex: 1 1 auto;
	overflow: hidden;
}

body.bodytakepos .topnav-right {
	flex: 0 0 auto;
	margin-left: auto;
}

body.bodytakepos .topnav .login_block_other.takepos {
	align-items: center !important;
	display: flex !important;
	gap: 10px;
	height: 64px;
	margin-top: 0 !important;
}

body.bodytakepos .topnav-left > .inline-block {
	align-items: center !important;
	display: flex !important;
	flex: 0 0 auto;
	flex-wrap: nowrap !important;
	gap: 10px;
	height: 64px;
	white-space: nowrap;
}

body.bodytakepos .topnav-left a,
body.bodytakepos .topnav-right a {
	align-items: center !important;
	display: flex !important;
	flex: 0 0 auto;
	float: none !important;
	justify-content: center !important;
}

body.bodytakepos .topnav-left a span:not(.hideonsmartphone) {
	align-items: center;
	display: inline-flex;
	white-space: nowrap;
}

body.bodytakepos .topnav a,
body.bodytakepos .topnav :is(.fa, .fas, .far, .fab)::before {
	color: var(--formic-text) !important;
}

body.bodytakepos .topnav-left a,
body.bodytakepos .topnav .login_block_other a {
	border: 1px solid transparent !important;
	border-radius: var(--formic-radius-sm) !important;
}

body.bodytakepos .topnav-left a:hover:not(.nohover),
body.bodytakepos .topnav .login_block_other a:hover:not(.nohover),
body.bodytakepos .topnav-left a:focus,
body.bodytakepos .topnav .login_block_other a:focus {
	background: var(--formic-neutral-hover-bg) !important;
	border-color: var(--formic-line-soft) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos .topnav-left a:active,
body.bodytakepos .topnav .login_block_other a:active {
	background: var(--formic-accent-soft) !important;
	border-color: var(--formic-accent) !important;
	color: var(--formic-accent-hover) !important;
}

:is(body#mainbody, body.bodytakepos) .login_block_user .dropdown-menu {
	background: var(--formic-elevated) !important;
	border: 1px solid var(--formic-line) !important;
	border-radius: var(--formic-radius) !important;
	box-shadow: var(--formic-shadow-menu) !important;
	box-sizing: border-box;
	color: var(--formic-text) !important;
	overflow: hidden;
}

:is(body#mainbody, body.bodytakepos) .login_block_user .dropdown-menu :is(.user-header, .user-body, .user-footer) {
	background: var(--formic-elevated) !important;
	color: var(--formic-text) !important;
}

:is(body#mainbody, body.bodytakepos) .login_block_user .dropdown-menu .user-header {
	border-bottom: 1px solid var(--formic-line-soft) !important;
	border-radius: calc(var(--formic-radius) - 1px) calc(var(--formic-radius) - 1px) 0 0 !important;
}

:is(body#mainbody, body.bodytakepos) .login_block_user .dropdown-menu .user-body {
	border-radius: 0 !important;
}

:is(body#mainbody, body.bodytakepos) .login_block_user .dropdown-menu .user-body :is(a, span, div, p, td, th, strong, b) {
	color: inherit !important;
}

:is(body#mainbody, body.bodytakepos) .login_block_user :is(#topmenulogincompanyinfo-btn, #topmenuloginmoreinfo-btn) {
	align-items: center;
	color: var(--formic-text) !important;
	cursor: pointer;
	display: flex;
	gap: 8px;
	line-height: 1.35;
	min-height: 30px;
	padding: 3px 0;
	width: 100%;
}

:is(body#mainbody, body.bodytakepos) .login_block_user #topmenulogincompanyinfo + br {
	display: none;
}

:is(body#mainbody, body.bodytakepos) .login_block_user #topmenuloginmoreinfo-btn {
	margin-top: 2px;
}

:is(body#mainbody, body.bodytakepos) .login_block_user :is(#topmenulogincompanyinfo, #topmenuloginmoreinfo) {
	line-height: 1.5;
	margin: 4px 0 8px 24px;
}

:is(body#mainbody, body.bodytakepos) .login_block_user :is(#topmenulogincompanyinfo-btn, #topmenuloginmoreinfo-btn) > :is(.fa-caret-right, .fa-caret-down) {
	color: var(--formic-icon-muted) !important;
	flex: 0 0 auto;
	font-size: 0.86em;
	height: 1em;
	line-height: 1;
	width: 1em;
}

:is(body#mainbody, body.bodytakepos) .login_block_user :is(#topmenulogincompanyinfo-btn, #topmenuloginmoreinfo-btn) > :is(.fa-caret-right, .fa-caret-down)::before {
	background-color: currentColor !important;
	color: inherit !important;
	content: "" !important;
	display: inline-block;
	height: 1em;
	vertical-align: -0.12em;
	width: 1em;
}

:is(body#mainbody, body.bodytakepos) .login_block_user :is(#topmenulogincompanyinfo-btn, #topmenuloginmoreinfo-btn) > .fa-caret-right::before {
	-webkit-mask: var(--formic-symbol-chevron-right) center / contain no-repeat;
	mask: var(--formic-symbol-chevron-right) center / contain no-repeat;
}

:is(body#mainbody, body.bodytakepos) .login_block_user :is(#topmenulogincompanyinfo-btn, #topmenuloginmoreinfo-btn) > .fa-caret-down::before {
	-webkit-mask: var(--formic-symbol-sort-down) center / contain no-repeat;
	mask: var(--formic-symbol-sort-down) center / contain no-repeat;
}

:is(body#mainbody, body.bodytakepos) .login_block_user :is(#topmenulogincompanyinfo-btn, #topmenuloginmoreinfo-btn):hover {
	color: var(--formic-accent-hover) !important;
}

:is(body#mainbody, body.bodytakepos) .login_block_user :is(#topmenulogincompanyinfo-btn, #topmenuloginmoreinfo-btn):hover > :is(.fa-caret-right, .fa-caret-down) {
	color: var(--formic-accent) !important;
}

:is(body#mainbody, body.bodytakepos) .login_block_user .dropdown-menu .user-footer {
	background: var(--formic-surface-alt) !important;
	border-top: 1px solid var(--formic-line-soft) !important;
	border-radius: 0 0 calc(var(--formic-radius) - 1px) calc(var(--formic-radius) - 1px) !important;
}

:is(body#mainbody, body.bodytakepos) .login_block_user .button-top-menu-dropdown {
	align-items: center !important;
	background: var(--formic-surface) !important;
	border: 1px solid var(--formic-line-soft) !important;
	border-radius: var(--formic-radius) !important;
	box-shadow: none !important;
	box-sizing: border-box !important;
	color: var(--formic-accent) !important;
	display: inline-flex !important;
	font-weight: 600 !important;
	gap: 7px;
	justify-content: center !important;
	min-height: var(--formic-control-height);
	padding: 7px 12px !important;
}

:is(body#mainbody, body.bodytakepos) .login_block_user .button-top-menu-dropdown:hover,
:is(body#mainbody, body.bodytakepos) .login_block_user .button-top-menu-dropdown:focus {
	background: var(--formic-accent-soft) !important;
	border-color: var(--formic-accent) !important;
	color: var(--formic-accent-hover) !important;
	outline: 0 !important;
}

:is(body#mainbody, body.bodytakepos) .login_block_user .button-top-menu-dropdown :is(.fa, .fas, .far, .fab) {
	background: transparent !important;
	color: inherit !important;
}

:is(body#mainbody, body.bodytakepos) .login_block_user .button-top-menu-dropdown :is(.fa, .fas, .far, .fab)::before {
	color: inherit !important;
}

body#mainbody .login_block_user .button-top-menu-dropdown :is(.fa-user, .fa-address-card)::before,
body.bodytakepos .login_block_user .button-top-menu-dropdown :is(.fa-user, .fa-address-card)::before {
	background-color: currentColor !important;
}

body.bodytakepos .login_block_user .button-top-menu-dropdown :is(.fa-user, .fa-address-card)::before {
	content: "" !important;
	display: inline-block !important;
	height: 14px !important;
	vertical-align: -0.12em;
	width: 14px !important;
}

body.bodytakepos .login_block_user .button-top-menu-dropdown .fa-user::before {
	-webkit-mask: var(--formic-symbol-user) center / contain no-repeat;
	mask: var(--formic-symbol-user) center / contain no-repeat;
}

body.bodytakepos .login_block_user .button-top-menu-dropdown .fa-address-card::before {
	-webkit-mask: var(--formic-symbol-address-book) center / contain no-repeat;
	mask: var(--formic-symbol-address-book) center / contain no-repeat;
}

body.bodytakepos .topnav input[type="text"],
body:not(#mainbody) input.takepospay,
body:not(#mainbody) textarea.takepospay,
body:not(#mainbody) select.takepospay {
	background: var(--formic-surface-alt) !important;
	border: 1px solid var(--formic-line) !important;
	border-radius: var(--formic-radius) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos .topnav input[type="text"] {
	box-sizing: border-box !important;
	float: none !important;
	font-size: 1.3em !important;
	height: 44px !important;
	line-height: 44px !important;
	margin: 0 10px 0 6px !important;
	max-width: 360px !important;
	min-width: 240px;
	padding: 0 14px !important;
}

/*
 * The unconditional min-width:240px above wins over core's own
 * max-width tiers (250/150/90px at 1024/767/- - see pos.css.php) since
 * CSS resolves a min/max conflict in min-width's favor. Below 767px
 * that forces the search box to stay >=240px wide regardless of
 * viewport, crowding out the terminal label and the icons next to it.
 * Same two-row split as the <=480px tier below (which wins over this
 * one at narrower widths, appearing later in the file), just with a
 * bit more breathing room since there's more width to spend here.
 */
@media only screen and (max-width: 767px) {
	body.bodytakepos .topnav {
		flex-wrap: wrap !important;
		gap: 0 !important;
		height: auto !important;
		min-height: 128px !important;
		overflow: visible !important;
		padding: 0 4px !important;
	}

	body.bodytakepos .header {
		height: auto !important;
		min-height: 128px !important;
	}

	body.bodytakepos .topnav-left {
		flex: 0 0 100% !important;
		gap: 4px !important;
		height: 64px !important;
		min-width: 0 !important;
		order: 1 !important;
		overflow-x: auto !important;
		overflow-y: hidden !important;
		width: 100% !important;
	}

	body.bodytakepos .topnav-right {
		flex: 0 0 100% !important;
		height: 64px !important;
		justify-content: flex-end !important;
		margin-left: 0 !important;
		min-width: 0 !important;
		order: 2 !important;
		width: 100% !important;
	}

	body.bodytakepos #customerandsales {
		flex: 0 0 auto !important;
		max-width: 200px !important;
		overflow: hidden !important;
	}

	body.bodytakepos #customer {
		box-sizing: border-box !important;
		max-width: 200px !important;
		min-width: 0 !important;
		overflow: hidden !important;
		text-overflow: ellipsis !important;
		white-space: nowrap !important;
	}

	body.bodytakepos #shoppingcart {
		flex: 0 0 auto !important;
		overflow: hidden !important;
	}

	body.bodytakepos #shoppingcart > a:first-child {
		max-width: 140px !important;
		overflow: hidden !important;
		text-overflow: ellipsis !important;
		white-space: nowrap !important;
	}

	body.bodytakepos .topnav input[type="text"] {
		flex: 1 1 auto !important;
		max-width: none !important;
		min-width: 0 !important;
		width: auto !important;
	}

	body.bodytakepos #topmenu-login-dropdown > .dropdown-menu {
		top: 128px !important;
	}
}

body.bodytakepos .topnav input[type="text"]:focus,
body:not(#mainbody) input.takepospay:focus,
body:not(#mainbody) textarea.takepospay:focus,
body:not(#mainbody) select.takepospay:focus {
	border-color: var(--formic-accent) !important;
	box-shadow: 0 0 0 3px var(--formic-focus-ring) !important;
	outline: 0 !important;
}

body.bodytakepos div.paymentbordline,
body:not(#mainbody) div.paymentbordline {
	background: var(--formic-elevated) !important;
	border: 1px solid var(--formic-line-soft) !important;
	color: var(--formic-text) !important;
}

body:not(#mainbody):has(.takepospay) div.paymentbordline.center {
	background: var(--formic-elevated) !important;
}

body.bodytakepos .colorwhite,
body:not(#mainbody) .colorwhite {
	color: var(--formic-text) !important;
}

body.bodytakepos .colorred,
body:not(#mainbody) .colorred {
	color: var(--formic-danger) !important;
}

body.bodytakepos .colorgreen,
body.bodytakepos .order td,
body:not(#mainbody) .colorgreen,
body:not(#mainbody) .order td {
	color: var(--formic-status-success-text) !important;
}

body.bodytakepos :is(div.wrapper, div.wrapper2, .tab-category),
body.takepossplitphp .headercontent {
	background: var(--formic-surface) !important;
	border-color: var(--formic-line-soft) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos :is(div.wrapper, div.wrapper2):not(.divempty):hover,
body.bodytakepos .tab-category:hover {
	background: var(--formic-elevated) !important;
	border-color: var(--formic-line) !important;
}

body.bodytakepos button,
body.bodytakepos input[type="button"],
body.bodytakepos input[type="submit"],
body:not(#mainbody) button.calcbutton,
body:not(#mainbody) button.calcbutton2,
body:not(#mainbody) button.calcbutton3,
body:not(#mainbody) input.button.takepospay,
body:not(#mainbody) button.item_value {
	border: 1px solid var(--formic-line-soft) !important;
	box-shadow: none !important;
	transition: background-color var(--formic-motion) ease, border-color var(--formic-motion) ease, color var(--formic-motion) ease, transform var(--formic-motion-fast) ease !important;
}

body.bodytakepos button :is(.fa, .fas, .far, .fab),
body.bodytakepos button :is(.fa, .fas, .far, .fab)::before,
body:not(#mainbody) button:is(.calcbutton, .calcbutton2, .calcbutton3, .actionbutton, .productbutton, .item_value) :is(.fa, .fas, .far, .fab),
body:not(#mainbody) button:is(.calcbutton, .calcbutton2, .calcbutton3, .actionbutton, .productbutton, .item_value) :is(.fa, .fas, .far, .fab)::before {
	background: transparent !important;
	color: inherit !important;
}

body.bodytakepos button.calcbutton,
body.bodytakepos button.calcbutton3,
body.bodytakepos button.actionbutton,
body.bodytakepos button.productbutton,
body.bodytakepos button.item_value,
body:not(#mainbody) button.calcbutton,
body:not(#mainbody) button.calcbutton3,
body:not(#mainbody) button.actionbutton,
body:not(#mainbody) button.productbutton,
body:not(#mainbody) button.item_value {
	background: var(--formic-surface) !important;
	border-color: var(--formic-line-soft) !important;
	color: var(--formic-text) !important;
}

/*
 * Core's own mobile layout (pos.css.php, max-width:767px) switches
 * .div1/.div2/.div3 to full-width stacked columns and unsets their
 * height/min-height, since the calculator no longer shares a fixed-
 * height row with the receipt/product panes. But .calcbutton/2/3 still
 * size themselves as height:calc(25% - 2px) of that now-auto-height
 * parent, which collapses them down to ~30px - too short to comfortably
 * tap. Give them an explicit floor in this same tier.
 */
@media only screen and (max-width: 767px) {
	body.bodytakepos :is(button.calcbutton, button.calcbutton2, button.calcbutton3) {
		min-height: 48px !important;
	}
}

body.bodytakepos button.calcbutton2,
body:not(#mainbody) button.calcbutton2 {
background: var(--butactionbg) !important;
border-color: var(--butactionbg) !important;
color: var(--textbutaction) !important;
}

body.bodytakepos button.calcbutton2.clicked,
body:not(#mainbody) button.calcbutton2.clicked {
background: var(--formic-action-hover) !important;
border-color: var(--formic-action-hover) !important;
color: var(--formic-action-hover-text) !important;
}

body.bodytakepos button.calcbutton.poscolorblue,
body.bodytakepos button.calcbutton3.poscolorblue,
body:not(#mainbody) button.calcbutton.poscolorblue,
body:not(#mainbody) button.calcbutton3.poscolorblue {
background: var(--butactionbg) !important;
border-color: var(--butactionbg) !important;
color: var(--textbutaction) !important;
}

body.bodytakepos button.calcbutton2.poscolordelete,
body.bodytakepos button.calcbutton3.poscolordelete,
body:not(#mainbody) button.calcbutton2.poscolordelete,
body:not(#mainbody) button.calcbutton3.poscolordelete {
	background: var(--formic-danger-bg) !important;
	border-color: var(--formic-toast-error-border) !important;
	color: var(--formic-danger) !important;
}

body.bodytakepos button:is(.calcbutton, .calcbutton2, .calcbutton3, .actionbutton, .productbutton, .block):active,
body.bodytakepos input:is([type="button"], [type="submit"]).takepospay:active,
body:not(#mainbody) button:is(.calcbutton, .calcbutton2, .calcbutton3, .actionbutton, .productbutton, .item_value):active,
body:not(#mainbody) input.button.takepospay:active {
	background: var(--formic-accent-soft) !important;
	border-color: var(--formic-accent) !important;
	color: var(--formic-accent-hover) !important;
	transform: translateY(1px);
}

body.bodytakepos button:is(.calcbutton, .calcbutton3, .actionbutton, .productbutton, .block):hover,
body.bodytakepos input:is([type="button"], [type="submit"]).takepospay:hover,
body:not(#mainbody) button:is(.calcbutton, .calcbutton3, .actionbutton, .productbutton, .item_value):hover,
body:not(#mainbody) input.button.takepospay:hover {
	background: var(--formic-elevated) !important;
	border-color: var(--formic-line) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos button.calcbutton2:hover,
body:not(#mainbody) button.calcbutton2:hover,
body.bodytakepos button.calcbutton.poscolorblue:hover,
body.bodytakepos button.calcbutton3.poscolorblue:hover,
body:not(#mainbody) button.calcbutton.poscolorblue:hover,
body:not(#mainbody) button.calcbutton3.poscolorblue:hover,
body.bodytakepos button.calcbutton.poscolorblue:active,
body.bodytakepos button.calcbutton3.poscolorblue:active,
body:not(#mainbody) button.calcbutton.poscolorblue:active,
body:not(#mainbody) button.calcbutton3.poscolorblue:active {
	background: var(--formic-accent-hover) !important;
	border-color: var(--formic-accent-hover) !important;
	color: #ffffff !important;
}

body.bodytakepos button.calcbutton2.poscolordelete:hover,
body.bodytakepos button.calcbutton3.poscolordelete:hover,
body:not(#mainbody) button.calcbutton2.poscolordelete:hover,
body:not(#mainbody) button.calcbutton3.poscolordelete:hover,
body.bodytakepos button.calcbutton2.poscolordelete:active,
body.bodytakepos button.calcbutton3.poscolordelete:active,
body:not(#mainbody) button.calcbutton2.poscolordelete:active,
body:not(#mainbody) button.calcbutton3.poscolordelete:active {
	background: var(--formic-danger-hover-bg) !important;
	border-color: var(--formic-danger) !important;
	color: var(--formic-danger) !important;
}

body.bodytakepos button.item_value.selected,
body:not(#mainbody) button.item_value.selected {
	background: var(--formic-accent-soft) !important;
	border-color: var(--formic-accent) !important;
	color: var(--formic-accent-hover) !important;
	font-weight: 700;
}

<?php
if (getDolGlobalInt('THEME_DARKMODEENABLED')) {
	if (getDolGlobalInt('THEME_DARKMODEENABLED') != 2) {
		print "@media (prefers-color-scheme: dark) {";
	} else {
		print "@media not print {";
	}
?>
/* TakePOS loads its own stylesheet after the theme, so these rules keep the POS surface in the dark palette. */
body.bodytakepos,
body.takepossplitphp,
body:not(#mainbody):has(.takepospay),
body:not(#mainbody):has(.calcbutton),
body:not(#mainbody):has(.postablelines) {
	background: var(--formic-bg) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos .container,
body.bodytakepos .row1,
body.bodytakepos .row1withhead,
body.bodytakepos .row2,
body.bodytakepos .row2withhead,
body.bodytakepos :is(.div1, .div2, .div3, .div4, .div5),
body.takepossplitphp :is(.splitsale, .rowsplit, .headersplit),
body:not(#mainbody):has(.takepospay) :is(.center, .div-table-responsive-no-min) {
	background: var(--formic-bg) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos .header,
body.bodytakepos .topnav {
	background: var(--formic-surface) !important;
	border-bottom: 1px solid var(--formic-line-soft) !important;
}

body.bodytakepos .topnav {
	align-items: center !important;
	box-sizing: border-box !important;
	display: flex !important;
	flex-wrap: nowrap !important;
	height: 64px !important;
	min-height: 64px;
	overflow-x: auto !important;
	overflow-y: hidden !important;
	white-space: nowrap;
}

body.bodytakepos .topnav-left,
body.bodytakepos .topnav-right {
	align-items: center !important;
	display: flex !important;
	flex-wrap: nowrap !important;
	float: none !important;
	height: 64px;
	min-width: 0;
}

body.bodytakepos .topnav-left {
	flex: 1 1 auto;
	overflow: hidden;
}

body.bodytakepos .topnav-right {
	flex: 0 0 auto;
	margin-left: auto;
}

body.bodytakepos .topnav .login_block_other.takepos {
	align-items: center !important;
	display: flex !important;
	gap: 10px;
	height: 64px;
	margin-top: 0 !important;
}

body.bodytakepos .topnav-left > .inline-block {
	align-items: center !important;
	display: flex !important;
	flex: 0 0 auto;
	flex-wrap: nowrap !important;
	gap: 10px;
	height: 64px;
	white-space: nowrap;
}

body.bodytakepos .topnav-left a,
body.bodytakepos .topnav-right a {
	align-items: center !important;
	display: flex !important;
	flex: 0 0 auto;
	float: none !important;
	justify-content: center !important;
}

body.bodytakepos .topnav-left a span:not(.hideonsmartphone) {
	align-items: center;
	display: inline-flex;
	white-space: nowrap;
}

body.bodytakepos .topnav a,
body.bodytakepos .topnav :is(.fa, .fas, .far, .fab)::before {
	color: var(--formic-text) !important;
}

body.bodytakepos .topnav-left a,
body.bodytakepos .topnav .login_block_other a {
	border: 1px solid transparent !important;
	border-radius: var(--formic-radius-sm) !important;
}

body.bodytakepos .topnav-left a:hover:not(.nohover),
body.bodytakepos .topnav .login_block_other a:hover:not(.nohover),
body.bodytakepos .topnav-left a:focus,
body.bodytakepos .topnav .login_block_other a:focus {
	background: var(--formic-neutral-hover-bg) !important;
	border-color: var(--formic-line-soft) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos .topnav-left a:active,
body.bodytakepos .topnav .login_block_other a:active {
	background: var(--formic-accent-soft) !important;
	border-color: var(--formic-accent) !important;
	color: var(--formic-accent-hover) !important;
}

body.bodytakepos .topnav input[type="text"],
body:not(#mainbody) input.takepospay,
body:not(#mainbody) textarea.takepospay,
body:not(#mainbody) select.takepospay {
	background: var(--formic-surface-alt) !important;
	border: 1px solid var(--formic-line) !important;
	border-radius: var(--formic-radius) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos .topnav input[type="text"] {
	box-sizing: border-box !important;
	float: none !important;
	font-size: 1.3em !important;
	height: 44px !important;
	line-height: 44px !important;
	margin: 0 10px 0 6px !important;
	max-width: 360px !important;
	min-width: 240px;
	padding: 0 14px !important;
}

/*
 * The unconditional min-width:240px above wins over core's own
 * max-width tiers (250/150/90px at 1024/767/- - see pos.css.php) since
 * CSS resolves a min/max conflict in min-width's favor. Below 767px
 * that forces the search box to stay >=240px wide regardless of
 * viewport, crowding out the terminal label and the icons next to it.
 * Same two-row split as the <=480px tier below (which wins over this
 * one at narrower widths, appearing later in the file), just with a
 * bit more breathing room since there's more width to spend here.
 */
@media only screen and (max-width: 767px) {
	body.bodytakepos .topnav {
		flex-wrap: wrap !important;
		gap: 0 !important;
		height: auto !important;
		min-height: 128px !important;
		overflow: visible !important;
		padding: 0 4px !important;
	}

	body.bodytakepos .header {
		height: auto !important;
		min-height: 128px !important;
	}

	body.bodytakepos .topnav-left {
		flex: 0 0 100% !important;
		gap: 4px !important;
		height: 64px !important;
		min-width: 0 !important;
		order: 1 !important;
		overflow-x: auto !important;
		overflow-y: hidden !important;
		width: 100% !important;
	}

	body.bodytakepos .topnav-right {
		flex: 0 0 100% !important;
		height: 64px !important;
		justify-content: flex-end !important;
		margin-left: 0 !important;
		min-width: 0 !important;
		order: 2 !important;
		width: 100% !important;
	}

	body.bodytakepos #customerandsales {
		flex: 0 0 auto !important;
		max-width: 200px !important;
		overflow: hidden !important;
	}

	body.bodytakepos #customer {
		box-sizing: border-box !important;
		max-width: 200px !important;
		min-width: 0 !important;
		overflow: hidden !important;
		text-overflow: ellipsis !important;
		white-space: nowrap !important;
	}

	body.bodytakepos #shoppingcart {
		flex: 0 0 auto !important;
		overflow: hidden !important;
	}

	body.bodytakepos #shoppingcart > a:first-child {
		max-width: 140px !important;
		overflow: hidden !important;
		text-overflow: ellipsis !important;
		white-space: nowrap !important;
	}

	body.bodytakepos .topnav input[type="text"] {
		flex: 1 1 auto !important;
		max-width: none !important;
		min-width: 0 !important;
		width: auto !important;
	}

	body.bodytakepos #topmenu-login-dropdown > .dropdown-menu {
		top: 128px !important;
	}
}

body.bodytakepos .topnav input[type="text"]:focus,
body:not(#mainbody) input.takepospay:focus,
body:not(#mainbody) textarea.takepospay:focus,
body:not(#mainbody) select.takepospay:focus {
	border-color: var(--formic-accent) !important;
	box-shadow: 0 0 0 3px var(--formic-focus-ring) !important;
	outline: 0 !important;
}

body.bodytakepos :is(div.wrapper, div.wrapper2, .tab-category),
body.takepossplitphp .headercontent {
	background: var(--formic-surface) !important;
	border-color: var(--formic-line-soft) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos :is(div.wrapper, div.wrapper2):not(.divempty):hover,
body.bodytakepos .tab-category:hover {
	background: var(--formic-elevated) !important;
	border-color: var(--formic-line) !important;
}

body.bodytakepos .catwatermark {
	background: var(--formic-elevated) !important;
	color: var(--formic-text) !important;
	opacity: 0.72 !important;
}

body.bodytakepos button,
body.bodytakepos input[type="button"],
body.bodytakepos input[type="submit"],
body:not(#mainbody) button.calcbutton,
body:not(#mainbody) button.calcbutton2,
body:not(#mainbody) button.calcbutton3,
body:not(#mainbody) input.button.takepospay,
body:not(#mainbody) button.item_value {
	border: 1px solid var(--formic-line-soft) !important;
	box-shadow: none !important;
	transition: background-color var(--formic-motion) ease, border-color var(--formic-motion) ease, color var(--formic-motion) ease, transform var(--formic-motion-fast) ease !important;
}

body.bodytakepos button :is(.fa, .fas, .far, .fab),
body.bodytakepos button :is(.fa, .fas, .far, .fab)::before,
body:not(#mainbody) button:is(.calcbutton, .calcbutton2, .calcbutton3, .actionbutton, .productbutton, .item_value) :is(.fa, .fas, .far, .fab),
body:not(#mainbody) button:is(.calcbutton, .calcbutton2, .calcbutton3, .actionbutton, .productbutton, .item_value) :is(.fa, .fas, .far, .fab)::before {
	background: transparent !important;
	color: inherit !important;
}

body.bodytakepos button.calcbutton,
body.bodytakepos button.calcbutton3,
body:not(#mainbody) button.calcbutton,
body:not(#mainbody) button.calcbutton3 {
	background: var(--formic-elevated) !important;
	color: var(--formic-text) !important;
}

@media only screen and (max-width: 767px) {
	body.bodytakepos :is(button.calcbutton, button.calcbutton2, button.calcbutton3) {
		min-height: 48px !important;
	}
}

body.bodytakepos button.calcbutton2,
body:not(#mainbody) button.calcbutton2 {
	background: var(--formic-accent-soft) !important;
	border-color: color-mix(in srgb, var(--formic-accent) 32%, transparent) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos button.calcbutton2.clicked,
body:not(#mainbody) button.calcbutton2.clicked {
	background: var(--formic-accent) !important;
	border-color: var(--formic-accent-hover) !important;
	color: #ffffff !important;
}

body.bodytakepos button.actionbutton,
body:not(#mainbody) button.actionbutton {
	background: var(--formic-surface-alt) !important;
	border-color: var(--formic-line-soft) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos button.productbutton,
body:not(#mainbody) button.productbutton {
	background: var(--formic-surface-alt) !important;
	border-color: var(--formic-line-soft) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos button.calcbutton.poscolorblue,
body.bodytakepos button.calcbutton3.poscolorblue,
body:not(#mainbody) button.calcbutton.poscolorblue,
body:not(#mainbody) button.calcbutton3.poscolorblue {
	background: var(--formic-accent) !important;
	border-color: var(--formic-accent-hover) !important;
	color: #ffffff !important;
}

body.bodytakepos button.calcbutton2.poscolordelete,
body.bodytakepos button.calcbutton3.poscolordelete,
body:not(#mainbody) button.calcbutton2.poscolordelete,
body:not(#mainbody) button.calcbutton3.poscolordelete {
	background: color-mix(in srgb, var(--formic-danger) 18%, transparent) !important;
	border-color: color-mix(in srgb, var(--formic-danger) 36%, transparent) !important;
	color: var(--formic-danger) !important;
}

body.bodytakepos button:is(.calcbutton, .calcbutton2, .calcbutton3, .actionbutton, .productbutton, .block):active,
body.bodytakepos input:is([type="button"], [type="submit"]).takepospay:active,
body:not(#mainbody) button:is(.calcbutton, .calcbutton2, .calcbutton3, .actionbutton, .productbutton, .item_value):active,
body:not(#mainbody) input.button.takepospay:active {
	background: var(--formic-accent-soft) !important;
	border-color: var(--formic-accent-hover) !important;
	color: var(--formic-accent-hover) !important;
	transform: translateY(1px);
}

body.bodytakepos button.calcbutton:hover,
body.bodytakepos button.calcbutton3:hover,
body:not(#mainbody) button.calcbutton:hover,
body:not(#mainbody) button.calcbutton3:hover {
	background: var(--formic-surface-alt) !important;
	border-color: var(--formic-line) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos button.calcbutton2:hover,
body:not(#mainbody) button.calcbutton2:hover {
	background: var(--formic-accent-soft-hover) !important;
	border-color: color-mix(in srgb, var(--formic-accent) 58%, transparent) !important;
	color: #ffffff !important;
}

body.bodytakepos button.actionbutton:hover,
body:not(#mainbody) button.actionbutton:hover {
	background: var(--formic-neutral-hover-bg) !important;
	border-color: var(--formic-line) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos button.productbutton:hover,
body:not(#mainbody) button.productbutton:hover {
	background: var(--formic-neutral-hover-bg) !important;
	border-color: var(--formic-line) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos button.block:hover,
body.bodytakepos input:is([type="button"], [type="submit"]).takepospay:hover,
body:not(#mainbody) button.item_value:hover,
body:not(#mainbody) input.button.takepospay:hover {
	background: var(--formic-surface-alt) !important;
	border-color: var(--formic-line) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos button.calcbutton.poscolorblue:hover,
body.bodytakepos button.calcbutton3.poscolorblue:hover,
body:not(#mainbody) button.calcbutton.poscolorblue:hover,
body:not(#mainbody) button.calcbutton3.poscolorblue:hover,
body.bodytakepos button.calcbutton.poscolorblue:active,
body.bodytakepos button.calcbutton3.poscolorblue:active,
body:not(#mainbody) button.calcbutton.poscolorblue:active,
body:not(#mainbody) button.calcbutton3.poscolorblue:active {
	background: var(--formic-action) !important;
	border-color: var(--formic-action) !important;
	color: #ffffff !important;
}

body.bodytakepos button.calcbutton2.poscolordelete:hover,
body.bodytakepos button.calcbutton3.poscolordelete:hover,
body:not(#mainbody) button.calcbutton2.poscolordelete:hover,
body:not(#mainbody) button.calcbutton3.poscolordelete:hover,
body.bodytakepos button.calcbutton2.poscolordelete:active,
body.bodytakepos button.calcbutton3.poscolordelete:active,
body:not(#mainbody) button.calcbutton2.poscolordelete:active,
body:not(#mainbody) button.calcbutton3.poscolordelete:active {
	background: color-mix(in srgb, var(--formic-danger) 26%, transparent) !important;
	border-color: color-mix(in srgb, var(--formic-danger) 52%, transparent) !important;
	color: color-mix(in srgb, var(--formic-danger) 80%, white) !important;
}

body.bodytakepos button.item_value,
body:not(#mainbody) button.item_value {
	background: var(--formic-elevated) !important;
	color: var(--formic-text) !important;
}

body.bodytakepos button.item_value.selected,
body:not(#mainbody) button.item_value.selected {
	background: var(--formic-accent-soft) !important;
	border-color: var(--formic-accent) !important;
	color: var(--formic-accent-hover) !important;
	font-weight: 700;
}

body.bodytakepos div.paymentbordline,
body:not(#mainbody) div.paymentbordline {
	background: var(--formic-elevated) !important;
	border: 1px solid var(--formic-line-soft) !important;
	color: var(--formic-text) !important;
}

body:not(#mainbody):has(.takepospay) div.paymentbordline.center {
	background: var(--formic-elevated) !important;
}

body.bodytakepos .colorwhite,
body:not(#mainbody) .colorwhite {
	color: var(--formic-text) !important;
}

body.bodytakepos .colorred,
body:not(#mainbody) .colorred {
	color: var(--formic-danger) !important;
}

body.bodytakepos .colorgreen,
body.bodytakepos .order td,
body:not(#mainbody) .colorgreen,
body:not(#mainbody) .order td {
	color: var(--formic-status-success-text) !important;
}

/* Larger, more dramatic modal shadow in dark mode; everything else about
   .modal/.modal-content/.modal-header/.modal-body/.close/.block/colorbox
   lives in the always-on "TakePOS styling" block above (right before the
   "Formic Apple-inspired refresh layer" comment) so it applies in light
   mode too (it used to be defined only in this dark-only block, so light
   mode fell back to Dolibarr core's hardcoded navy header / khaki button /
   square corners - that was the actual bug). */
body.bodytakepos .modal-content {
	box-shadow: 0 24px 80px rgba(0, 0, 0, 0.45) !important;
}

/*
 * #cboxPrevious/#cboxNext/#cboxSlideshow/#cboxClose render a fixed dark
 * icon from an image sprite (takepos/css/images/controls.png), not a font
 * glyph, so `color` can't fix it. Once the surrounding chrome (above) goes
 * dark, that dark-on-dark icon disappears (this is the missing
 * bottom-right close button) - invert it so it reads as light-on-dark,
 * same technique already used for .cke_dialog_close_button.
 */
body.bodytakepos :is(#cboxPrevious, #cboxNext, #cboxSlideshow, #cboxClose) {
	/* Simple invert only - brightness/contrast on top of it was likely
	   over-amplifying the sprite icon's semi-transparent antialiased
	   edge pixels into a visible pale halo/box around the icon. */
	filter: invert(1);
}
<?php
	print "}\n";
}
?>
