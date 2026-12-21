<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\Approved;
use App\Models\Section;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => auth()->check() ? redirect('/dashboard') : Inertia::render('welcome'))->name('home');
Route::middleware('auth')->group(function () {
    Route::get('/account-status', fn () => auth()->user()->approval_status === 'approved' ? redirect('/dashboard') : Inertia::render('rack/status'));
    Route::middleware(Approved::class)->group(function () {
        Route::get('/dashboard', fn () => redirect(match (auth()->user()->role) {
            'admin' => '/applications','teacher' => '/classroom','lgu' => '/reports'
        }))->name('dashboard');
        Route::middleware('can:manage,'.Section::class)->controller(AdminController::class)->group(function () {
            Route::get('/applications', 'index');
            Route::get('/applications/{applicant}', 'show');
            Route::patch('/applications/{applicant}', 'decide');
            Route::get('/sections', 'sections');
            Route::post('/sections', 'store');
            Route::get('/sections/{section}', [ClassroomController::class, 'roster']);
        });
        Route::middleware('can:teach,'.Section::class)->controller(ClassroomController::class)->group(function () {
            Route::get('/classroom', 'index');
            Route::get('/classroom/students/create', 'create');
            Route::post('/classroom/students', 'store');
        });
        Route::get('/reports', ReportController::class)->middleware('can:report,'.Section::class);
    });
});
if (app()->environment('local')) {
    require __DIR__.'/roster-preview.php';
    require __DIR__.'/student-preview.php';
    require __DIR__.'/break-ui-preview.php';
    require __DIR__.'/applications-preview.php';
    require __DIR__.'/report-preview.php';
    require __DIR__.'/sections-preview.php';
}

require __DIR__.'/settings.php';
