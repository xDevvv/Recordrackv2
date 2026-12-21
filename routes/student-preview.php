<?php

use App\Http\Requests\StudentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Inertia\Inertia;

Route::match(['get', 'post'], '/dev/classroom/students/create', function (Request $request) {
    abort_unless(app()->environment('local') && Vite::isRunningHot(), 404);
    $modes = ['demo', 'worst', 'limit'];
    $mode = $request->query('data', 'demo');
    abort_unless(is_string($mode) && in_array($mode, $modes, true), 404);
    $path = '/dev/classroom/students/create?data='.$mode;
    if ($request->isMethod('post')) {
        $validator = new StudentRequest;
        $rules = $validator->rules();
        // The fixture has no persisted students to check for duplicates.
        $rules['student_number'] = str_replace('|unique:students', '', $rules['student_number']);
        $request->validate($rules, $validator->messages());

        return redirect($path)->with('notice', 'Preview student validated.');
    }

    $stress = $mode !== 'demo';
    $products = config('recordrack.products');
    $draft = $stress ? [
        'student_number' => str_repeat('01234567', 8),
        'first_name' => 'Đặng Thị Ngọc Hân',
        'middle_name' => '',
        'last_name' => $mode === 'limit' ? str_repeat('Montgomery ', 10).'WiśniewskaX' : 'Wiśniewska-Kowalczyk',
        'gender' => 'Unspecified',
    ] : [];
    if ($stress) {
        foreach ($products as $key => $product) {
            $draft[$key] = end($product['sizes']);
        }
    }

    return Inertia::render('rack/student', [
        'auth' => ['user' => ['name' => 'Jo Reyes', 'role' => 'teacher', 'approval_status' => 'approved']],
        'section' => ['id' => -1, 'grade' => '6', 'name' => $stress ? 'Mapagkakatiwalaan — Special Program in Science and Mathematics, Afternoon Session' : 'Acacia'],
        'genders' => config('recordrack.genders'),
        'products' => $products,
        'preview' => compact('mode', 'draft'),
    ]);
});
