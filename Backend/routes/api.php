<?php   


use App\Http\Controllers\GuideController;
use App\Http\Controllers\TouristeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);


Route::apiResource('/guides', GuideController::class);
Route::apiResource('/touristes', TouristeController::class);
Route::apiResource('/reservations', ReservationController::class);
Route::apiResource('/utilisateurs', UtilisateurController::class);

Route::get('admin/dashboard',[AdminController::class,'dashboard']);