<?php

namespace Database\Seeders;

use App\Models\Organizer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Faker\Factory as Faker;

class OrganizerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


//'full_name',
//'email',
//'phone',
    public function run(): void
    {
        //

        $faker = Faker::create();

        foreach (range(1, 20) as $index) {
            Organizer::query()->create([
                'full_name' => $faker->name,
                'email' => $faker->unique()->safeEmail(),
                'phone' => $faker->phoneNumber,
            ]);
        }
    }
}
