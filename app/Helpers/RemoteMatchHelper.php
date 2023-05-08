<?php

namespace App\Helpers;

use App\Models\TempMatch;
use App\Models\TempTeam;
use Illuminate\Support\Facades\Http;

class RemoteMatchHelper
{

    public static function create(TempMatch $match)
    {
        $array = [
        "match_id"=> 11,
//    "server_id"=> 2,
    "name"=>"test match " . $match->id,
    "team1_id"=> 16,
    "team2_id"=> 17,
    "start_time"=> "2023-02-17 15:00:00",
//    "max_maps"=> 0,
    "title"=> "string",
    "skip_veto"=> true,
    "veto_mappool"=> "string",
    "side_type"=> "string",
    "plugin_version"=> "string",
    "spectator_auths"=> [
            "key"=> "string"
    ],
    "private_match"=> true,
//    "onsite_veto"=> true,
  ];

        foreach ($team->players as $teamPlayer){
            $player = $teamPlayer->player;
            $array['auth_name'][$player->steam_id] = [
                'name' => $player->nickname,
                'captain' => false,
                'coach' => false
            ];
        }

        $userApi = env('SERVER_USER_API');

        $url = 'https://api.igl.kz/api/matches';

        $createTeamResult = Http::withHeaders([
            'user-api' => $userApi,
        ])->post($url, [$array]);

        $success = $createTeamResult->status() == 200;

        $remoteId = null;
        if($success){
            $remoteId = $createTeamResult->json('id');
        }

        return ['success' => $success, 'id' => $remoteId];
//        \Log::error($createTeamResult->json('id'));
    }
}
