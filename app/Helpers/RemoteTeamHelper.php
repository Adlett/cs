<?php

namespace App\Helpers;

use App\Models\TempTeam;
use Illuminate\Support\Facades\Http;

class RemoteTeamHelper
{

    public static function create(TempTeam $team)
    {
        $array = [
            "team_id" => $team->id,
            "name" => "test team " . $team->id,
            'public_team' => false,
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

        $url = 'https://api.igl.kz/api/teams';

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
