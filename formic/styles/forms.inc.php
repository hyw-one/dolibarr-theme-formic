<?php
if (!defined('ISLOADEDBYSTEELSHEET')) {
	exit;
}
?>
body#mainbody input:not(.select2-search__field, .search_component_input, .inputsearch_dropdownselectedfields, [type="checkbox"], [type="radio"], [type="image"], [type="submit"], [type="button"], [type="hidden"]),
body#mainbody textarea,
body#mainbody select,
body#mainbody .select2-container--default .select2-selection--single,
body#mainbody .select2-container--default .select2-selection--multiple,
body.bodylogin input:not([type="checkbox"]):not([type="radio"]):not([type="image"]):not([type="submit"]):not([type="button"]) {
	background: var(--inputbackgroundcolor, var(--formic-surface)) !important;
	<?php if (getDolGlobalString('THEME_SHOW_BORDER_ON_INPUT', '1')) { ?>
	border: 1px solid var(--inputbordercolor, var(--formic-line)) !important;
	<?php } else { ?>
	border: none !important;
	border-bottom: 1px solid var(--inputbordercolor, var(--formic-line)) !important;
	<?php } ?>
	border-radius: var(--formic-radius) !important;
	box-shadow: none !important;
	color: var(--formic-text) !important;
	min-height: var(--formic-control-height);
	transition: border-color var(--formic-motion) ease, box-shadow var(--formic-motion) ease, background-color var(--formic-motion) ease;
}

body#mainbody .select2-container--default .select2-selection--multiple .select2-search__field {
	background: transparent !important;
	border: 0 !important;
	border-radius: 0 !important;
	box-shadow: none !important;
	min-height: 0;
}

body#mainbody .select2-container--default .select2-selection--single {
	align-items: center !important;
	display: flex !important;
}

body#mainbody .select2-container--default .select2-selection--single .select2-selection__arrow {
	height: 100% !important;
	top: 0 !important;
}

body#mainbody .select2-container--default .select2-selection--single .select2-selection__rendered {
	align-items: center !important;
	display: flex !important;
	flex: 1 1 auto !important;
	height: 100% !important;
	line-height: normal !important;
	min-width: 0 !important;
	padding-bottom: 0 !important;
	padding-top: 0 !important;
}

body#mainbody .select2-container--default .select2-selection--single .select2-selection__arrow b {
	background-color: var(--formic-icon-muted) !important;
	border: 0 !important;
	display: block !important;
	height: 14px !important;
	left: 50% !important;
	margin: 0 !important;
	position: absolute !important;
	top: 50% !important;
	transform: translate(-50%, -50%) !important;
	width: 14px !important;
	-webkit-mask: var(--formic-symbol-sort-down) center / contain no-repeat;
	mask: var(--formic-symbol-sort-down) center / contain no-repeat;
}

body#mainbody .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b,
body#mainbody .select2-container--default .select2-selection--single[aria-expanded="true"] .select2-selection__arrow b {
	-webkit-mask-image: var(--formic-symbol-sort-up) !important;
	mask-image: var(--formic-symbol-sort-up) !important;
}

body#mainbody input:focus:not(.noborderfocus):not(.inputsearch_dropdownselectedfields):not(.button):not(.buttonwebsite):not(.buttonreset):not(.select2-search__field):not(#top-bookmark-search-input):not(.search_component_input):not(.input-nobottom),
body#mainbody textarea:focus,
body#mainbody select:focus,
body#mainbody .select2-container--open [aria-expanded="false"].select2-selection--single,
body#mainbody .select2-container--focus span.selection span.select2-selection:not(.noborderfocus),
body.bodylogin input:focus {
	border-color: var(--formic-accent) !important;
	box-shadow: 0 0 0 3px var(--formic-focus-ring) !important;
	outline: none !important;
}

body#mainbody input:disabled,
body#mainbody textarea:disabled,
body#mainbody select:disabled,
body#mainbody .select2-container--default.select2-container--disabled .select2-selection--single,
body#mainbody .select2-container--default.select2-container--disabled .select2-selection--multiple {
	background: var(--inputbackgroundcolordisabled, var(--formic-neutral-bg)) !important;
	border-color: var(--formic-line-soft) !important;
	color: var(--inputcolordisabled, var(--formic-muted)) !important;
	cursor: not-allowed;
	opacity: 1;
}

