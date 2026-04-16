<?php

namespace App\Http\Controllers;

use App\Models\Touriste;
use Illuminate\Http\Request;

class TouristeController extends Controller
{
    // Afficher tous les touristes
    public function index()
    {
        $touristes = Touriste::with('utilisateur')->get();
        return response()->json($touristes);
    }

    // Afficher un touriste spécifique
    public function show($id)
    {
        $touriste = Touriste::with('utilisateur')->find($id);
        if (!$touriste) {
            return response()->json(['message' => 'Touriste non trouvé'], 404);
        }
        return response()->json($touriste);
    }

    // Créer un nouveau touriste
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'ville' => 'required|string|max:100',
            'utilisateurs_id' => 'required|exists:utilisateurs,id',
        ]);

        $touriste = Touriste::create($validatedData);

        return response()->json([
            'message' => 'Touriste créé avec succès',
            'touriste' => $touriste
        ], 201);
    }

    // Mettre à jour un touriste existant
    public function update(Request $request, $id)
    {
        $touriste = Touriste::find($id);
        if (!$touriste) {
            return response()->json(['message' => 'Touriste non trouvé'], 404);
        }

        $validatedData = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'telephone' => 'sometimes|required|string|max:20',
            'ville' => 'sometimes|required|string|max:100',
            'utilisateurs_id' => 'sometimes|required|exists:utilisateurs,id',
        ]);

        $touriste->update($validatedData);

        return response()->json([
            'message' => 'Touriste mis à jour avec succès',
            'touriste' => $touriste
        ]);
    }

    // Supprimer un touriste
    public function destroy($id)
    {
        $touriste = Touriste::find($id);
        if (!$touriste) {
            return response()->json(['message' => 'Touriste non trouvé'], 404);
        }

        $touriste->delete();

        return response()->json(['message' => 'Touriste supprimé avec succès']);
    }
}