<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->enum('role', ['teacher', 'lgu', 'admin'])->default('teacher');
            $t->enum('approval_status', ['pending', 'approved', 'declined'])->default('pending');
            $t->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $t->timestamp('reviewed_at')->nullable();
        });
        Schema::create('sections', function (Blueprint $t) {
            $t->id();
            $t->enum('grade', ['1', '2', '3', '4', '5', '6']);
            $t->string('name');
            $t->foreignId('teacher_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $t->unique(['grade', 'name']);
        });
        Schema::create('students', function (Blueprint $t) {
            $t->id();
            $t->string('student_number')->unique();
            $t->foreignId('section_id')->constrained()->restrictOnDelete();
            $t->string('first_name');
            $t->string('middle_name')->nullable();
            $t->string('last_name');
            $t->string('gender');
            foreach (['pe_shirt', 'pe_pants', 'polo_blouse', 'slacks_skirt', 'shoes'] as $field) {
                $t->string($field);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
        Schema::dropIfExists('sections');
        Schema::table('users', function (Blueprint $t) {
            $t->dropForeign(['reviewed_by']);
        });
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['reviewed_by', 'reviewed_at', 'approval_status', 'role']);
        });
    }
};
