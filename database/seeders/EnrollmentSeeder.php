<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $course = Course::first();
        $students = User::where('role', 'student')->get();

        foreach ($students as $student) {
            Enrollment::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
            ]);
        }
    }
}
