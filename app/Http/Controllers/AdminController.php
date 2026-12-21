<?php

namespace App\Http\Controllers;

use App\Http\Requests\DecisionRequest;
use App\Http\Requests\SectionRequest;
use App\Models\Section;
use App\Models\User;
use App\Support\ListPage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AdminController extends Controller
{
    /** @return Builder<User> */
    private function applications(): Builder
    {
        return User::query()->whereIn('users.role', ['teacher', 'lgu'])->leftJoin('users as reviewers', 'reviewers.id', '=', 'users.reviewed_by')
            ->select('users.id', 'users.name', 'users.email', 'users.role', 'users.approval_status', 'users.reviewed_at', 'reviewers.name as reviewer');
    }

    public function index(): Response
    {
        $queue = $this->applications()->where('users.approval_status', 'pending')->orderBy('users.id');
        $history = $this->applications()->whereNotNull('users.reviewed_at')->latest('users.reviewed_at')->orderByDesc('users.id');
        $pendingCount = $queue->count();
        $queuePage = new ListPage($pendingCount, 'queuePage');
        $historyPage = new ListPage($history->count(), 'historyPage');

        return Inertia::render('rack/applications', [
            'queue' => $queue->forPage($queuePage->current, ListPage::SIZE)->get(),
            'history' => $history->forPage($historyPage->current, ListPage::SIZE)->get(),
            'pendingCount' => $pendingCount,
            'queuePage' => $queuePage,
            'historyPage' => $historyPage,
        ]);
    }

    public function show(User $applicant): Response
    {
        return Inertia::render('rack/review', ['applicant' => $this->applications()->where('users.id', $applicant->id)->firstOrFail(), 'sections' => $applicant->role === 'teacher' && $applicant->approval_status === 'pending' ? Section::whereNull('teacher_id')->orderBy('grade')->orderBy('name')->get(['id', 'grade', 'name']) : []]);
    }

    public function decide(DecisionRequest $request, User $applicant): RedirectResponse
    {
        DB::transaction(function () use ($request, $applicant) {
            $decision = $request->validated('decision');
            $changed = User::whereKey($applicant->id)->whereIn('role', ['teacher', 'lgu'])->where('approval_status', 'pending')->update(['approval_status' => $decision, 'reviewed_at' => now(), 'reviewed_by' => $request->user()->id]);
            if (! $changed) {
                throw ValidationException::withMessages(['decision' => 'This application is no longer pending.']);
            }
            if ($decision === 'approved' && $applicant->role === 'teacher') {
                $assigned = Section::whereKey($request->integer('section_id'))->whereNull('teacher_id')->update(['teacher_id' => $applicant->id]);
                if (! $assigned) {
                    throw ValidationException::withMessages(['section_id' => 'Choose an available section.']);
                }
            }
        }, 3);

        return redirect('/applications')->with('notice', 'Decision saved.');
    }

    public function sections(): Response
    {
        $page = new ListPage(Section::count());
        $sections = Section::leftJoin('users', 'users.id', '=', 'sections.teacher_id')
            ->orderBy('grade')->orderBy('sections.name')->orderBy('sections.id')
            ->forPage($page->current, ListPage::SIZE)
            ->get(['sections.id', 'sections.name', 'grade', 'users.name as teacher']);

        return Inertia::render('rack/sections', ['sections' => $sections, 'page' => $page]);
    }

    public function store(SectionRequest $request): RedirectResponse
    {
        try {
            Section::create($request->validated());
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['name' => 'This section already exists in this grade.']);
        }

        return redirect('/sections')->with('notice', 'Section created.');
    }
}
