<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('courses')->insert([
            'title' => 'Mathématiques',
            'description' => 'Cours de mathématiques',
            // Si la colonne 'teacher_id' n'existe pas encore dans votre DB,
            // vous devez soit la créer via une migration, soit la retirer d'ici.
            'teacher_id' => 2,
            'start_time' => '2026-01-22 02:21:31',
            'end_time' => '2026-01-22 04:51:31',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $teacher = User::where('role', 'teacher')->first();

        if (!$teacher) {
            $teacher = User::factory()->create([
                'nom' => 'Professeur Par Défaut',
                'role' => 'teacher',
                'email' => 'teacher@example.com',
            ]);
        }

        Course::create([
            'title' => 'Mathématiques',
            'description' => 'Cours de mathématiques',
            'teacher_id' => $teacher->id,
            'start_time' => now()->subMinutes(30),
            'end_time' => now()->addHours(2),
        ]);

        Course::create([
            'title' => 'Informatique',
            'description' => 'Cours informatique',
            'teacher_id' => $teacher->id,
            'start_time' => now()->addDay(),
            'end_time' => now()->addDay()->addHours(2),
        ]);
    }
}
