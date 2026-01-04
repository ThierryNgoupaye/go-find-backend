<?php

use App\Http\Controllers\LocationController;
use App\Http\Controllers\MaisonController;
use App\Http\Controllers\ObjetVolesController;
use App\Http\Controllers\PassagerController;
use App\Http\Controllers\PieceController;
use App\Http\Controllers\TrajetController;
use App\Http\Controllers\UtilisateurController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->get('/getUsers', [UtilisateurController::class, 'getAllUsers']);


// user routes
Route::post('/signUp', [UtilisateurController::class, 'signUp']);
Route::post('/login', [UtilisateurController::class, 'login'])->name('login');
Route::post('/loginClient', [UtilisateurController::class, 'loginClient']);
Route::put('/update/{id_user}' ,[UtilisateurController::class, 'updateUser']);
Route::get('/getUsers' , [UtilisateurController::class, 'getAllUsers']);
Route::get('/username/{user}', [UtilisateurController::class, 'isUsernameExists']);
Route::get('/getClient/{id}', [UtilisateurController::class, 'getClient']);

//routes protégées
Route::group(['middleware' => 'auth:api'], function (){
    Route::get('/user', [UtilisateurController::class, 'getUser']);
    Route::post('/logout', [UtilisateurController::class, 'logout']);
});


//missing and found objects
Route::post('/register', [ObjetVolesController::class, 'registerObject']);
Route::get('/getMissing/{username}', [ObjetVolesController::class, 'getAllMissingObjects']);
Route::get('/getFound/{username}', [ObjetVolesController::class, 'getAllFoundObjects']);
Route::put('/find/{id_objet}/{usernameProp}', [ObjetVolesController::class, 'findObject']);
Route::post('/notify/{id_objet}', [ObjetVolesController::class, 'notify']);
Route::put('/updateO', [ObjetVolesController::class, 'update']);



// house routes
Route::post('/create', [MaisonController::class, 'registerHouse']);
Route::get('/search', [MaisonController::class, 'rechercherMaisonAlouer']);
Route::put('/update/{id_maison}', [MaisonController::class, 'updateHouse']);
Route::get('/getHouses', [MaisonController::class, 'getAllHouse']);
Route::get('/getHouseBail/{usernameBail}', [MaisonController::class, 'getHouseBaileur']);
//Route::get('/getNbre/{maison_id}', [MaisonController::class, 'getNbrePiece']);
Route::get('/getHouse/{maison_id}', [MaisonController::class,'getHouse']);


// piece routes
Route::post('/createP/{id_maison}', [PieceController::class, 'createPiece']);
Route::get('/getPrix/{id_piece}', [PieceController::class, 'getPrix']);
Route::get('/getDescription/{id_piece}', [PieceController::class, 'getDescription']);
Route::put('/updatePiece', [PieceController::class, 'updatePiece']);
Route::get('/getAll', [PieceController::class, 'getAllPiece']);
Route::get('/get/{id_maison}', [PieceController::class, 'getAllPieceMaison']);
Route::get('/piece/{piece}', [PieceController::class, 'getPiece']);


//Route::get('/getState/{id_piece}', [PieceController::class, 'getEtat']);
//Route::get('/number/{id_maison}', [PieceController::class, 'nombrePieceMaison']);


//Location routes
Route::post('/rentOutPiece/{id_piece}', [LocationController::class, 'rentOut']);
//Route::post('/rentOutHouse/{id_maison}', [LocationController::class, 'rentOutHouse']);


//Trajet Route
Route::post('/createT', [TrajetController::class, 'createTrajet']);
Route::get('/getTrajet', [TrajetController::class, 'getAllTrajet']);
Route::put('/updateT/{id_trajet}', [TrajetController::class, 'updateTrajet']);
Route::get('/getNbre/{id_trajet}', [TrajetController::class, 'getNbrePaces']);


//Passagers route

Route::post('/createP', [PassagerController::class, 'createPassager']);
Route::get('/getPassagers/{id_trajet}', [PassagerController::class, 'getAllPassager']);
Route::get('/getnbre/{id_trajet}', [PassagerController::class, 'getNbrePLaceTrajet']);



