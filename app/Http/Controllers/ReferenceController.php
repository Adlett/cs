<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReferenceResource;
use App\Models\City;
use App\Models\Country;
use App\Models\Player;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class ReferenceController extends Controller
{

    public function sex()
    {
        $collection = new Collection();
        $items = Player::sexList();
        foreach ($items as $id => $item) {
            $collection->push((object)['id' => $id, 'name' => $item]);
        }

        return ReferenceResource::collection($collection)->toJson();
    }

    public function country()
    {
        $l = Country::where('status', Country::STATUS_ACTIVE)->get();

        return ReferenceResource::collection($l)->toJson();
    }

    public function city()
    {
        $l = City::where('status', Country::STATUS_ACTIVE)->get();

        return ReferenceResource::collection($l)->toJson();
    }

    public function maps()
    {
        $userApi = env('SERVER_USER_API');

        $url = 'https://api.igl.kz/api/maps';

        $playerstats = Http::withHeaders([
            'user-api' => $userApi,
        ])->get($url);

//        return $playerstats;

        $maps = new Collection();
        if($playerstats->status() == 200){
            $maps = $playerstats->json('maplist');

            array_walk($maps, function(&$item){
                $item = [
                    'id' => $item['id'],
                    'name' => $item['map_display_name'],
                ];
            });
        }

        return $maps;
        return ReferenceResource::collection($maps)->toJson();
    }
}
