<?php

namespace App\Http\Controllers;

use App\Models\Guide;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    // Afficher tous les guides
    public function index()
    {
        $guides = Guide::with(['utilisateur', 'reservations'])->get();
        return response()->json($guides);
    }

    // Afficher un guide spécifique
    public function show($id)
    {
        $guide = Guide::with(['utilisateur', 'reservations'])->find($id);
        if (!$guide) {
            return response()->json(['message' => 'Guide non trouvé'], 404);
        }
        return response()->json($guide);
    }

    // Créer un nouveau guide
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'deplome' => 'required|string|max:255',
            'etude' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'ville' => 'required|string|max:100',
            'utilisateurs_id' => 'required|exists:utilisateurs,id',
        ]);

        $guide = Guide::create($validatedData);

        return response()->json([
            'message' => 'Guide créé avec succès',
            'guide' => $guide
        ], 201);
    }

    // Mettre à jour un guide existant
    public function update(Request $request, $id)
    {
        $guide = Guide::find($id);
        if (!$guide) {
            return response()->json(['message' => 'Guide non trouvé'], 404);
        }

        $validatedData = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'deplome' => 'sometimes|required|string|max:255',
            'etude' => 'sometimes|required|string|max:255',
            'telephone' => 'sometimes|required|string|max:20',
            'ville' => 'sometimes|required|string|max:100',
            'utilisateurs_id' => 'sometimes|required|exists:utilisateurs,id',
        ]);

        $guide->update($validatedData);

        return response()->json([
            'message' => 'Guide mis à jour avec succès',
            'guide' => $guide
        ]);
    }

    // Supprimer un guide
    public function destroy($id)
    {
        $guide = Guide::find($id);
        if (!$guide) {
            return response()->json(['message' => 'Guide non trouvé'], 404);
        }

        $guide->delete();

        return response()->json(['message' => 'Guide supprimé avec succès']);
    }
}