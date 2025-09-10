<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Topic;
use App\Models\Language;
use App\Models\User;
use Faker\Factory as Faker;

class CourseSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $users = User::all();
        $topics = Topic::all();
        $languages = Language::all();

        foreach(range(1, 10) as $i){
            Course::create([
                'title' => $faker->sentence(5),
                'description' => $faker->paragraph(3),
                'short_description' => $faker->sentence(),
                'price' => $faker->numberBetween(50, 500),
                'discount_rate' => $faker->numberBetween(0, 50),
                'thumbnail_url' => $faker->imageUrl(640, 480, 'education'),
                'level' => $faker->randomElement(['ALL LEVEL', 'BEGINNER', 'INTERMEDIATE', 'ADVANCE']),
                'topic_id' => $topics->random()->id,
                'language_id' => $languages->random()->id,
                'created_by_id' => $users->random()->id,
            ]);
        }
    }
}
