<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $localUser = [
            'name' => 'Admin',
            'email' => 'admin@local.user.nl',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
            'is_enabled' => true,
            'is_local_user' => true,
        ];

        if (User::where('email', $localUser['email'])->first() === null) {
            User::create($localUser);
        } else {
            unset($localUser['password']);
            User::where('email', $localUser['email'])->update($localUser);
        }
    }
}
