<?php

namespace App\Http\Controllers\Api;

use App\Events\PresenceRegistered;
use App\Models\Course;
use App\Models\Log;
use App\Models\Presence;
use App\Models\User;
use App\Services\FaceRecognitionService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PresenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $presences = Presence::with('user', 'course')->get();
        return response()->json($presences);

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
            'image_capturee' => 'null|image|max:2048',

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
