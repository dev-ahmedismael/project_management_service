<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get tasks to associate with activity logs
        $tasks = Task::all();
        
        // If no tasks exist, create some using the TaskSeeder
        if ($tasks->isEmpty()) {
            $this->call(TaskSeeder::class);
            $tasks = Task::all();
        }
        
        // Get projects to associate with activity logs
        $projects = Project::all();
        
        // If no projects exist, create some using the ProjectSeeder
        if ($projects->isEmpty()) {
            $this->call(ProjectSeeder::class);
            $projects = Project::all();
        }
        
        // Get users to associate with activity logs
        $users = User::all();
        
        // If no users exist, create a test user
        if ($users->isEmpty()) {
            // Check if user already exists
            $username = 'activityloguser';
            $email = 'activitylog@example.com';
            
            if (!User::where('username', $username)->orWhere('email', $email)->exists()) {
                $users = collect([
                    User::create([
                        'first_name' => 'Activity',
                        'last_name' => 'Log User',
                        'username' => $username,
                        'email' => $email,
                        'phone' => '+966500000006',
                        'password' => bcrypt('password'),
                        'status' => 'active',
                    ])
                ]);
            } else {
                // Use existing user
                $users = User::where('username', $username)->orWhere('email', $email)->get();
            }
        }

        // Action types
        $actions = [
            ['en' => 'created', 'ar' => 'تم الإنشاء'],
            ['en' => 'updated', 'ar' => 'تم التحديث'],
            ['en' => 'deleted', 'ar' => 'تم الحذف'],
            ['en' => 'assigned', 'ar' => 'تم التعيين'],
            ['en' => 'completed', 'ar' => 'تم الإكمال'],
        ];

        // Create 20 activity log records
        for ($i = 1; $i <= 20; $i++) {
            // Decide whether to log activity for a task or a project
            $isTaskLog = rand(0, 1) === 1;
            
            // Select a random action
            $action = $actions[array_rand($actions)];
            
            if ($isTaskLog && !$tasks->isEmpty()) {
                $task = $tasks->random();
                $user = $users->random();
                
                // Generate appropriate old and new values based on action
                $oldValue = null;
                $newValue = null;
                
                if ($action['en'] === 'created') {
                    $newValue = json_encode([
                        'title' => $task->title,
                        'description' => $task->description,
                        'type' => $task->type,
                        'priority' => $task->priority,
                    ]);
                } elseif ($action['en'] === 'updated') {
                    $oldValue = json_encode([
                        'title' => $task->title,
                        'priority' => $task->priority,
                    ]);
                    $newValue = json_encode([
                        'title' => $task->title . ' (Updated)',
                        'priority' => $task->priority === 'high' ? 'critical' : 'high',
                    ]);
                } elseif ($action['en'] === 'assigned') {
                    $oldValue = json_encode(['assignee_id' => null]);
                    $newValue = json_encode(['assignee_id' => $user->id]);
                }
                
                ActivityLog::create([
                    'model_type' => 'App\\Models\\Task',
                    'model_id' => $task->id,
                    'user_id' => $user->id,
                    'action' => $action,
                    'old_value' => $oldValue,
                    'new_value' => $newValue,
                    'description' => [
                        'en' => "Task {$action['en']}",
                        'ar' => "المهمة {$action['ar']}",
                    ],
                ]);
            } elseif (!$projects->isEmpty()) {
                $project = $projects->random();
                $user = $users->random();
                
                // Generate appropriate old and new values based on action
                $oldValue = null;
                $newValue = null;
                
                if ($action['en'] === 'created') {
                    $newValue = json_encode([
                        'name' => $project->name,
                        'description' => $project->description,
                        'status' => $project->status,
                    ]);
                } elseif ($action['en'] === 'updated') {
                    $oldValue = json_encode([
                        'status' => $project->status,
                        'notes' => $project->notes,
                    ]);
                    $newValue = json_encode([
                        'status' => $project->status === 'pending' ? 'approved' : 'in_progress',
                        'notes' => $project->notes . ' (Updated)',
                    ]);
                }
                
                ActivityLog::create([
                    'model_type' => 'App\\Models\\Project',
                    'model_id' => $project->id,
                    'user_id' => $user->id,
                    'action' => $action,
                    'old_value' => $oldValue,
                    'new_value' => $newValue,
                    'description' => [
                        'en' => "Project {$action['en']}",
                        'ar' => "المشروع {$action['ar']}",
                    ],
                ]);
            }
        }
    }
}
