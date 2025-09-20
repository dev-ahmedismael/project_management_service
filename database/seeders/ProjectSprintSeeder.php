<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Sprint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSprintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all projects
        $projects = Project::all();
        
        // If no projects exist, create some using the ProjectSeeder
        if ($projects->isEmpty()) {
            $this->call(ProjectSeeder::class);
            $projects = Project::all();
        }
        
        // Get all sprints
        $sprints = Sprint::all();
        
        // If no sprints exist, create some using the SprintSeeder
        if ($sprints->isEmpty()) {
            $this->call(SprintSeeder::class);
            $sprints = Sprint::all();
        }
        
        // Clear existing pivot data to avoid duplicates
        DB::table('project_sprint')->truncate();
        
        // Assign sprints to projects (each project gets 1-3 sprints)
        foreach ($projects as $project) {
            // Get random number of sprints for this project (1-3)
            $sprintCount = rand(1, min(3, $sprints->count()));
            
            // Get random sprints
            $projectSprints = $sprints->random($sprintCount);
            
            // Attach sprints to project
            foreach ($projectSprints as $sprint) {
                DB::table('project_sprint')->insert([
                    'project_id' => $project->id,
                    'sprint_id' => $sprint->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
