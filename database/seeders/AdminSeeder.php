<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
 use App\Models\User;
use Illuminate\Support\Facades\Hash;


class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

User::updateOrCreate(
    ['email' => 'vrajjoshi392007@gmail.com'],
    [
        'name' => 'Admin',
        'password' => Hash::make('password'),
    ]
);
    }
}
