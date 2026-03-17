<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\DetailFactureController;
use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// CLIENTS API

Route::apiResource('clients', ClientController::class);


// PRODUITS API

Route::apiResource('produits', ProduitController::class);


// FACTURES API

Route::get('/factures', [FactureController::class,'index']);

Route::post('/factures', [FactureController::class,'store']);

Route::get('/factures/{id}', [FactureController::class,'show']);

Route::delete('/factures/{id}', [FactureController::class,'destroy']);

Route::get('/factures/{id}/pdf', [FactureController::class,'pdf']);


// DETAIL FACTURES

Route::apiResource('detail-factures', DetailFactureController::class);