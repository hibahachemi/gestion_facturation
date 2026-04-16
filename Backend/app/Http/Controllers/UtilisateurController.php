<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    public function index()
    {
        return Utilisateur::all();
    }

    public function store(Request $request)
    {
        return Utilisateur::create($request->all());
    }

    public function show($id)
    {
        return Utilisateur::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $user = Utilisateur::findOrFail($id);
        $user->update($request->all());
        return $user;
    }

    public function destroy($id)
    {
        Utilisateur::destroy($id);
        return response()->json(['message' => 'Utilisateur supprimé']);
    }
}