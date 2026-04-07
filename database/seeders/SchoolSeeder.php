<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        School::query()->firstOrCreate(
            ['name' => 'Default School'],
            [
                'title' => 'School ERP',
                'email' => 'school@example.com',
                'phone' => '+10000000000',
                'timezone' => 'UTC',
                'status' => true,
            ]
        );
    }
}
