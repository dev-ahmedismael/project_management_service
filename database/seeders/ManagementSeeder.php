<?php

namespace Database\Seeders;

use App\Models\Management;
use App\Models\User;
use Illuminate\Database\Seeder;

class ManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some users to associate with managements
        $users = User::all();
        
        // If no users exist, create a test user
        if ($users->isEmpty()) {
            // Check if user already exists
            $username = 'managementuser';
            $email = 'management@example.com';
            
            if (!User::where('username', $username)->orWhere('email', $email)->exists()) {
                $users = collect([
                    User::create([
                        'first_name' => 'Management',
                        'last_name' => 'Admin',
                        'username' => $username,
                        'email' => $email,
                        'phone' => '+966500000007',
                        'password' => bcrypt('password'),
                        'status' => 'active',
                    ])
                ]);
            } else {
                // Use existing user
                $users = User::where('username', $username)->orWhere('email', $email)->get();
            }
        }

        // Create 20 management records
        for ($i = 1; $i <= 20; $i++) {
            Management::create([
                'name' => [
                    'en' => "Management Department $i",
                    'ar' => "قسم الإدارة $i"
                ],
                'user_id' => $users->random()->id,
            ]);
        }
    }
}
