<?php
/* Copyright (C) 2024-2025	MDW						<mdeweerd@users.noreply.github.com>
 * Copyright (C) 2024       Frédéric France         <frederic.france@free.fr>
 */
if (!defined('ISLOADEDBYSTEELSHEET')) {
	die('Must be called by steelsheet');
}

// From theme_vars.inc, must be included by steelsheet
/**
 * @var string $badgePrimary
 * @var string $badgeSecondary
 * @var string $badgeSuccess
 * @var string $badgeDanger
 * @var string $badgeWarning
 * @var string $badgeInfo
 * @var string $badgeLight
 * @var string $badgeDark
 * @var string $colorblind_deuteranopes_badgeWarning
 */
'
@phan-var-force string $badgePrimary
@phan-var-force string $badgeSecondary
@phan-var-force string $badgeSuccess
@phan-var-force string $badgeDanger
@phan-var-force string $badgeWarning
@phan-var-force string $badgeInfo
@phan-var-force string $badgeLight
@phan-var-force string $badgeDark
@phan-var-force string $colorblind_deuteranopes_badgeWarning
';
?>

/* IDE Hack <style type="text/css"> */

/* Badge style is based on bootstrap framework */

.badge {
	display: inline-block;
	padding: .1em .35em;
	font-size: 80%;
	font-weight: 500;
	line-height: 1;
	text-align: center;
	white-space: nowrap;
	vertical-align: baseline;
	border-radius: var(--formic-radius-sm);
	transition: color var(--formic-motion) ease,background-color var(--formic-motion) ease,border-color var(--formic-motion) ease,box-shadow var(--formic-motion) ease;
	border-width: 1px;
	border-style: solid;
	border-color: rgba(255,255,255,0);
	box-sizing: border-box;
}

.badge-text {
	padding: 3px;
	padding-left: 5px;
	padding-right: 5px;
	border-radius: var(--formic-radius-sm);
}

.badge-status {
	font-size: 0.95em;
	padding: .19em .35em;			/* more than 0.19 generate a change into height of lines */
}
.tabBar .arearef .statusref .badge-status, .tabBar .arearefnobottom .statusref .badge-status {
	font-size: 1.1em;
	padding: .4em .4em .3em .4em;
}
/* Force values for small screen 767 */
@media only screen and (max-width: 767px)
{
	.tabBar .arearef .statusref .badge-status, .tabBar .arearefnobottom .statusref .badge-status {
		font-size: 0.95em;
		padding: .3em .2em;
	}
}

.tabs .badge {
	padding-right: .5em;
	padding-left: .5em;
	border-radius: var(--formic-radius-sm);
}

.badge-pill{
	/* Use the .badge-pill modifier class to make badges more rounded (with a larger border-radius and additional horizontal padding). */
	padding-right: .8em;
	padding-left: 0.8em;
	border-radius: var(--formic-radius-full);
}

.badge-dot {
	padding: 0;
	border-radius: 50%;
	padding: 0.45em;
	vertical-align: text-top;
}

a.badge:focus, a.badge:hover {
	text-decoration: none;
}

.liste_titre .badge:not(.nochangebackground) {
	background-color: <?php print $badgeSecondary; ?>;
	color: #fff;
}

span.badgeneutral {
	padding: 2px 7px 2px 7px;
	background-color: var(--formic-neutral-bg);
	color: var(--formic-muted);
	border-radius: var(--formic-radius-full);
	white-space: nowrap;
}


/* PRIMARY */
.badge-primary{
	color: <?php print $badgePrimary; ?> !important;
	background-color: var(--formic-accent-soft);
	border-color: <?php print colorHexToRgb($badgePrimary, 0.32); ?>;
}
a.badge-primary.focus, a.badge-primary:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem <?php print colorHexToRgb($badgePrimary, 0.5); ?>;
}
a.badge-primary:focus, a.badge-primary:hover {
	color: #fff !important;
	background-color: <?php print $badgePrimary; ?>;
}

/* SECONDARY */
.badge-secondary, .tabs .badge {
	color: <?php print $badgeSecondary; ?> !important;
	background-color: var(--formic-neutral-bg);
	border-color: <?php print colorHexToRgb($badgeSecondary, 0.28); ?>;
}
a.badge-secondary.focus, a.badge-secondary:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem <?php print colorHexToRgb($badgeSecondary, 0.5); ?>;
}
a.badge-secondary:focus, a.badge-secondary:hover {
	color: #fff !important;
	background-color: <?php print $badgeSecondary; ?>;
}

