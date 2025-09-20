<?php

namespace Database\Seeders;

use App\Models\Goal;
use App\Models\Project;
use Illuminate\Database\Seeder;

class GoalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        // Get projects to associate with goals
        $projects = Project::all();
        
        // If no projects exist, create some using the ProjectSeeder
        if ($projects->isEmpty()) {
            $this->call(ProjectSeeder::class);
            $projects = Project::all();
        }

        // Create 20 goal records
        for ($i = 1; $i <= 20; $i++) {
            $goal = Goal::create([
                'title' => [
                    'en' => "Goal $i",
                    'ar' => "هدف $i"
                ],
                'description' => [
                    'en' => "Description for Goal $i",
                    'ar' => "وصف للهدف $i"
                ],
            ]);
            
        
        }
    }
}
