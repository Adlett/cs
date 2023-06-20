<?php

namespace App\Http\Controllers;

use App\Events\GameAccepted;
use App\Events\GameFoundEvent;
use App\Events\PlayerEvent;
use App\Http\Resources\ReferenceResource;
use App\Models\City;
use App\Models\Country;
use App\Models\Invite;
use App\Models\Map;
use App\Models\Player;
use App\Models\TempMatch;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class ReferenceController extends Controller
{

    /**
     * @OA\Get(
     *      path="/api/refs/sex",
     *      tags={"Справочники"},
     *      summary="Список полов",
     *      description="Список полов",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="result", value={"data":{{"id":1,"name":"name1"}, {"id":2,"name":"name2"}}}, summary="An result object."),
     *          )
     *     )
     *     )
     */
    public function sex()
    {
        $collection = new Collection();
        $items = Player::sexList();
        foreach ($items as $id => $item) {
            $collection->push((object)['id' => $id, 'name' => $item]);
        }

        return ReferenceResource::collection($collection);
    }

    /**
     * @OA\Get(
     *      path="/api/refs/countries",
     *      tags={"Справочники"},
     *      summary="Список стран",
     *      description="Список стран",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="result", value={"data":{{"id":1,"name":"name1"}, {"id":2,"name":"name2"}}}, summary="An result object."),
     *          )
     *     )
     *     )
     */
    public function country()
    {
        $l = Country::where('status', Country::STATUS_ACTIVE)->get();

        return ReferenceResource::collection($l);
    }

    /**
     * @OA\Get(
     *      path="/api/refs/cities",
     *      tags={"Справочники"},
     *      summary="Список городов",
     *      description="Список городов",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="result", value={"data":{{"id":1,"name":"name1"}, {"id":2,"name":"name2"}}}, summary="An result object."),
     *          )
     *     )
     *     )
     */
    public function city()
    {
        $l = City::where('status', Country::STATUS_ACTIVE)->get();

        return ReferenceResource::collection($l);
    }

    /**
     * @OA\Get(
     *      path="/api/refs/maps",
     *      tags={"Справочники"},
     *      summary="Список карт",
     *      description="Список карт",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="result", value={"data":{{"id":1,"name":"name1"}, {"id":2,"name":"name2"}}}, summary="An result object."),
     *          )
     *     )
     *     )
     */
    public function maps()
    {
        $maps = Map::all();

        return ReferenceResource::collection($maps);
    }

    /**
     * @OA\Get(
     *      path="/api/refs/invite-statuses",
     *      tags={"Справочники"},
     *      summary="Список статусов приглашения",
     *      description="Список статусов приглашения",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="result", value={"data":{{"id":1,"name":"name1"}, {"id":2,"name":"name2"}}}, summary="An result object."),
     *          )
     *     )
     *     )
     */
    public function inviteStatus()
    {
        $collection = new Collection();
        $items = Invite::statusList();
        foreach ($items as $id => $item) {
            $collection->push((object)['id' => $id, 'name' => $item]);
        }

        return ReferenceResource::collection($collection);
    }

    /**
     * @OA\Get(
     *      path="/api/refs/mode",
     *      tags={"Справочники"},
     *      summary="Список режимов",
     *      description="Список режимов",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="result", value={"data":{{"id":1,"name":"name1"}, {"id":2,"name":"name2"}}}, summary="An result object."),
     *          )
     *     )
     *     )
     */
    public function mode()
    {
        $collection = new Collection();
        $items = TempMatch::modeList();
        foreach ($items as $id => $item) {
            $collection->push((object)['id' => $id, 'name' => $item]);
        }

        return ReferenceResource::collection($collection);
    }

    /**
     * @OA\Get(
     *      path="/api/refs/format",
     *      tags={"Справочники"},
     *      summary="Список Best of",
     *      description="Список Best of",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="result", value={"data":{{"id":1,"name":"name1"}, {"id":2,"name":"name2"}}}, summary="An result object."),
     *          )
     *     )
     *     )
     */
    public function format()
    {
//        return 'qweqwe';
//        dd(env('BROADCAST_DRIVER'));
//        event(new GameAccepted(1, 2));
//        dd('qwe');
        $collection = new Collection();
        $items = TempMatch::formatList();
        foreach ($items as $id => $item) {
            $collection->push((object)['id' => $id, 'name' => $item]);
        }

        return ReferenceResource::collection($collection);
    }
}
