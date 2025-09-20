<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Management;
use App\Models\User;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get managements to associate with departments
        $managements = Management::all();
        
        // If no managements exist, create some using the ManagementSeeder
        if ($managements->isEmpty()) {
            $this->call(ManagementSeeder::class);
            $managements = Management::all();
        }
        
        // Get users to associate with departments
        $users = User::all();
        
        // If no users exist, create a test user
        if ($users->isEmpty()) {
            // Check if user already exists
            $username = 'departmentuser';
            $email = 'department@example.com';
            
            if (!User::where('username', $username)->orWhere('email', $email)->exists()) {
                $users = collect([
                    User::create([
                        'first_name' => 'Department',
                        'last_name' => 'User',
                        'username' => $username,
                        'email' => $email,
                        'phone' => '+966500000008',
                        'password' => bcrypt('password'),
                        'status' => 'active',
                    ])
                ]);
            } else {
                // Use existing user
                $users = User::where('username', $username)->orWhere('email', $email)->get();
            }
        }

        // Create 20 department records
        for ($i = 1; $i <= 20; $i++) {
            // Select a random user to be the manager
            $manager = $users->random();
            
            $department = Department::create([
                'name' => [
                    'en' => "Department $i",
                    'ar' => "قسم $i"
                ],
                'management_id' => $managements->random()->id,
                'manager_id' => $manager->id,
            ]);
            
            // Attach random users to each department (1-3 users)
            $randomUsers = $users->random(rand(1, min(3, $users->count())));
            $department->users()->attach($randomUsers->pluck('id')->toArray());
        }
    }
}
