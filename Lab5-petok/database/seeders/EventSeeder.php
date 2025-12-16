<?php

namespace Database\Seeders;

use App\Enums\EventTypeStatus;
use App\Models\Event;
use App\Models\Organizer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $faker = Faker::create();

        $organizers = Organizer::all();

//        'name',
//        'description',
//        'status',
//        'organizer_id',

        foreach (range(1, 20) as $index) {
            Event::query()
                ->create([
                    'name' => $faker->name,
                    'description' => $faker->text(50),
                    'status' => EventTypeStatus::cases()[array_rand(EventTypeStatus::cases())]->value,
                    'organizer_id' => $organizers->random()->id,
                    'due_date' => $faker->date(),
                ]);
        }
    }
}
