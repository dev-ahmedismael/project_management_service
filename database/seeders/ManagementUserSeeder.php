<?php

namespace Database\Seeders;

use App\Models\Management;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagementUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all managements
        $managements = Management::all();
        
        // If no managements exist, create some using the ManagementSeeder
        if ($managements->isEmpty()) {
            $this->call(ManagementSeeder::class);
            $managements = Management::all();
        }
        
        // Get all users
        $users = User::all();
        
        // If no users exist, create a test user
        if ($users->isEmpty()) {
            // Create a default test user
            User::create([
                'first_name' => 'Test',
                'last_name' => 'User',
                'username' => 'testuser',
                'email' => 'test@example.com',
                'phone' => '+966500000000',
                'password' => bcrypt('password'),
                'status' => 'active',
            ]);
            $users = User::all();
        }
        
        // Clear existing pivot data to avoid duplicates
        DB::table('management_user')->truncate();
        
        // Assign users to managements
        foreach ($managements as $management) {
            // Check how many users are available
            $availableUsers = $users->count();
            
            if ($availableUsers === 0) {
                // No users available, skip this management
                continue;
            } elseif ($availableUsers === 1) {
                // Only one user available, assign that user
                $managementUsers = $users;
            } else {
                // Multiple users available, assign 1-5 users (or all if less than 5)
                $userCount = rand(1, min(5, $availableUsers));
                $managementUsers = $users->random($userCount);
            }
            
            // Attach users to management
            foreach ($managementUsers as $user) {
                DB::table('management_user')->insert([
                    'management_id' => $management->id,
                    'user_id' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
