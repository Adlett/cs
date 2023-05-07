<?php

namespace App\Http\Controllers;

use App\Helpers\StatusHelper;
use App\Http\Requests\Match\CreateMatchRequest;
use App\Http\Requests\Match\FindMatchRequest;
use App\Models\Matches;
use App\Models\TempMatch;
use App\Models\TempTeam;
use App\Models\TempTeamPlayer;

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
        $model = new Matches();

        $model->fill($request->all());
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

    public function find(FindMatchRequest $request)
    {
        $currentPlayerId = \Auth::user()->id;
        $searchingMatch = TempMatch::where('status', StatusHelper::MATCH_STATUS_SEARCH)->first();
        if($searchingMatch){
            $tempTeam1Id = $searchingMatch->temp_team1_id;
            $tempTeam2Id = $searchingMatch->temp_team2_id;

            $allPlayers = TempTeamPlayer::where('temp_team_id', 'in', [$tempTeam1Id, $tempTeam2Id])->get();

            if($allPlayers->count() >=9){
                $this->createMatch($request);
            } else {
                $team1Count = $team2Count = 0;
                foreach ($allPlayers as $player){
                    if($player->temp_team_id == $tempTeam1Id){
                        $team1Count++;
                    } else {
                        $team2Count++;
                    }
                }
                $friends = [];
                if($request->get('friends')){
                    foreach ($request->get('friends') as $friend){
                        $friends[] = $friend;
                    }
                }

                $currentCount = count($friends) + 1;

                if(($team1Count + $currentCount) <= 5){
                    $team1Player = new TempTeamPlayer();
                    $team1Player->player_id = $currentPlayerId;
                    $team1Player->temp_team_id = $tempTeam2Id;
                    $team1Player->status = StatusHelper::MATCH_STATUS_SEARCH;
                    $team1Player->temp_match_id = $searchingMatch->id;
                    $team1Player->save();

                    $team1Count++;

                    foreach ($friends as $friend){
                        $team1Player = new TempTeamPlayer();
                        $team1Player->player_id = $friend;
                        $team1Player->temp_team_id = $tempTeam1Id;
                        $team1Player->status = StatusHelper::MATCH_STATUS_SEARCH;
                        $team1Player->temp_match_id = $searchingMatch->id;
                        $team1Player->save();
                        $team1Count++;
                    }
                } else {
                    if(($team2Count + $currentCount) <= 5){
                        if(!$tempTeam2Id){
                            $tempTeam2 = new TempTeam();
                            $tempTeam2->save();

                            $searchingMatch->temp_team2_id = $tempTeam2->id;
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

                        foreach ($friends as $friend){
                            $team2Player = new TempTeamPlayer();
                            $team2Player->player_id = $friend;
                            $team2Player->temp_team_id = $tempTeam2Id;
                            $team2Player->status = StatusHelper::MATCH_STATUS_SEARCH;
                            $team2Player->temp_match_id = $searchingMatch->id;
                            $team2Player->save();
                            $team2Count++;
                        }

                    } else {
                        //todo shuffle
                    }
                }
                if($team1Count + $team2Count == 10){
                    //todo create request for create teams, match (if available server exists)
                }
            }

        } else {
            $this->createMatch($request);
        }
    }

    protected function createMatch($request){
        $currentPlayerId = \Auth::user()->id;
        $team1 = new TempTeam();
        $team1->save();

        $searchingMatch = new TempMatch(['status' => StatusHelper::MATCH_STATUS_SEARCH]);
        $searchingMatch->temp_team1_id = $team1->id;
        $searchingMatch->save();

        $team1Player = new TempTeamPlayer();
        $team1Player->player_id = $currentPlayerId;
        $team1Player->temp_team_id = $team1->id;
        $team1Player->status = StatusHelper::MATCH_STATUS_SEARCH;
        $team1Player->temp_match_id = $searchingMatch->id;
        $team1Player->save();

        foreach ($request->get('friends') as $friend){
            $teamPlayer = new TempTeamPlayer();
            $teamPlayer->player_id = $friend;
            $teamPlayer->administrator_id = $currentPlayerId;
            $teamPlayer->temp_team_id = $team1->id;
            $team1Player->status = StatusHelper::MATCH_STATUS_SEARCH;
            $team1Player->temp_match_id = $searchingMatch->id;
            $teamPlayer->save();
        }
    }

    protected function addPlayerToTeam(){

    }
}
