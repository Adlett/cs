<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {



//    $players = \App\Models\Player::whereIn('id', [2,3])->pluck('steam_id')->toArray();
//    dd($players);

//    $match = \App\Models\TempMatch::first();

//    \App\Helpers\RemoteServerHelper::available();
//    \App\Helpers\RemoteMatchHelper::create($match);

//    $team1 = \App\Models\TempTeam::first();

//    \App\Helpers\RemoteTeamHelper::create();
//    \App\Helpers\RemoteTeamHelper::create();

//    \App\Helpers\RemoteTeamHelper::addUser(21, ['76561198800327191', '76561198077188568', '76561198140777850', '76561197998265784', '76561197960287930', '76561198071596952'], 'test nickname');
//    \App\Helpers\RemoteTeamHelper::delete(20);

    return view('welcome', ['id' => request()->get('id'), 'token' => request()->get('token'), 'matchId' => request()->get('matchId')]);
});

Route::get('/{id}', function ($id) {
    return view('welcome', ['id' => $id]);
});

Route::get('login', [\App\Http\Controllers\PassportController::class, 'login']);
