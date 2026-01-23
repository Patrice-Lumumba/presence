<?php

namespace App\Http\Controllers\Api;

use App\Events\PresenceRegistered;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Log;
use App\Models\Presence;
use App\Models\User;
use App\Services\FaceRecognitionService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class PresenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $presences = Attendance::with('user', 'course')->get();
        return response()->json($presences);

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

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)

    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
            'image_capturee' => 'nullable|image|max:2048',

        ]);

        // Sauvegarde temporaire de l'image dans le dossier public/presences'
        $imagePath = $request->file('image_capturee')->store('presences', 'public');

        $user = User::find($request->user_id);
        $referencePath = storage_path('app/public/' . $user->photo_reference);

        $result = FaceRecognitionService::verifyFace(storage_path('app/public/' . $imagePath), $referencePath);

        if($result['match'] && $result['confidence'] >= 0.85){
            $presence = Presence::create([
                'user_id' => $user->id,
                'course_id' => $request->course_id,
                'date_presence' => now()->toDateString(),
                'heure_presence' => now()->toTimeString(),
                'statut' => 'present',
                'image_capturee' => $imagePath,
            ]);

            event(new PresenceRegistered($presence));

            return response()->json(['message' => 'Présence validée', 'presence' => $presence]);
        }

        return response()->json(['message' => 'Visage non reconnu'], 401);

    }

    public function verifyFace(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'image_capturee' => 'required|image|max:2048',
        ]);

    }
    /* public function store(Request $request)
     {
         $request->validate([
             'image' => 'required|image|max:5120', // max 5MB
             'course_id' => 'required|exists:courses,id',
             'declared_user_id' => 'nullable|exists:users,id'
         ]);

         $course = Course::findOrFail($request->course_id);
         $declaredUser = $request->declared_user_id ? User::find($request->declared_user_id) : null;

         // sauvegarde temporaire sur storage/app/public/captures
         $path = $request->file('image')->store('images/captures', 'public');
         $absPath = storage_path('app/public/' . $path);

         // si l'app envoie declared_user_id on préfère vérifier contre sa photo_reference
         if ($declaredUser && $declaredUser->photo_reference) {
             $referencePath = storage_path('app/public/' . $declaredUser->photo_reference);
             $result = FaceRecognitionService::verifyFace($absPath, $referencePath);

             if ($result && isset($result['confidence']) && $result['confidence'] >= config('app.face_threshold', 0.85)) {
                 // valid presence
                 $presence = Presence::create([
                     'user_id' => $declaredUser->id,
                     'course_id' => $course->id,
                     'date_presence' => now()->toDateString(),
                     'heure_presence' => now()->toTimeString(),
                     'statut' => 'présent',
                     'image_capturee' => $path,
                     'confidence' => $result['confidence']
                 ]);

                 // log
                 Log::create([
                     'user_id' => auth()->id(),
                     'action' => 'Présence validée',
                     'description' => 'Présence validée pour user_id='.$declaredUser->id.' course_id='.$course->id
                 ]);

                 // broadcast
                 event(new PresenceRegistered($presence));

                 return response()->json(['message' => 'Présence validée', 'presence' => $presence], 200);
             } else {
                 // non reconnu
                 Log::create([
                     'user_id' => auth()->id(),
                     'action' => 'Échec reconnaissance',
                     'description' => 'Reconnaissance échouée pour declared_user_id='.$declaredUser->id
                 ]);
                 return response()->json(['message' => 'Visage non reconnu', 'detail' => $result], 422);
             }
         }

         // Sinon - on peut comparer avec tous les étudiants du cours (batch)
         $students = $course->etudiants()->whereNotNull('photo_reference')->get();
         $referencePaths = [];
         $studentMap = [];
         foreach ($students as $idx => $s) {
             $referencePaths[] = storage_path('app/public/' . $s->photo_reference);
             $studentMap[$idx] = $s->id;
         }

         if (count($referencePaths) === 0) {
             return response()->json(['message' => 'Pas de références photos disponibles pour ce cours.'], 422);
         }

         $batchResult = FaceRecognitionService::batchVerify($absPath, $referencePaths);

         if (!$batchResult || !isset($batchResult['best'])) {
             return response()->json(['message' => 'Erreur de vérification'], 500);
         }

         $best = $batchResult['best'];
         $bestIndex = $best['index'] ?? null;
         $confidence = $best['confidence'] ?? null;

         if ($best && $best['verified'] && $confidence !== null && $confidence >= config('app.face_threshold', 0.85)) {
             $matchedUserId = $studentMap[$bestIndex];

             $presence = Presence::create([
                 'user_id' => $matchedUserId,
                 'course_id' => $course->id,
                 'date_presence' => now()->toDateString(),
                 'heure_presence' => now()->toTimeString(),
                 'statut' => 'présent',
                 'image_capturee' => $path,
                 'confidence' => $confidence
             ]);

             Log::create([
                 'user_id' => auth()->id(),
                 'action' => 'Présence validée (batch)',
                 'description' => 'Présence validée user_id='.$matchedUserId.' course_id='.$course->id
             ]);

             event(new PresenceRegistered($presence));

             return response()->json(['message' => 'Présence validée', 'presence' => $presence], 200);
         } else {
             Log::create([
                 'user_id' => auth()->id(),
                 'action' => 'Échec reconnaissance (batch)',
                 'description' => 'Aucune correspondance suffisante pour course_id='.$course->id
             ]);

             return response()->json(['message' => 'Visage non reconnu (aucune correspondance suffisante)', 'best' => $best], 422);
         }
     }*/

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
