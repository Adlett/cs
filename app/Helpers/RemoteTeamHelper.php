<?php

namespace App\Helpers;

use App\Models\Player;
use App\Models\TempTeam;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RemoteTeamHelper
{

    public static function create(/*TempTeam $team*/)
    {
        $array = [
//            "team_id" => 1,
            "name" => "test team " . rand(1,100),
            'public_team' => true,
        ];

        /*foreach ($team->players as $teamPlayer){
            $player = $teamPlayer->player;
            $array['auth_name'][$player->steam_id] = [
                'name' => $player->nickname,
                'captain' => false,
                'coach' => false
            ];
        }*/

        $userApi = env('SERVER_USER_API');

        $url = 'https://api.igl.kz/api/teams';

        $createTeamResult = Http::withHeaders([
            'user-api' => $userApi,
        ])->post($url, [$array]);

        $success = $createTeamResult->status() == 200;

        $remoteId = null;
        if($success){
            $remoteId = $createTeamResult->json('id');
        }

//        Log::error($remoteId);
        return ['success' => $success, 'id' => $remoteId];
//        \Log::error($createTeamResult->json('id'));
    }

    public static function addUser($teamId, $playerIds)
    {
        $array = [
            "id" => $teamId,
            "name" => "test team " . rand(1, 100),
            'public_team' => true,
        ];

        $players = Player::whereIn('id', $playerIds)->orderBy('rating', 'desc')->select(['steam_id', 'nickname'])->get()->toArray();

        foreach ($players as $k => $player){

            if($k == 0){
                $captain = true;
            } else {
                $captain = false;
            }
            $steamId = $player['steam_id'];
            $nickname = $player['nickname'];
            $array['auth_name'][$steamId] = [
                'name' => $nickname ?? 'empty nickname',
                'captain' => $captain,
                'coach' => false
            ];
        }

        $userApi = env('SERVER_USER_API');

        $url = 'https://api.igl.kz/api/teams';

        $createTeamResult = Http::withHeaders([
            'user-api' => $userApi,
        ])->put($url, [$array]);

        $success = $createTeamResult->status() == 200;

        $remoteId = null;
        if($success){
            $remoteId = $createTeamResult->json();
            Log::error($remoteId);
        } else {
            Log::error($createTeamResult->json());
            Log::error($createTeamResult->status());
        }

        return ['success' => $success, 'id' => $remoteId];
    }

    public static function deleteUser($teamId, $steamId)
    {
        $array = [
            "team_id" => $teamId,
            "steam_id" => $steamId,
        ];

        $userApi = env('SERVER_USER_API');

        $url = 'https://api.igl.kz/api/teams';

        $createTeamResult = Http::withHeaders([
            'user-api' => $userApi,
        ])->delete($url, [$array]);

        $success = $createTeamResult->status() == 200;

        $remoteId = null;
        if($success){
            $remoteId = $createTeamResult->json();
            Log::error($remoteId);
        } else {
            Log::error($createTeamResult->json());
            Log::error($createTeamResult->status());
        }

        return ['success' => $success, 'id' => $remoteId];
    }

    public static function delete($teamId)
    {
        $array = [
            "team_id" => $teamId,
        ];

        $userApi = env('SERVER_USER_API');

        $url = 'https://api.igl.kz/api/teams';

        $createTeamResult = Http::withHeaders([
            'user-api' => $userApi,
        ])->delete($url, [$array]);

        $success = $createTeamResult->status() == 200;

        $remoteId = null;
        if($success){
            $remoteId = $createTeamResult->json();
            Log::error($remoteId);
        } else {
            Log::error($createTeamResult->json());
            Log::error($createTeamResult->status());
        }

        return ['success' => $success, 'id' => $remoteId];
    }
}
