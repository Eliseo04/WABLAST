<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('admin123')],
            ['name' => Hash::make('Administrator')],
            ['email' => Hash::make('admin@wazap.com')],
            ['phone' => Hash::make('081234567890')]
        );
    }
}