<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get projects to associate with statuses
        $projects = Project::all();
        
        // If no projects exist, create some using the ProjectSeeder
        if ($projects->isEmpty()) {
            $this->call(ProjectSeeder::class);
            $projects = Project::all();
        }

        // Default status names and labels
        $defaultStatuses = [
            ['name' => 'To Do', 'label' => 'todo', 'order' => '1'],
            ['name' => 'In Progress', 'label' => 'in_progress', 'order' => '2'],
            ['name' => 'Review', 'label' => 'review', 'order' => '3'],
            ['name' => 'Done', 'label' => 'done', 'order' => '4'],
        ];

        // Create statuses for each project
        foreach ($projects as $project) {
            // Create default statuses for each project
            foreach ($defaultStatuses as $status) {
                Status::create([
                    'project_id' => $project->id,
                    'name' => $status['name'],
                    'label' => $status['label'],
                    'order' => $status['order'],
                ]);
            }
            
            // Add some custom statuses for some projects (randomly)
            if (rand(0, 1)) {
                $customStatuses = [
                    ['name' => 'Blocked', 'label' => 'blocked', 'order' => '5'],
                    ['name' => 'Cancelled', 'label' => 'cancelled', 'order' => '6'],
                ];
                
                foreach ($customStatuses as $status) {
                    Status::create([
                        'project_id' => $project->id,
                        'name' => $status['name'],
                        'label' => $status['label'],
                        'order' => $status['order'],
                    ]);
                }
            }
        }
    }
}