/* SUCCESS */
.badge-success {
	color: <?php print $badgeSuccess; ?> !important;
	background-color: var(--formic-toast-success-bg);
	border-color: var(--formic-toast-success-border);
}
a.badge-success.focus, a.badge-success:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem <?php print colorHexToRgb($badgeSuccess, 0.5); ?>;
}
a.badge-success:focus, a.badge-success:hover {
	color: #fff !important;
	background-color: <?php print $badgeSuccess; ?>;
}

/* DANGER */
.badge-danger {
	color: <?php print $badgeDanger; ?> !important;
	background-color: var(--formic-toast-error-bg);
	border-color: var(--formic-toast-error-border);
}
a.badge-danger.focus, a.badge-danger:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem <?php print colorHexToRgb($badgeDanger, 0.5); ?>;
}
a.badge-danger:focus, a.badge-danger:hover {
	color: #fff !important;
	background-color: <?php print $badgeDanger; ?>;
}

/* WARNING */
.badge-warning {
	color: <?php print $badgeWarning; ?> !important;
	background-color: var(--formic-toast-warning-bg);
	border-color: var(--formic-toast-warning-border);
}
a.badge-warning.focus, a.badge-warning:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem <?php print colorHexToRgb($badgeWarning, 0.5); ?>;
}
a.badge-warning:focus, a.badge-warning:hover {
	color: #212529 !important;
	background-color: <?php print $badgeWarning; ?>;
}

/* WARNING colorblind */
body[class*="colorblind-"] .badge-warning {
	  background-color: <?php print $colorblind_deuteranopes_badgeWarning; ?>;
	  border-color: transparent;
	  color: #212529 !important;
  }
body[class*="colorblind-"] a.badge-warning.focus,body[class^="colorblind-"] a.badge-warning:focus {
	box-shadow: 0 0 0 0.2rem <?php print colorHexToRgb($colorblind_deuteranopes_badgeWarning, 0.5); ?>;
}
body[class*="colorblind-"] a.badge-warning:focus, a.badge-warning:hover {
	background-color: <?php print colorDarker($colorblind_deuteranopes_badgeWarning, 10); ?>;
}

/* INFO */
.badge-info {
	color: <?php print $badgeInfo; ?> !important;
	background-color: var(--formic-accent-soft);
	border-color: <?php print colorHexToRgb($badgeInfo, 0.32); ?>;
}
a.badge-info.focus, a.badge-info:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem <?php print colorHexToRgb($badgeInfo, 0.5); ?>;
}
a.badge-info:focus, a.badge-info:hover {
	color: #fff !important;
	background-color: <?php print $badgeInfo; ?>;
}

/* LIGHT */
.badge-light {
	color: var(--formic-text) !important;
	background-color: <?php print $badgeLight; ?>;
}
a.badge-light.focus, a.badge-light:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem <?php print colorHexToRgb($badgeLight, 0.5); ?>;
}
a.badge-light:focus, a.badge-light:hover {
	color: var(--formic-text) !important;
	background-color: <?php print colorDarker($badgeLight, 10); ?>;
}

/* DARK */
.badge-dark {
	color: #fff !important;
	background-color: <?php print $badgeDark; ?>;
}
a.badge-dark.focus, a.badge-dark:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem <?php print colorHexToRgb($badgeDark, 0.5); ?>;
}
a.badge-dark:focus, a.badge-dark:hover {
	color: #fff !important;
	background-color: <?php print colorDarker($badgeDark, 10); ?>;
}


@media only screen and (max-width: 570px)
{
	span.badge.badge-status {
		overflow: hidden;
		max-width: 130px;
		text-overflow: ellipsis;
	}
}


/* STATUS BADGES */
<?php
for ($i = 0; $i <= 11; $i++) {
	/* Default Status */
	_createStatusBadgeCss((string) $i, '', "STATUS".$i);

	// create status for accessibility
	_createStatusBadgeCss((string) $i, 'colorblind_deuteranopes_', "COLORBLIND STATUS".$i, 'body[class*="colorblind-"] ');
}

_createStatusBadgeCss('1b', '', "STATUS1b");
_createStatusBadgeCss('4b', '', "STATUS4b");


/**
 * Create status badge
 *
 * @param string $statusName 			name of status ('1', '2', '4b', ...)
 * @param string $statusVarNamePrefix 	a prefix for var ${$statusVarNamePrefix.'badgeStatus'.$statusName}
 * @param string $commentLabel 			a comment label
 * @param string $cssPrefix 			a css prefix
 * @return void
 *
 * @phan-suppress PhanRedefineFunction
 */
