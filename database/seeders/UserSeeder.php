<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nom' => 'admin',
            'prenom' => 'Patrice',
            'phone' => fake()->phoneNumber,
            'email' => 'admin@admin.com',
            'role' => 'admin',
            'password' => Hash::make('admin123')
        ]);

        User::create([
            'nom' => 'Prof',
            'prenom' => 'Joseph',
            'phone' => fake()->phoneNumber,
            'email' => 'teacher@presence.com',
            'role' => 'teacher',
            'password' => Hash::make('teacher')
        ]);

        User::create([
            'nom' => 'Bénévole',
            'prenom' => 'Sarah',
            'phone' => fake()->phoneNumber,
            'email' => 'volunteer@presence.com',
            'role' => 'volunteer',
        ]);

        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'nom' => "Étudiant $i",
                'prenom' => fake()->lastName,
                'phone' => fake()->phoneNumber,
                'email' => "student$i@presence.test",
                'role' => 'student',
                'password' => ('password'),
                'presence_code' => Hash::make('CODE'.$i),
            ]);
        }
    }
}
