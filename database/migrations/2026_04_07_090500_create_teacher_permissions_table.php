<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->string('module', 50); // marks, assignment, attendance, online_exam
            $table->boolean('is_allowed')->default(false);
            $table->timestamps();

            $table->unique(['teacher_id', 'school_class_id', 'section_id', 'module'], 'teacher_perm_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_permissions');
    }
};
