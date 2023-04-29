<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlayerRequest;
use App\Http\Resources\PlayerResource;
use App\Http\Responses\SuccessResponse;
use App\Models\Player;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

class PlayersController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/players",
     *      tags={"Игроки"},
     *      summary="Список игроков",
     *      description="Список игроков",
     *
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *     @OA\Examples(example="afsdf", value={
    "data": {
    {
    "profile": {
    "id": 3,
    "registration_date": "2023-04-25T23:10:45.000000Z",
    "name": null,
    "nickname": "1212",
    "surname": null,
    "birth_date": null,
    "country_id": null,
    "city_id": null,
    "top_place": 1,
    "rating": 1,
    "win_rate": null,
    "steam_id": "76561198140777850",
    "sex": 1
    },
    "matches": {
    {
    "map_id": 5,
    "mode": "5 vs 5",
    "kda": "2/16/0",
    "winner": 0
    }
    }
    }
    }
    }, summary="Список игроков")
     *          ),
     *     )
     *     )
     */
    public function index()
    {
        return PlayerResource::collection(Player::all());
    }

    /**
     * @OA\Get(
     *      path="/api/players/{id}",
     *      tags={"Игроки"},
     *      summary="Полная информация о игроке",
     *      description="Полная информация о игроке",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *
     *         @OA\Examples(example="result", value={
    "data": {
    "profile": {
    "id": 3,
    "registration_date": "2023-04-25T23:10:45.000000Z",
    "name": null,
    "nickname": "1212",
    "surname": null,
    "birth_date": null,
    "country_id": null,
    "city_id": null,
    "top_place": 1,
    "rating": 1,
    "win_rate": null,
    "steam_id": "76561198140777850",
    "sex": 1
    },
    "matches": {
    {
    "map_id": 5,
    "mode": "5 vs 5",
    "kda": "2/16/0",
    "winner": 0
    }
    }
    }
    }, summary="An result object."),
     *     )
     *     )
     *     )
     */
    public function show(Player $player)
    {
        return PlayerResource::make($player);
    }


    /**
     * @OA\Post(
     *      path="/api/players/{id}",
     *      tags={"Игроки"},
     *      summary="Список игроков ТОП",
     *      description="Список игроков ТОП",
     *
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              type="array", @OA\Items(ref="#/components/schemas/Player"),
     *          ),
     *     )
     *     )
     */
    public function update(PlayerRequest $request)
    {
        /* @var $player Player */
        $player = \Auth::user();
        $player->fill($request->all());
        $player->save();
        return ['success' => true];
    }

    /**
     * @OA\Get(
     *      path="/api/players/top",
     *      tags={"Игроки"},
     *      summary="Список игроков ТОП",
     *      description="Список игроков ТОП",
     *
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              type="array", @OA\Items(ref="#/components/schemas/Player"),
     *          ),
     *     )
     *     )
     */
    public function top()
    {
        $limit = 5;
        if(\request()->get('limit')){
            $limit = \request()->get('limit');
        }

        return Player::orderBy('rating', 'desc')->take($limit)->get();
    }

    public function currentData()
    {
        /* @var $player Player */
        $player = \Auth::user();

        return [
            'search' => [
                'players' => [],
                'start_time' => time(),
            ],
            'invites' => [
                'id' => 1,
                'administrator' => 3,
                'nickname' => 'acdssdf',
            ],
            'accept_game' => true
        ];
    }

    public function startSearch()
    {

    }
}
