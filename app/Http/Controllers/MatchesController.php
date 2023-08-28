<?php

namespace App\Http\Controllers;

use App\Events\MatchEvent;
use App\Events\PlayerEvent;
use App\Helpers\GetLobbyData;
use App\Helpers\RemoteMatchHelper;
use App\Helpers\RemoteServerHelper;
use App\Helpers\RemoteTeamHelper;
use App\Helpers\StatusHelper;
use App\Http\Requests\Match\CreateMatchRequest;
use App\Http\Requests\Match\DropPlayerRequest;
use App\Http\Requests\Match\FindMatchRequest;
use App\Http\Resources\MatchInfoResource;
use App\Http\Resources\MatchListResource;
use App\Http\Responses\FailedResponse;
use App\Models\Invite;
use App\Models\Player;
use App\Models\TempMatch;
use App\Models\TempTeam;
use App\Models\TempTeamPlayer;
use App\Services\MatchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use OpenApi\Annotations as OA;

class MatchesController extends Controller
{

    /**
     * @OA\Get(
     *      path="/api/matches",
     *      tags={"Матчи"},
     *      summary="Список матчей",
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *
     *              @OA\Examples(example="result", value=
     *     {
     *          "data": {
     *              {
     *                  "map": null,
     *                  "owner": "Super D",
     *                  "mode": 0,
     *                  "region_id": null,
     *                  "created_at": "2023-05-20T22:05:18.000000Z",
     *                  "has_password": true
     *              },
     *              {
     *                  "map": null,
     *                  "owner": "Super D",
     *                  "mode": 0,
     *                  "region_id": null,
     *                  "created_at": "2023-05-20T22:05:27.000000Z",
     *                  "has_password": true
     *              },
     *              {
     *                  "map": null,
     *                  "owner": "",
     *                  "mode": 20,
     *                  "region_id": null,
     *                  "created_at": "2023-05-21T00:01:04.000000Z",
     *                  "has_password": true
     *              }
     *          }
     *     },
     *      summary="An result object."),
     *     )
     *     ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthenticated",
     *      ),
     *      @OA\Response(
     *          response=403,
     *          description="Forbidden"
     *      )
     *     )
     */
    public function index()
    {
        $l = TempMatch::where('status', StatusHelper::MATCH_STATUS_CREATED)->get();
        return MatchListResource::collection($l);
    }


