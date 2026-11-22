<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'user', 'email' => 'user@example.com', 'role' => 'employee' ],
            [ 'name' => 'admin', 'email' => 'admin@example.com', 'role' => 'admin' ],
            [ 'name' => 'manager', 'email' => 'manager@example.com', 'role' => 'manager' ]
        ];
        foreach($users as $user)
        {
            User::create($user + ['password' => Hash::make('password')]);
        }
    }
}
