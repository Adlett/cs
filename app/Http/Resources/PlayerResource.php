<?php


namespace App\Http\Resources;

use App\Contracts\PlayerContract;
use App\Models\Matches;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Http;

/**
 * @mixin Player
*/
class PlayerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request): array
    {
         $userApi = env('SERVER_USER_API');

        $url = 'https://api.igl.kz/api/playerstats/' . $this->steam_id;

        $playerstats = Http::withHeaders([
            'user-api' => $userApi,
        ])->get($url);


        $matches = [];
        if($playerstats->status() == 200){
            $matches = $playerstats->json('playerstats');

            array_walk($matches, function(&$item){
                $item = [
                    'map_id' => $item['map_id'],
                    'mode' => '5 vs 5',
                    'kda' => $item['kills'] . '/' . $item['deaths'] . '/' . $item['assists'],
                    'winner' => $item['winner'],
                ];
            });
        }


        return [
            'profile' => [
                'id' => $this->{PlayerContract::FIELD_ID},
                'registration_date' => $this->{PlayerContract::FIELD_CREATED_AT},
                'name' => $this->{PlayerContract::FIELD_NAME},
                'nickname' => $this->{PlayerContract::FIELD_NICKNAME},
                'surname' => $this->{PlayerContract::FIELD_SURNAME},
                'birth_date' => $this->{PlayerContract::FIELD_BIRTH_DATE},
                'country_id' => $this->{PlayerContract::FIELD_COUNTRY_ID},
                'city_id' => $this->{PlayerContract::FIELD_CITY_ID},
                'top_place' => $this->getTopPlace(),
                'rating' => $this->{PlayerContract::FIELD_RATING},
                'win_rate' => $this->{PlayerContract::FIELD_WIN_RATE},
                'steam_id' => $this->{PlayerContract::FIELD_STEAM_ID},
                'sex' => $this->{PlayerContract::FIELD_SEX},
                'avatar' => $this->avatarUrl(),
            ],
            'matches' => $matches,
        ];
    }
}
