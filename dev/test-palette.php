<?php

declare(strict_types=1);

// Use Dolibarr's color conversion functions without opening a database.
$htdocs = __DIR__.'/../.test-env/dolibarr-'.(getenv('DOLIBARR_VERSION') ?: '23.0.0').'/htdocs';
require $htdocs.'/core/lib/functions.lib.php';
require $htdocs.'/core/lib/functions2.lib.php';
require __DIR__.'/../formic/formic_settings.inc.php';

$conf = (object) ['global' => new stdClass()];
define('ISLOADEDBYSTEELSHEET', true);
require __DIR__.'/../formic/theme_vars.inc.php';
$light = formic_build_light_settings([
	'body' => $colorbackbody, 'hmenu' => $colorbackhmenu1, 'vmenu' => $colorbackvmenu1,
	'title_border' => $colortopbordertitle1, 'title_bg' => $colorbacktitle1,
	'tab_card' => $colorbacktabcard1, 'tab_active' => $colorbacktabactive,
	'row_odd' => $colorbacklineimpair1, 'row_even' => $colorbacklinepair1,
	'row_hover' => $colorbacklinepairhover, 'row_checked' => $colorbacklinepairchecked,
	'line_break' => $colorbacklinebreak, 'title_notab' => $colortexttitlenotab,
	'title_text' => $colortexttitle, 'title_link' => $colortexttitlelink,
	'text' => $colortext, 'textlink' => $colortextlink,
	'button' => $butactionbg, 'button_text' => $textbutaction, 'radius' => 8,
]);
$defaults = formic_build_dark_settings($light);

foreach (['shell' => '#000000', 'surface' => '#141414', 'checked' => '#15325b', 'table_header' => '#1d1d1d', 'input_background' => '#141414', 'accent' => '#1668dc', 'action' => '#1668dc', 'accent_hover' => '#3c89e8', 'action_hover' => '#3c89e8'] as $key => $expected) {
	if ($defaults[$key] !== $expected) {
		throw new RuntimeException('Unexpected dark theme value for '.$key);
	}
}
foreach (['accent_hover' => 'surface', 'action_text' => 'action'] as $fg => $bg) {
	if (formic_contrast($defaults[$fg], $defaults[$bg]) < 4.5) {
		throw new RuntimeException('Insufficient contrast for '.$fg.' on '.$bg);
	}
}

foreach ([[$light, '#1677ff', '#4096ff'], [$defaults, '#1668dc', '#3c89e8']] as [$settings, $base, $hover]) {
	$css = formic_build_css_variables($settings);
	if ($settings['accent'] !== $base || $settings['accent_hover'] !== $hover || $css['--formic-selected-link'] !== $base) {
		throw new RuntimeException('Default navigation and selected links must follow the Ant Design palette');
	}
	$dark = $settings === $defaults;
	if ($css['--formic-link-hover'] !== ($dark ? '#15417e' : '#69b1ff') || $css['--formic-status-success-text'] !== ($dark ? '#49aa19' : '#52c41a')) {
		throw new RuntimeException('Default link hover or success text changed');
	}
	foreach (['success' => $dark ? '#49aa19' : '#52c41a', 'error' => $dark ? '#dc4446' : '#ff4d4f', 'warning' => $dark ? '#d89614' : '#faad14'] as $status => $color) {
		if ($settings['toast_'.$status.'_text'] !== $color) {
			throw new RuntimeException('Unexpected default '.$status.' text');
		}
	}
	if ($css['--formic-delete'] !== $settings['danger'] || $css['--formic-delete-hover'] !== ($dark ? '#e86e6b' : '#ff7875')) {
		throw new RuntimeException('Default danger button colors changed');
	}
	if ($css['--formic-action'] !== $base || $css['--formic-action-hover'] !== $hover
		|| $css['--formic-action-text'] !== '#ffffff' || $css['--textbutaction'] !== '#ffffff'
		|| $css['--formic-action-hover-text'] !== '#ffffff') {
		throw new RuntimeException('Primary blue buttons must retain white labels');
	}
}
$customButton = formic_build_css_variables(array_merge($defaults, ['action' => '#ffff00', 'action_hover' => '#ffffee']));
if ($customButton['--formic-action-text'] !== '#000000' || $customButton['--formic-action-hover-text'] !== '#000000') {
	throw new RuntimeException('Custom action contrast fallback lost');
}

foreach (['SURFACE', 'SURFACE_ALT', 'SHELL', 'TOPMENU', 'ROW_ODD', 'ROW_EVEN', 'ROW_CHECKED', 'ROW_HOVER'] as $name) {
	$conf->global->{'THEME_FORMIC_DARK_'.$name} = '250,250,250';
}
$conf->global->THEME_FORMIC_DARK_TEXT = '#272727';
$custom = formic_build_dark_settings($light);
foreach ([$defaults, $custom] as $palette) {
	foreach (['workspace', 'surface', 'surface_alt', 'shell', 'topmenu', 'row_odd', 'row_even', 'checked', 'hover'] as $key) {
		if (formic_contrast($palette[$key], $palette['text']) < 4.5) {
			throw new RuntimeException('Insufficient text contrast on '.$key);
		}
	}
}
$conf->global->THEME_FORMIC_DARK_ROW_EVEN = '32,40,48';
if (formic_build_dark_settings($light)['row_even'] !== '#202830') {
	throw new RuntimeException('Valid dark override lost');
}
if (formic_readable_text('#faad14', '#ffffff') !== '#000000' || formic_contrast('#fff', '#000') != 21) {
	throw new RuntimeException('Invalid contrast calculation');
}
foreach (['' => 6, '0' => 0, '10' => 10, '999' => 6, 'abc' => 6] as $custom => $base) {
	$conf->global->THEME_FORMIC_RADIUS = (string) $custom;
	$scale = formic_radius_scale(8);
	if ($scale['base'] !== $base || $scale['table'] !== 8 || ($base === 0 && $scale['lg'] !== 0)) {
		throw new RuntimeException('Invalid radius scale');
	}
}
echo "Palette checks passed\n";
