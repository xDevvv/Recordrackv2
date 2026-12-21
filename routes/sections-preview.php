<?php

use App\Http\Requests\SectionRequest;
use App\Support\ListPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use Inertia\Inertia;

Route::match(['get', 'post'], '/dev/sections', function (Request $request) {
    abort_unless(app()->environment('local') && Vite::isRunningHot(), 404);

    $modes = ['demo', 'worst', 'empty', 'one', 'large'];
    $mode = $request->query('data', 'demo');
    abort_unless(is_string($mode) && in_array($mode, $modes, true), 404);
    $stress = in_array($mode, ['worst', 'large'], true);
    $names = $stress ? [
        ['Mapagkakatiwalaan — Special Program in Science and Mathematics, Afternoon Session', 'Aleksandra Wiśniewska-Kowalczyk'],
        ['Mapagkakatiwalaan — Special Program in Science and Mathematics, Morning Session', 'Jo Wickramasinghearachchige'],
        ['B', 'J'],
        ['王秀英', null],
        ['Sampaguita', 'Đặng Thị Ngọc Hân'],
        ['نور الهدى', 'نور الهدى عبد الرحمن'],
        ['Arts & Media 🎨', 'María José de la Cruz y Fernández'],
    ] : [['Acacia', 'Ana Reyes'], ['Sampaguita', null]];
    $sections = [];
    $length = match ($mode) {
        'empty' => 0, 'one' => 1, 'large' => 1284, default => count($names) + (int) $stress,
    };
    for ($i = 0; $i < $length; $i++) {
        [$name, $teacher] = $names[$i % count($names)];
        $grade = $mode === 'large' ? intdiv($i, 214) + 1 : ($i === count($names) ? 6 : 1);
        if ($mode === 'large') {
            $name .= ' '.str_pad((string) ($i % 214 + 1), 3, '0', STR_PAD_LEFT);
        }
        $sections[] = ['id' => -($i + 1), 'grade' => (string) $grade, 'name' => $name, 'teacher' => $teacher];
    }

    // Preview submissions exist only in this browser session and fixture.
    $sessionKey = "sections-preview.$mode";
    $sections = array_merge($sections, $request->session()->get($sessionKey, []));
    if ($request->isMethod('post')) {
        $rules = (new SectionRequest)->rules();
        $rules['name'] = array_filter($rules['name'], fn ($rule) => ! ($rule instanceof Unique));
        $rules['name'][] = Rule::notIn(collect($sections)->where('grade', $request->input('grade'))->pluck('name')->all());
        $data = $request->validate($rules, ['name.not_in' => 'This section already exists in this grade.']);
        $request->session()->push($sessionKey, ['id' => -(count($sections) + 1), 'teacher' => null] + $data);

        return redirect('/dev/sections?data='.$mode)->with('notice', 'Section created.');
    }

    $page = new ListPage(count($sections));

    return Inertia::render('rack/sections', [
        'auth' => ['user' => ['name' => $stress ? 'María José de la Cruz y Fernández' : 'Jo Reyes', 'role' => 'admin', 'approval_status' => 'approved']],
        'sections' => collect($sections)->sortBy([['grade', 'asc'], ['name', 'asc']])->forPage($page->current, ListPage::SIZE)->values(),
        'page' => $page,
        'preview' => ['mode' => $mode],
    ]);
});