    /**
     * @OA\Post(
     *      path="/api/matches",
     *      tags={"Матчи"},
     *      summary="Создание матча",
     *     security={ {"Bearer": {} }},
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"map_id"},
     *                 @OA\Property(
     *                     property="map_id",
     *                     type="integer",
     *                     description="ID карты"
     *                 ),
     *                 @OA\Property(
     *                     property="name",
     *                     type="string",
     *                     description="Название"
     *                 ),
     *                 @OA\Property(
     *                     property="format",
     *                     type="integer",
     *                     description="Best of"
     *                 ),
     *                 @OA\Property(
     *                     property="mode",
     *                     type="integer",
     *                     description="Режим"
     *                 ),
     *                 @OA\Property(
     *                     property="password",
     *                     type="string",
     *                     description="Пароль"
     *                 ),
     *                 @OA\Property(
     *                     property="friends",
     *                     type="array",
     *                     description="Приглашенные игроки",
     *                     @OA\Items(
     *                              type="integer",
     *                     )
     *                 ),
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
    public function store(CreateMatchRequest $request)
    {
        $currentPlayerId = Auth::user()->id;
        $model = new TempMatch();

        $model->fill($request->all());
        $model->owner_player_id = \Auth::user()->id;
        $model->status = StatusHelper::MATCH_STATUS_CREATED;

        $team1 = new TempTeam();

        $remoteTeamId = RemoteTeamHelper::create()['id'];
        if (!$remoteTeamId) {
            Log::error("cannot create remote team");
        }
        $team1->remote_id = $remoteTeamId;
        $team1->save();

        $team2 = new TempTeam();

        $remoteTeam2Id = RemoteTeamHelper::create()['id'];
        if (!$remoteTeam2Id) {
            Log::error("cannot create remote team");
        }
        $team2->remote_id = $remoteTeam2Id;
        $team2->save();

        $model->temp_team1_id = $team1->id;
        $model->temp_team2_id = $team2->id;

        if (!$model->save()) {
            return response()->json([
                'success' => false,
            ]);
        }

        $friends = $request->get('friends', []);

//        $friends = $friends + [$currentPlayerId];
//        $friends = Player::whereIn('id', $friends)->pluck('id')->diffAssoc($friends)->all();

        $friends = Invite::where('inviter_id', $currentPlayerId)->where('status', StatusHelper::INVITE_STATUS_APPROVED)
            ->pluck('player_id');
        $friends = $friends->add($currentPlayerId);
        $friends = Player::whereIn('id', $friends)->pluck('id')->all();

        foreach ($friends as $friend) {
            $teamPlayer = new TempTeamPlayer();
            $teamPlayer->status = StatusHelper::MATCH_STATUS_CREATED;
            $teamPlayer->player_id = $friend;
            $teamPlayer->temp_team_id = $team1->id;
            $teamPlayer->temp_match_id = $model->id;
            $teamPlayer->save();
        }

        Invite::where('inviter_id', $currentPlayerId)
            ->whereIn('player_id', $friends)
            ->where('status', StatusHelper::INVITE_STATUS_APPROVED)
            ->update(['status' => StatusHelper::INVITE_STATUS_IN_ROOM]);

        return response()->json([
            'success' => true,
            'id' => $model->id,
        ]);
    }

//    /**
//     * @OA\Get(
//     *      path="/api/matches/{id}",
//     *      tags={"Матчи"},
//     *      summary="Просмотр матча",
//     *      @OA\Parameter(
//     *         name="id",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *      @OA\Response(
//     *          response=200,
//     *         description="Success",
//     *              @OA\JsonContent(
//     *                  ref="#components/schemas/Match",
//     *              )
//     *          ),
//     *       ),
//     *
//     *
//     *)
//     */
//    public function show(TempMatch $match)
//    {
//        return $match;
//    }


//    /**
//     * @OA\Put(
//     *      path="/api/matches/{id}",
//     *      tags={"Матчи"},
//     *      summary="редактирование матча",
//     *      @OA\Parameter(
//     *         name="id",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *     @OA\RequestBody(
//     *          @OA\MediaType(
//     *             mediaType="application/json",
//     *             @OA\Schema(
//     *                 ref="#/components/schemas/Match"
//     *             )
//     *         )
//     *      ),
//     *      @OA\Response(
//     *          response=200,
//     *         description="Success",
//     *              @OA\JsonContent(
//     *                  ref="#components/schemas/Match",
//     *              )
//     *          ),
//     *       ),
//     * @OA\Response(
//     *          response="422",
//     *          description="Неверный логин или пароль, не прошел валидацию",
//     *
//     *
//     *      ),
//     *)
//     */
//    public function update(CreateMatchRequest $request, Matches $match)
//    {
//        $match->fill($request->all());
//        $match->update();
//        return $match;
//    }

//    /**
//     * @OA\Delete(
//     *      path="/api/matches/{id}",
//     *      tags={"Матчи"},
//     *      summary="удаление матча",
//     *      @OA\Parameter(
//     *         name="id",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *      @OA\Response(
//     *          response=200,
//     *         description="Success",
//     *              @OA\JsonContent(
//     *                  @OA\Property(property="success", type="boolean"),
//     *              )
//     *          ),
//     *       ),
//     *)
//     */
//    public function destroy(Matches $match)
//    {
//        $match->delete();
//        return ['success' => true];
//    }


//    /**
//     * @OA\Post(
//     *      path="/api/matches/factory/{count}",
//     *      tags={"Матчи"},
//     *      summary="Создание матчей с рандомными данными",
//     *      @OA\Parameter(
//     *         name="count",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *      @OA\Response(
//     *          response=200,
//     *          description="Успешное создание",
//     *      )
//     *)
//     */
//    public function factory($count)
//    {
//        Matches::factory($count)->create();
//        return ['success' => true];
//    }


