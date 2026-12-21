<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }
        $password = config('recordrack.demo_password');
        if (! is_string($password) || strlen($password) < 12) {
            throw new \RuntimeException('Set RECORDRACK_DEMO_PASSWORD (at least 12 characters) in the local .env first.');
        }
        DB::transaction(function () use ($password) {
            $accounts = [];
            foreach (['admin' => ['Demo Administrator', 'admin'], 'reed' => ['Alex Reed', 'teacher'], 'cruz' => ['Sam Cruz', 'teacher'], 'lgu' => ['Casey Flores', 'lgu'], 'pending' => ['Robin Lake', 'teacher']] as $slug => [$name,$role]) {
                $accounts[$slug] = User::firstOrCreate(['email' => $slug.'@recordrack.test'], ['name' => $name, 'password' => $password, 'role' => $role, 'approval_status' => $slug === 'pending' ? 'pending' : 'approved', 'email_verified_at' => now()]);
            }
            foreach (['Acacia', 'Acacia', 'Narra', 'Molave', 'Mango', 'Cedar'] as $index => $name) {
                $teacher = ['reed', 'cruz'][$index] ?? null;
                $section = Section::firstOrCreate(['grade' => (string) ($index + 1), 'name' => $name], ['teacher_id' => $accounts[$teacher]->id ?? null]);
                if ($teacher) {
                    foreach (['Ari', 'Mika', 'Jules'] as $i => $first) {
                        Student::firstOrCreate(['student_number' => '000'.($index + 1).'0'.$i], ['section_id' => $section->id, 'first_name' => $first, 'last_name' => $index ? 'Rivera' : 'Santos', 'gender' => config('recordrack.genders')[$i], 'pe_shirt' => ['S', 'S', 'M'][$i], 'pe_pants' => ['S', 'M', 'L'][$i], 'polo_blouse' => ['S', 'M', 'M'][$i], 'slacks_skirt' => ['XS', 'S', 'M'][$i], 'shoes' => (string) (30 + $i)]);
                    }
                }
            }
        });
    }
}
