<?php

use App\Models\School;

if (!function_exists('get_school_id')) {
    function get_school_id()
    {
        if (app()->bound('active_school_id')) {
            return app('active_school_id');
        }

        $user = auth()->user();
        if (!$user) {
            return null;
        }

        if ($user->hasRole('superadmin')) {
            return session('selected_school_id') ?? School::first()?->id;
        }

        return $user->school_id;
    }
}
