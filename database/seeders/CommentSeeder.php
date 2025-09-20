<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get tasks to associate with comments
        $tasks = Task::all();
        
        // If no tasks exist, create some using the TaskSeeder
        if ($tasks->isEmpty()) {
            $this->call(TaskSeeder::class);
            $tasks = Task::all();
        }
        
        // Get projects to associate with comments
        $projects = Project::all();
        
        // If no projects exist, create some using the ProjectSeeder
        if ($projects->isEmpty()) {
            $this->call(ProjectSeeder::class);
            $projects = Project::all();
        }
        
        // Get users to associate as comment authors
        $users = User::all();
        
        // If no users exist, create a test user
        if ($users->isEmpty()) {
            // Check if user already exists
            $username = 'commentuser';
            $email = 'comment@example.com';
            
            if (!User::where('username', $username)->orWhere('email', $email)->exists()) {
                $users = collect([
                    User::create([
                        'first_name' => 'Comment',
                        'last_name' => 'User',
                        'username' => $username,
                        'email' => $email,
                        'phone' => '+966500000004',
                        'password' => bcrypt('password'),
                        'status' => 'active',
                    ])
                ]);
            } else {
                // Use existing user
                $users = User::where('username', $username)->orWhere('email', $email)->get();
            }
        }

        // Create 20 comment records
        for ($i = 1; $i <= 20; $i++) {
            // Decide whether to comment on a task or a project
            $isTaskComment = rand(0, 1) === 1;
            
            if ($isTaskComment && !$tasks->isEmpty()) {
                $task = $tasks->random();
                
                Comment::create([
                    'author' => $users->random()->id,
                    'model_type' => 'App\\Models\\Task',
                    'model_id' => $task->id,
                    'comment' => $this->getRandomComment('task'),
                ]);
            } elseif (!$projects->isEmpty()) {
                $project = $projects->random();
                
                Comment::create([
                    'author' => $users->random()->id,
                    'model_type' => 'App\\Models\\Project',
                    'model_id' => $project->id,
                    'comment' => $this->getRandomComment('project'),
                ]);
            }
        }
    }
    
    /**
     * Get a random comment based on the model type.
     */
    private function getRandomComment(string $type): string
    {
        $taskComments = [
            'This task needs more clarification on the requirements.',
            'I\'ve started working on this task. Will update progress soon.',
            'The implementation is more complex than initially estimated.',
            'I\'ve completed the task. Please review.',
            'Found a bug while testing. Need to fix before completion.',
            'Need help with this task. Can someone assist?',
            'Updated the implementation based on feedback.',
            'This task is blocked by another task.',
            'Added additional test cases to ensure quality.',
            'Documentation has been updated for this feature.',
        ];
        
        $projectComments = [
            'The project is progressing well according to the timeline.',
            'We need to schedule a meeting to discuss project priorities.',
            'The client has requested additional features for this project.',
            'Budget constraints might affect the project scope.',
            'Team performance on this project has been excellent.',
            'We need to address the technical debt in this project.',
            'Project documentation needs to be updated.',
            'Stakeholders are satisfied with the current progress.',
            'We should consider adding more resources to this project.',
            'The project deadline might need to be extended.',
        ];
        
        return $type === 'task' ? $taskComments[array_rand($taskComments)] : $projectComments[array_rand($projectComments)];
    }
}
