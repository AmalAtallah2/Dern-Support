<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserrController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/', function () {
    return 'Hello Eng.';
});


Route::prefix('userrs')->group(function () {
    Route::get('/', [UserrController::class, 'index']);
    Route::get('/{id}', [UserrController::class, 'show']);
    Route::post('/', [UserrController::class, 'post']);
    Route::put('/{id}', [UserrController::class, 'update']);
    Route::delete('/{id}', [UserrController::class, 'destroy']);
    Route::get('/logout', [UserrController::class, 'logout']);
    });
