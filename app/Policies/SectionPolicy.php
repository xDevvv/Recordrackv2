<?php

namespace App\Policies;

use App\Models\Section;
use App\Models\User;

class SectionPolicy
{
    public function manage(User $user): bool
    {
        return $user->role === 'admin' && $user->approval_status === 'approved';
    }

    public function teach(User $user): bool
    {
        return $user->role === 'teacher' && $user->approval_status === 'approved';
    }

    public function report(User $user): bool
    {
        return $user->role === 'lgu' && $user->approval_status === 'approved';
    }

    public function view(User $user, Section $section): bool
    {
        return $this->manage($user) || ($this->teach($user) && $section->teacher_id === $user->id);
    }
}
