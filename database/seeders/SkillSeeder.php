<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Languages
        Skill::create(['name' => 'PHP', 'category' => 'language', 'proficiency' => 90, 'order' => 1]);
        Skill::create(['name' => 'JavaScript', 'category' => 'language', 'proficiency' => 85, 'order' => 2]);
        Skill::create(['name' => 'HTML/CSS', 'category' => 'language', 'proficiency' => 95, 'order' => 3]);
        Skill::create(['name' => 'SQL', 'category' => 'language', 'proficiency' => 80, 'order' => 4]);

        // Frameworks
        Skill::create(['name' => 'Laravel', 'category' => 'framework', 'proficiency' => 90, 'order' => 1]);
        Skill::create(['name' => 'Vue.js', 'category' => 'framework', 'proficiency' => 75, 'order' => 2]);
        Skill::create(['name' => 'React', 'category' => 'framework', 'proficiency' => 70, 'order' => 3]);
        Skill::create(['name' => 'Tailwind CSS', 'category' => 'framework', 'proficiency' => 85, 'order' => 4]);

        // Tools
        Skill::create(['name' => 'Git', 'category' => 'tool', 'proficiency' => 85, 'order' => 1]);
        Skill::create(['name' => 'Docker', 'category' => 'tool', 'proficiency' => 70, 'order' => 2]);
        Skill::create(['name' => 'Composer', 'category' => 'tool', 'proficiency' => 90, 'order' => 3]);
        Skill::create(['name' => 'NPM', 'category' => 'tool', 'proficiency' => 80, 'order' => 4]);
    }
}

