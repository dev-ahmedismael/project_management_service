<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Database\Seeder;

class WorkLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get tasks to associate with work logs
        $tasks = Task::all();
        
        // If no tasks exist, create some using the TaskSeeder
        if ($tasks->isEmpty()) {
            $this->call(TaskSeeder::class);
            $tasks = Task::all();
        }
        
        // Get users to associate with work logs
        $users = User::all();
        
        // If no users exist, create a test user
        if ($users->isEmpty()) {
            // Check if user already exists
            $username = 'workloguser';
            $email = 'worklog@example.com';
            
            if (!User::where('username', $username)->orWhere('email', $email)->exists()) {
                $users = collect([
                    User::create([
                        'first_name' => 'WorkLog',
                        'last_name' => 'User',
                        'username' => $username,
                        'email' => $email,
                        'phone' => '+966500000003',
                        'password' => bcrypt('password'),
                        'status' => 'active',
                    ])
                ]);
            } else {
                // Use existing user
                $users = User::where('username', $username)->orWhere('email', $email)->get();
            }
        }

        // Create 20 work log records
        for ($i = 1; $i <= 20; $i++) {
            // Select a random task
            $task = $tasks->random();
            
            // Select a random user (preferably the task assignee if available)
            $user = $task->assignee_id ? User::find($task->assignee_id) : $users->random();
            
            WorkLog::create([
                'task_id' => $task->id,
                'user_id' => $user->id,
                'timesprint' => rand(30, 480), // Time spent in minutes (30 min to 8 hours)
                'notes' => $this->getRandomWorkLogNote(),
            ]);
        }
    }
    
    /**
     * Get a random work log note.
     */
    private function getRandomWorkLogNote(): string
    {
        $notes = [
            'Implemented the initial version of the feature.',
            'Fixed bugs in the implementation.',
            'Reviewed code and made necessary changes.',
            'Added unit tests for the feature.',
            'Refactored code to improve performance.',
            'Updated documentation.',
            'Pair programming session with team member.',
            'Investigated and fixed edge cases.',
            'Code review feedback implementation.',
            'Optimized database queries.',
            'Fixed UI issues on mobile devices.',
            'Added validation for user inputs.',
            'Implemented error handling.',
            'Created API documentation.',
            'Fixed integration issues with other modules.',
        ];
        
        return $notes[array_rand($notes)];
    }
}
