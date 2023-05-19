<?php

namespace App\Http\Controllers;

use App\Helpers\RemoteMatchHelper;
use App\Helpers\RemoteServerHelper;
use App\Helpers\RemoteTeamHelper;
use App\Helpers\StatusHelper;
use App\Http\Requests\Match\CreateMatchRequest;
use App\Http\Requests\Match\FindMatchRequest;
use App\Http\Responses\FailedResponse;
use App\Http\Responses\SuccessResponse;
use App\Models\Matches;
use App\Models\TempMatch;
use App\Models\TempTeam;
use App\Models\TempTeamPlayer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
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
     *         description="Success",
     *              @OA\JsonContent(
     *                   type="array", @OA\Items(ref="#/components/schemas/Match"),
     *              )
     *       ),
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
        return Matches::all();
    }


    /**
     * @OA\Post(
     *      path="/api/matches",
     *      tags={"Матчи"},
     *      summary="Создание матча",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 ref="#/components/schemas/Match"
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
        $model = new TempMatch();

        $model->fill($request->all());
        $model->owner_player_id = \Auth::user()->id;
        if (!$model->save()) {
            return ['success' => false];//todo
        }
        return ['success' => true];
    }

    /**
     * @OA\Get(
     *      path="/api/matches/{id}",
     *      tags={"Матчи"},
     *      summary="Просмотр матча",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     ),
     *      @OA\Response(
     *          response=200,
     *         description="Success",
     *              @OA\JsonContent(
     *                  ref="#components/schemas/Match",
     *              )
     *          ),
     *       ),
     *
     *
     *)
     */
    public function show(Matches $match)
    {
        return $match;
    }


    /**
     * @OA\Put(
     *      path="/api/matches/{id}",
     *      tags={"Матчи"},
     *      summary="редактирование матча",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     ),
     *     @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 ref="#/components/schemas/Match"
     *             )
     *         )
     *      ),
     *      @OA\Response(
     *          response=200,
     *         description="Success",
     *              @OA\JsonContent(
     *                  ref="#components/schemas/Match",
     *              )
     *          ),
     *       ),
     * @OA\Response(
     *          response="422",
     *          description="Неверный логин или пароль, не прошел валидацию",
     *
     *
     *      ),
     *)
     */
    public function update(CreateMatchRequest $request, Matches $match)
    {
        $match->fill($request->all());
        $match->update();
        return $match;
    }

    /**
     * @OA\Delete(
     *      path="/api/matches/{id}",
     *      tags={"Матчи"},
     *      summary="удаление матча",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     ),
     *      @OA\Response(
     *          response=200,
     *         description="Success",
     *              @OA\JsonContent(
     *                  @OA\Property(property="success", type="boolean"),
     *              )
     *          ),
     *       ),
     *)
     */
    public function destroy(Matches $match)
    {
        $match->delete();
        return ['success' => true];
    }


    /**
     * @OA\Post(
     *      path="/api/matches/factory/{count}",
     *      tags={"Матчи"},
     *      summary="Создание матчей с рандомными данными",
     *      @OA\Parameter(
     *         name="count",
     *         in="path",
     *         required=true,
     *     ),
     *      @OA\Response(
     *          response=200,
     *          description="Успешное создание",
     *      )
     *)
     */
    public function factory($count)
    {
        Matches::factory($count)->create();
        return ['success' => true];
    }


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
     *                 @OA\Property(
     *           description="ID игроков, которые ищут вместе",
     *           property="friends",
     *           type="array",
     *           @OA\Items(
     *              type="integer", description="ID игрока, которого пригласили",
     * )
     *         )
     *             )
     *         )
     *      ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="result", value={"success":true, "id":1}, summary="Ответ с ID созданного поиск-матча")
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
        $availableServers = RemoteServerHelper::available();
        if(empty($availableServers)){
            return FailedResponse::make('Нет доступных серверов');
        }
        $currentPlayerId = \Auth::user()->id;

        if (TempTeamPlayer::where('player_id', $currentPlayerId)->where('status', StatusHelper::MATCH_STATUS_SEARCH)->exists()) {
            return FailedResponse::make('Вы уже ищете игру');
        }

        $searchingMatch = TempMatch::where('map_id', $request->get('map_id'))->where('status', StatusHelper::MATCH_STATUS_SEARCH)->first();
        if ($searchingMatch) {
            $tempTeam1Id = $searchingMatch->temp_team1_id;
            $tempTeam2Id = $searchingMatch->temp_team2_id;


            $allPlayers = TempTeamPlayer::whereIn('temp_team_id', [$tempTeam1Id, $tempTeam2Id])->get();

//            return $allPlayers;

            if ($allPlayers->count() >= 9) {
                $this->createMatch($request);
            } else {
                $team1Count = $team2Count = 0;
                foreach ($allPlayers as $player) {
                    if ($player->temp_team_id == $tempTeam1Id) {
                        $team1Count++;
                    } else {
                        $team2Count++;
                    }
                }
                $friends = [];
                if ($request->get('friends')) {
                    foreach ($request->get('friends') as $friend) {
                        $friends[] = $friend;
                    }
                }

//                return [$team1Count, $team2Count];

                $currentCount = count($friends) + 1;

                if (($team1Count + $currentCount) <= 5) {
                    $team1Player = new TempTeamPlayer();
                    $team1Player->player_id = $currentPlayerId;
                    $team1Player->temp_team_id = $tempTeam1Id;
                    $team1Player->status = StatusHelper::MATCH_STATUS_SEARCH;
                    $team1Player->temp_match_id = $searchingMatch->id;
                    $team1Player->save();

                    $team1Count++;

                    foreach ($friends as $friend) {
                        $team1Player = new TempTeamPlayer();
                        $team1Player->player_id = $friend;
                        $team1Player->temp_team_id = $tempTeam1Id;
                        $team1Player->status = StatusHelper::MATCH_STATUS_SEARCH;
                        $team1Player->temp_match_id = $searchingMatch->id;
                        $team1Player->administrator_id = $currentPlayerId;
                        $team1Player->save();
                        $team1Count++;
                    }
                } else {
                    if (($team2Count + $currentCount) <= 5) {
                        if (!$tempTeam2Id) {
                            $tempTeam2 = new TempTeam();

                            $remoteTeamId = RemoteTeamHelper::create()['id'];
                            if(!$remoteTeamId){
                                Log::error("cannot create remote team");
                            }
                            $tempTeam2->remote_id = $remoteTeamId;

                            $tempTeam2->save();

                            $searchingMatch->temp_team2_id = $tempTeam2->id;
                            $searchingMatch->save();

                            $searchingMatch->remote_id = RemoteMatchHelper::create($searchingMatch)['id'];
                            $searchingMatch->save();

                            $tempTeam2Id = $tempTeam2->id;
                        }

                        $team2Player = new TempTeamPlayer();
                        $team2Player->player_id = $currentPlayerId;
                        $team2Player->temp_team_id = $tempTeam2Id;
                        $team2Player->status = StatusHelper::MATCH_STATUS_SEARCH;
                        $team2Player->temp_match_id = $searchingMatch->id;
                        $team2Player->save();

                        $team2Count++;

                        foreach ($friends as $friend) {
                            $team2Player = new TempTeamPlayer();
                            $team2Player->player_id = $friend;
                            $team2Player->temp_team_id = $tempTeam2Id;
                            $team2Player->status = StatusHelper::MATCH_STATUS_SEARCH;
                            $team2Player->temp_match_id = $searchingMatch->id;
                            $team2Player->administrator_id = $currentPlayerId;
                            $team2Player->save();
                            $team2Count++;
                        }

                    } else {
                        //todo shuffle
                    }
                }
                if ($team1Count + $team2Count == 10) {
                    $searchingMatch->status = StatusHelper::MATCH_STATUS_WAIT_ACCEPT_GAME;
                    $searchingMatch->save();

                    TempTeamPlayer::where('temp_match_id', $searchingMatch->id)->update(['status' => StatusHelper::MATCH_STATUS_WAIT_ACCEPT_GAME]);

                    if(!$searchingMatch->server_id){

                        RemoteTeamHelper::delete($searchingMatch->team1->remote_id);
                        RemoteTeamHelper::delete($searchingMatch->team2->remote_id);
                        $team1Id = $searchingMatch->temp_team1_id;
                        $team2Id = $searchingMatch->temp_team2_id;

                        TempTeamPlayer::whereTempMatchId($searchingMatch->id)->delete();
                        TempTeam::whereIn('id', [$team1Id, $team2Id])->delete();


                        RemoteMatchHelper::cancel($searchingMatch->remote_id);
                        $searchingMatch->delete();

                        return FailedResponse::make('Нет доступных серверов');
                    } else {
                        $team1PlayerIds = TempTeamPlayer::where('temp_team_id', $searchingMatch->temp_team1_id)->pluck('player_id')->toArray();
                        RemoteTeamHelper::addUser($searchingMatch->team1->remote_id, $team1PlayerIds);

                        $team2PlayerIds = TempTeamPlayer::where('temp_team_id', $searchingMatch->temp_team2_id)->pluck('player_id')->toArray();
                        RemoteTeamHelper::addUser($searchingMatch->team2->remote_id, $team2PlayerIds);
                    }
                }
            }

        } else {
            $searchingMatch = $this->createMatch($request);
        }

        return response()->json([
            'success' => true,
            'id' => $searchingMatch->id,
        ]);
    }

    protected function createMatch($request)
    {
        $currentPlayerId = \Auth::user()->id;
        $team1 = new TempTeam();

        $remoteTeamId = RemoteTeamHelper::create()['id'];
        if(!$remoteTeamId){
            Log::error("cannot create remote team");
        }
        $team1->remote_id = $remoteTeamId;
        $team1->save();

        $searchingMatch = new TempMatch();
        $searchingMatch->status = StatusHelper::MATCH_STATUS_SEARCH;
        $searchingMatch->temp_team1_id = $team1->id;
        $searchingMatch->save();

        $team1Player = new TempTeamPlayer();
        $team1Player->player_id = $currentPlayerId;
        $team1Player->temp_team_id = $team1->id;
        $team1Player->status = StatusHelper::MATCH_STATUS_SEARCH;
        $team1Player->temp_match_id = $searchingMatch->id;
        $team1Player->save();

        foreach ($request->get('friends') as $friend) {
//            dd($friend);
            $team1Player = new TempTeamPlayer();
            $team1Player->player_id = $friend;
            $team1Player->administrator_id = $currentPlayerId;
            $team1Player->temp_team_id = $team1->id;
            $team1Player->status = StatusHelper::MATCH_STATUS_SEARCH;
            $team1Player->temp_match_id = $searchingMatch->id;
            $team1Player->save();
        }

        return $searchingMatch;
    }

    public function room(Request $request)
    {
        $password = $request->get('password');
        $matchId = $request->get('match_id');

        $match = TempMatch::findOrFail($matchId);

        if($match->password != $password){
            return FailedResponse::make('Неверный пароль');
        }

        return $match;
    }

    public function dropPlayer(Request $request)
    {
        $matchId = $request->get('match_id');

        $match = TempMatch::findOrFail($matchId);

        $currentPlayerId = \Auth::user()->id;

        if($currentPlayerId != $match->owner_player_id){
            return FailedResponse::make('Вы не являетесь создателем этого матча');
        }

        $playerId = $request->get('player_id');

        $tempTeam = TempTeamPlayer::where('temp_match_id', $matchId)->where('player_id', $playerId)->delete();

        return SuccessResponse::make('Игрок удален');
    }
}
