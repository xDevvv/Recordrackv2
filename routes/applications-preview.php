<?php

use App\Support\ListPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Inertia\Inertia;

Route::get('/dev/applications', function (Request $request) {
    abort_unless(app()->environment('local') && Vite::isRunningHot(), 404);

    $modes = ['demo', 'worst', 'empty', 'one', 'large'];
    $mode = $request->query('data', 'demo');
    abort_unless(is_string($mode) && in_array($mode, $modes, true), 404);
    $stress = in_array($mode, ['worst', 'large'], true);
    $people = $stress ? [
        ['Aleksandra Wiśniewska-Kowalczyk', 'aleksandra.wisniewska-kowalczyk@example.test'],
        ['J', 'bartholomew.fitzgerald+districtnotifications@northwindregionaleducationservices.example.test'],
        ['نور الهدى عبد الرحمن', 'district.liaison@example.test'],
        ['Đặng Thị Ngọc Hân', 'ngoc.han@example.test'],
        ['王秀英', 'records@example.test'],
        ['👩🏽‍💻 Priya', 'priya@example.test'],
        ['María José de la Cruz y Fernández', 'maria.cruz@example.test'],
        ['María José de la Cruz y Fernández', 'maria.jose@example.test'],
    ] : [['Ana Reyes', 'ana@example.test'], ['Luis Cruz', 'luis@example.test']];

    [$pending, $decided] = match ($mode) {
        'empty' => [0, 0], 'one' => [1, 1], 'large' => [1284, 1000],
        default => [count($people), count($people)],
    };
    $queuePage = new ListPage($pending, 'queuePage');
    $historyPage = new ListPage($decided, 'historyPage');
    $makeRows = function (int $count, ListPage $page, bool $history) use ($people, $pending, $stress) {
        $rows = [];
        $latest = new DateTimeImmutable('2026-12-20 00:15:00', new DateTimeZone('UTC'));
        $start = ($page->current - 1) * ListPage::SIZE;
        $end = min($count, $start + ListPage::SIZE);
        for ($i = $start; $i < $end; $i++) {
            [$name, $email] = $people[$i % count($people)];
            $index = $i + ($history ? $pending : 0);
            if ($index >= count($people)) {
                $email = str_replace('@', '.'.($index + 1).'@', $email);
            }
            $rows[] = [
                'id' => -($index + 1),
                'name' => $name, 'email' => $email, 'role' => $i % 2 ? 'lgu' : 'teacher',
                'approval_status' => $history ? ($i % 2 ? 'declined' : 'approved') : 'pending',
                'reviewed_at' => $history ? $latest->modify("-$i days")->format('Y-m-d H:i:s') : null,
                'reviewer' => $history ? ($stress ? 'Christopher Alexander Montgomery III' : 'Jo Reyes') : null,
            ];
        }

        return $rows;
    };

    return Inertia::render('rack/applications', [
        'auth' => ['user' => ['name' => $stress ? 'Aleksandra Wiśniewska-Kowalczyk' : 'Jo Reyes', 'role' => 'admin', 'approval_status' => 'approved']],
        'notice' => $mode === 'one' ? 'Decision saved.' : null,
        'queue' => $makeRows($pending, $queuePage, false), 'history' => $makeRows($decided, $historyPage, true),
        'queuePage' => $queuePage, 'historyPage' => $historyPage,
        'pendingCount' => $pending,
    ]);
});
