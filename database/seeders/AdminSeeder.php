<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Use firstOrCreate to avoid duplicate errors
        Admin::firstOrCreate(
            ['email' => 'admin@shc.edu.ph'],
            [
                'full_name' => 'System Administrator',
                'password' => 'admin123', // mutator will hash it
                'role'     => 'Super Admin',
                'is_active' => true,
            ]
        );
    }
}