body#mainbody :is(input, textarea)[readonly]:not(:disabled) {
	background: var(--formic-neutral-bg) !important;
	color: var(--formic-text) !important;
}

body#mainbody div.urllink {
	align-items: center;
	background: var(--formic-neutral-bg) !important;
	border: 1px solid var(--formic-line-soft) !important;
	border-radius: var(--formic-radius-sm) !important;
	box-shadow: none !important;
	color: var(--formic-text) !important;
	display: flex;
	gap: 8px;
	height: auto !important;
	min-height: 40px;
	opacity: 1 !important;
	padding: 4px 6px !important;
}

body#mainbody div.urllink a,
body#mainbody div.urllink :is(.fa, .fas, .far, .fab)[class*="fa-"] {
	color: var(--formic-accent) !important;
}

body#mainbody div.urllink input {
	flex: 1 1 auto;
	min-width: 0 !important;
	opacity: 1 !important;
}

body#mainbody .search-component-assistance {
	background: var(--formic-elevated) !important;
	border: 1px solid var(--formic-line) !important;
	border-radius: var(--formic-radius) !important;
	box-shadow: var(--formic-shadow-elevated) !important;
	box-sizing: border-box;
	color: var(--formic-text) !important;
	max-width: min(820px, calc(100vw - 32px));
	padding: 14px !important;
}

body#mainbody .search-component-assistance .assistance-title,
body#mainbody .search-component-assistance .assistance-errors {
	color: var(--formic-muted) !important;
}

body#mainbody .search-component-assistance .assistance-title .fa,
body#mainbody .search-component-assistance .assistance-title .fas,
body#mainbody .search-component-assistance .assistance-title [class*="fa-"] {
	color: var(--formic-icon-muted) !important;
}

body#mainbody .search-component-assistance .separator,
body#mainbody .search-component-assistance .end-separator {
	color: var(--formic-line) !important;
}

body#mainbody .divadvancedsearchfieldcomp {
	align-items: center;
	box-sizing: border-box !important;
	display: inline-flex !important;
	gap: 6px;
	max-width: 100% !important;
	min-width: 0 !important;
	overflow: visible !important;
}

body#mainbody .divadvancedsearchfieldcomp > .dropdownsearch-toggle {
	align-items: center;
	color: var(--formic-muted) !important;
	display: inline-flex !important;
	flex: 0 0 auto;
	justify-content: center;
	min-height: var(--formic-control-height);
	text-decoration: none !important;
}

body#mainbody .divadvancedsearchfieldcomp > .dropdownsearch-toggle:hover,
body#mainbody .divadvancedsearchfieldcomp > .dropdownsearch-toggle:focus {
	color: var(--formic-accent) !important;
	text-decoration: none !important;
}

body#mainbody .divadvancedsearchfieldcomp > .dropdownsearch-toggle .fa-filter {
	color: inherit !important;
	margin: 0 !important;
	opacity: 1 !important;
}

body#mainbody .divadvancedsearchfieldcompinput {
	align-items: center;
	background: var(--inputbackgroundcolor, var(--formic-surface)) !important;
	border: 1px solid var(--inputbordercolor, var(--formic-line)) !important;
	border-radius: var(--formic-radius) !important;
	box-shadow: none !important;
	box-sizing: border-box !important;
	color: var(--formic-text) !important;
	display: inline-flex !important;
	flex: 1 1 500px;
	flex-wrap: wrap;
	gap: 4px;
	max-width: 100% !important;
	min-height: var(--formic-control-height);
	min-width: min(500px, 100%) !important;
	padding: 3px 6px !important;
	vertical-align: middle;
}

