<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);
        
        Route::get('/user', function (Request $request) {
            return response()->json([
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'roles' => $request->user()->getRoleNames()->values(),
                'school_id' => $request->user()->school_id,
            ]);
        });

        // Student Mobile App Endpoints
        Route::get('/student/profile', [\App\Http\Controllers\Api\StudentController::class, 'profile']);
        Route::get('/student/notices', [\App\Http\Controllers\Api\StudentController::class, 'notices']);
    });
});
