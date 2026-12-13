<?php
if (!defined('ISLOADEDBYSTEELSHEET')) {
	exit;
}
?>
body#mainbody .butAction:not(.butActionDelete, .butActionRefused, .dropdown-content *):not(:disabled),
body#mainbody .butAction:not(.butActionDelete, .butActionRefused, .dropdown-content *):not(:disabled):link,
body#mainbody .butAction:not(.butActionDelete, .butActionRefused, .dropdown-content *):not(:disabled):visited,
body#mainbody .button:not(.buttonDelete, .button-cancel):not(.buttonRefused):not(.button-delete):not(.buttonpayment):not(.bordertransp):not(:disabled),
body#mainbody input[type="submit"]:not(.buttonDelete, .button-cancel):not(.buttonRefused):not(.buttonpayment):not(.bordertransp):not(:disabled),
body#mainbody input[type="button"]:not(.buttonDelete, .button-cancel):not(.buttonRefused):not(.buttonpayment):not(.bordertransp):not(:disabled) {
	appearance: none;
	background: var(--formic-button-fill, var(--butactionbg)) !important;
	border: 1px solid var(--formic-button-border, var(--butactionbg)) !important;
	border-radius: var(--formic-radius) !important;
	box-shadow: none !important;
	color: var(--formic-button-text, var(--textbutaction)) !important;
}

body#mainbody :is(.butAction, .button, input[type="submit"], input[type="button"]):hover {
	--formic-button-fill: var(--formic-action-hover);
	--formic-button-border: var(--formic-action-hover);
	--formic-button-text: var(--formic-action-hover-text);
	text-decoration: none;
}

/* Keep dropdown items on Dolibarr's menu styles. Only the trigger is a toolbar action. */
body#mainbody :is(.tabsAction, .tabsActionNoBottom) .butAction:not(.formic-primary, .dropdown-content *, .butActionDelete, .butActionRefused) {
	--formic-button-fill: var(--formic-surface);
	--formic-button-border: var(--formic-line);
	--formic-button-text: var(--formic-text);
}

body#mainbody :is(.tabsAction, .tabsActionNoBottom) .butAction:not(.formic-primary, .dropdown-content *, .butActionDelete, .butActionRefused):is(:hover, :focus-visible) {
	--formic-button-border: var(--formic-accent);
	--formic-button-text: var(--formic-accent);
}

body#mainbody :is(.tabsAction, .tabsActionNoBottom) .butAction[href*="action=clone"] {
	--formic-button-border: transparent;
	--formic-button-text: var(--formic-accent);
}

body#mainbody .button.button-cancel:not(:disabled) {
	background: var(--formic-surface) !important;
	border: 1px solid var(--formic-line) !important;
	color: var(--formic-text) !important;
}

body#mainbody .button.button-cancel:not(:disabled):is(:hover, :focus-visible) {
	background: var(--colorbacklinepairhover) !important;
	border-color: var(--formic-accent) !important;
}

body#mainbody .butActionDelete:not(.butActionRefused) {
	background: var(--formic-surface) !important;
	border: 1px solid var(--formic-danger) !important;
	border-radius: var(--formic-radius) !important;
	box-shadow: none !important;
	color: var(--formic-danger) !important;
}

body#mainbody .butActionDelete:not(.butActionRefused):is(:hover, :focus-visible) {
	background: var(--formic-danger-bg) !important;
	color: var(--formic-danger-hover) !important;
}

body#mainbody .butActionRefused,
body#mainbody .butActionRefused:link,
body#mainbody .butActionRefused:visited,
body#mainbody .butActionNewRefused {
	background: var(--formic-refused-bg) !important;
	background-image: none !important;
	border: 1px solid var(--formic-line-soft) !important;
	border-radius: var(--formic-radius) !important;
	box-shadow: none !important;
	color: var(--formic-muted) !important;
	cursor: not-allowed !important;
	opacity: 1 !important;
}

body#mainbody .butAction,
body#mainbody .butActionDelete,
body#mainbody .butActionRefused,
body#mainbody .butActionNewRefused,
body#mainbody .button,
body#mainbody .buttonDelete,
body#mainbody .buttonRefused,
body#mainbody input[type="submit"],
body#mainbody input[type="button"],
body#mainbody button.button {
	align-items: center !important;
	box-sizing: border-box !important;
	display: inline-flex !important;
	height: auto !important;
	justify-content: center !important;
	line-height: 1.15 !important;
	min-height: var(--formic-control-height) !important;
	padding: var(--formic-space-xs) var(--formic-space-lg) !important;
	font-weight: 500 !important;
	transition: background-color var(--formic-motion), border-color var(--formic-motion), color var(--formic-motion);
	vertical-align: middle !important;
	white-space: nowrap;
}

body#mainbody div:is(.tabsAction, .tabsActionNoBottom) {
	align-items: center;
	display: flex;
	flex-wrap: wrap;
	gap: var(--formic-space-sm);
	justify-content: flex-end;
	overflow: visible !important;
}

body#mainbody div:is(.tabsAction, .tabsActionNoBottom) > :is(.dropdown, .divButAction) {
	flex: 0 1 auto;
	max-width: 100%;
	min-width: 0;
}

body#mainbody div:is(.tabsAction, .tabsActionNoBottom) > :is(.butAction, .butActionRefused, .butActionDelete),
body#mainbody div:is(.tabsAction, .tabsActionNoBottom) > .divButAction > :is(.butAction, .butActionRefused, .butActionDelete),
body#mainbody div:is(.tabsAction, .tabsActionNoBottom) > .dropdown > .dropdown-toggle {
	max-width: 100%;
	margin: 0 !important;
	min-width: 0;
	overflow-wrap: anywhere;
}

@media only screen and (max-width: 767px) {
	body#mainbody div:is(.tabsAction, .tabsActionNoBottom) {
		justify-content: flex-start;
		width: 100%;
	}

	body#mainbody div:is(.tabsAction, .tabsActionNoBottom) > :is(.butAction, .butActionRefused, .butActionDelete, .divButAction, .dropdown) {
		flex: 1 1 10rem;
		white-space: normal !important;
	}

	body#mainbody div:is(.tabsAction, .tabsActionNoBottom) > .divButAction > :is(a, span),
	body#mainbody div:is(.tabsAction, .tabsActionNoBottom) > .dropdown > .dropdown-toggle {
		width: 100%;
		white-space: normal !important;
	}
}

body#mainbody .butAction:focus,
body#mainbody .butActionDelete:focus,
body#mainbody .butActionRefused:focus,
body#mainbody .button:focus,
body#mainbody button:focus {
	box-shadow: 0 0 0 3px var(--formic-focus-ring) !important;
	outline: none !important;
}
