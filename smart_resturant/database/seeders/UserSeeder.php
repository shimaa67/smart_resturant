<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Admin',
                'email' => 'admin@rest.com',
                'password' => Hash::make('123456'),
                'role' => 'admin'
            ],
            [
                'name' => 'Ahmad',
                'email' => 'ahmad@rest.com',
                'password' => Hash::make('123456'),
                'role' => 'user'
            ],
            [
                'name' => 'Sara',
                'email' => 'sara@rest.com',
                'password' => Hash::make('123456'),
                'role' => 'user'
            ],
        ]);
    }
}
