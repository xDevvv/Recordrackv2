<?php

namespace Tests\Feature;

use App\Models\Section;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function staff($role, $status = 'approved'): User
    {
        return User::factory()->create(['role' => $role, 'approval_status' => $status]);
    }

    private function props($url): array
    {
        return $this->get($url)->assertOk()->inertiaProps();
    }

    public function test_public_applications_cannot_grant_privileges(): void
    {
        foreach (['admin', 'teacher', 'lgu'] as $role) {
            $email = $role.'@example.test';
            $result = $this->post('/register', ['name' => 'Applicant', 'email' => $email, 'password' => 'testing-password', 'password_confirmation' => 'testing-password', 'role' => $role, 'approval_status' => 'approved']);
            if ($role === 'admin') {
                $result->assertSessionHasErrors('role');
                $this->assertDatabaseMissing('users', ['email' => $email]);

                continue;
            }
            $this->assertDatabaseHas('users', compact('email', 'role') + ['approval_status' => 'pending']);
            $this->post('/logout');
        }
    }

    public function test_status_and_role_boundaries(): void
    {
        foreach (['/applications', '/sections', '/classroom', '/reports'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        foreach (['pending', 'declined'] as $status) {
            $this->actingAs($this->staff('teacher', $status));
            $this->get('/account-status')->assertOk();
            foreach (['/applications', '/reports', '/classroom', '/sections'] as $url) {
                $this->get($url)->assertRedirect('/account-status');
            }
            $this->post('/classroom/students', [])->assertRedirect('/account-status');
        }
        $this->actingAs($this->staff('lgu'));
        $this->get('/classroom')->assertForbidden();
        $this->get('/sections')->assertForbidden();
        $this->post('/classroom/students', [])->assertForbidden();
        $this->actingAs($this->staff('teacher'));
        $this->get('/reports')->assertForbidden();
        $this->post('/sections', [])->assertForbidden();
    }

    public function test_decisions_claim_available_section_once_and_project_safe_detail(): void
    {
        $admin = $this->staff('admin');
        $this->actingAs($admin);
        $a = $this->staff('teacher', 'pending');
        $b = $this->staff('teacher', 'pending');
        $section = Section::factory()->create();
        $url = '/applications/'.$a->id;
        $props = $this->props($url);
        $this->assertEqualsCanonicalizing(['id', 'name', 'email', 'role', 'reviewer', 'approval_status', 'reviewed_at'], array_keys($props['applicant']));
        $this->assertEqualsCanonicalizing(['name', 'approval_status', 'role'], array_keys($props['auth']['user']));
        $this->assertEqualsCanonicalizing(['id', 'name', 'grade'], array_keys($props['sections'][0]));
        $this->patch($url, ['decision' => 'approved', 'role' => 'lgu'])->assertSessionHasErrors('section_id');
        $data = ['decision' => 'approved', 'section_id' => $section->id];
        $this->patch($url, $data)->assertRedirect('/applications');
        $this->patch($url, $data)->assertSessionHasErrors('decision');
        $this->patch('/applications/'.$b->id, $data)->assertSessionHasErrors('section_id');
        $this->assertSame('pending', $b->fresh()->approval_status);
        $this->assertNull($b->fresh()->reviewed_at);
        $this->assertSame($a->id, $section->fresh()->teacher_id);
        $this->assertSame($admin->id, $a->fresh()->reviewed_by);
        $this->patch('/applications/'.$b->id, ['decision' => 'declined'])->assertRedirect('/applications');
        $lgu = $this->staff('lgu', 'pending');
        $this->patch('/applications/'.$lgu->id, ['decision' => 'approved'])->assertRedirect('/applications');
        $this->assertCount(3, $this->props('/applications')['history']);
    }

    public function test_queue_and_history_pages_are_independent(): void
    {
        $admin = $this->staff('admin');
        $this->actingAs($admin);
        $queue = User::factory()->count(51)->create(['role' => 'teacher', 'approval_status' => 'pending']);
        $history = User::factory()->count(52)->create(['role' => 'lgu', 'approval_status' => 'approved', 'reviewed_at' => now(), 'reviewed_by' => $admin->id]);
        $first = $this->props('/applications');
        $this->assertCount(50, $first['queue']);
        $this->assertCount(50, $first['history']);
        $next = $this->props('/applications?queuePage=2');
        $this->assertSame([$queue->last()->id], array_column($next['queue'], 'id'));
        $this->assertSame($first['history'], $next['history']);
        $both = $this->props('/applications?queuePage=2&historyPage=99');
        $this->assertSame($next['queue'], $both['queue']);
        $this->assertSame([$history[1]->id, $history[0]->id], array_column($both['history'], 'id'));
        $this->assertSame(51, $both['pendingCount']);
        $this->assertSame(2, $both['historyPage']['current']);
    }

    public function test_teacher_scope_identity_sizes_and_totals(): void
    {
        $teacher = $this->staff('teacher');
        $this->actingAs($teacher);
        $this->get('/classroom')->assertOk();
        $own = Section::factory()->create(['grade' => 1, 'name' => 'Acacia', 'teacher_id' => $teacher->id]);
        $other = Section::factory()->create(['grade' => 2, 'name' => 'Acacia', 'teacher_id' => $this->staff('teacher')->id]);
        Student::factory()->create(['section_id' => $other->id]);
        $this->actingAs($teacher->fresh());
        $this->assertSame(0, $this->props('/classroom')['total']);
        $this->get('/sections/'.$other->id)->assertForbidden();
        $data = Student::factory()->raw(['section_id' => $other->id, 'student_number' => '000071', 'first_name' => 'María José', 'last_name' => "O'Neil-Santos", 'gender' => 'Female']);
        foreach (['student', '123A', '12.5', '1e3'] as $invalidNumber) {
            $this->post('/classroom/students', array_replace($data, ['student_number' => $invalidNumber]))->assertSessionHasErrors('student_number');
        }
        $this->post('/classroom/students', array_replace($data, ['shoes' => 'invalid']))->assertSessionHasErrors('shoes');
        $this->post('/classroom/students', $data)->assertRedirect('/classroom');
        $this->post('/classroom/students', $data)->assertSessionHasErrors('student_number');
        Student::factory()->create(['section_id' => $own->id, 'gender' => 'Male']);
        $p = $this->props('/classroom?section_id='.$other->id);
        $this->assertSame(2, $p['total']);
        $this->assertSame(2, array_sum($p['counts']));
        $this->assertSame(1, $p['counts']['Female']);
        $this->assertSame($own->id, $p['section']['id']);
        $student = collect($p['students'])->firstWhere('student_number', '000071');
        $this->assertSame('000071', $student['student_number']);
        $this->assertEqualsCanonicalizing(Student::ROSTER, array_keys($student));
    }

    public function test_roster_pages_keep_section_totals_and_stable_order(): void
    {
        $teacher = $this->staff('teacher');
        $section = Section::factory()->create(['teacher_id' => $teacher->id]);
        $this->actingAs($teacher);
        $students = Student::factory()->count(51)->create([
            'section_id' => $section->id, 'first_name' => 'Ana', 'last_name' => 'Cruz', 'gender' => 'Female',
        ]);
        $first = $this->props('/classroom');
        $second = $this->props('/classroom?page=2');
        $this->assertCount(50, $first['students']);
        $this->assertCount(1, $second['students']);
        $this->assertSame($students->pluck('student_number')->all(), array_column([...$first['students'], ...$second['students']], 'student_number'));
        $this->assertSame(51, $second['total']);
        $this->assertSame(51, $second['counts']['Female']);
        $this->assertEquals(['current' => 2, 'last' => 2], $second['page']);
        $this->assertSame($second['students'], $this->props('/classroom?page=999')['students']);
        $this->actingAs($this->staff('admin'));
        $this->assertSame($second['students'], $this->props('/sections/'.$section->id.'?page=2')['students']);
    }

    public function test_report_counts_every_product_and_contains_only_aggregate_fields(): void
    {
        $this->actingAs($this->staff('lgu'));
        $s = Section::factory()->create(['grade' => '2', 'name' => 'Acacia']);
        $other = Section::factory()->create(['grade' => '1', 'name' => 'Acacia']);
        $one = ['pe_shirt' => 'S', 'pe_pants' => 'M', 'polo_blouse' => 'XS', 'slacks_skirt' => 'L', 'shoes' => '31'];
        $two = ['pe_shirt' => 'M', 'pe_pants' => 'XS', 'polo_blouse' => 'S', 'slacks_skirt' => 'XL', 'shoes' => '32'];
        foreach ([[$one, 'Female'], [$one, 'Male'], [$two, 'Female']] as [$sizes,$gender]) {
            Student::factory()->create($sizes + ['section_id' => $s->id, 'gender' => $gender]);
        }
        Student::factory()->create(['section_id' => $other->id]);
        foreach ($one as $product => $size) {
            $p = $this->props('/reports?grade=2&section_id='.$s->id.'&product='.$product);
            $this->assertSame(3, $p['total']);
            $rows = collect($p['rows'])->keyBy('size');
            $this->assertSame(2, $rows[$size]['total']);
            $this->assertSame(['Female' => 1, 'Male' => 1, 'Unspecified' => 0], $rows[$size]['counts']);
            $this->assertSame(1, $rows[$two[$product]]['total']);
            $this->assertSame(3, $rows->sum('total'));
            $this->assertEqualsCanonicalizing(['size', 'counts', 'total'], array_keys($p['rows'][0]));
            $this->assertArrayNotHasKey('students', $p);
            $this->assertEqualsCanonicalizing(['id', 'grade', 'name'], array_keys($p['sections'][0]));
        }
        foreach (['section_id='.$other->id.'&grade=2' => 'section_id', 'grade=7' => 'grade', 'product=other' => 'product'] as $query => $field) {
            $this->get('/reports?'.$query)->assertSessionHasErrors($field);
        }
        $this->assertSame(0, $this->props('/reports?grade=6')['total']);
    }

    public function test_admin_command_and_section_directory(): void
    {
        $password = fake()->password(16, 24);
        foreach ([0, 1] as $expected) {
            $this->artisan('recordrack:create-admin')
                ->expectsQuestion('Name', 'School Administrator')
                ->expectsQuestion('Email', 'office@example.test')
                ->expectsQuestion('Password (hidden)', $password)
                ->assertExitCode($expected);
        }
        $admin = User::whereEmail('office@example.test')->sole();
        $this->assertSame('approved', $admin->approval_status);
        $this->assertSame('admin', $admin->role);
        $this->actingAs($admin);
        $data = ['grade' => 2, 'name' => 'Acacia'];
        $this->post('/sections', $data)->assertRedirect('/sections');
        $this->post('/sections', $data)->assertSessionHasErrors('name');
        $this->post('/sections', ['grade' => 3, 'name' => 'Acacia'])->assertRedirect('/sections');
        $sections = $this->props('/sections')['sections'];
        $this->assertCount(2, $sections);
        $this->assertEqualsCanonicalizing(['grade', 'id', 'teacher', 'name'], array_keys($sections[0]));
        $this->assertSame(0, $this->props('/sections/'.$sections[1]['id'])['total']);
    }
}
