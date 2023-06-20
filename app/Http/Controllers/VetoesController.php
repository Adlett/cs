<?php

namespace App\Http\Controllers;

use App\Events\MatchEvent;
use App\Events\MyTurnToVote;
use App\Events\VetoeCreated;
use App\Helpers\RemoteVetoHelper;
use App\Http\Requests\Vetoe\CreateVetoeRequest;
use App\Http\Responses\FailedResponse;
use App\Models\Player;
use App\Models\TempMatch;
use App\Models\TempTeamPlayer;
use App\Models\Vetoe;
use Illuminate\Support\Facades\Auth;

class VetoesController extends Controller
{
//    /**
//     * @OA\Get(
//     *      path="/api/vetoes",
//     *      tags={"Голосование"},
//     *      summary="Список голосов",
//     *      description="Список голосов",
//     *
//     *
//     *      @OA\Response(
//     *          response=200,
//     *          description="Success",
//     *          @OA\JsonContent(
//     *              type="array", @OA\Items(ref="#/components/schemas/Vetoe"),
//     *          ),
//     *     ),
//     *      @OA\Response(
//     *          response=401,
//     *          description="Unauthenticated",
//     *      ),
//     *      @OA\Response(
//     *          response=403,
//     *          description="Forbidden"
//     *      )
//     *     )
//     */
//    public function index()
//    {
//        return Vetoe::all();
//    }

    /**
     * @OA\Post(
     *      path="/api/vetoes",
     *      tags={"Голосование"},
     *      summary="Создание голоса",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 ref="#/components/schemas/Vetoe"
     *             )
     *         )
     *      ),
     *     @OA\Response(
     *          response=422,
     *          description="Ошибки валидации",
     *          @OA\JsonContent(
     *              ref="#components/schemas/ValidationErrors"
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Успешное создание",
     *              @OA\JsonContent(
     *                  @OA\Property(property="status", format="boolean"),
     *              )
     *          ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthenticated"
     *      )
     *)
     */
    public function store(CreateVetoeRequest $request)
    {
        $currentPlayer = Auth::user();
        $currentPlayerId = $currentPlayer->id;

        $matchId = $request->get('match_id');

        $teamPlayerModel = TempTeamPlayer::where('player_id', $currentPlayerId)->where('is_captain', 1)
            ->where('temp_match_id', $matchId);
        if (!$teamPlayerModel) {
            return FailedResponse::make('Вы не можете голосовать');
        }

        $match = TempMatch::findOrFail($matchId);
        $vetoes = Vetoe::where('match_id', $matchId)->orderBy('id', 'desc')->get();

        $teamType = $teamPlayerModel->temp_team_id == $match->temp_team1_id ? 'team1' : 'team2';

        $currentTeam = $teamPlayerModel->team;
        $currentTeamId = $currentTeam->id ?? null;


        $vetoesCount = $vetoes->count();
        if ($vetoesCount < 6 && (($vetoesCount == 0 && $teamType == 'team1') || $vetoes->first()->team_id != $currentTeamId)) {
            if ($match->format == TempMatch::FORMAT_BEST_OF_5) {
                if ($vetoesCount > 1) {
                    $pickType = 'pick';
                } else {
                    $pickType = 'ban';
                }
            } else {
                if ($vetoesCount < 2) {
                    $pickType = 'ban';
                } elseif ($vetoesCount < 4) {
                    $pickType = 'pick';
                } else {
                    $pickType = 'ban';
                }
            }

        } else {
            return FailedResponse::make('Сейчас не ваша очередь');
        }

        if ($request->get('ban_or_pick') != $pickType) {
            return FailedResponse::make('Неверный голос, ожидается: ' . $pickType);
        }


        $model = new Vetoe();
        $model->fill($request->all());

        $model->team_id = $currentTeamId;
        $model->player_id = $currentPlayerId;
        $model->remote_id = RemoteVetoHelper::create($matchId, $currentTeam->name, $request->get('map'), $pickType);

        if (!$model->save()) {
            return ['success' => false];//todo
        }

//        broadcast(new VetoeCreated($model))->toOthers();
        broadcast(new MatchEvent($currentPlayer, $matchId, MatchEvent::TYPE_VOTE_CREATED, vetoe: $model))->toOthers();

        $nexVoteData = $match->getNextVetoePlayerIdAndPickType();
        if(!empty($nexVoteData)){
            foreach ($nexVoteData as $playerId => $pickType){
                $player = Player::findOrNew($playerId);
//                event(new MyTurnToVote($playerId, $pickType));
                event(new MatchEvent($player, $matchId, MatchEvent::TYPE_MY_TURN_TO_VOTE, pickType: $pickType));
            }
        }

        return ['success' => true];
    }

//    /**
//     * @OA\Get(
//     *      path="/api/vetoes/{id}",
//     *      tags={"Голосование"},
//     *      summary="Просмотр голоса",
//     *      @OA\Parameter(
//     *         name="id",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *      @OA\Response(
//     *          response=200,
//     *         description="Success",
//     *              @OA\JsonContent(
//     *                  ref="#components/schemas/Vetoe",
//     *              )
//     *          ),
//     *       ),
//     *)
//     */
//    public function show(Vetoe $vetoe)
//    {
//        return $vetoe;
//    }
//
//
//    /*public function update(Request $request, Vetoe $vetoe)
//    {
//        $vetoe->fill($request->all());
//
//        if(!$vetoe->update()){
//            return ['success' => false];//todo
//        }
//        return ['success' => true];
//    }
//
//
//    public function destroy(Vetoe $vetoe)
//    {
//        $vetoe->delete();
//
//        return ['success' => true];
//    }*/
//
//    /**
//     * @OA\Post(
//     *      path="/api/vetoes/factory/{count}",
//     *      tags={"Голосование"},
//     *      summary="Создание голоса с рандомными данными",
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
//        Vetoe::factory($count)->create();
//        return ['success' => true];
//    }
}
