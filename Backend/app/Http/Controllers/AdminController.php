<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Afficher tous les admins
    public function index()
    {
        $admins = Admin::with('utilisateur')->get();
        return response()->json($admins);
    }

    // Afficher un admin spécifique
    public function show($id)
    {
        $admin = Admin::with('utilisateur')->find($id);
        if (!$admin) {
            return response()->json(['message' => 'Admin non trouvé'], 404);
        }
        return response()->json($admin);
    }

    // Créer un nouvel admin
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6',
            'role' => 'required|string|max:50',
            'utilisateurs_id' => 'required|exists:utilisateurs,id',
        ]);

        $admin = Admin::create($validatedData);

        return response()->json([
            'message' => 'Admin créé avec succès',
            'admin' => $admin
        ], 201);
    }

    // Mettre à jour un admin existant
    public function update(Request $request, $id)
    {
        $admin = Admin::find($id);
        if (!$admin) {
            return response()->json(['message' => 'Admin non trouvé'], 404);
        }

        $validatedData = $request->validate([
            'email' => 'sometimes|required|email|unique:admins,email,' . $id,
            'password' => 'sometimes|required|string|min:6',
            'role' => 'sometimes|required|string|max:50',
            'utilisateurs_id' => 'sometimes|required|exists:utilisateurs,id',
        ]);

        // Le mutator setPasswordAttribute gère le hash automatiquement
        $admin->update($validatedData);

        return response()->json([
            'message' => 'Admin mis à jour avec succès',
            'admin' => $admin
        ]);
    }

    // Supprimer un admin
    public function destroy($id)
    {
        $admin = Admin::find($id);
        if (!$admin) {
            return response()->json(['message' => 'Admin non trouvé'], 404);
        }

        $admin->delete();

        return response()->json(['message' => 'Admin supprimé avec succès']);
    }

    // Vérifier le rôle d'un admin
    public function checkRole($id, $role)
    {
        $admin = Admin::find($id);
        if (!$admin) {
            return response()->json(['message' => 'Admin non trouvé'], 404);
        }

        return response()->json([
            'admin_id' => $admin->id,
            'has_role' => $admin->hasRole($role)
        ]);
    }
}