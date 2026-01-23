<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Attendance extends Model
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'user_id',
        'student_id',
        'course_id',
        'check_in_at',
        'check_out_at',
        'duration_minutes',
        'status',
        'device_id',
        'total_minutes',
        'pdf_path',
        'generated_at'
    ];

    public function student() {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course() {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function presences() {
        return $this->hasMany(Presence::class);
    }
}
