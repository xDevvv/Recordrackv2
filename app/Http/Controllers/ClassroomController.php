<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Section;
use App\Models\Student;
use App\Support\ListPage;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ClassroomController extends Controller
{
    public function index(Request $request): Response
    {
        $section = $request->user()->section;

        return $section ? $this->roster($section) : Inertia::render('rack/unassigned');
    }

    public function roster(Section $section): Response
    {
        Gate::authorize('view', $section);
        $genderTotals = $section->students()
            ->selectRaw('gender, count(*) as quantity')
            ->groupBy('gender')
            ->pluck('quantity', 'gender')
            ->all();
        $counts = array_replace(array_fill_keys(config('recordrack.genders'), 0), $genderTotals);
        $total = array_sum($counts);
        $page = new ListPage($total);
        $students = $section->students()
            ->orderBy('last_name')->orderBy('first_name')->orderBy('id')
            ->forPage($page->current, ListPage::SIZE)
            ->get(Student::ROSTER);

        return Inertia::render('rack/roster', [
            'section' => $section->only('id', 'grade', 'name'),
            'students' => $students,
            'total' => $total,
            'counts' => $counts,
            'products' => config('recordrack.products'),
            'page' => $page,
        ]);
    }

    public function create(Request $request): Response|RedirectResponse
    {
        $section = $request->user()->section;

        return $section ? Inertia::render('rack/student', ['section' => $section->only('id', 'grade', 'name'), 'products' => config('recordrack.products'), 'genders' => config('recordrack.genders')]) : redirect('/classroom');
    }

    public function store(StudentRequest $request): RedirectResponse
    {
        $section = $request->user()->section;
        if (! $section) {
            return redirect('/classroom');
        }
        try {
            $section->students()->create($request->validated());
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['student_number' => 'This student number is already in use.']);
        }

        return redirect('/classroom')->with('notice', 'Student added.');
    }
}
