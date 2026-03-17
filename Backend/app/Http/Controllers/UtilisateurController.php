<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

public function register(Request $request)
{

$request->validate([
'email' => 'required|email|unique:utilisateurs',
'password' => 'required|min:6'
]);

$user = Utilisateur::create([
'email' => $request->email,
'password' => Hash::make($request->password)
]);

return response()->json([
'message' => 'Utilisateur créé',
'user' => $user
]);

}

public function login(Request $request)
{

$request->validate([
'email' => 'required|email',
'password' => 'required'
]);

$user = Utilisateur::where('email',$request->email)->first();

if(!$user || !Hash::check($request->password,$user->password)){

return response()->json([
'message'=>'Email ou mot de passe incorrect'
],401);

}

return response()->json([
'message'=>'Connexion réussie',
'user'=>$user
]);

}

}