<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * REGISTER
     */
    public function register(Request $request)
    {
        // VALIDATION
        $request->validate([
            'email' => 'required|email|unique:utilisateurs,email',
            'password' => 'required|min:6',
            'role' => 'required|in:touriste,guide,admin',
        ]);

        // CREATE USER
        $user = Utilisateur::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json([
            'message' => 'Compte créé avec succès',
            'user' => $user
        ], 201);
    }

    /**
     * LOGIN
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // CHECK USER
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect'
            ], 401);
        }

        $user = Auth::user();

        return response()->json([
            'message' => 'Connexion réussie',
            'user' => $user,
            'role' => $user->role,
            // token optionnel si tu utilises Sanctum
        ]);
    }

    /**
     * LOGOUT
     */
    public function logout()
    {
        Auth::logout();

        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }
}