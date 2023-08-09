<?php

namespace App\Helpers;

use App\Http\Responses\FailedResponse;
use App\Models\Map;
use App\Models\TempMatch;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class RemoteMatchHelper
{

    public static function create(TempMatch $match, $maxMaps = 1, $skipVeto = true)
    {

        $availableServers = RemoteServerHelper::available();
        if(empty($availableServers)){
            throw new InvalidArgumentException('available servers not found');
        }

        $serverInfo = $availableServers[0];

        $array = [
//            "match_id" => 11,
            "server_id" => $serverInfo['id'],
//            "name" => "test match11 " . 11,
            "team1_id" => $match->team1->remote_id ?? null,
            "team2_id" => $match->team2->remote_id ?? null,
//            "start_time" => "2023-05-19 16:00:00",
            "start_time" => date('Y-m-d H:i:s'),
//            "title" => "string 12323",
            'max_maps' => $maxMaps,
            "skip_veto" => $skipVeto,
            "veto_mappool" => Map::where('id', $match->map_id)->value('name'),
            "side_type" => "standard",
            "plugin_version" => "string",
            "spectator_auths" => [],
            "veto_first" => 'team1',
            'season_id' => null,
            'players_per_team' => config('gameplay.player_per_team'),
            'min_spectators_to_ready' => 0,
            'min_players_to_ready' => config('gameplay.player_per_team'),
            'match_cvars' => [],
            'map_sides' => 'team1_ct'

//    "onsite_veto"=> false,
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

        $url = 'https://api.igl.kz/api/matches';

        $createTeamResult = Http::withHeaders([
            'user-api' => $userApi,
        ])->post($url, [$array]);

        $success = $createTeamResult->status() == 200;

        $remoteId = null;
        if ($success) {
            $match->server_ip = $serverInfo['ip_string'];
            $match->server_port = $serverInfo['port'];
            $match->server_id = $serverInfo['id'];
            $remoteId = $createTeamResult->json('id');
        }

        Log::error("create match; id={$remoteId}");
        Log::error($createTeamResult->body());

        return ['success' => $success, 'id' => $remoteId];
//        \Log::error($createTeamResult->json('id'));
    }

    public static function cancel($id)
    {
        $url = 'https://api.igl.kz/api/matches/' . $id .'/cancel';

        $userApi = env('SERVER_USER_API');

        $result = Http::withHeaders([
            'user-api' => $userApi,
        ])->get($url);

        $message = $result->json('message');

        return $result->status() == 200;
    }
}
