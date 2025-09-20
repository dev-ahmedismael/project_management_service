<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        
        // Create a default admin user if not exists
        if (!User::where('username', 'admin')->exists()) {
            User::create([
                'first_name' => 'Admin',
                'last_name' => 'User',
                'username' => 'admin',
                'email' => 'admin@example.com',
                'phone' => '+966500000001',
                'password' => bcrypt('password'),
                'status' => 'active',
            ]);
        }
        
        // Create a default test user if not exists
        if (!User::where('username', 'testuser')->exists()) {
            User::create([
                'first_name' => 'Test',
                'last_name' => 'User',
                'username' => 'testuser',
                'email' => 'test@example.com',
                'phone' => '+966500000000',
                'password' => bcrypt('password'),
                'status' => 'active',
            ]);
        }
        
        // Create 20 additional users
        for ($i = 1; $i <= 20; $i++) {
            $firstName = $faker->firstName;
            $lastName = $faker->lastName;
            $username = strtolower($firstName . '.' . $lastName . $i);
            $email = $username . '@example.com';
            
            // Skip if user already exists
            if (User::where('username', $username)->orWhere('email', $email)->exists()) {
                continue;
            }
            
            User::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'username' => $username,
                'email' => $email,
                'phone' => '+9665' . $faker->numerify('########'),
                'password' => bcrypt('password'),
                'status' => $faker->randomElement(['active', 'inactive']),
            ]);
        }
    }
}
