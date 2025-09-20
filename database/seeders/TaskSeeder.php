<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Sprint;
use App\Models\Status;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get projects to associate with tasks
        $projects = Project::all();
        
        // If no projects exist, create some using the ProjectSeeder
        if ($projects->isEmpty()) {
            $this->call(ProjectSeeder::class);
            $projects = Project::all();
        }
        
        // Get statuses to associate with tasks
        $statuses = Status::all();
        
        // If no statuses exist, create some using the StatusSeeder
        if ($statuses->isEmpty()) {
            $this->call(StatusSeeder::class);
            $statuses = Status::all();
        }
        
        // Get sprints to associate with tasks
        $sprints = Sprint::all();
        
        // If no sprints exist, create some using the SprintSeeder
        if ($sprints->isEmpty()) {
            $this->call(SprintSeeder::class);
            $sprints = Sprint::all();
        }
        
        // Get users to associate as assignees and assigned_by
        $users = User::all();
        
        // If no users exist, create a test user
        if ($users->isEmpty()) {
            // Check if user already exists
            $username = 'taskuser';
            $email = 'task@example.com';
            
            if (!User::where('username', $username)->orWhere('email', $email)->exists()) {
                $users = collect([
                    User::create([
                        'first_name' => 'Task',
                        'last_name' => 'User',
                        'username' => $username,
                        'email' => $email,
                        'phone' => '+966500000002',
                        'password' => bcrypt('password'),
                        'status' => 'active',
                    ])
                ]);
            } else {
                // Use existing user
                $users = User::where('username', $username)->orWhere('email', $email)->get();
            }
        }

        // Task types
        $types = ['task', 'bug', 'story', 'epic'];
        
        // Task priorities
        $priorities = ['low', 'medium', 'high', 'critical'];
        
        // Create 20 task records
        for ($i = 1; $i <= 20; $i++) {
            // Select a random project
            $project = $projects->random();
            
            // Get statuses for this project
            $projectStatuses = $statuses->where('project_id', $project->id);
            
            // If no statuses for this project, skip
            if ($projectStatuses->isEmpty()) {
                continue;
            }
            
            // Get sprints for this project
            $projectSprints = $sprints->where('project_id', $project->id);
            
            // Generate random dates
            $startDate = now()->subDays(rand(1, 14));
            $endDate = now()->addDays(rand(1, 30));
            
            $task = Task::create([
                'project_id' => $project->id,
                'status_id' => $projectStatuses->random()->id,
                'assignee_id' => $users->random()->id,
                'title' => "Task $i: " . $this->getRandomTaskTitle(),
                'description' => $this->getRandomTaskDescription(),
                'type' => $types[array_rand($types)],
                'priority' => $priorities[array_rand($priorities)],
                'assigned_by' => $users->random()->id,
                'start_datetime' => $startDate,
                'end_datetime' => $endDate,
            ]);
            
            // Attach random sprints to each task (1-2 sprints if available)
            if (!$projectSprints->isEmpty()) {
                $randomSprintCount = min(2, $projectSprints->count());
                $randomSprints = $projectSprints->random($randomSprintCount);
                $task->sprints()->attach($randomSprints->pluck('id')->toArray());
            }
        }
    }
    
    /**
     * Get a random task title.
     */
    private function getRandomTaskTitle(): string
    {
        $titles = [
            'Implement user authentication',
            'Fix navigation menu bug',
            'Create dashboard layout',
            'Optimize database queries',
            'Add export to PDF feature',
            'Update user documentation',
            'Refactor legacy code',
            'Implement API endpoints',
            'Create unit tests',
            'Design mobile responsive layout',
            'Fix cross-browser compatibility issues',
            'Implement search functionality',
            'Add data validation',
            'Create user onboarding flow',
            'Implement file upload feature',
        ];
        
        return $titles[array_rand($titles)];
    }
    
    /**
     * Get a random task description.
     */
    private function getRandomTaskDescription(): string
    {
        $descriptions = [
            'This task involves implementing secure user authentication using JWT tokens.',
            'Fix the navigation menu that collapses incorrectly on mobile devices.',
            'Create a responsive dashboard layout with charts and key metrics.',
            'Optimize slow database queries to improve performance.',
            'Add functionality to export reports to PDF format.',
            'Update the user documentation to reflect recent changes.',
            'Refactor legacy code to follow modern coding standards.',
            'Implement RESTful API endpoints for the new features.',
            'Create comprehensive unit tests for the core functionality.',
            'Design a responsive layout that works well on mobile devices.',
            'Fix compatibility issues in Firefox and Safari browsers.',
            'Implement full-text search functionality across all content.',
            'Add client-side and server-side validation for all forms.',
            'Create an intuitive onboarding flow for new users.',
            'Implement secure file upload with validation and virus scanning.',
        ];
        
        return $descriptions[array_rand($descriptions)];
    }
}
