<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use App\Models\User;
use App\Models\Course;

class Presence extends Model
{
    use HasFactory, Notifiable;

    protected $fillable= [
        'user_id',
        'student_id',
        'course_id',
        'date_presence',
        'check_in_at',
        'check_out_at',
        'heure_presence',
        'statut',
        'image_capturee'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
