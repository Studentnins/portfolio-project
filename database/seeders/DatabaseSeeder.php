<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => config('portfolio.owner_email')],
            [
                'name' => 'Nino Carl M. Larang',
                'password' => Hash::make(config('portfolio.owner_password')),
                'email_verified_at' => now(),
            ],
        );
    }
}
