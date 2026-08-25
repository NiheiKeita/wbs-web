<?php

use App\Http\Controllers\Api\MlbController;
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

Route::middleware('basicauth')->prefix('mlb')->group(function () {
    Route::get('games/today', [MlbController::class, 'todayGames']);
    Route::get('games/{gamePk}/live', [MlbController::class, 'liveGame']);
    Route::get('roster/{team}', [MlbController::class, 'roster']);
});
