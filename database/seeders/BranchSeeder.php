<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get users to associate as branch managers
        $users = User::all();
        
        // If no users exist, create a test user
        if ($users->isEmpty()) {
            $users = collect([
                User::factory()->create([
                    'name' => 'Branch Manager',
                    'email' => 'branch@example.com',
                ])
            ]);
        }

        // Sample countries for branches
        $countries = [1, 2, 3, 4, 5]; // Assuming country IDs
        
        // Sample cities
        $cities = ['Riyadh', 'Jeddah', 'Dammam', 'Cairo', 'Dubai', 'Doha', 'Kuwait', 'Manama', 'Muscat', 'Abu Dhabi'];
        
        // Sample districts
        $districts = ['North District', 'South District', 'East District', 'West District', 'Central District'];
        
        // Status options
        $statuses = ['active', 'inactive'];

        // Create 20 branch records
        for ($i = 1; $i <= 20; $i++) {
            $city = $cities[array_rand($cities)];
            $district = $districts[array_rand($districts)];
            
            Branch::create([
                'manager_id' => $users->random()->id,
                'country_id' => $countries[array_rand($countries)],
                'name' => [
                    'en' => "Branch $i - $city",
                    'ar' => "فرع $i - $city"
                ],
                'code' => 'BR' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'building_number' => rand(100, 999),
                'street' => "Street " . rand(1, 100),
                'district' => $district,
                'city' => $city,
                'postal_code' => rand(10000, 99999),
                'lat' => rand(20, 30) + rand(0, 1000000) / 1000000,
                'long' => rand(30, 50) + rand(0, 1000000) / 1000000,
                'dimensions' => json_encode(['width' => rand(10, 50), 'length' => rand(20, 100)]),
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}
