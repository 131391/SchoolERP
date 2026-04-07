<?php

use App\Http\Controllers\RoleAcademicController;
use App\Http\Controllers\RoleCommunicationController;
use App\Http\Controllers\RoleLibraryController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'verified', 'school.context', 'check.role:teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function (): void {
        Route::view('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/academic-overview', [RoleAcademicController::class, 'teacher'])->name('academic.overview');
        Route::view('/attendance', 'teacher.attendance.index')->name('attendance.index');
        Route::view('/exams', 'teacher.exam.index')->name('exams.index');
        Route::get('/library', [RoleLibraryController::class, 'teacher'])->name('library.index');
        Route::get('/communication', [RoleCommunicationController::class, 'teacher'])->name('communication.index');
    });
