<?php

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

Route::post('login', [\App\Http\Controllers\PassportController::class, 'login']);

Route::group([/*'middleware' => 'auth:api'*/], function () {
//    Route::apiResource('leagues', \App\Http\Controllers\LeaguesController::class);
//    Route::apiResource('players', \App\Http\Controllers\PlayersController::class);
//    Route::apiResource('teams', \App\Http\Controllers\TeamsController::class);
//    Route::apiResource('tournaments', \App\Http\Controllers\TournamentsController::class);
//    Route::apiResource('matches', \App\Http\Controllers\MatchesController::class);
    Route::apiResources(
        [
            'leagues' => \App\Http\Controllers\LeaguesController::class,
            'players' => \App\Http\Controllers\PlayersController::class,
            'teams' => \App\Http\Controllers\TeamsController::class,
            'tournaments' => \App\Http\Controllers\TournamentsController::class,
            'matches' => \App\Http\Controllers\MatchesController::class,
            'vetoes' => \App\Http\Controllers\VetoesController::class,
        ],
        /*[
            \App\Http\Controllers\LeaguesController::class,
            \App\Http\Controllers\PlayersController::class,
            \App\Http\Controllers\TeamsController::class,
            \App\Http\Controllers\TournamentsController::class,
            \App\Http\Controllers\MatchesController::class,
        ]*/
    );

    Route::get('players', [\App\Http\Controllers\PlayersController::class, 'index']);
    Route::get('players/{player}', [\App\Http\Controllers\PlayersController::class, 'show']);
//
//    Route::put('leagues/{id}', "\App\Http\Controllers\LeaguesController@update");
});

Route::post('leagues/factory/{count}', [\App\Http\Controllers\LeaguesController::class, 'factory']);
Route::post('matches/factory/{count}', [\App\Http\Controllers\MatchesController::class, 'factory']);
Route::post('teams/factory/{count}', [\App\Http\Controllers\TeamsController::class, 'factory']);
Route::post('vetoes/factory/{count}', [\App\Http\Controllers\VetoesController::class, 'factory']);
Route::post('tournaments/factory/{count}', [\App\Http\Controllers\TournamentsController::class, 'factory']);

/*Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});*/
