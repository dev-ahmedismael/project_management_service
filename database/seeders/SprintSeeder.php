<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Sprint;
use Illuminate\Database\Seeder;

class SprintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get projects to associate with sprints
        $projects = Project::all();
        
        // If no projects exist, create some using the ProjectSeeder
        if ($projects->isEmpty()) {
            $this->call(ProjectSeeder::class);
            $projects = Project::all();
        }

        // Status options
        $statuses = ['active', 'inactive'];

        // Create sprints for each project
        foreach ($projects as $project) {
            // Number of sprints per project (2-4)
            $sprintCount = rand(2, 4);
            
            for ($i = 1; $i <= $sprintCount; $i++) {
                // Generate sprint dates
                $startDate = $project->start_datetime->addDays(($i - 1) * 14); // 2-week sprints
                $endDate = (clone $startDate)->addDays(13);
                
                Sprint::create([
                    'project_id' => $project->id,
                    'name' => "Sprint $i",
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'status' => $i === $sprintCount ? 'active' : 'inactive', // Last sprint is active
                ]);
            }
        }
    }
}
