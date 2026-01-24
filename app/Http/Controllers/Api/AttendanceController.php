<?php

namespace App\Http\Controllers\Api;

use App\Events\PresenceRegistered;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Log;
use App\Models\Presence;
use App\Models\User;
use App\Services\FaceRecognitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class AttendanceController extends Controller
{

    public function index(){
        $presences = Attendance::with('user', 'course')->get();
        return response()->json($presences);
    }

    public function generate(Request $request){
        $plainCode = "Patrice";

        $presence = Presence::create([
            'user_id' => $request->user_id,
            'course_id' => $request->course_id,
            'presence_code' => Hash::make($plainCode),
        ]);

        return response()->json([
            'code' => $plainCode
        ]);
    }
    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255',
        ]);

        $student = User::where('role', 'student')->get()
            ->first(function ($user) use ($request) {
                return Hash::check($request->code, $user->presence_code);
            });

        if (!$student) {
            return response()->json(['message' => 'Code invalide'], 404);
        }
        else
        {
            Log::create([
                'user_id' => $student->id,
                'action' => 'Code de présence vérifié',
                'description' => 'Le code de présence a été vérifié avec succès pour l\'utilisateur ID='.$student->id
            ]);
        }

        // Cours actif

        $course = Course::where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->whereHas('enrollments', function($q) use($student){
                $q->where('student_id', $student->id);
            })
            ->first();

        if(!$course){
            return response()->json(['message' => 'Aucun cours actif trouvé'], 404);
        }

        return response()->json([
            'student' => [
                'id' => $student->id,
                'nom' => $student->nom,
                'prenom' => $student->prenom,
                'photo_reference' => $student->photo_reference,
            ],
        ]);
    }

    public function checkIn(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'course_id'  => 'required|exists:courses,id',
            'device_id'  => 'nullable|string'
        ]);

        // Empêcher double pointage
        $exists = Attendance::where('student_id', $request->student_id)
            ->where('course_id', $request->course_id)
            ->where('status', 'in_progress')
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Présence déjà en cours'
            ], 409);
        }

        $attendance = Attendance::create([
            'student_id' => $request->student_id,
            'course_id'  => $request->course_id,
            'check_in_at'=> now(),
            'check_out_at'=> now(),
            'device_id'  => $request->device_id
        ]);

        return response()->json([
            'message' => 'Présence démarrée',
            'attendance_id' => $attendance->id
        ]);
    }

    public function checkOut(Request $request)
    {
        $request->validate([
            'attendance_id' => 'required|exists:attendances,id'
        ]);

        $attendance = Attendance::findOrFail($request->attendance_id);

        if ($attendance->status !== 'in_progress') {
            return response()->json([
                'message' => 'Présence déjà clôturée'
            ], 409);
        }

        $attendance->check_out_at = now();
        $attendance->duration_minutes =
            Carbon::parse($attendance->check_in_at)
                ->diffInMinutes($attendance->check_out_at);

        $attendance->status = 'completed';
        $attendance->save();

        return response()->json([
            'message' => 'Présence validée',
            'duration_minutes' => $attendance->duration_minutes
        ]);
    }

    public function validateCode(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'course_id' => 'required'
        ]);

        $presence = Presence::where('course_id', $request->course_id)
            ->whereNull('started_at')
            ->latest()
            ->first();

        if (!$presence || !Hash::check($request->code, $presence->presence_code)) {
            return response()->json(['message' => 'Code invalide'], 403);
        }

        $presence->update([
            'user_id' => $request->user()->id,
            'started_at' => now()
        ]);

        return response()->json(['message' => 'Présence démarrée']);
    }

    public function end(Request $request)
    {
        $presence = Presence::where('user_id', $request->user()->id)
            ->whereNull('ended_at')
            ->latest()
            ->first();

        $presence->update([
            'ended_at' => now()
        ]);

        return response()->json(['message' => 'Présence terminée']);
    }

    public function store(Request $request)

    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
            'check_in_at' => 'nullable|date|before:check_out_at',
            'check_out_at' => 'nullable|date|after:check_in_at',

        ]);

        $attendance = Attendance::create([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
            'check_in_at' => $request->check_in_at,
            'check_out_at' => $request->check_out_at,
            'duration_minutes' => $request->check_in_at && $request->check_out_at ?
                Carbon::parse($request->check_in_at)
                    ->diffInMinutes($request->check_out_at) : null,
            'status' => $request->check_in_at && $request->check_out_at ? 'completed' : 'in_progress',
            'device_id' => $request->device_id
        ]);

        return response()->json($attendance);
    }


}
