<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'verified', 'school.context', 'check.role:driver'])
    ->prefix('driver')
    ->name('driver.')
    ->group(function (): void {
        Route::view('/dashboard', 'dashboard')->name('dashboard');
    });
