<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'verified', 'school.context', 'check.role:accountant'])
    ->prefix('accountant')
    ->name('accountant.')
    ->group(function (): void {
        Route::view('/dashboard', 'dashboard')->name('dashboard');
        Route::view('/finance', 'accountant.finance.index')->name('finance.index');
    });