    /**
     * @OA\Post(
     *      path="/api/matches/find",
     *      tags={"Матчи"},
     *      summary="Начать поиск игры",
     *      description="Начать поиск игры",
     *     security={ {"Bearer": {} }},
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"map_id"},
     *                 @OA\Property(
     *                     description="ID игроков, которые ищут вместе",
     *                     property="friends",
     *                     type="array",
     *                     @OA\Items(
     *                         type="integer", description="ID игрока, которого пригласили",
     *                     )
     *                 ),
     *                 @OA\Property(
     *                     description="ID карты",
     *                     property="map_id",
     *                     type="integer"
     *                 )
     *             )
     *         )
     *      ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Игра найдена", value={"success":true, "id":1, "players":{{"nickname":"some_nickname1", "country_id":1}, {"nickname":"some_nickname2", "country_id":null}}, "foundGameId":1}, summary="Ответ с ID созданного поиск-матча (Игра найдена)"),
     *              @OA\Examples(example="Игра не найдена", value={"success":true, "id":1, "players":{{"nickname":"some_nickname1", "country_id":1}, {"nickname":"some_nickname2", "country_id":null}}, "foundGameId":null}, summary="Ответ с ID созданного поиск-матча (Игра не найдена)")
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
    public function find(FindMatchRequest $request)
    {
        $foundGameId = null;
        $availableServers = RemoteServerHelper::available();
        $currentPlayer = Auth::user();

        if($currentPlayer->status == Player::STATUS_BANNED){
            $t = $currentPlayer->ban_end_time - time();
            return FailedResponse::make("Вы пока не можете начать поиск, попробуйте через $t сек");
        }

        if (empty($availableServers)) {
            return FailedResponse::make('Нет доступных серверов');
        }


        $currentPlayerId = $currentPlayer->id;

        if (TempTeamPlayer::where('player_id', $currentPlayerId)->whereIn('status', [StatusHelper::TEMP_PLAYER_STATUS_SEARCH, StatusHelper::TEMP_PLAYER_STATUS_ACCEPT_GAME])->exists()) {
            return FailedResponse::make('Вы уже ищете игру');
        }
        $friends = Invite::where('inviter_id', $currentPlayerId)->where('status', StatusHelper::INVITE_STATUS_APPROVED)
            ->pluck('player_id');
        $friends = Player::whereIn('id', $friends)->pluck('id')->all();
        $searchingMatch = TempMatch::where('map_id', $request->get('map_id'))->where('status', StatusHelper::MATCH_STATUS_SEARCH)->first();
        if ($searchingMatch) {
            $tempTeam1Id = $searchingMatch->temp_team1_id;
            $tempTeam2Id = $searchingMatch->temp_team2_id;

            $countPerTeam = config('gameplay.player_per_team');

            $team1Count = 0;
            $allCount = 2 * $countPerTeam;

//            if()
            $allPlayers = TempTeamPlayer::whereIn('temp_team_id', [$tempTeam1Id, $tempTeam2Id])->get();

//            return $allPlayers;


//                return [$team1Count, $team2Count];

            $currentCount = count($friends) + 1;

            if ($allPlayers->count() + $currentCount > $allCount) {
                $this->createMatch($request, $friends);
            } else {
                $team1Count = $team2Count = 0;
                foreach ($allPlayers as $player) {
                    if ($player->temp_team_id == $tempTeam1Id) {
                        $team1Count++;
                    } else {
                        $team2Count++;
                    }
                }

                if (($team1Count + $currentCount) <= $countPerTeam) {
                    $team1Player = new TempTeamPlayer();
                    $team1Player->player_id = $currentPlayerId;
                    $team1Player->temp_team_id = $tempTeam1Id;
                    $team1Player->status = StatusHelper::TEMP_PLAYER_STATUS_SEARCH;
                    $team1Player->temp_match_id = $searchingMatch->id;
                    $team1Player->save();

                    $team1Count++;

                    foreach ($friends as $friend) {
                        $team1Player = new TempTeamPlayer();
                        $team1Player->player_id = $friend;
                        $team1Player->temp_team_id = $tempTeam1Id;
                        $team1Player->status = StatusHelper::TEMP_PLAYER_STATUS_SEARCH;
                        $team1Player->temp_match_id = $searchingMatch->id;
                        $team1Player->administrator_id = $currentPlayerId;
                        $team1Player->save();
                        $team1Count++;

                        broadcast(new PlayerEvent($team1Player->player, PlayerEvent::TYPE_START_SEARCH_MATCH, searchMatchId: $searchingMatch->id))->toOthers();
                    }

                    RemoteTeamHelper::addUserNew($team1Player->team);
                } else {
                    if (($team2Count + $currentCount) <= $countPerTeam) {
                        if (!$tempTeam2Id) {
                            $tempTeam2 = new TempTeam();

                            $remoteTeamId = RemoteTeamHelper::create()['id'];
                            if (!$remoteTeamId) {
                                Log::error("cannot create remote team");
                            }
                            $tempTeam2->remote_id = $remoteTeamId;

                            $tempTeam2->save();

                            $searchingMatch->temp_team2_id = $tempTeam2->id;
                            $searchingMatch->save();

//                            $searchingMatch->remote_id = RemoteMatchHelper::create($searchingMatch)['id'];
//                            $searchingMatch->save();

                            $tempTeam2Id = $tempTeam2->id;
                        }

                        $team2Player = new TempTeamPlayer();
                        $team2Player->player_id = $currentPlayerId;
                        $team2Player->temp_team_id = $tempTeam2Id;
                        $team2Player->status = StatusHelper::TEMP_PLAYER_STATUS_SEARCH;
                        $team2Player->temp_match_id = $searchingMatch->id;
                        $team2Player->save();

                        $team2Count++;

                        foreach ($friends as $friend) {
                            $team2Player = new TempTeamPlayer();
                            $team2Player->player_id = $friend;
                            $team2Player->temp_team_id = $tempTeam2Id;
                            $team2Player->status = StatusHelper::TEMP_PLAYER_STATUS_SEARCH;
                            $team2Player->temp_match_id = $searchingMatch->id;
                            $team2Player->administrator_id = $currentPlayerId;
                            $team2Player->save();
                            $team2Count++;

                            broadcast(new PlayerEvent($team2Player->player, PlayerEvent::TYPE_START_SEARCH_MATCH, searchMatchId: $searchingMatch->id))->toOthers();
                        }

                        $friends[] = $currentPlayerId;
                        RemoteTeamHelper::addUserNew($team2Player->team);

                    } else {
//                        if(TempTeamPlayer::whereTempMatchId($searchingMatch->id)->where())
                        //todo shuffle
                    }
                }

                Invite::where('inviter_id', $currentPlayerId)
                    ->whereIn('player_id', $friends)
                    ->where('status', StatusHelper::INVITE_STATUS_APPROVED)
                    ->update(['status' => StatusHelper::INVITE_STATUS_SEARCH_MATCH]);

                if ($team1Count + $team2Count == $allCount) {
                    $searchingMatch->remote_id = RemoteMatchHelper::create($searchingMatch)['id'];
                    $searchingMatch->status = StatusHelper::MATCH_STATUS_WAIT_ACCEPT_GAME;
                    $searchingMatch->save();

                    if (!$searchingMatch->server_id) {

                        RemoteTeamHelper::delete($searchingMatch->team1->remote_id);
                        RemoteTeamHelper::delete($searchingMatch->team2->remote_id);
                        $team1Id = $searchingMatch->temp_team1_id;
                        $team2Id = $searchingMatch->temp_team2_id;

                        TempTeamPlayer::whereTempMatchId($searchingMatch->id)->delete();
                        TempTeam::whereIn('id', [$team1Id, $team2Id])->delete();


                        if(RemoteMatchHelper::cancel($searchingMatch->remote_id)){
                            $searchingMatch->delete();
                        }

                        return FailedResponse::make('Нет доступных серверов');
                    } else {
                        $team1PlayerIds = TempTeamPlayer::where('temp_team_id', $searchingMatch->temp_team1_id)->pluck('player_id')->toArray();
                        $captain1Id = Player::whereIn('id', $team1PlayerIds)->orderBy('rating', 'desc')->value('id');
                        TempTeamPlayer::where('temp_match_id', $searchingMatch->id)->where('player_id', $captain1Id)->update(['is_captain' => 1]);
//                        RemoteTeamHelper::addUser($searchingMatch->team1->remote_id, $team1PlayerIds);

                        $team2PlayerIds = TempTeamPlayer::where('temp_team_id', $searchingMatch->temp_team2_id)->pluck('player_id')->toArray();
                        $captain2Id = Player::whereIn('id', $team2PlayerIds)->orderBy('rating', 'desc')->value('id');
                        TempTeamPlayer::where('temp_match_id', $searchingMatch->id)->where('player_id', $captain2Id)->update(['is_captain' => 1]);
                        TempTeamPlayer::where('temp_match_id', $searchingMatch->id)->update(['status' => StatusHelper::TEMP_PLAYER_STATUS_ACCEPT_GAME]);

//                        RemoteTeamHelper::addUser($searchingMatch->team2->remote_id, $team2PlayerIds);
                    }

                    $foundGameId = $searchingMatch->id;
//                    event(new GameFoundEvent($searchingMatch->id));
                    event(new MatchEvent(Auth::user(), $searchingMatch->id, MatchEvent::TYPE_GAME_FOUND));
                    //todo начать отсчет времени, чтобы забанить игрока, если он не примет
                } else {
                    $otherPlayers = TempTeamPlayer::where('temp_match_id', $searchingMatch->id)->get();
                    foreach ($otherPlayers as $otherPlayer){
                        broadcast(new MatchEvent($otherPlayer->player, $searchingMatch->id, MatchEvent::TYPE_PLAYER_SEARCH_GAME_WITH_YOU));
                    }
                }
            }

        } else {
            $searchingMatch = $this->createMatch($request, $friends);
            Invite::where('inviter_id', $currentPlayerId)
                ->whereIn('player_id', $friends)
                ->where('status', StatusHelper::INVITE_STATUS_APPROVED)
                ->update(['status' => StatusHelper::INVITE_STATUS_SEARCH_MATCH]);
        }

        $players = TempTeamPlayer::where('temp_match_id', $searchingMatch->id)->with('player')->get();
        $result = [];
        foreach ($players as $tempPlayer) {
            $result[] = [
//                'nickname' => data_get($tempPlayer, 'player.nickname'),
//                'country_id' => data_get($tempPlayer, 'player.country_id'),
                'nickname' => $tempPlayer->player?->nickname,
                'player_id' => $tempPlayer->player_id,
                'country_id' => $tempPlayer->player?->country_id,
                'avatar' => $tempPlayer->player?->avatarUrl(),
            ];
        }

        return response()->json([
            'success' => true,
            'id' => $searchingMatch->id,
            'players' => $result,
            'foundGameId' => $foundGameId,
        ]);
    }

    protected function createMatch($request, $friends)
    {
        $currentPlayerId = \Auth::user()->id;
        $team1 = new TempTeam();

        $remoteTeamId = RemoteTeamHelper::create()['id'];
        if (!$remoteTeamId) {
            Log::error("cannot create remote team");
        }
        $team1->remote_id = $remoteTeamId;
        $team1->save();

        $searchingMatch = new TempMatch();
        $searchingMatch->status = StatusHelper::MATCH_STATUS_SEARCH;
        $searchingMatch->temp_team1_id = $team1->id;
        $searchingMatch->map_id = $request->get('map_id');
        $searchingMatch->save();

        $team1Player = new TempTeamPlayer();
        $team1Player->player_id = $currentPlayerId;
        $team1Player->temp_team_id = $team1->id;
        $team1Player->status = StatusHelper::TEMP_PLAYER_STATUS_SEARCH;
        $team1Player->temp_match_id = $searchingMatch->id;
        $team1Player->save();

        foreach ($friends as $friend) {
            $team1Player = new TempTeamPlayer();
            $team1Player->player_id = $friend;
            $team1Player->administrator_id = $currentPlayerId;
            $team1Player->temp_team_id = $team1->id;
            $team1Player->status = StatusHelper::TEMP_PLAYER_STATUS_SEARCH;
            $team1Player->temp_match_id = $searchingMatch->id;
            $team1Player->save();

            broadcast(new PlayerEvent($team1Player->player, PlayerEvent::TYPE_START_SEARCH_MATCH, searchMatchId: $searchingMatch->id))->toOthers();
        }

        RemoteTeamHelper::addUserNew($team1);

        return $searchingMatch;
    }

    /**
     * @OA\Post(
     *      path="/api/matches/room",
     *      tags={"Матчи"},
     *      summary="Комната матча",
     *      description="Комната матча, тут есть информация касательно самого матча, список игроков и принадлежность к команде, карты с информацией о голосовании и информация, говорящая может ли данный пользователь проголосовать в данный момент",
     *     security={ {"Bearer": {} }},
     *
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"match_id"},
     *                 @OA\Property(
     *                     property="match_id",
     *                     type="integer",
     *                     description="ID матча"
     *                 ),
     *                  @OA\Property(
     *                     property="password",
     *                     type="integer",
     *                     description="Пароль матча, обязателен если установлен пароль и игрок ранее не вводил его"
     *                 ),
     *             )
     *         )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={
    "data": {
    "info": {
    "mode": 10,
    "format": 1,
    "name": null,
    "ip": null,
    "port": null,
    "ping": 175
    },
    "team1": {
    {
    "player_id": 2,
    "nickname": "Super D",
    "avatar": "url"
    },
    {
    "player_id": 3,
    "nickname": "1212",
    "avatar": "url"
    },
    {
    "player_id": 4,
    "nickname": "11123",
    "avatar": "url"
    }
    },
    "team2": {
    {
    "player_id": 2,
    "nickname": "Super D",
    "avatar": "url"
    },
    {
    "player_id": 3,
    "nickname": "1212",
    "avatar": "url"
    },
    {
    "player_id": 4,
    "nickname": "11123",
    "avatar": "url"
    }
    },
    "maps": {
    {
    "name": "de_inferno",
    "display_name": "Inferno",
    "veto": null
    },
    {
    "name": "de_ancient",
    "display_name": "Ancient",
    "veto": null
    },
    {
    "name": "de_mirage",
    "display_name": "Mirage",
    "veto": null
    },
    {
    "name": "de_nuke",
    "display_name": "Nuke",
    "veto": "ban"
    },
    {
    "name": "de_overpass",
    "display_name": "Overpass",
    "veto": "pick"
    },
    {
    "name": "de_dust2",
    "display_name": "Dust II",
    "veto": null
    },
    {
    "name": "de_vertigo",
    "display_name": "Vertigo",
    "veto": null
    }
    }
    }
    }, summary="Не может голосовать"),
    @OA\Examples(example="Может голосовать", value={
    "data": {
    "info": {
    "mode": 10,
    "format": 1,
    "name": null,
    "ip": null,
    "port": null,
    "ping": 175
    },
    "team1": {
    {
    "player_id": 2,
    "nickname": "Super D",
    "avatar": "url"
    },
    {
    "player_id": 3,
    "nickname": "1212",
    "avatar": "url"
    },
    {
    "player_id": 4,
    "nickname": "11123",
    "avatar": "url"
    }
    },
    "team2": {
    {
    "player_id": 2,
    "nickname": "Super D",
    "avatar": "url"
    },
    {
    "player_id": 3,
    "nickname": "1212",
    "avatar": "url"
    },
    {
    "player_id": 4,
    "nickname": "11123",
    "avatar": "url"
    }
    },
    "maps": {
    {
    "name": "de_inferno",
    "display_name": "Inferno",
    "veto": null
    },
    {
    "name": "de_ancient",
    "display_name": "Ancient",
    "veto": null
    },
    {
    "name": "de_mirage",
    "display_name": "Mirage",
    "veto": null
    },
    {
    "name": "de_nuke",
    "display_name": "Nuke",
    "veto": "ban"
    },
    {
    "name": "de_overpass",
    "display_name": "Overpass",
    "veto": "pick"
    },
    {
    "name": "de_dust2",
    "display_name": "Dust II",
    "veto": null
    },
    {
    "name": "de_vertigo",
    "display_name": "Vertigo",
    "veto": null
    }
    },
    "veto": {
    "player_id": 1,
    "type":"ban"
    }
    }
    }, summary="Может голосовать")
     *          ),
     *      ),
     *     @OA\Response(
     *          response=422,
     *          description="Не успешно",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Не прошел валидацию", value={"alert": {"message": "Неверный пароль"},
    "errors": {}}, summary="Неверный пароль"
     *              )
     *          ),
     *     ),
     *     @OA\Response(
     *          response=404,
     *          description="Не найден матч",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Нет такого матча", value={"error":"Not found"}, summary="Нет матча"),
     *          ),
     *     )
     *
     *     )
     */
    public function room(Request $request)
    {
        $password = $request->get('password');
        $matchId = $request->get('match_id');

        $match = TempMatch::findOrFail($matchId);

        $currentPlayerId = Auth::user()->id;

        $playerExists = TempTeamPlayer::where('temp_match_id', $matchId)->where('player_id', $currentPlayerId)->exists();

        if (!$playerExists && $match->password && $match->password != $password) {
            return FailedResponse::make('Неверный пароль');
        }

        return MatchInfoResource::make($match);
    }

