<?php

use App\Http\Controllers\UsuarioController;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::prefix("v1")->get('/check-service', function () {
    return response()->json(["message"=>"Servicio READY"],Response::HTTP_OK);
});
Route::prefix("v1")->group(function () {
    Route::apiResource("usuarios", UsuarioController::class);
});