<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{

    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin1212'],
            [
                'name' => 'admin1212',
                'role' => 'admin',
                'password' => Hash::make('admin1212'),
            ]
            );
    }
}
