<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:etudiant,enseignant,benevole,admin',
            'photo_reference' => 'nullable|image'
        ]);

        if ($request->hasFile('photo_reference')) {
            $data['photo_reference'] = $request->file('photo_reference')->store('images/references', 'public');
        }

        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        $token = $user->generateApiToken();

        return response()->json([
            'token' => $token,
            'user' => $user->only(['id','nom','prenom','email','role'])
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Identifiants invalides'], 401);
        }

        $token = $user->generateApiToken();

        return response()->json([
            'token' => $token,
            'user' => $user->only(['id','nom','prenom','email','role'])
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Déconnexion réussie.']);
    }
}