    /**
     * @OA\Post(
     *      path="/api/matches/drop-player",
     *      tags={"Матчи"},
     *      summary="Выгнать игрока",
     *      description="Выгнать игрока",
     *     security={ {"Bearer": {} }},
     *
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"match_id", "player_id"},
     *                 @OA\Property(
     *                     property="match_id",
     *                     type="integer",
     *                     description="ID матча"
     *                 ),
     *                  @OA\Property(
     *                     property="player_id",
     *                     type="integer",
     *                     description="ID игрока"
     *                 ),
     *             )
     *         )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"success":true}, summary="успешно")
     *          ),
     *      ),
     *     @OA\Response(
     *          response=422,
     *          description="Не успешно",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Не прошел валидацию", value={"alert": {"message": "Вы не являетесь создателем этого матча"},
    "errors": {}}, summary="Вы не являетесь создателем этого матча"
     *              )
     *          ),
     *     ),
     *     @OA\Response(
     *          response=404,
     *          description="Не найден матч или игрок",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Нет такого матча или игрока", value={"error":"Not found"}, summary="Нет матча"),
     *          ),
     *     )
     *
     *     )
     */
    public function dropPlayer(DropPlayerRequest $request)
    {
        $matchId = $request->get('match_id');

        $match = TempMatch::findOrFail($matchId);

        $currentPlayerId = \Auth::user()->id;

        if ($currentPlayerId != $match->owner_player_id) {
            return FailedResponse::make('Вы не являетесь создателем этого матча');
        }

        $playerId = $request->get('player_id');
        $player = Player::findOrFail($playerId);

        TempTeamPlayer::where('temp_match_id', $matchId)->where('player_id', $playerId)->delete();

//        broadcast(new DropPlayer($playerId, $matchId))->toOthers();
        broadcast(new MatchEvent($player, $matchId, MatchEvent::TYPE_PLAYER_DROPPED))->toOthers();

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * @OA\Post(
     *      path="/api/matches/turn-side",
     *      tags={"Матчи"},
     *      summary="Выбор команды при входе в комнату",
     *      description="Выбор команды при входе в комнату",
     *     security={ {"Bearer": {} }},
     *
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"match_id", "team_type"},
     *                 @OA\Property(
     *                     property="match_id",
     *                     type="integer",
     *                     description="ID матча"
     *                 ),
     *                  @OA\Property(
     *                     property="team_type",
     *                     type="string",
     *                     enum={"team1", "team2"},
     *                     description="Какая команда"
     *                 ),
     *             )
     *         )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"success":true}, summary="успешно")
     *          ),
     *      ),
     *     @OA\Response(
     *          response=422,
     *          description="Не успешно",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Не прошел валидацию", value={"alert": {"message": "Неверное значение team_type"},
    "errors": {}}, summary="Неверное значение team_type"),
     *              @OA\Examples(example="Неудачно", value={"alert": {"message": "Все места уже заняты"},
    "errors": {}}, summary="Нет мест")
     *          ),
     *     ),
     *     @OA\Response(
     *          response=404,
     *          description="Не найден матч",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Нет такого матча", value={"error":"Not found"}, summary="Нет матча"),
     *          ),
     *     )
     *
     *     )
     */
    public function turnSide(Request $request)
    {
        $currentPlayer = Auth::user();
        $currentPlayerId = $currentPlayer->id;
        $side = $request->get('team_type');
        $matchId = $request->get('match_id');

        $match = TempMatch::findOrFail($matchId);

        if ($side != 'team1' && $side != 'team2') {
            return FailedResponse::make('Неверное значение team_type');
        }
        if ($side == 'team1') {
            $teamId = $match->temp_team1_id;
        } else {
            $teamId = $match->temp_team2_id;
        }

        if (TempTeamPlayer::where('temp_match_id', $matchId)->where('temp_team_id', $teamId)->count() >= 5) {
            return FailedResponse::make('Все места уже заняты');
        }

        $teamPlayer = new TempTeamPlayer();
        $teamPlayer->player_id = $currentPlayerId;
        $teamPlayer->temp_team_id = $teamId;
        $teamPlayer->temp_match_id = $matchId;
        $teamPlayer->save();

//        broadcast(new PlayerEnterIntoRoom($matchId, $currentPlayer, $side))->toOthers();
        broadcast(new MatchEvent($currentPlayer, $matchId, MatchEvent::TYPE_PLAYER_ENTER_INTO_ROOM, side: $side))->toOthers();

        return response()->json([
            'success' => true,
        ]);
    }


    /**
     * @OA\Post(
     *      path="/api/matches/exit-room",
     *      tags={"Матчи"},
     *      summary="Выход из матча",
     *      description="Выход из матча",
     *     security={ {"Bearer": {} }},
     *
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                  required={"match_id"},
     *     @OA\Property(
     *      property="match_id",
     *      type="integer",
     *     description="ID матча"
     *  ),
     *             )
     *         )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"success":true}, summary="успешно")
     *          ),
     *     )
     *     )
     */
    public function exitRoom(Request $request)
    {
        $currentPlayer = Auth::user();
        $currentPlayerId = $currentPlayer->id;
        $matchId = $request->get('match_id');

        TempTeamPlayer::where('temp_match_id', $matchId)->where('player_id', $currentPlayerId)->delete();

//        broadcast(new PlayerExitedFromRoom($matchId, $currentPlayerId))->toOthers();
        broadcast(new MatchEvent($currentPlayer, $matchId, MatchEvent::TYPE_PLAYER_EXITED_FROM_ROOM))->toOthers();

        return response()->json([
            'success' => true,
        ]);
    }


    /**
     * @OA\Post(
     *      path="/api/matches/stop-search",
     *      tags={"Матчи"},
     *      summary="Остановить поиск",
     *      description="Остановить поиск",
     *     security={ {"Bearer": {} }},
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"success":true}, summary="успешно")
     *          ),
     *     )
     *     )
     */
    public function stopSearch()
    {
        $currentPlayer = Auth::user();

        $service = new MatchService();
        $service->stopSearch($currentPlayer);

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * @OA\Post(
     *      path="/api/matches/decline-game/{id}",
     *      tags={"Матчи"},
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
     *              @OA\Examples(example="Успешно", value={"success":true}, summary="Игра успешно отклонена"),
     *          ),
     *     ),
     * @OA\Response(
     *          response=404,
     *          description="Не найдена игра с таким ID",
     *     )
     *     )
     */
    public function declineGame($id)
    {
        $model = TempMatch::findOrFail($id);

        $player = \Auth::user();
        $playerId = $player->id;

        $tempPlayer = TempTeamPlayer::where('player_id', $playerId)
            ->where('temp_match_id', $model->id)
            ->first();

        $tempPlayer->delete();
        TempTeamPlayer::where('temp_match_id', $id)->update(['status' => StatusHelper::TEMP_PLAYER_STATUS_SEARCH]);
        TempMatch::where('id', $id)->update(['status' => StatusHelper::MATCH_STATUS_SEARCH]);

        Invite::where('status', StatusHelper::INVITE_STATUS_SEARCH_MATCH)
            ->where('player_id', $playerId)->delete();

//        broadcast(new GameAccepted($model->id, $playerId))->toOthers();
        broadcast(new MatchEvent($player, $model->id, MatchEvent::TYPE_PLAYER_SEARCH_GAME_WITH_YOU))->toOthers();

        if(!TempTeamPlayer::where('temp_match_id', $id)->exists()){
            if(RemoteMatchHelper::cancel($model->remote_id)){
                TempMatch::where('id', $id)->delete();
            }
        }

        $player->status = Player::STATUS_BANNED;
        $player->ban_end_time = time() + 30;
        $player->save();

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * @OA\Delete(
     *      path="/api/matches/d-a",
     *      tags={"Матчи"},
     *      summary="Очистить все (Матчи)",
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
    public function clear_matches(Request $request, $a1 = null)//all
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
            DB::table('temp_team_players')->delete();
            DB::table('temp_teams')->delete();
            TempMatch::whereNull('remote_id')->delete();
            $matches = TempMatch::get()->all();
            foreach ($matches as $match){
                if(RemoteMatchHelper::cancel($match->remote_id)){
                    $match->delete();
                }
            }
        }

        return response()->json([
            'success' => true,
        ]);
    }
}
