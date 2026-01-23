<?php

namespace App\Http\Controllers\Api;

use App\Models\Log;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Laravel\Sanctum\HasApiTokens;


class UserController extends Controller
{
    use HasApiTokens;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::all();
        return response()->json($user);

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
        $validated = $request -> validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => '',
            //'role' => 'in:user,etudiant,enseignant,benevole,admin',
            'role' => 'in:user,student,teacher,volunteer,admin',
            'photo_reference' => 'nullable|image'
        ]);
        $user = User::create($validated);
        return response()->json($user, 201);


    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return User::find($id)->toJson();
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
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($request->all());

        Log::create([
            'user_id' => auth()->id(),
            'action' => 'Modification de l\'utilisateur',
            'description' => 'Modification de l\'utilisateur: ' . $user->name . 'avec l\'identifiant: ' . $user->email
        ]);
        return response()->json(['message' => 'Utilisateur mis à jour avec succès', 'user' => $user]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        Log::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression utilisateur',
            'description' => 'Utilisateur supprimé : '.$user->email
        ]);

        return response()->json(['message' => 'Utilisateur supprimé']);
    }
}
