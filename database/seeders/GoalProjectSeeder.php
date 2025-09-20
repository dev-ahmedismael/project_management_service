<?php

namespace Database\Seeders;

use App\Models\Goal;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GoalProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all goals
        $goals = Goal::all();
        
        // If no goals exist, create some using the GoalSeeder
        if ($goals->isEmpty()) {
            $this->call(GoalSeeder::class);
            $goals = Goal::all();
        }
        
        // Get all projects
        $projects = Project::all();
        
        // If no projects exist, create some using the ProjectSeeder
        if ($projects->isEmpty()) {
            $this->call(ProjectSeeder::class);
            $projects = Project::all();
        }
        
        // Clear existing pivot data to avoid duplicates
        DB::table('goal_project')->truncate();
        
        // Assign projects to goals (each goal gets 1-4 projects)
        foreach ($goals as $goal) {
            // Get random number of projects for this goal (1-4)
            $projectCount = rand(1, min(4, $projects->count()));
            
            // Get random projects
            $goalProjects = $projects->random($projectCount);
            
            // Attach projects to goal
            foreach ($goalProjects as $project) {
                DB::table('goal_project')->insert([
                    'goal_id' => $goal->id,
                    'project_id' => $project->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
