<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class RemoteVetoHelper
{

    public static function create($matchId, $teamName, $map, $pickOrBan)
    {

        if($pickOrBan == 'ban'){
            $pickOrBan = 'veto';
        }
        $array = [
            "match_id" => $matchId,
            "team_name" => $teamName,
            "pick_or_ban" => $pickOrBan,
            "map_name" => $map
        ];


        $userApi = env('SERVER_USER_API');

        $url = 'https://api.igl.kz/api/vetoes';

        $createTeamResult = Http::withHeaders([
            'user-api' => $userApi,
        ])->post($url, [$array]);

        $success = $createTeamResult->status() == 200;

        $remoteId = null;
        if ($success) {
            $remoteId = $createTeamResult->json('id');
        }

        return ['success' => $success, 'id' => $remoteId];
    }
}
