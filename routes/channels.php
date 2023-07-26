<?php

use App\Helpers\GetCurrentData;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('player.{playerId}', function ($player, $playerId){
    $approvedInviteExists = \App\Models\Invite::where('player_id', $player->id)
        ->where('inviter_id', $playerId)
        ->where('status', \App\Helpers\StatusHelper::INVITE_STATUS_APPROVED)
        ->exists();
    if($player->id == $playerId || $approvedInviteExists){
        return ((array)new GetCurrentData())['data'];
    }
    return null;
//    return $player->id == $playerId || \App\Models\Invite::where('player_id', $player->id)->where('inviter_id', $playerId)
//        ->where('status', \App\Helpers\StatusHelper::INVITE_STATUS_APPROVED)->exists();
});

Broadcast::channel('match.{matchId}', function ($player, $matchId){
    if(\App\Models\TempTeamPlayer::where('temp_match_id', $matchId)->where('player_id', $player->id)->exists()){
        $s = new \App\Helpers\GetPlayersSearchGameWithYou($matchId);
        return ['player_search_game_with_you' => $s->data];
    }
    return null;
});

//Broadcast::channel('game.accepted.{matchId}', function ($player, $matchId){
//    //для отображения количества принявших игру игроков
//    return \App\Models\TempTeamPlayer::where('temp_match_id', $matchId)->where('player_id', $player->id)->exists();
//});
//
//Broadcast::channel('player.dropped.{playerId}', function ($player, $playerId){
//    return $player->id == $playerId;
//});
//
//Broadcast::channel('game.found.{matchId}', function ($player, $matchId){
//    //для оповещения, что игра найдена и ее надо принять
//    return \App\Models\TempTeamPlayer::where('temp_match_id', $matchId)->where('player_id', $player->id)
//        ->where('status', \App\Helpers\StatusHelper::TEMP_PLAYER_STATUS_SEARCH)->exists();
//});
//
//Broadcast::channel('my_invites.{playerId}', function($player, $playerId){
//    //для оповещения, что игрока пригласили
//    return $player->id == $playerId;
//});
//
//Broadcast::channel('invite.{inviteId}', function($player, $inviteId){
//    //для оповещения, что приглашение игрока принято или отклонено
//    return \App\Models\Invite::where('id', $inviteId)->where('inviter_id', $player->id)
//        ->where('status', \App\Helpers\StatusHelper::INVITE_STATUS_NEW)->exists();
//});
//
//Broadcast::channel('my.turn_to_vote.{playerId}', function($player, $playerId){
//    //для оповещения, что игрок должен проголосовать
//    return $player->id == $playerId;
//});
//
//Broadcast::channel('match.vetoes.{matchId}', function($player, $matchId){
//    //для оповещения, что был создан голос против или за какую-либо карту
//    return \App\Models\TempTeamPlayer::where('temp_match_id', $matchId)->where('player_id', $player->id)->exists();
//});
//
//Broadcast::channel('player.entered_in_room.{matchId}', function($player, $matchId){
//    //для оповещения, что игрок вошел в комнату и занял какую-то сторону
//    return \App\Models\TempTeamPlayer::where('temp_match_id', $matchId)->where('player_id', $player->id)->exists();
//});
//
//Broadcast::channel('player.exited_from_room.{matchId}', function($player, $matchId){
//    //для оповещения, что игрок вышел из комнаты
//    return \App\Models\TempTeamPlayer::where('temp_match_id', $matchId)->where('player_id', $player->id)->exists();
//});
