<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nps.co.id'],
            [
                'name' => 'Administrator',
                'role' => 'admin',
                'unit_id' => null,
                'password' => Hash::make('Admin12345!'),
            ]
        );
    }
}
