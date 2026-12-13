<?php

declare(strict_types=1);

// Use Dolibarr's color conversion functions without opening a database.
$htdocs = __DIR__.'/../.test-env/dolibarr-'.(getenv('DOLIBARR_VERSION') ?: '23.0.0').'/htdocs';
require $htdocs.'/core/lib/functions.lib.php';
require $htdocs.'/core/lib/functions2.lib.php';
require __DIR__.'/../formic/formic_settings.inc.php';

$conf = (object) ['global' => new stdClass()];
$light = array_fill_keys(['workspace', 'surface', 'shell', 'row_odd', 'row_even', 'topmenu', 'action'], '#fafafa');
$defaults = formic_build_dark_settings($light);

foreach (['accent' => '#1668dc', 'action' => '#1668dc', 'accent_hover' => '#3c89e8', 'action_hover' => '#3c89e8'] as $key => $expected) {
	if ($defaults[$key] !== $expected) {
		throw new RuntimeException('Unexpected dark blue for '.$key);
	}
}
foreach (['accent_hover' => 'surface', 'selected_link' => 'checked', 'action_hover_text' => 'action_hover'] as $fg => $bg) {
	if (formic_contrast($defaults[$fg], $defaults[$bg]) < 4.5) {
		throw new RuntimeException('Insufficient contrast for '.$fg.' on '.$bg);
	}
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
