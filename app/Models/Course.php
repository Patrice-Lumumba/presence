<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Course extends Model
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'title',
        'code_cours',
        'teacher_id',
        'start_time',
        'end_time',
        'enseignant_id',
    ];

    public function enseignant()
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }

    public function etudiants()
    {
        return $this->belongsToMany(User::class);
    }

    public function presences()
    {
        return $this->hasMany(Presence::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, User::class);
    }
}
