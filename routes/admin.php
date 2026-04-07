<?php

use App\Http\Controllers\Admin\RoleUserController;
use App\Http\Controllers\FinanceExportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'verified', 'school.context', 'check.role:admin,superadmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::view('/dashboard', 'dashboard')->name('dashboard');

        Route::view('/academic-sessions', 'admin.academic.academic-sessions')->name('academic-sessions.index');
        Route::view('/school-classes', 'admin.academic.school-classes')->name('school-classes.index');
        Route::view('/sections', 'admin.academic.sections')->name('sections.index');
        Route::view('/subjects', 'admin.academic.subjects')->name('subjects.index');
        Route::view('/departments', 'admin.academic.departments')->name('departments.index');
        Route::view('/class-rooms', 'admin.academic.class-rooms')->name('class-rooms.index');
        Route::view('/syllabus', 'admin.academic.syllabus')->name('syllabus.index');
        Route::view('/routine', 'admin.academic.routine')->name('routine.index');
        Route::view('/attendance', 'admin.attendance.index')->name('attendance.index');
        Route::view('/exams', 'admin.exam.index')->name('exams.index');
        Route::view('/finance', 'admin.finance.index')->name('finance.index');
        Route::view('/library', 'admin.library.index')->name('library.index');
        Route::view('/communication', 'admin.communication.index')->name('communication.index');

        // Student module
        Route::view('/students', 'admin.student.index')->name('students.index');
        Route::view('/students/promotion', 'admin.student.promotion')->name('students.promotion');

        // Users & Roles
        Route::get('/teachers', [\App\Http\Controllers\Admin\TeacherController::class, 'index'])->name('teachers.index');
        Route::get('/parents', [\App\Http\Controllers\Admin\ParentController::class, 'index'])->name('parents.index');
        Route::get('/drivers', [\App\Http\Controllers\Admin\DriverController::class, 'index'])->name('drivers.index');
        Route::get('/users/{role}', [RoleUserController::class, 'index'])->name('users.index');
        // Communication Module
        Route::prefix('communication')->name('communication.')->group(function () {
            Route::get('/notices', [\App\Http\Controllers\Admin\CommunicationController::class, 'notices'])->name('notices');
            Route::get('/events', [\App\Http\Controllers\Admin\CommunicationController::class, 'events'])->name('events');
            Route::get('/newsletters', [\App\Http\Controllers\Admin\Communication\NewsletterController::class, 'index'])->name('newsletters');
        });
        // Frontend Website Module
        Route::prefix('frontend')->name('frontend.')->group(function () {
            Route::get('/pages', [\App\Http\Controllers\Admin\FrontendController::class, 'pages'])->name('pages');
            Route::get('/events', [\App\Http\Controllers\Admin\FrontendController::class, 'events'])->name('events');
            Route::get('/sliders', [\App\Http\Controllers\Admin\FrontendController::class, 'sliders'])->name('sliders');
            Route::get('/galleries', [\App\Http\Controllers\Admin\FrontendController::class, 'galleries'])->name('galleries');
        });

        // Library Module
        Route::get('/library', [\App\Http\Controllers\Admin\LibraryController::class, 'index'])->name('library.index');

        // Transport Module
        Route::prefix('transport')->name('transport.')->group(function () {
            Route::get('/vehicles', [\App\Http\Controllers\Admin\TransportController::class, 'vehicles'])->name('vehicles');
            Route::get('/trips', [\App\Http\Controllers\Admin\TransportController::class, 'trips'])->name('trips');
        });

        // Settings Suite
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::middleware(['check.role:superadmin'])->group(function () {
                Route::get('/schools', [\App\Http\Controllers\Admin\SchoolController::class, 'index'])->name('schools');
                Route::get('/permissions', [\App\Http\Controllers\Admin\PermissionController::class, 'index'])->name('permissions');
            });
            Route::get('/school', [\App\Http\Controllers\Admin\SettingsController::class, 'school'])->name('school');
            Route::get('/smtp', [\App\Http\Controllers\Admin\SettingsController::class, 'smtp'])->name('smtp');
            Route::get('/payment', [\App\Http\Controllers\Admin\SettingsController::class, 'payment'])->name('payment');
            Route::get('/language', [\App\Http\Controllers\Admin\SettingsController::class, 'language'])->name('language');
        });

        Route::post('/users/{role}', [RoleUserController::class, 'store'])->name('users.store');
        Route::patch('/users/{role}/{user}', [RoleUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{role}/{user}', [RoleUserController::class, 'destroy'])->name('users.destroy');
    });

Route::middleware(['web', 'auth', 'verified', 'school.context', 'check.role:admin,superadmin,accountant'])
    ->group(function (): void {
        Route::get('/finance/export/invoices/csv', [FinanceExportController::class, 'invoicesCsv'])->name('finance.export.invoices.csv');
        Route::get('/finance/export/invoices/pdf', [FinanceExportController::class, 'invoicesPdf'])->name('finance.export.invoices.pdf');
    });
