<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Topic;

class TopicSeeder extends Seeder
{
    public function run()
    {
        $webDev = Topic::create([
            'name' => 'Web Development',
            'description' => 'Kursus terkait pengembangan web',
            'parent_id' => null,
        ]);

        $frontend = Topic::create([
            'name' => 'Frontend',
            'description' => 'HTML, CSS, JS, React, Vue',
            'parent_id' => $webDev->id,
        ]);

        $backend = Topic::create([
            'name' => 'Backend',
            'description' => 'Node.js, Laravel, Django',
            'parent_id' => $webDev->id,
        ]);

        $dataScience = Topic::create([
            'name' => 'Data Science',
            'description' => 'Analisis data dan Machine Learning',
            'parent_id' => null,
        ]);
    }
}
