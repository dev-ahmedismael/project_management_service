<?php

namespace Database\Seeders;

use App\Models\Vision;
use Illuminate\Database\Seeder;

class VisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 20 vision records
        for ($i = 1; $i <= 20; $i++) {
            Vision::create([
                'description' => [
                    'en' => "Vision $i Description",
                    'ar' => "وصف الرؤية $i"
                ],
            ]);
        }
    }
}
