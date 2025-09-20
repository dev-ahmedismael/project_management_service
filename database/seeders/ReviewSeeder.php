<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Review;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get tasks to associate with reviews
        $tasks = Task::all();
        
        // If no tasks exist, create some using the TaskSeeder
        if ($tasks->isEmpty()) {
            $this->call(TaskSeeder::class);
            $tasks = Task::all();
        }
        
        // Get projects to associate with reviews
        $projects = Project::all();
        
        // If no projects exist, create some using the ProjectSeeder
        if ($projects->isEmpty()) {
            $this->call(ProjectSeeder::class);
            $projects = Project::all();
        }
        
        // Get users to associate as review authors
        $users = User::all();
        
        // If no users exist, create a test user
        if ($users->isEmpty()) {
            // Check if user already exists
            $username = 'reviewuser';
            $email = 'review@example.com';
            
            if (!User::where('username', $username)->orWhere('email', $email)->exists()) {
                $users = collect([
                    User::create([
                        'first_name' => 'Review',
                        'last_name' => 'User',
                        'username' => $username,
                        'email' => $email,
                        'phone' => '+966500000005',
                        'password' => bcrypt('password'),
                        'status' => 'active',
                    ])
                ]);
            } else {
                // Use existing user
                $users = User::where('username', $username)->orWhere('email', $email)->get();
            }
        }

        // Keep track of created reviews to avoid duplicates
        $createdReviews = [];
        
        // Create up to 20 review records (might be less if we run out of unique combinations)
        $attempts = 0;
        $created = 0;
        
        while ($created < 20 && $attempts < 100) { // Limit attempts to prevent infinite loop
            $attempts++;
            
            // Decide whether to review a task or a project
            $isTaskReview = rand(0, 1) === 1;
            
            // Select random user
            $author = $users->random()->id;
            
            if ($isTaskReview && !$tasks->isEmpty()) {
                $task = $tasks->random();
                $modelType = 'App\\Models\\Task';
                $modelId = $task->id;
            } elseif (!$projects->isEmpty()) {
                $project = $projects->random();
                $modelType = 'App\\Models\\Project';
                $modelId = $project->id;
            } else {
                continue; // Skip if no tasks or projects
            }
            
            // Check if this combination already exists in our tracking array
            $key = "$author-$modelType-$modelId";
            if (in_array($key, $createdReviews)) {
                continue; // Skip this combination
            }
            
            // Check if this combination already exists in the database
            if (Review::where('author', $author)
                ->where('model_type', $modelType)
                ->where('model_id', $modelId)
                ->exists()) {
                continue; // Skip this combination
            }
            
            // Create the review
            Review::create([
                'author' => $author,
                'model_type' => $modelType,
                'model_id' => $modelId,
                'revive' => (string)rand(1, 5), // Rating from 1 to 5
            ]);
            
            // Track this combination
            $createdReviews[] = $key;
            $created++;
        }
    }
}
