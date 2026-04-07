<?php

use App\Http\Controllers\RoleAcademicController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'verified', 'school.context', 'check.role:parent'])
    ->prefix('parent')
    ->name('parent.')
    ->group(function (): void {
        Route::view('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/academic-overview', [RoleAcademicController::class, 'parent'])->name('academic.overview');
        Route::view('/attendance', 'parent.attendance.index')->name('attendance.index');
        Route::view('/exams', 'parent.exam.index')->name('exams.index');
        Route::view('/finance', 'parent.finance.index')->name('finance.index');
    });
