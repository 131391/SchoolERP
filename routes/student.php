<?php

use App\Http\Controllers\RoleAcademicController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'verified', 'school.context', 'check.role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function (): void {
        Route::view('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/academic-overview', [RoleAcademicController::class, 'student'])->name('academic.overview');
        Route::view('/attendance', 'student.attendance.index')->name('attendance.index');
        Route::view('/exams', 'student.exam.index')->name('exams.index');
        Route::view('/finance', 'student.finance.index')->name('finance.index');
    });
