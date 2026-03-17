<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\DetailFacture;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{

    public function index()
    {

        return Facture::with('client')->latest()->get();

    }

    public function store(Request $request)
    {

        $facture = Facture::create([

            'reference' => 'FAC-'.time(),

            'client_id' => $request->client_id,

            'date' => now(),

            'total_ht' => $request->total_ht,

            'total_tva' => $request->total_tva,

            'total_ttc' => $request->total_ttc,

            'statut' => 'non_payee'

        ]);

        foreach($request->produits as $p){

            DetailFacture::create([

                'facture_id' => $facture->id,

                'produit_id' => $p['produit_id'],

                'quantite' => $p['quantite'],

                'prix' => $p['prix'],

                'tva' => $p['tva'],

                'total' => $p['quantite'] * $p['prix']

            ]);

        }

        return response()->json($facture);

    }

    public function show($id)
    {

        return Facture::with('client','details.produit')->findOrFail($id);

    }

    public function destroy($id)
    {

        $facture = Facture::findOrFail($id);

        $facture->delete();

        return response()->json([
            "message"=>"Facture supprimée"
        ]);

    }

    public function pdf($id)
    {

        $facture = Facture::with('client','details.produit')->findOrFail($id);

        $pdf = Pdf::loadView('factures.pdf',compact('facture'));

        return $pdf->download('facture-'.$facture->reference.'.pdf');

    }

}