function _createStatusBadgeCss($statusName, $statusVarNamePrefix = '', $commentLabel = '', $cssPrefix = '')
{
	global ${$statusVarNamePrefix.'badgeStatus'.$statusName}, ${$statusVarNamePrefix.'badgeStatus_textColor'.$statusName};

	if (!empty(${$statusVarNamePrefix.'badgeStatus'.$statusName})) {
		print "\n/* ".strtoupper($commentLabel)." - ".$statusName." */\n";

		$thisBadgeBackgroundColor = $thisBadgeBorderColor = ${$statusVarNamePrefix.'badgeStatus'.$statusName};

		$TBadgeBorderOnly = array('0', '1b', '3', '4b', '5', '7', '10');
		$thisBadgeTextColor = colorIsLight(${$statusVarNamePrefix.'badgeStatus'.$statusName}) ? '#212529' : '#ffffff';

		if (!empty(${$statusVarNamePrefix.'badgeStatus_textColor'.$statusName})) {
			$thisBadgeTextColor = ${$statusVarNamePrefix.'badgeStatus_textColor'.$statusName};
		}

		if (in_array((string) $statusName, $TBadgeBorderOnly)) {
			$thisBadgeTextColor = '#775600';
			$thisBadgeBackgroundColor = "hsl(0, 0%, 0%, 0)";
		}

		if (in_array((string) $statusName, array('4b', '7'))) {
			$thisBadgeTextColor = '#146a4c';
		}
		if (in_array((string) $statusName, array('0', '5', '9', '10'))) {
			$thisBadgeTextColor = '#555555';
		}
		if (in_array((string) $statusName, array('6'))) {
			$thisBadgeTextColor = '#444444';
		}

		if (!in_array((string) $statusName, $TBadgeBorderOnly) && preg_match('/^#[0-9a-f]{6}$/i', $thisBadgeBackgroundColor)) {
			$thisBadgeTextColor = formic_readable_text($thisBadgeBackgroundColor, $thisBadgeTextColor);
		}

		// Preserve glyph and color-vision palettes independently of the text tag.
		$glyphColor = $thisBadgeBackgroundColor;
		$tint = !$statusVarNamePrefix && preg_match('/^#[0-9a-f]{6}$/i', $thisBadgeBorderColor);
		if ($tint) {
			$thisBadgeBackgroundColor = colorHexToRgb($thisBadgeBorderColor, 0.10);
			$thisBadgeTextColor = formic_readable_text('#eeeeee', $thisBadgeTextColor);
		}

		// badge-statusX
		print $cssPrefix.".badge-status".$statusName." {\n";
		print "        color: ".$thisBadgeTextColor." !important;\n";
		if ($tint) {
			print "        border-color: ".colorHexToRgb($thisBadgeBorderColor, 0.42)." !important;\n";
		} elseif (in_array((string) $statusName, $TBadgeBorderOnly)) {
			print "        border-color: ".$thisBadgeBorderColor." !important;\n";
		}
		if ($thisBadgeBackgroundColor != '') {
			print "        background-color: ".$thisBadgeBackgroundColor." !important;\n";
		}
		print "}\n";

		print $cssPrefix.".font-status".$statusName." {\n";
		if ($thisBadgeBackgroundColor != '') {
			print "        color: ".$glyphColor." !important;\n";
		}
		print "}\n";

		// badge-statusX:focus

		print $cssPrefix.".badge-status".$statusName.".focus, ".$cssPrefix.".badge-status".$statusName.":focus {\n";
		print "    outline: 0;\n";
		print "    box-shadow: 0 0 0 0.2rem ".colorHexToRgb($thisBadgeBorderColor, 0.5)." !important;\n";
		print "}\n";

		print $cssPrefix.".badge-status".$statusName.":focus, ".$cssPrefix.".badge-status".$statusName.":hover {\n";
		print "    color: ".$thisBadgeTextColor." !important;\n";
		if ($tint) {
			print "        border-color: ".colorHexToRgb($thisBadgeBorderColor, 0.42)." !important;\n";
		} elseif (in_array((string) $statusName, $TBadgeBorderOnly)) {
			print "        border-color: ".colorDarker($thisBadgeBorderColor, 10)." !important;\n";
		}
		print "}\n";
	}
}
