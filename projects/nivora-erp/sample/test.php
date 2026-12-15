<?php
declare(strict_types=1);
require __DIR__ . '/MenuPreference.php';
use Portfolio\NivoraErp\MenuPreference;
$original = ['category_wise_sidemenu' => 'on', 'theme' => 'demo'];
$cases = [
    [MenuPreference::apply($original, true) === ['category_wise_sidemenu' => 'off', 'theme' => 'demo'], 'Override'],
    [MenuPreference::apply($original, false) === $original, 'No override'],
    [$original['category_wise_sidemenu'] === 'on', 'Input unchanged'],
    [MenuPreference::apply([], true) === ['category_wise_sidemenu' => 'off'], 'Missing preference'],
    [MenuPreference::apply([], false) === [], 'Empty settings'],
    [MenuPreference::apply(['category_wise_sidemenu' => 'off'], true) === ['category_wise_sidemenu' => 'off'], 'Idempotent'],
];
foreach ($cases as [$ok, $label]) {
    if (!$ok) throw new RuntimeException($label);
}
echo count($cases) . " checks passed\n";
