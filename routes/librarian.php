<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'verified', 'school.context', 'check.role:librarian'])
    ->prefix('librarian')
    ->name('librarian.')
    ->group(function (): void {
        Route::view('/dashboard', 'dashboard')->name('dashboard');
        Route::view('/library', 'librarian.library.index')->name('library.index');
    });
