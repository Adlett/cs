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

Route::get('login', [\App\Http\Controllers\PassportController::class, 'login']);

Route::group(['middleware' => 'auth:sanctum'], function () {
//    Route::apiResource('leagues', \App\Http\Controllers\LeaguesController::class);
//    Route::apiResource('players', \App\Http\Controllers\PlayersController::class);
//    Route::apiResource('teams', \App\Http\Controllers\TeamsController::class);
//    Route::apiResource('tournaments', \App\Http\Controllers\TournamentsController::class);
//    Route::apiResource('matches', \App\Http\Controllers\MatchesController::class);
    Route::apiResources(
        [
//            'leagues' => \App\Http\Controllers\LeaguesController::class,
//            'players' => \App\Http\Controllers\PlayersController::class,
//            'teams' => \App\Http\Controllers\TeamsController::class,
//            'tournaments' => \App\Http\Controllers\TournamentsController::class,
//            'matches' => \App\Http\Controllers\MatchesController::class,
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
    Route::get('check-login', [\App\Http\Controllers\PassportController::class, 'checkLogin']);

    Route::put('players', [\App\Http\Controllers\PlayersController::class, 'update']);
    Route::get('players/current-data', [\App\Http\Controllers\PlayersController::class, 'currentData']);
    Route::post('players/invite', [\App\Http\Controllers\PlayersController::class, 'invite']);
    Route::post('matches/find', [\App\Http\Controllers\MatchesController::class, 'find']);
    Route::post('players/accept-invite/{id}', [\App\Http\Controllers\PlayersController::class, 'acceptInvite']);
    Route::post('players/decline-invite/{id}', [\App\Http\Controllers\PlayersController::class, 'declineInvite']);
    Route::post('players/revoke-invite/{id}', [\App\Http\Controllers\PlayersController::class, 'revokeInvite']);
    Route::post('matches/room', [\App\Http\Controllers\MatchesController::class, 'room']);
    Route::post('matches/exit-room', [\App\Http\Controllers\MatchesController::class, 'exitRoom']);
    Route::get('players/available', [\App\Http\Controllers\PlayersController::class, 'availableForGame']);
    Route::post('matches/turn-side', [\App\Http\Controllers\MatchesController::class, 'turnSide']);
    Route::post('matches/drop-player', [\App\Http\Controllers\MatchesController::class, 'dropPlayer']);

    Route::post('images', [\App\Http\Controllers\PlayersController::class, 'saveImage']);
    Route::post('images/delete/{id}', [\App\Http\Controllers\PlayersController::class, 'deleteImage']);
    Route::post('matches', [\App\Http\Controllers\MatchesController::class, 'store']);
    Route::post('matches/stop-search', [\App\Http\Controllers\MatchesController::class, 'stopSearch']);

    Route::post('players/exit-lobby', [\App\Http\Controllers\PlayersController::class, 'exitLobby']);
    Route::delete('invites/d-a', [\App\Http\Controllers\PlayersController::class, 'clear_invites']);//delete all

    Route::post('players/accept-game/{id}', [\App\Http\Controllers\PlayersController::class, 'acceptGame']);
    Route::post('matches/decline-game/{id}', [\App\Http\Controllers\MatchesController::class, 'declineGame']);

    Route::delete('matches/d-a', [\App\Http\Controllers\MatchesController::class, 'clear_matches']);//delete all
//
//    Route::put('leagues/{id}', "\App\Http\Controllers\LeaguesController@update");

    Route::post('friends/{player}', [\App\Http\Controllers\FriendsController::class, 'sendFriendRequest']);
    Route::post('friends/accept/{player}', [\App\Http\Controllers\FriendsController::class, 'acceptFriendRequest']);
    Route::post('friends/decline/{player}', [\App\Http\Controllers\FriendsController::class, 'declineFriendRequest']);
    Route::get('friends', [\App\Http\Controllers\FriendsController::class, 'getFriends']);
    Route::get('friends/waiting', [\App\Http\Controllers\FriendsController::class, 'getWaitingFriends']);
    Route::delete('friends/{player}', [\App\Http\Controllers\FriendsController::class, 'removeFriend']);
});


Route::get('players', [\App\Http\Controllers\PlayersController::class, 'index']);
Route::get('players/top', [\App\Http\Controllers\PlayersController::class, 'top']);
Route::get('players/{player}', [\App\Http\Controllers\PlayersController::class, 'show']);

Route::post('leagues/factory/{count}', [\App\Http\Controllers\LeaguesController::class, 'factory']);
Route::post('matches/factory/{count}', [\App\Http\Controllers\MatchesController::class, 'factory']);
Route::post('teams/factory/{count}', [\App\Http\Controllers\TeamsController::class, 'factory']);
Route::post('vetoes/factory/{count}', [\App\Http\Controllers\VetoesController::class, 'factory']);
Route::post('tournaments/factory/{count}', [\App\Http\Controllers\TournamentsController::class, 'factory']);


Route::get('refs/sex', [\App\Http\Controllers\ReferenceController::class, 'sex']);
Route::get('refs/countries', [\App\Http\Controllers\ReferenceController::class, 'country']);
Route::get('refs/cities', [\App\Http\Controllers\ReferenceController::class, 'city']);
Route::get('refs/maps', [\App\Http\Controllers\ReferenceController::class, 'maps']);
Route::get('refs/invite-statuses', [\App\Http\Controllers\ReferenceController::class, 'inviteStatus']);
Route::get('refs/mode', [\App\Http\Controllers\ReferenceController::class, 'mode']);
Route::get('refs/format', [\App\Http\Controllers\ReferenceController::class, 'format']);

Route::apiResource('leagues', \App\Http\Controllers\LeaguesController::class);

Route::get('/matches', [\App\Http\Controllers\MatchesController::class, 'index']);
Route::get('/matches/{match}', [\App\Http\Controllers\MatchesController::class, 'show']);
/*Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});*/
