<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::apiResource('leagues', \App\Http\Controllers\LeaguesController::class);
Route::apiResource('players', \App\Http\Controllers\PlayersController::class);
Route::apiResource('teams', \App\Http\Controllers\TeamsController::class);
Route::resource('tournaments', \App\Http\Controllers\TournamentsController::class);
Route::apiResource('matches', \App\Http\Controllers\MatchesController::class);

Route::put('leagues/{id}', "\App\Http\Controllers\LeaguesController@update");

/*Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});*/
