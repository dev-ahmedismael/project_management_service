<?php

namespace Database\Seeders;

use App\Enums\V1\Profile\Gender;
use App\Enums\V1\Profile\MaritalStatus;
use App\Enums\V1\Profile\ScheduleType;
use App\Models\Branch;
use App\Models\Country;
use App\Models\Department;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Initialize faker
        $faker = Faker::create();
        
        // Get all users
        $users = User::all();
        
        // If no users exist, create a test user
        if ($users->isEmpty()) {
            // Check if user already exists
            $username = 'testuser';
            $email = 'test@example.com';
            
            if (!User::where('username', $username)->orWhere('email', $email)->exists()) {
                $users = collect([
                    User::create([
                        'first_name' => 'Test',
                        'last_name' => 'User',
                        'username' => $username,
                        'email' => $email,
                        'phone' => '+966500000000',
                        'password' => bcrypt('password'),
                        'status' => 'active',
                    ])
                ]);
            } else {
                // Use existing user
                $users = User::where('username', $username)->orWhere('email', $email)->get();
            }
        }
        
        // Get departments, branches, and countries (if any)
        $departments = Department::all();
        $branches = Branch::all();
       

        // Skills for random assignment
        $skillsList = [
            ['PHP', 'Laravel', 'MySQL', 'API Development', 'Unit Testing'],
            ['JavaScript', 'Vue.js', 'React', 'CSS', 'HTML'],
            ['Project Management', 'Agile', 'Scrum', 'Team Leadership', 'Strategic Planning'],
            ['UI/UX Design', 'Figma', 'Adobe XD', 'Wireframing', 'User Research'],
            ['DevOps', 'Docker', 'Kubernetes', 'CI/CD', 'AWS'],
            ['Data Analysis', 'Python', 'SQL', 'Machine Learning', 'Visualization'],
        ];
        
        // Strength points for random assignment
        $strengthPointsList = [
            ['Problem Solving', 'Analytical Thinking', 'Attention to Detail', 'Fast Learner'],
            ['Communication', 'Teamwork', 'Leadership', 'Adaptability'],
            ['Time Management', 'Organization', 'Multitasking', 'Prioritization'],
            ['Creativity', 'Innovation', 'Critical Thinking', 'Strategic Planning'],
            ['Customer Focus', 'Negotiation', 'Conflict Resolution', 'Relationship Building'],
        ];
        
        // Weakness points for random assignment
        $weaknessPointsList = [
            ['Public Speaking', 'Delegation', 'Work-Life Balance'],
            ['Impatience', 'Perfectionism', 'Overthinking'],
            ['Risk Aversion', 'Self-Criticism', 'Difficulty Saying No'],
            ['Detail Orientation', 'Technical Writing', 'Networking'],
            ['Handling Criticism', 'Procrastination', 'Meeting Deadlines'],
        ];
        
        // Religions for random assignment
        $religions = ['Islam', 'Christianity', 'Judaism', 'Hinduism', 'Buddhism', 'Other', null];
        
        // Create a profile for each user if they don't have one already
        foreach ($users as $index => $user) {
            // Skip if user already has a profile
            if ($user->profile) {
                continue;
            }
            
            // Generate unique employee number
            $empNumber = 'EMP' . str_pad($index + 1000, 5, '0', STR_PAD_LEFT);
            
            // Generate unique national ID (10 digits)
            $nationalID = '1' . $faker->unique()->numerify('#########');
            
            // Create profile
            Profile::create([
                'user_id' => $user->id,
                'job_id' => null, // Assuming job_id is nullable
                'department_id' => $departments->isNotEmpty() ? $departments->random()->id : null,
                'branch_id' => $branches->isNotEmpty() ? $branches->random()->id : null,
                'city' => $faker->city,
                'emp_number' => $empNumber,
                'full_name' => $user->first_name . ' ' . $user->last_name,
                'nationalID' => $nationalID,
                'birthday' => $faker->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
                'gender' => $faker->randomElement(array_column(Gender::cases(), 'value')),
                'marital_status' => $faker->randomElement(array_column(MaritalStatus::cases(), 'value')),
                'religion' => $faker->randomElement($religions),
                'skills' => json_encode($skillsList[array_rand($skillsList)]),
                'strength_points' => json_encode($strengthPointsList[array_rand($strengthPointsList)]),
                'weakness_points' => json_encode($weaknessPointsList[array_rand($weaknessPointsList)]),
                'schedule_type' => $faker->randomElement(array_column(ScheduleType::cases(), 'value')),
            ]);
        }
    }
}
