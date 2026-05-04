<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SiteSetting;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'username' => 'admin',
            'password' => bcrypt('admin123'),
            'role' => 'admin'
        ]);

        // Create Default Site Settings
        SiteSetting::create([
            'site_name' => 'Kioshi Portfolio',
            'primary_color' => '#000000',
            'secondary_color' => '#ff0000',
            'accent_color' => '#d4af37',
            'footer_text' => '© ' . date('Y') . ' Kioshi Portfolio. All rights reserved.'
        ]);
    }
}
