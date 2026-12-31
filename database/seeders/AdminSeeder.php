<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/** The first administrator. The password is public knowledge: change it right after signing in. */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'المدير', 'role' => Role::Admin, 'password' => 'password'],
        );
    }
}
