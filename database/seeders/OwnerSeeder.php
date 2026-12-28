<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'alish@gmail.com'],
            [
                'name' => 'علی شوشتری',
                'password' => 'alish73469',
                'role' => 'owner',
                'is_active' => true,
            ]
        );
    }
}