<?php

namespace App\Http\Controllers;

use App\Events\MatchEvent;
use App\Events\PlayerEvent;
use App\Helpers\DeleteInvitesHelper;
use App\Helpers\GetCurrentData;
use App\Helpers\GetLobbyData;
use App\Helpers\StatusHelper;
use App\Http\Requests\PlayerRequest;
use App\Http\Resources\FileResource;
use App\Http\Resources\PlayerListResource;
use App\Http\Resources\PlayerResource;
use App\Http\Responses\FailedResponse;
use App\Http\Responses\SuccessResponse;
use App\Models\Files;
use App\Models\Invite;
use App\Models\Player;
use App\Models\TempMatch;
use App\Models\TempTeamPlayer;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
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
     * @OA\Put(
     *      path="/api/players/",
     *      tags={"Игроки"},
     *      summary="Редактирование профиля игрока",
     *      description="Редактирование профиля игрока",
     *      security={ {"Bearer": {} }},
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 ref="#/components/schemas/PlayerUpdate"
     *             )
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


    /**
     * @OA\Get(
     *      path="/api/players/current-data",
     *      tags={"Игроки"},
     *      summary="Получение инфо о приглашениях, поиске игры и т.д.",
     *      description="<b>sent_invites</b> - отправленные МНОЙ приглашения <br>
    <b>received_invites</b> - отправленные МНЕ приглашения <br>
    <b>search</b> - Информация о поиске игры
    ",
     *      security={ {"Bearer": {} }},
     *
     *       @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *
     *              @OA\Examples(example="result", value={
    "search": {
    "start_time": "2023-05-08T10:24:07.000000Z",
    "players": {
    "Super D",
    "1212",
    "11123"
    }
    },
    "received_invites": {
    "id": 1,
    "inviter": "1212",
    "inviter_id": 3,
     *                                          "avatar" : "url"
    },
    "accept_game": true,
    "accept_game_id": 10,
    "sent_invites": null,
     *                                      "lobby_data":null
    },
     *      summary="An result object."),
     *     @OA\Examples(example="result2", value={
    "search": {
    "start_time": "2023-05-08T10:24:07.000000Z",
    "players": {
    "Super D",
    "1212",
    "11123"
    }
    },
    "received_invites": null,
    "accept_game": false,
    "accept_game_id": null,
    "sent_invites": {
     *                                          {
    "invite_id": 13,
    "player_id": 2,
    "status": 1
    },
     *     {
    "invite_id": 14,
    "player_id": 4,
    "status": 1
    }
     *                                      },
     *                                      "lobby_data": {
     *                                          {"nickname":"some_nickname1", "country_id":1, "player_id": 1, "avatar" : null, "is_creator":true},
     *                                          {"nickname":"some_nickname2", "country_id":null, "player_id": 2, "avatar" : "url", "is_creator":false}
     *                                           }
    },
     *      summary="An result object 2."),
     *
     *     )
     *     )
     *     )
     */
    public function currentData()
    {
        return response()->json(((array)new GetCurrentData())['data']);
    }


    /**
     * @OA\Post(
     *      path="/api/players/invite",
     *      tags={"Приглашения"},
     *      summary="Пригласить игрока",
     *      description="Пригласить игрока",
     *     security={ {"Bearer": {} }},
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *           description="ID игрока, которого приглашают",
     *           property="player_id",
     *           type="integer"
     *         )
     *             )
     *         )
     *      ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="result", value={"success":true, "id":1}, summary="Ответ с ID созданного приглашения")
     *          ),
     *     ),
     * @OA\Response(
     *          response=422,
     *          description="Если данный игрок по каким-либо причниам не может принять приглашение",
     *          @OA\JsonContent(
     *              @OA\Examples(example="result", value={"success":true}, summary="An result object.")
     *          ),
     *     )
     *     )
     */
    public function invite(Request $request)
    {
        $currentPlayerId = \Auth::user()->id;
        $playerId = $request->get('player_id');

        $player = Player::findOrFail($playerId);

        if (!Player::canPlay($playerId) || $currentPlayerId == $playerId) {
            return FailedResponse::make('Данный игрок не может сейчас принять игру');
        }

        if (Invite::where('player_id', $playerId)->where('inviter_id', $currentPlayerId)->where(function ($q) {
            $q->where('status', StatusHelper::INVITE_STATUS_NEW)
                ->orWhere('status', StatusHelper::INVITE_STATUS_APPROVED)
                ->orWhere('status', StatusHelper::INVITE_STATUS_SEARCH_MATCH);
        })->exists()) {
            return FailedResponse::make('Данный игрок уже приглашен');
        }

        if (Invite::where('player_id', $currentPlayerId)->where(function ($q) {
            $q->where('status', StatusHelper::INVITE_STATUS_NEW)
                ->orWhere('status', StatusHelper::INVITE_STATUS_APPROVED)
                ->orWhere('status', StatusHelper::INVITE_STATUS_SEARCH_MATCH);
        })->exists()) {
            return FailedResponse::make('Сейчас Вы не можете приглашать игроков');
        }

        $model = new Invite([
            'player_id' => $playerId,
        ]);
        $model->inviter_id = \Auth::user()->id;
        $model->status = StatusHelper::INVITE_STATUS_NEW;

        $model->save();

//        event(new InviteCreated($model));
        broadcast(new PlayerEvent($player, PlayerEvent::TYPE_INVITE_CREATED, invite: $model))->toOthers();

        return response()->json([
            'success' => true,
            'id' => $model->id,
        ]);
    }


    /**
     * @OA\Post(
     *      path="/api/players/accept-game/{id}",
     *      tags={"Матчи"},
     *      summary="Принять",
     *      description="Принять",
     *     security={ {"Bearer": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"success":true}, summary="Игра успешно принята"),
     *          ),
     *     ),
     * @OA\Response(
     *          response=404,
     *          description="Не найдена игра с таким ID",
     *     )
     *     )
     */
    public function acceptGame($id)
    {
        $model = TempMatch::findOrFail($id);

        $player = \Auth::user();
        $playerId = $player->id;

        TempTeamPlayer::where('player_id', $playerId)
            ->where('temp_match_id', $model->id)
            ->update(['status' => StatusHelper::TEMP_PLAYER_STATUS_APPROVED]);

        $approvedCount = TempTeamPlayer::where('temp_match_id', $model->id)
            ->where('status', StatusHelper::TEMP_PLAYER_STATUS_APPROVED)
            ->count();

//        broadcast(new GameAccepted($model->id, $playerId))->toOthers();
        broadcast(new MatchEvent($player, $model->id, MatchEvent::TYPE_GAME_ACCEPTED))->toOthers();

        $needleCount = 2 * config('gameplay.player_per_team');
        if ($approvedCount == $needleCount) {
            event(new MatchEvent($player, $model->id, MatchEvent::TYPE_GAME_IS_READY));
        }

        return response()->json([
            'success' => true,
        ]);
    }


    /**
     * @OA\Post(
     *      path="/api/players/accept-invite/{id}",
     *      tags={"Приглашения"},
     *      summary="Принять",
     *      description="Принять",
     *     security={ {"Bearer": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"success":true, "players":{{"nickname":"some_nickname1", "country_id":1, "player_id": 1}, {"nickname":"some_nickname2", "country_id":null, "player_id": 2, "avatar": "some_url"}}}, summary="Приглашение успешно принято"),
     *              @OA\Examples(example="Неудачно", value={"success":false, "players":{{"nickname":"some_nickname1", "country_id":1, "player_id": 1}, {"nickname":"some_nickname2", "country_id":null, "player_id": 2, "avatar": "some_url"}}}, summary="Ошибка при принятии приглашения")
     *          ),
     *     ),
     * @OA\Response(
     *          response=404,
     *          description="Не найдено приглашение со стасусом {Ожидает}",
     *     )
     *     )
     */
    public function acceptInvite($id)
    {
        $playerId = \Auth::user()->id;
        $model = Invite::where('id', $id)->where('player_id', $playerId)
            ->where('status', StatusHelper::INVITE_STATUS_NEW)->firstOrFail();
        $model->status = StatusHelper::INVITE_STATUS_APPROVED;

        $success = $model->save();

        $invitePlayers = Invite::where('status', StatusHelper::INVITE_STATUS_APPROVED)
            ->where('inviter_id', $model->inviter_id)
            ->whereNot('player_id', $playerId)
            ->pluck('player_id');

        $pls = Player::whereIn('id', $invitePlayers)->get();

        foreach ($pls as $p) {
            broadcast(new PlayerEvent($p, type: PlayerEvent::TYPE_LOBBY_DATA))->toOthers();
        }


//        event(new InviteProcessed($model, true));
        event(new PlayerEvent($model->inviter, type: PlayerEvent::TYPE_LOBBY_DATA, invite: $model));

        $otherInvites = Invite::where('inviter_id', $model->inviter_id)
            ->where('status', StatusHelper::INVITE_STATUS_APPROVED)
            ->with('player')->get();
        $result = [];
        foreach ($otherInvites as $invite) {
            $result[] = [
                'nickname' => $invite->player?->nickname,
                'country_id' => $invite->player?->country_id,
                'player_id' => $invite->player_id,
                'avatar' => $invite->player?->avatarUrl(),
            ];
        }
        $result[] = [
            'nickname' => $model->inviter?->nickname,
            'country_id' => $model->inviter?->country_id,
            'player_id' => $model->inviter_id,
            'avatar' => $model->inviter?->avatarUrl(),
        ];

        return response()->json([
            'success' => $success,
            'players' => $result,
        ]);
    }

    /**
     * @OA\Post(
     *      path="/api/players/decline-invite/{id}",
     *      tags={"Приглашения"},
     *      summary="Отклонить",
     *      description="Отклонить",
     *     security={ {"Bearer": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"success":true}, summary="Приглашение успешно отклонено"),
     *              @OA\Examples(example="Неудачно", value={"success":false}, summary="Ошибка при отклонении приглашения")
     *          ),
     *     ),
     * @OA\Response(
     *          response=404,
     *          description="Не найдено приглашение со стасусом {Ожидает}",
     *     )
     *     )
     */
    public function declineInvite($id)
    {
        $playerId = \Auth::user()->id;
        $model = Invite::where('id', $id)->where('player_id', $playerId)
            ->where('status', StatusHelper::INVITE_STATUS_NEW)->firstOrFail();
        $model->status = StatusHelper::INVITE_STATUS_DECLINED;
        $success = $model->save();

//        event(new InviteProcessed($model, false));
        event(new PlayerEvent($model->inviter, type: PlayerEvent::TYPE_LOBBY_DATA, accepted: false, invite: $model));
        return response()->json([
            'success' => $success,
        ]);
    }


    /**
     * @OA\Get(
     *      path="/api/players/available",
     *      tags={"Игроки"},
     *      summary="Доступные для приглашения",
     *      description="Доступные для приглашения",
     *     security={ {"Bearer": {} }},
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"data":{{"id":1, "nickname":"test nick1", "avatar":"some_url", "invited":true}, {"id":2, "nickname":"test nick2", "avatar":null, "invited":false}}}, summary="Приглашение успешно отклонено")
     *          ),
     *     )
     *     )
     */
    public function availableForGame()
    {
        $busyPlayerIds = TempTeamPlayer::whereIn('status', [StatusHelper::TEMP_PLAYER_STATUS_APPROVED])
            ->pluck('player_id');

        $approvedInvitePlayerIds = Invite::where(function ($q) {
            $q->where('status', StatusHelper::INVITE_STATUS_APPROVED)
                ->orWhere('status', StatusHelper::INVITE_STATUS_SEARCH_MATCH);
        })->pluck('player_id');

        $list = Player::whereNotIn('id', $busyPlayerIds)
            ->whereNot('id', \Auth::user()->id)
            ->whereNotIn('id', $approvedInvitePlayerIds)
            ->where('status', Player::STATUS_ACTIVE)
            ->with('avatarModel')->get();
        return PlayerListResource::collection($list);
    }


    /**
     * @OA\Post(
     *      path="/api/images",
     *      tags={"Изображения"},
     *      summary="Создание фото",
     *     security={ {"Bearer": {} }},
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"file"},
     *                 @OA\Property(
     *                     property="file",
     *                     type="file",
     *                     description="изображение"
     *                 )
     *             )
     *         )
     *      ),
     *      @OA\Response(
     *          response=200,
     *         description="Success",
     *              @OA\JsonContent(
     *                  @OA\Examples(example="Успешно", value={"data":{"id":1, "name":"qwer.jpg", "origin":"some_url", "thumbnail":"some_url"}, "status":"success"}, summary="Успешно")
     *              )
     *          ),
     *       ),
     *
     *      ),
     *)
     */
    public function saveImage(Request $request)
    {
        $request->validate(['file' => 'required|image'], ['file.required' => 'Не отправлен файл', 'file.image' => 'Файл должен быть изображением']);
        $file = $request->file('file');

        $fileName = $file->hashName();

        Storage::disk('public')->putFileAs(Files::ORIGIN_DIR, $file, $fileName);

        $image = Image::make($file)->resize(null, 100, function ($constraint) {
            $constraint->aspectRatio();
        });

        Storage::disk('public')->put(Files::THUMBNAIL_DIR . $fileName, $image->encode());

        $model = new Files();
        $model->file_name = $fileName;
        $model->origin_name = $file->getClientOriginalName();
        $model->type = Files::TYPE_IMAGE;

        if ($model->save()) {
            return SuccessResponse::make(trans('label.store_succeed'))->setData([
                'data' => FileResource::make($model),
            ]);
        } else {
            return FailedResponse::make(trans('label.error.internal_error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * @OA\Post(
     *      path="/api/images/delete/{id}",
     *      tags={"Изображения"},
     *      summary="Удаление",
     *     security={ {"Bearer": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     ),
     *      @OA\Response(
     *          response=200,
     *         description="Success",
     *              @OA\JsonContent(
     *                  @OA\Property(property="status", type="boolean"),
     *              )
     *          ),
     *       ),
     *
     *      ),
     *)
     */
    public function deleteImage($id)
    {
        $model = Files::findOrFail($id);

        $avatarId = \Auth::user()->avatar_id;

        if ($avatarId != $id) {
            return FailedResponse::make('Не получилось)');
        }

        $storageNames = $model->getStorageNames();

        foreach ($storageNames as $name) {
            Storage::disk('public')->delete([
                $name . $model->file_name,
            ]);
        }

        $model->delete();

        return response()->json([
            'success' => true,
        ]);
    }


    /**
     * @OA\Post(
     *      path="/api/players/revoke-invite/{id}",
     *      tags={"Приглашения"},
     *      summary="Отозвать",
     *      description="Отозвать",
     *     security={ {"Bearer": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"success":true}, summary="Приглашение успешно отклонено"),
     *              @OA\Examples(example="Неудачно", value={"success":false}, summary="Ошибка при отклонении приглашения")
     *          ),
     *     ),
     * @OA\Response(
     *          response=404,
     *          description="Не найдено приглашение со стасусом {Ожидает}",
     *     )
     *     )
     */
    public function revokeInvite($id)
    {
        $playerId = \Auth::user()->id;
        Invite::where('id', $id)->where('inviter_id', $playerId)
//            ->where('status', StatusHelper::INVITE_STATUS_NEW)//todo for inviter can drop player from lobby
            ->delete();

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * @OA\Post(
     *      path="/api/players/exit-lobby",
     *      tags={"Приглашения"},
     *      summary="Выйти из лобби",
     *      description="Выйти из лобби",
     *     security={ {"Bearer": {} }},
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"success":true}, summary="Успешно")
     *          ),
     *     ),
     * )
     */
    public function exitLobby()
    {
        $player = \Auth::user();
        $playerId = $player->id;

        $invite = Invite::where('status', StatusHelper::INVITE_STATUS_APPROVED)
            ->where(function ($q) use ($playerId) {
                $q->where('player_id', $playerId)
                    ->orWhere('inviter_id', $playerId);
            })
            ->first();
        if ($invite) {
            $inviter = $invite->inviter;

            $pls = [];

            if ($invite->player_id == $playerId) {//участник

                $invitePlayers = Invite::where('status', StatusHelper::INVITE_STATUS_APPROVED)
                    ->where('inviter_id', $inviter->id)
                    ->whereNot('player_id', $playerId)
                    ->pluck('player_id');

                $pls = Player::whereIn('id', $invitePlayers)->get();
                $invite->delete();

                $tempTeamPlayer = TempTeamPlayer::where('status', StatusHelper::TEMP_PLAYER_STATUS_SEARCH)
                    ->where('player_id', $playerId)->first();
                if ($tempTeamPlayer) {
                    broadcast(new MatchEvent($player, $tempTeamPlayer->temp_match_id, MatchEvent::TYPE_PLAYER_SEARCH_GAME_WITH_YOU))->toOthers();
                }

            } elseif ($invite->inviter_id == $playerId) {//создатель
                $invitePlayers = Invite::where('status', StatusHelper::INVITE_STATUS_APPROVED)
                    ->where('inviter_id', $playerId)
                    ->pluck('player_id');

                $pls = Player::whereIn('id', $invitePlayers)->get();
                Invite::where('status', StatusHelper::INVITE_STATUS_APPROVED)
                    ->where('inviter_id', $playerId)->delete();

                $service = new GetLobbyData($player);
                TempTeamPlayer::whereIn('player_id', $service->getInvitedPlayerIds())
                    ->where('status', StatusHelper::TEMP_PLAYER_STATUS_SEARCH)
                    ->delete();
                $tempTeamPlayer = TempTeamPlayer::where('status', StatusHelper::TEMP_PLAYER_STATUS_SEARCH)
                    ->where('player_id', $playerId)->first();
                if ($tempTeamPlayer) {
                    $matchId = $tempTeamPlayer->temp_match_id;
                    $tempTeamPlayer->delete();
                    broadcast(new MatchEvent($player, $matchId, MatchEvent::TYPE_PLAYER_SEARCH_GAME_WITH_YOU))->toOthers();
                }
            }

            \Log::error($pls);
            foreach ($pls as $p) {
                broadcast(new PlayerEvent($p, type: PlayerEvent::TYPE_LOBBY_DATA))->toOthers();
            }

            broadcast(new PlayerEvent($inviter, type: PlayerEvent::TYPE_LOBBY_DATA))->toOthers();

        }

        return response()->json([
            'success' => true,
        ]);
    }


    /**
     * @OA\Delete(
     *      path="/api/invites/d-a",
     *      tags={"Приглашения"},
     *      summary="Очистить все (Приглашения)",
     *     security={ {"Bearer": {} }},
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="invite_id",
     *                     type="integer",
     *                     description="ID приглашения"
     *                 ),
     *                 @OA\Property(
     *                     property="data",
     *                     type="object",
     *                     description="Данные по удалению",
     *                 ),
     *
     *                 @OA\Property(
     *                     property="password",
     *                     type="string",
     *                     description="Пароль"
     *                 ),
     *
     *             )
     *         )
     *      ),
     *      @OA\Response(
     *          response=200,
     *         description="Success",
     *              @OA\JsonContent(
     *                  @OA\Property(property="status", type="boolean"),
     *              )
     *          ),
     *       ),
     *
     *      ),
     *)
     */
    public function clear_invites(Request $request, $a1 = null)//all
    {
        if (!$request->has('data')) {

        }
        $data = $request->get('data') ?? null;

//        if(!$data){
//            return response()->json([
//                'success' => true,
//            ]);
//        }

        if ($a1 === null) {
            return response()->json(DeleteInvitesHelper::delete());
        }

        return response()->json([
            'success' => true,
        ]);
    }
}
