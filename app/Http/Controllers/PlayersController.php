<?php

namespace App\Http\Controllers;

use App\Helpers\StatusHelper;
use App\Http\Requests\PlayerRequest;
use App\Http\Resources\PlayerResource;
use App\Http\Responses\FailedResponse;
use App\Models\Invite;
use App\Models\Player;
use App\Models\TempMatch;
use App\Models\TempTeamPlayer;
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
     *      summary="Редактирование профиля игрока",
     *      description="Редактирование профиля игрока",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json"
     *         )
     *      ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="result", value={"success":true}, summary="An result object.")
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
        if (\request()->get('limit')) {
            $limit = \request()->get('limit');
        }

        return Player::orderBy('rating', 'desc')->take($limit)->get();
    }

    public function currentData()
    {
        /* @var $player Player */
        $player = \Auth::user();

        $invite = Invite::where('player_id', '=', $player->id)->where('status', '=', StatusHelper::INVITE_STATUS_NEW)->first();

        $inviteInfo = [];
        if ($invite) {
            $inviteInfo = [
                'id' => $invite->id,
                'inviter' => data_get($invite, 'inviter.nickname'),
                'inviter_id' => $invite->inviter_id,
            ];
        }


        $searchInfo = [];

        $searchMatchPlayer = TempTeamPlayer::where('player_id', '=', $player->id)
            ->where('status', '=', StatusHelper::MATCH_STATUS_SEARCH)
            ->first();

        if ($searchMatchPlayer) {
            $searchInfo = ['start_time' => $searchMatchPlayer->created_at];
            $otherPlayers = TempTeamPlayer::where('temp_match_id', '=', $searchMatchPlayer->temp_match_id)->get();
            foreach ($otherPlayers as $player) {
                $searchInfo['players'][] = data_get($player, 'player.nickname');
            }
        }

        $myInvites = Invite::where('inviter_id', '=', $player->id)->get();

        return [
            'search' => $searchInfo,
            'invites' => $inviteInfo,
            'accept_game' => $searchMatchPlayer->exists(),
            'accept_game_id' => data_get($searchMatchPlayer, 'temp_match_id'),
            'my_invites' => $myInvites->mapWithKeys(function ($item) {
                return [$item->player_id => $item->status];
            })
        ];
    }

    public function invite(Request $request)
    {
        $playerId = $request->get('player_id');

        if (!Player::canPlay($playerId)) {
            return FailedResponse::make('Данный игрок не может сейчас принять игру');
        }

        if (Invite::where('status', '=', StatusHelper::INVITE_STATUS_NEW)->exists()) {
            return FailedResponse::make('Данный игрок уже приглашен');
        }

        $model = new Invite([
            'player_id' => $playerId,
            'inviter_id' => \Auth::user()->id,
            'status' => StatusHelper::INVITE_STATUS_NEW
        ]);

        $model->save();

        return response()->json([
            'success' => true,
            'id' => $model->id,
        ]);
    }

    public function acceptGame($id)
    {
        $model = TempMatch::findOrFail($id);

        $playerId = \Auth::user()->id;

        $tempPlayer = TempTeamPlayer::where('player_id', '=', $playerId)
            ->where('temp_match_id', '=', $model->id)
            ->first();
        $tempPlayer->status = StatusHelper::TEMP_PLAYER_STATUS_APPROVED;
        $tempPlayer->save();

        $approvedCount = TempTeamPlayer::where('temp_match_id', '=', $model->id)
            ->where('status', '=', StatusHelper::TEMP_PLAYER_STATUS_APPROVED)
            ->count();

        if ($approvedCount == 10) {
            //todo create teams in server
            //todo create match in server
        }

        return response()->json([
            'success' => true,
        ]);
    }

    public function acceptInvite($id)
    {
        $playerId = \Auth::user()->id;
        $model = Invite::where('id', '=', $id)->where('player_id', '=', $playerId)->firstOrFail();
        $model->status = StatusHelper::INVITE_STATUS_APPROVED;

        return response()->json([
            'success' => $model->save(),
        ]);
    }

    public function declineInvite($id)
    {
        $playerId = \Auth::user()->id;
        $model = Invite::where('id', '=', $id)->where('player_id', '=', $playerId)->firstOrFail();
        $model->status = StatusHelper::INVITE_STATUS_DECLINED;

        return response()->json([
            'success' => $model->save(),
        ]);
    }
}
