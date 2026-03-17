<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class ProduitController extends Controller
{

public function index()
{
return Produit::all();
}

public function store(Request $request)
{

$request->validate([
'nom'=>'required',
'reference'=>'required',
'prix'=>'required|numeric',
'tva'=>'required|numeric'
]);

$produit = Produit::create($request->all());

return response()->json($produit);

}

public function show($id)
{
return Produit::findOrFail($id);
}

public function update(Request $request,$id)
{

$produit = Produit::findOrFail($id);

$produit->update($request->all());

return response()->json($produit);

}

public function destroy($id)
{

Produit::destroy($id);

return response()->json([
'message'=>'Produit supprimé'
]);

}

}