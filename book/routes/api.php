<?php

use App\Http\Controllers\BookController;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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

// Define una ruta con el prefijo 'v1' y el método GET para verificar el estado del servicio.
// Devuelve una respuesta en formato JSON con el mensaje 'servicio OK' y un código HTTP 200 (OK).
Route::prefix("v1")->get('/check-service', function () {
    return response()->json(['message' => 'servicio OK'], Response::HTTP_OK);
});

// Define un grupo de rutas con el prefijo 'v1' para versionar la API.
// Dentro de este grupo, registra un conjunto de rutas RESTful para el recurso 'book' usando el controlador 'BookController'.
Route::prefix('v1')->group(function () {
    Route::apiResource('book', BookController::class);
});
