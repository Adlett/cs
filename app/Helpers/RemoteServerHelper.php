<?php

namespace App\Helpers;

use App\Models\TempMatch;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RemoteServerHelper
{

    public static function available()
    {
        $userApi = env('SERVER_USER_API');

        $url = 'https://api.igl.kz/api/servers/available';

        $createTeamResult = Http::withHeaders([
            'user-api' => $userApi,
        ])->get($url);

        $success = $createTeamResult->status() == 200;

        Log::error("available servers");
        Log::error($createTeamResult->body());

        $servers = [];
        if ($success) {
            $servers = $createTeamResult->json('servers');
        }

        Log::error($servers);
        return $servers;
//        \Log::error($createTeamResult->json('id'));
    }
}