body#mainbody .search_component_params {
	align-items: center;
	background: transparent !important;
	border: 0 !important;
	border-radius: var(--formic-radius) !important;
	box-shadow: none !important;
	box-sizing: border-box !important;
	color: var(--formic-text) !important;
	display: inline-flex !important;
	flex-flow: row wrap;
	gap: 4px;
	line-height: 1.3 !important;
	margin: 0 !important;
	max-width: 100% !important;
	min-height: 26px;
	min-width: 0 !important;
	padding: 0 !important;
	vertical-align: middle;
}

body#mainbody .search_component_params_text,
body#mainbody .search_component_params_text:focus,
body#mainbody .divadvancedsearchfieldcompinput input.search_component_input,
body#mainbody .divadvancedsearchfieldcompinput input.search_component_input:focus {
	background: transparent !important;
	border: 0 !important;
	border-radius: 0 !important;
	box-shadow: none !important;
	color: var(--formic-text) !important;
	height: auto !important;
	line-height: 1.35 !important;
	margin: 0 !important;
	min-height: 24px !important;
	min-width: 120px;
	outline: none !important;
	padding: 2px 3px !important;
	width: auto;
}

body#mainbody .divadvancedsearchfieldcompinput input.search_component_input::placeholder {
	color: var(--formic-muted) !important;
	opacity: 1;
}

body#mainbody .tagsearch {
	align-items: center;
	background: var(--formic-neutral-bg) !important;
	border: 1px solid var(--formic-line-soft) !important;
	border-radius: var(--formic-radius-full) !important;
	box-sizing: border-box !important;
	color: var(--formic-text) !important;
	display: inline-flex !important;
	gap: 4px;
	line-height: 1.25 !important;
	margin: 1px 0 !important;
	max-width: 100%;
	min-height: 24px;
	padding: 2px 8px 2px 6px !important;
	vertical-align: middle;
}

body#mainbody .tagsearch .tagsearchdelete,
body#mainbody .tagsearchdelete {
	align-items: center;
	color: var(--formic-muted) !important;
	cursor: pointer;
	display: inline-flex !important;
	font-weight: 700 !important;
	height: 18px !important;
	justify-content: center;
	line-height: 1 !important;
	margin: 0 !important;
	padding: 0 2px !important;
	text-decoration: none !important;
}

body#mainbody .tagsearch:hover .tagsearchdelete,
body#mainbody .tagsearchdelete:hover,
body#mainbody .tagsearchdelete:focus {
	color: var(--formic-accent) !important;
}

body#mainbody .a-filter,
body#mainbody .a-mesure {
	align-items: center;
	background: var(--formic-accent-soft) !important;
	border: 1px solid var(--formic-accent) !important;
	border-radius: var(--formic-radius-full) !important;
	box-shadow: none !important;
	box-sizing: border-box !important;
	color: var(--formic-accent-hover) !important;
	display: inline-flex !important;
	font-weight: 600 !important;
	gap: 6px;
	line-height: 1.2 !important;
	min-height: 32px;
	padding: 7px 10px !important;
	text-decoration: none !important;
	vertical-align: middle;
}

body#mainbody .a-filter-disabled,
body#mainbody .a-mesure-disabled {
	align-items: center;
	background: var(--formic-neutral-bg) !important;
	border: 1px solid var(--formic-line) !important;
	border-radius: var(--formic-radius-full) !important;
	box-shadow: none !important;
	box-sizing: border-box !important;
	color: var(--formic-muted) !important;
	display: inline-flex !important;
	line-height: 1.2 !important;
	min-height: 32px;
	opacity: 1 !important;
	padding: 7px 10px !important;
	vertical-align: middle;
}

body#mainbody .a-filter:before,
body#mainbody .a-mesure:before,
body#mainbody .a-filter-disabled:before,
body#mainbody .a-mesure-disabled:before {
	color: inherit !important;
	line-height: 1 !important;
	margin: 0 !important;
}

body#mainbody .select2-dropdown,
body#mainbody .select2-drop,
body#mainbody .ui-autocomplete,
body#mainbody .dropdown-content,
body#mainbody .dropdown-menu,
body#mainbody .ui-datepicker {
	background: var(--formic-elevated) !important;
	border: 1px solid var(--formic-line) !important;
	border-radius: var(--formic-radius) !important;
	box-shadow: var(--formic-shadow-menu) !important;
	color: var(--formic-text) !important;
	overflow: hidden;
}

