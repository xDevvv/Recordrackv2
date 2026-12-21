<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Inertia\Inertia;

Route::get('/dev/reports', function (Request $request) {
    abort_unless(app()->environment('local') && Vite::isRunningHot(), 404);

    $modes = ['demo', 'worst', 'empty', 'one', 'large'];
    $mode = $request->query('data', 'demo');
    abort_unless(is_string($mode) && in_array($mode, $modes, true), 404);
    $stress = in_array($mode, ['worst', 'large'], true);
    $config = config('recordrack.products');
    $genders = config('recordrack.genders');
    $grade = $request->integer('grade', $stress ? 6 : 1);
    $product = $request->query('product', $stress ? 'shoes' : 'pe_shirt');
    abort_unless($grade >= 1 && $grade <= 6 && is_string($product) && isset($config[$product]), 404);

    $sections = [];
    $sectionSizes = [];
    $perGrade = $mode === 'large' ? 32 : 2;
    foreach (range(1, 6) as $level) {
        for ($i = 1; $mode !== 'empty' && $i <= $perGrade; $i++) {
            $id = $level * 100 + $i;
            $name = match ($i) {
                1 => $stress ? 'Mapagkakatiwalaan — Special Program in Science and Mathematics, Morning Session' : 'Acacia',
                2 => $stress ? 'Mapagkakatiwalaan — Special Program in Science and Mathematics, Afternoon Session' : 'Sampaguita',
                default => "Section $i",
            };
            $sections[] = ['id' => $id, 'grade' => (string) $level, 'name' => $name];
            if ($level === $grade) {
                $sectionSizes[$id] = match ($mode) {
                    'one' => (int) ($i === 1), 'large' => 40 + (int) ($i <= 4),
                    'worst' => 48, default => 21,
                };
            }
        }
    }
    $sectionId = $request->integer('section_id') ?: null;
    if (! $request->has('grade') && $mode === 'worst') {
        $sectionId = $grade * 100 + 2;
    }
    abort_if($sectionId !== null && ! isset($sectionSizes[$sectionId]), 404);

    $sizes = $config[$product]['sizes'];
    if ($stress && $product === 'shoes') {
        $sizes[] = '35 (wide fit)'; // Existing records can carry a size outside the current list.
    }
    $rows = array_map(fn ($size) => ['size' => $size, 'counts' => array_fill_keys($genders, 0), 'total' => 0], $sizes);
    foreach ($sectionSizes as $id => $students) {
        if ($sectionId !== null && $sectionId !== $id) {
            continue;
        }
        for ($i = 0; $i < $students; $i++) {
            $index = ($i + $id) % count($sizes);
            $gender = $genders[($i + $id) % count($genders)];
            $row = $rows[$index];
            $row['counts'][$gender]++;
            $row['total']++;
            $rows[$index] = $row;
        }
    }

    return Inertia::render('rack/report', [
        'auth' => ['user' => ['name' => $stress ? 'María José de la Cruz y Fernández' : 'Ana Reyes', 'role' => 'lgu', 'approval_status' => 'approved']],
        'notice' => null,
        'filters' => ['grade' => $grade, 'section_id' => $sectionId, 'product' => $product],
        'sections' => $sections, 'products' => array_map(fn ($item) => $item['label'], $config),
        'genders' => $genders, 'rows' => $rows, 'total' => array_sum(array_column($rows, 'total')),
        'preview' => ['mode' => $mode],
    ]);
});
