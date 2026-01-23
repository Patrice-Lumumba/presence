<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $student = User::where('role', 'student')->first();
        $course = Course::first();

        Attendance::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'check_in_at' => now()->subHours(),
            'check_out_at' => now(),
            'duration_minutes' => 60,
            'status' => 'completed'
        ]);
    }
}