body#mainbody .select2-results__option,
body#mainbody .ui-menu .ui-menu-item-wrapper,
body#mainbody .dropdown-item,
body#mainbody .dropdown-content a {
	color: var(--formic-text) !important;
}

body#mainbody .select2-dropdown .select2-results__option {
	background: var(--formic-elevated) !important;
}

body#mainbody .select2-container--default .select2-results__option--highlighted[aria-selected],
body#mainbody .select2-container--default .select2-results__option:hover,
body#mainbody .select2-dropdown .select2-results .select2-highlighted,
body#mainbody .select2-dropdown .select2-results__option:hover {
	background: var(--formic-neutral-hover-bg) !important;
	color: var(--formic-accent) !important;
}

body#mainbody .select2-container--default .select2-results__option--highlighted[aria-selected] span:not(.flag-sprite):not([class*="flag"]):not(.fi):not([class^="fi-"]):not([class*=" fi-"]):not(.prospect-back):not(.customer-back):not(.vendor-back):not(.user-back):not(.member-company-back):not(.member-individual-back):not(.nonature-back),
body#mainbody .select2-container--default .select2-results__option:hover span:not(.flag-sprite):not([class*="flag"]):not(.fi):not([class^="fi-"]):not([class*=" fi-"]):not(.prospect-back):not(.customer-back):not(.vendor-back):not(.user-back):not(.member-company-back):not(.member-individual-back):not(.nonature-back) {
	background: transparent !important;
	color: inherit !important;
}

body#mainbody .select2-results .select2-highlighted,
body#mainbody .ui-menu .ui-menu-item-wrapper.ui-state-active,
body#mainbody .ui-menu .ui-menu-item-wrapper:hover,
body#mainbody .ui-datepicker td a:hover {
	background: var(--formic-neutral-hover-bg) !important;
	color: var(--formic-accent) !important;
}

body#mainbody div#ui-datepicker-div .ui-datepicker-calendar td a.ui-state-default {
	background: transparent !important;
	border: 1px solid transparent !important;
	color: var(--formic-text) !important;
	font-weight: 400 !important;
}

body#mainbody div#ui-datepicker-div .ui-datepicker-calendar td a.ui-state-active,
body#mainbody div#ui-datepicker-div .ui-datepicker-calendar td.ui-datepicker-current-day a,
body#mainbody div#ui-datepicker-div .ui-datepicker-calendar td.ui-datepicker-current-day a.ui-state-hover {
	background: var(--formic-accent) !important;
	border-color: var(--formic-accent) !important;
	color: #fff !important;
	font-weight: 700 !important;
}

body#mainbody div#ui-datepicker-div .ui-datepicker-calendar td.ui-datepicker-today:not(.ui-datepicker-current-day) a {
	background: transparent !important;
	border-color: var(--formic-line) !important;
	color: var(--formic-text) !important;
	font-weight: 600 !important;
}

body#mainbody :is(input, textarea, select):not(:disabled, [readonly], [type="checkbox"], [type="radio"], .button, .select2-search__field):hover,
body#mainbody .select2-container--default:not(.select2-container--disabled) .select2-selection:hover {
	--inputbordercolor: var(--formic-accent);
}

body#mainbody :is(input, textarea, select):is([aria-invalid="true"], .error, :user-invalid),
body#mainbody select:is([aria-invalid="true"], .error, :user-invalid) + .select2 .select2-selection {
	--inputbordercolor: var(--formic-danger);
	--formic-accent: var(--formic-danger);
	--formic-focus-ring: var(--formic-danger-bg);
	border-color: var(--formic-danger) !important;
}

body#mainbody .select2-container--default .select2-selection--multiple .select2-selection__choice {
	border: 1px solid var(--formic-line-soft);
	border-radius: var(--formic-radius-sm);
	background: var(--formic-neutral-bg);
	color: var(--formic-text);
	line-height: 20px;
}
