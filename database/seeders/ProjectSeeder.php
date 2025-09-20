<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Management;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get users to associate as project owners
        $users = User::all();
        
        // If no users exist, create a test user
        if ($users->isEmpty()) {
            $users = collect([
                User::factory()->create([
                    'name' => 'Project Owner',
                    'email' => 'project@example.com',
                ])
            ]);
        }
        
        // Get managements to associate with projects
        $managements = Management::all();
        
        // If no managements exist, create some using the ManagementSeeder
        if ($managements->isEmpty()) {
            $this->call(ManagementSeeder::class);
            $managements = Management::all();
        }
        
        // Get departments to associate with projects
        $departments = Department::all();
        
        // If no departments exist, create some using the DepartmentSeeder
        if ($departments->isEmpty()) {
            $this->call(DepartmentSeeder::class);
            $departments = Department::all();
        }
        
        // Get branches to associate with projects
        $branches = Branch::all();
        
        // If no branches exist, create some using the BranchSeeder
        if ($branches->isEmpty()) {
            $this->call(BranchSeeder::class);
            $branches = Branch::all();
        }

        // Project status options
        $statuses = ['pending', 'approved', 'in_progress', 'completed'];

        // Create 20 project records
        for ($i = 1; $i <= 20; $i++) {
            // Generate random dates
            $startDate = now()->subDays(rand(30, 60));
            $endDate = now()->addDays(rand(30, 180));
            $estimatedDate = now()->addDays(rand(15, 150));
            
            $project = Project::create([
                'name' => [
                    'en' => "Project $i",
                    'ar' => "مشروع $i"
                ],
                'owner_id' => $users->random()->id,
                'key' => 'PRJ' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'description' => [
                    'en' => "This is a description for Project $i",
                    'ar' => "هذا وصف للمشروع $i"
                ],
                'start_datetime' => $startDate,
                'end_datetime' => $endDate,
                'estimated_datetime' => $estimatedDate,
                'status' => $statuses[array_rand($statuses)],
                'notes' => "Additional notes for Project $i",
            ]);
            
            // Attach random users to each project (1-5 users)
            $randomUsers = $users->random(rand(1, min(5, $users->count())));
            $project->users()->attach($randomUsers->pluck('id')->toArray());
            
            // Attach random managements to each project (1-2 managements)
            $randomManagements = $managements->random(rand(1, min(2, $managements->count())));
            $project->managements()->attach($randomManagements->pluck('id')->toArray());
            
            // Attach random departments to each project (1-3 departments)
            $randomDepartments = $departments->random(rand(1, min(3, $departments->count())));
            $project->departments()->attach($randomDepartments->pluck('id')->toArray());
            
            // Attach random branches to each project (1-2 branches)
            $randomBranches = $branches->random(rand(1, min(2, $branches->count())));
            $project->branches()->attach($randomBranches->pluck('id')->toArray());
        }
    }
}
