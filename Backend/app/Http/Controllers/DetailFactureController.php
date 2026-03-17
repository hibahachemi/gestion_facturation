<?php

namespace App\Http\Controllers;

use App\Models\DetailFacture;
use Illuminate\Http\Request;

class DetailFactureController extends Controller
{

    // afficher toutes les lignes de factures
    public function index()
    {
        return DetailFacture::with('facture','produit')->get();
    }

    // créer une ligne de facture
    public function store(Request $request)
    {

        $request->validate([
            'facture_id' => 'required|exists:factures,id',
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|integer|min:1',
            'prix' => 'required|numeric'
        ]);

        $detail = DetailFacture::create([

            'facture_id' => $request->facture_id,
            'produit_id' => $request->produit_id,
            'quantite' => $request->quantite,
            'prix' => $request->prix,
            'tva' => $request->tva,
            'total' => $request->quantite * $request->prix

        ]);

        return response()->json($detail,201);

    }

    // afficher une ligne
    public function show($id)
    {
        return DetailFacture::with('produit','facture')->findOrFail($id);
    }

    // modifier ligne facture
    public function update(Request $request,$id)
    {

        $detail = DetailFacture::findOrFail($id);

        $detail->update([

            'produit_id' => $request->produit_id,
            'quantite' => $request->quantite,
            'prix' => $request->prix,
            'tva' => $request->tva,
            'total' => $request->quantite * $request->prix

        ]);

        return response()->json($detail);

    }

    // supprimer ligne facture
    public function destroy($id)
    {

        $detail = DetailFacture::findOrFail($id);

        $detail->delete();

        return response()->json([
            "message" => "Ligne facture supprimée"
        ]);

    }

}