<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        User::updateOrCreate(
            [
                'email' => 'admin@colagen.com',
            ],
            [
                'name' => 'Colagen Admin',
                'password' => 'Admin@123456',
                'is_admin' => true,
            ]
        );
    }
}

