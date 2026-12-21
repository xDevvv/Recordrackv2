<?php

use App\Support\ListPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Inertia\Inertia;

Route::get('/dev/classroom', function (Request $request) {
    abort_unless(app()->environment('local') && Vite::isRunningHot(), 404);

    $modes = ['demo', 'worst', 'empty', 'one', 'large'];
    $mode = $request->query('data', 'demo');
    abort_unless(is_string($mode) && in_array($mode, $modes, true), 404);
    $stress = in_array($mode, ['worst', 'large'], true);
    $names = $stress ? [
        ['Aleksandra', 'María José', 'Wiśniewska-Kowalczyk'],
        ['J', null, 'Li'],
        ['نور', null, 'عبد الرحمن'],
        ['Đặng', 'Thị Ngọc', 'Hân'],
        ['王', null, '秀英'],
        ['Christopher Alexander', null, 'Montgomery III'],
        ['María José', null, 'de la Cruz y Fernández'],
        ['María José', null, 'de la Cruz y Fernández'],
    ] : [['Ana', null, 'Cruz'], ['Luis', 'Ramos', 'Santos']];
    $length = match ($mode) {
        'empty' => 0, 'one' => 1, 'large' => 1284, default => count($names),
    };

    $products = config('recordrack.products');
    $genders = config('recordrack.genders');
    $students = [];
    $counts = array_fill_keys($genders, 0);
    foreach ($genders as $index => $gender) {
        $counts[$gender] = intdiv($length, count($genders)) + ($index < $length % count($genders) ? 1 : 0);
    }
    $page = new ListPage($length);
    $start = ($page->current - 1) * ListPage::SIZE;
    $end = min($start + ListPage::SIZE, $length);
    for ($i = $start; $i < $end; $i++) {
        [$first, $middle, $last] = $names[$i % count($names)];
        $number = str_pad((string) ($i + 1), $stress && $i === 0 ? 64 : 12, '0', STR_PAD_LEFT);
        $gender = $genders[$i % count($genders)];
        $row = ['first_name' => $first, 'middle_name' => $middle, 'last_name' => $last, 'student_number' => $number, 'gender' => $gender];
        foreach ($products as $key => $product) {
            $sizes = $product['sizes'];
            $row[$key] = $sizes[$stress ? ($i % 2 ? 0 : count($sizes) - 1) : intdiv(count($sizes), 2)];
        }
        $students[] = $row;

    }

    return Inertia::render('rack/roster', [
        'auth' => ['user' => ['name' => $stress ? 'María José de la Cruz y Fernández' : 'Ana Reyes', 'role' => 'teacher', 'approval_status' => 'approved']],
        'notice' => $mode === 'one' ? 'Student added.' : null,
        'section' => ['id' => 1, 'grade' => $stress ? '6' : '1', 'name' => $stress ? 'Mapagkakatiwalaan — Special Program in Science and Mathematics' : 'Sampaguita'],
        'products' => $products, 'students' => $students, 'total' => $length, 'counts' => $counts,
        'page' => $page,
    ]);
});
