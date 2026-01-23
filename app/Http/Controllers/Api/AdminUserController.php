<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
            'nom' => 'required|string',
            'role' => 'required|in:student,teacher,volunteer,admin',
            'prenom' => 'nullable|string',
            //'role' => 'required|in:etudiant,enseignant,benevole,admin',
            'email' => 'nullable|email',
            'phone' => 'nullable|string'
        ]);

        $code = $request->role === 'student'
            ? strtoupper(Str::random(6))
            : null;

        $user = User::create([
            'nom' => request('nom'),
            'role' => request('role'),
            'prenom' => request('prenom'),
            'email' => request('email'),
            'phone' => request('phone'),
            'presence_code' => request('role') === 'student' ? $code : null,
        ]);

        // Envoyer une notification ou un email avec le code de présence si nécessaire

        /*if($code && $user->email) {
            // Logique d'envoi d'email ici
            Mail::to($user->email)->send(new PresenceCodeMail($code));
        }*/

        return response()->json([
            'message' => 'Utilisateur créé',
            'user' => $user,
        ], 201);
    }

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
