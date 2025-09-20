<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a default test user if not exists
        if (!User::where('username', 'testuser')->exists()) {
            User::create([
                'first_name' => 'Test',
                'last_name' => 'User',
                'username' => 'testuser',
                'email' => 'test@example.com',
                'phone' => '+966500000000',
                'password' => bcrypt('password'),
                'status' => 'active',
            ]);
        }

        // Call all seeders in the correct order
        $this->call([
            // First, seed users
            UserSeeder::class,
            
            // Then seed base entities
            VisionSeeder::class,
            GoalSeeder::class,
            ManagementSeeder::class,
            DepartmentSeeder::class,
            BranchSeeder::class,
            ProfileSeeder::class,
            
            // Then seed projects and related entities
            ProjectSeeder::class,
            StatusSeeder::class,
            SprintSeeder::class,
            TaskSeeder::class,
            WorkLogSeeder::class,
            
            // Seed pivot tables
            ProjectSprintSeeder::class,
            ManagementUserSeeder::class,
            GoalProjectSeeder::class,
            
            // Finally, seed polymorphic entities
            CommentSeeder::class,
            ReviewSeeder::class,
            ActivityLogSeeder::class,
        ]);
    }
}
