<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        "message" => "Bienvenue dans l'API FacturePro"
    ]);
});