<?php

use App\Support\ListPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

Route::get('/dev/break-ui/{screen}', function (Request $request, string $screen) {
    abort_unless(app()->environment('local') && Vite::isRunningHot(), 404);

    $mode = $request->query('data', 'demo');
    $extra = match ($screen) {
        'review' => ['empty', 'reviewed', 'lgu', 'large'],
        'security' => ['empty', 'large'],
        default => [],
    };
    $modes = ['demo', 'worst', ...$extra];
    abort_unless(is_string($mode) && in_array($mode, $modes, true), 404);
    $stress = $mode !== 'demo';
    $name = "Aleksandra Wi\u{015B}niewska-Kowalczyk de la Cruz y Fern\u{00E1}ndez";
    $email = 'bartholomew.fitzgerald@northwind-industries-holdings.example.com';
    $passwordRules = Password::defaults()->toPasswordRulesString();
    $user = [
        'id' => -1,
        'name' => $stress ? $name : 'Jo Reyes',
        'email' => $stress ? $email : 'jo@example.com',
        'email_verified_at' => $stress ? null : '2026-12-01T00:00:00Z',
        'approval_status' => $screen === 'status' ? ($stress ? 'declined' : 'pending') : 'approved',
        'role' => $screen === 'review' ? 'admin' : 'teacher',
    ];
    $auth = ['user' => $user];
    $sections = [];
    if ($screen === 'review') {
        $count = match ($mode) {
            'empty' => 0, 'large' => 1284, 'worst' => 4, default => 1,
        };
        for ($i = 0; $i < $count; $i++) {
            $names = ['Mapagkakatiwalaan Special Program in Science and Mathematics Afternoon Session', 'J', "\u{738B}\u{79C0}\u{82F1}", "\u{0646}\u{0648}\u{0631} \u{0627}\u{0644}\u{0647}\u{062F}\u{0649}"];
            $sections[] = ['id' => -($i + 1), 'grade' => (string) ($i % 6 + 1), 'name' => $stress ? $names[$i % 4].($mode === 'large' ? ' '.($i + 1) : '') : 'Acacia'];
        }
    }
    $passkeys = [];
    if ($screen === 'security') {
        $count = match ($mode) {
            'empty' => 0, 'large' => 1000, 'worst' => 3, default => 1,
        };
        for ($i = 0; $i < $count; $i++) {
            $passkeys[] = [
                'id' => -($i + 1),
                'name' => $stress && $i % 3 === 0 ? 'Classroom-Laptop-Replacement-2026-Windows-Hello-Backup-Passkey' : ($stress && $i % 3 === 1 ? 'J' : 'School laptop'),
                'authenticator' => $i % 3 === 1 ? null : 'Windows Hello',
                'created_at_diff' => $stress ? '11 months ago' : '1 day ago',
                'last_used_at_diff' => $i % 3 === 1 ? null : '3 hours ago',
            ];
        }
    }
    $invalid = fn (array $errors) => $stress ? $errors : (object) [];
    $passkeyPage = new ListPage(count($passkeys), 'passkeyPage');
    [$page, $props] = match ($screen) {
        'review' => ['rack/review', ['auth' => $auth, 'sections' => $sections, 'applicant' => [
            'id' => -1, 'name' => $stress ? $name : 'Ana Reyes', 'email' => $user['email'],
            'role' => $mode === 'lgu' ? 'lgu' : 'teacher', 'approval_status' => $mode === 'reviewed' ? 'approved' : 'pending',
            'reviewed_at' => $mode === 'reviewed' ? '2026-12-21T12:00:00.000000Z' : null,
            'reviewer' => $mode === 'reviewed' ? $name : null,
        ]]],
        'status', 'unassigned' => ['rack/'.$screen, ['auth' => $auth]],
        'login' => ['auth/login', ['canResetPassword' => true, 'errors' => $invalid(['email' => 'These credentials do not match our records.'])]],
        'register' => ['auth/register', ['passwordRules' => $passwordRules, 'errors' => $invalid(['name' => 'The name field must not be greater than 255 characters.', 'email' => 'The email has already been taken.', 'password' => 'The password field confirmation does not match.'])]],
        'forgot-password' => ['auth/forgot-password', $stress ? ['status' => 'We have emailed your password reset link.'] : []],
        'reset-password' => ['auth/reset-password', ['token' => 'preview-token', 'email' => $user['email'], 'passwordRules' => $passwordRules, 'errors' => $invalid(['password' => 'The password field confirmation does not match.'])]],
        'confirm-password' => ['auth/confirm-password', ['errors' => $invalid(['password' => 'The provided password is incorrect.'])]],
        'two-factor-challenge' => ['auth/two-factor-challenge', ['errors' => $invalid(['code' => 'The provided two factor authentication code was invalid.'])]],
        'verify-email' => ['auth/verify-email', ['auth' => $auth, 'status' => $stress ? 'verification-link-sent' : null]],
        'profile' => ['settings/profile', ['auth' => $auth, 'mustVerifyEmail' => true, 'status' => $stress ? 'verification-link-sent' : null, 'errors' => $invalid(['email' => 'The email has already been taken.'])]],
        'security' => ['settings/security', [
            'auth' => $auth, 'passwordRules' => $passwordRules, 'canManagePasskeys' => true,
            'passkeys' => array_slice($passkeys, ($passkeyPage->current - 1) * ListPage::SIZE, ListPage::SIZE),
            'passkeyPage' => $passkeyPage, 'readOnlyPreview' => true, 'canManageTwoFactor' => true, 'requiresConfirmation' => true, 'twoFactorEnabled' => $stress,
            'errors' => $invalid(['current_password' => 'The provided password does not match your current password.']),
        ]],
        'appearance' => ['settings/appearance', ['auth' => $auth, 'appearance' => $stress ? 'dark' : 'light']],
        default => abort(404),
    };

    // Exercise controls against synthetic data without making network requests.
    $response = Inertia::render($page, $props)->toResponse($request);
    $response->headers->set('Content-Security-Policy', "connect-src 'none'; form-action 'none'");

    return $response;
});
