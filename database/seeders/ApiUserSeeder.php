<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class ApiUserSeeder extends Seeder
{
    public function run(): void
    {
        // Учебная учётная запись: не создаём в production.
        if (!app()->environment('local')) {
            return;
        }

        User::updateOrCreate(
            ['email' => config('lab.api_email')],
            ['name' => 'Student', 'password' => config('lab.api_password')]
        );
    }
}
