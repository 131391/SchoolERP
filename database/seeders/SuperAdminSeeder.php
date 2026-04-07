<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::query()->first();

        $superadmin = User::query()->firstOrCreate(
            ['email' => 'superadmin@schoolerp.local'],
            [
                'school_id' => null,
                'name' => 'Super Admin',
                'phone' => '+10000000001',
                'password' => Hash::make('password'),
                'status' => true,
                'email_verified_at' => now(),
            ]
        );

        $superadmin->syncRoles([UserRole::Superadmin->value]);

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@schoolerp.local'],
            [
                'school_id' => $school?->id,
                'name' => 'School Admin',
                'phone' => '+10000000002',
                'password' => Hash::make('password'),
                'status' => true,
                'email_verified_at' => now(),
            ]
        );

        $admin->syncRoles([UserRole::Admin->value]);
    }
}
