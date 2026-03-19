<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Client\ClientController;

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

Route::get('/getSliders', [ClientController::class, 'getApiSliders']); #Slides y favoritos

Route::get('/getFirst', [ClientController::class, 'getApiFirst']); #Primeras 5 propiedades
Route::get('/getLatest', [ClientController::class, 'getApiLatest']); #Ultimas 5 propiedades

Route::get('/getProperties', [ClientController::class, 'getApiProperties']); #Todas las propiedades
Route::get('/getProperty/{slug}', [ClientController::class, 'getApiProperty']); #Muestra los detalles de una propiedad

Route::get('/getFilteredProperties', [ClientController::class, 'getApiFilteredProperties']); #Filtros limit,

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});