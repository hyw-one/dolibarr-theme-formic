<?php
if (!defined('ISLOADEDBYSTEELSHEET')) {
	exit;
}
?>
body#mainbody .ui-dialog,
body#mainbody .ui-dialog-content,
body#mainbody .ui-dialog-titlebar,
body#mainbody .modal-content,
body#mainbody .ficheaddleft,
body#mainbody .ficheaddright {
	background: var(--formic-elevated) !important;
	border-color: var(--formic-line) !important;
	color: var(--formic-text) !important;
}

body#mainbody .ui-dialog,
body#mainbody .modal-content {
	border-radius: var(--formic-radius-lg) !important;
	box-shadow: var(--formic-shadow-elevated) !important;
	overflow: hidden;
}

body#mainbody .ui-widget-overlay,
body#mainbody .modal-backdrop {
	background: rgba(0, 0, 0, 0.45) !important;
}

body#mainbody .ui-tooltip,
body#mainbody .tooltip,
body#mainbody .tooltipster-base,
body#mainbody .tooltipster-box {
	background: rgba(0, 0, 0, 0.85) !important;
	border: none !important;
	border-radius: var(--formic-radius) !important;
	box-shadow: var(--formic-shadow-menu) !important;
	color: #fff !important;
}

/* Rich HTML tooltips (badges, links, object cards) behave as elevated popovers. */
body#mainbody div.ui-tooltip.mytooltip,
body#mainbody div.ui-tooltip.mytooltip-hover-tooltip {
	background: var(--formic-elevated) !important;
	border: 1px solid var(--formic-line) !important;
	border-radius: var(--formic-radius-lg) !important;
	box-shadow: var(--formic-shadow-elevated) !important;
	box-sizing: border-box !important;
	color: var(--formic-text) !important;
	filter: none !important;
	max-width: min(550px, calc(100vw - 32px)) !important;
	min-width: min(420px, calc(100vw - 32px)) !important;
	overflow-wrap: anywhere;
	padding: 12px 16px !important;
	white-space: normal !important;
	width: auto !important;
}

@media only screen and (max-width: 1180px) {
	body#mainbody div.ui-tooltip.mytooltip,
	body#mainbody div.ui-tooltip.mytooltip-hover-tooltip {
		max-width: min(440px, calc(100vw - 32px)) !important;
		min-width: min(320px, calc(100vw - 32px)) !important;
	}
}

@media only screen and (max-width: 768px) {
	body#mainbody div.ui-tooltip.mytooltip,
	body#mainbody div.ui-tooltip.mytooltip-hover-tooltip {
		max-width: calc(100vw - 24px) !important;
		min-width: min(280px, calc(100vw - 24px)) !important;
		padding: 14px 16px !important;
	}
}

@media only screen and (max-width: 480px) {
	body#mainbody div.ui-tooltip.mytooltip,
	body#mainbody div.ui-tooltip.mytooltip-hover-tooltip {
		max-width: calc(100vw - 20px) !important;
		min-width: 0 !important;
		padding: 12px !important;
	}
}

body#mainbody .jnotify-container {
	overflow: visible !important;
}

body#mainbody .jnotify-container .jnotify-notification {
	transition: box-shadow var(--formic-motion-slow);
	border: 1px solid var(--formic-line) !important;
	border-radius: var(--formic-radius) !important;
	box-shadow: var(--formic-shadow-menu) !important;
	overflow: hidden;
}

body#mainbody .jnotify-background,
body#mainbody div.jnotify-background,
body#mainbody .jnotify-container .jnotify-background {
	background: transparent !important;
	border: 0 !important;
	box-shadow: none !important;
	pointer-events: none !important;
}

body#mainbody .jnotify-container .jnotify-notification .jnotify-message,
body#mainbody .jnotify-container .jnotify-close {
	color: var(--formic-text) !important;
}

body#mainbody .jnotify-container .jnotify-notification-ok {
	background: var(--formic-toast-success-bg) !important;
	border-color: var(--formic-toast-success-border) !important;
}

body#mainbody .jnotify-container .jnotify-notification-ok .jnotify-message {
	color: var(--formic-text) !important;
}

body#mainbody .jnotify-container .jnotify-notification-ok .jnotify-close {
	color: var(--formic-toast-success-text) !important;
}

body#mainbody .jnotify-container .jnotify-notification-warning {
	background: var(--formic-toast-warning-bg) !important;
	border-color: var(--formic-toast-warning-border) !important;
}

body#mainbody .jnotify-container .jnotify-notification-warning .jnotify-message {
	color: var(--formic-text) !important;
}

body#mainbody .jnotify-container .jnotify-notification-warning .jnotify-close {
	color: var(--formic-toast-warning-text) !important;
}

body#mainbody .jnotify-container .jnotify-notification-error {
	background: var(--formic-toast-error-bg) !important;
	border-color: var(--formic-toast-error-border) !important;
}

body#mainbody .jnotify-container .jnotify-notification-error .jnotify-message {
	color: var(--formic-text) !important;
}

body#mainbody .jnotify-container .jnotify-notification-error .jnotify-close {
	color: var(--formic-toast-error-text) !important;
}

body#mainbody .jnotify-container .jnotify-notification .jnotify-message :is(b, strong) {
	color: inherit !important;
}

body#mainbody .ui-dialog .ui-dialog-titlebar {
	padding: var(--formic-space-lg) var(--formic-space-xl) !important;
	border-bottom: 1px solid var(--formic-line-soft);
	font-size: var(--formic-font-heading);
	font-weight: 600;
}

body#mainbody .ui-dialog .ui-dialog-buttonpane {
	background: var(--formic-elevated);
	border-top: 1px solid var(--formic-line-soft);
	margin: 0;
	padding: var(--formic-space-md) var(--formic-space-xl);
}

body#mainbody .ui-dialog .ui-dialog-buttonset {
	display: flex;
	justify-content: flex-end;
	flex-wrap: wrap;
	gap: var(--formic-space-sm);
}

body#mainbody .ui-dialog .ui-dialog-buttonset button {
	border-radius: var(--formic-radius);
	min-height: var(--formic-control-height);
	margin: 0;
}

body#mainbody .jnotify-container .jnotify-message {
	line-height: var(--formic-line-height);
	overflow-wrap: anywhere;
	padding: var(--formic-space-md) var(--formic-space-lg);
}
