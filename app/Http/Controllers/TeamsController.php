<?php

namespace App\Http\Controllers;

use App\Http\Requests\Team\CreateTeamRequest;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TeamsController extends Controller
{
//    /**
//     * @OA\Get(
//     *      path="/api/teams",
//     *      tags={"Команды"},
//     *      summary="Список команд",
//     *      description="Список команд",
//     *
//     *
//     *      @OA\Response(
//     *          response=200,
//     *          description="Success",
//     *          @OA\JsonContent(
//     *              type="array", @OA\Items(ref="#/components/schemas/Team"),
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
//        return \Auth::user();
//        return Team::all()->append('players');
//    }
//
//    /**
//     * @OA\Post(
//     *      path="/api/teams",
//     *      tags={"Команды"},
//     *      summary="Создание команды",
//     *      @OA\RequestBody(
//     *          @OA\MediaType(
//     *             mediaType="application/json",
//     *             @OA\Schema(
//     *                 ref="#/components/schemas/Team"
//     *             )
//     *         )
//     *      ),
//     *     @OA\Response(
//     *          response=422,
//     *          description="Ошибки валидации",
//     *          @OA\JsonContent(
//     *              ref="#components/schemas/ValidationErrors"
//     *          )
//     *      ),
//     *      @OA\Response(
//     *          response=200,
//     *          description="Успешное создание",
//     *              @OA\JsonContent(
//     *                  @OA\Property(property="status", format="boolean"),
//     *              )
//     *          ),
//     *      @OA\Response(
//     *          response=401,
//     *          description="Unauthenticated"
//     *      )
//     *)
//     */
//    public function store(CreateTeamRequest $request)
//    {
//        $model = new Team();
//
//        $model->fill($request->all());
//        if(!$model->save()){
//            return ['success' => false];//todo
//        }
//        return ['success' => true];
//    }
//
//    /**
//     * @OA\Get(
//     *      path="/api/teams/{id}",
//     *      tags={"Команды"},
//     *      summary="Просмотр команды",
//     *      @OA\Parameter(
//     *         name="id",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *      @OA\Response(
//     *          response=200,
//     *         description="Success",
//     *              @OA\JsonContent(
//     *                  ref="#components/schemas/Team",
//     *              )
//     *          ),
//     *       ),
//     *)
//     */
//    public function show(Team $team)
//    {
//        return $team->append('players');
//    }
//
//    /**
//     * @OA\Put(
//     *      path="/api/teams/{id}",
//     *      tags={"Команды"},
//     *      summary="редактирование команды",
//     *      @OA\Parameter(
//     *         name="id",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *     @OA\RequestBody(
//     *          @OA\MediaType(
//     *             mediaType="application/json",
//     *             @OA\Schema(
//     *                 ref="#/components/schemas/Team"
//     *             )
//     *         )
//     *      ),
//     *     @OA\Response(
//     *          response=422,
//     *          description="Ошибки валидации",
//     *          @OA\JsonContent(
//     *              ref="#components/schemas/ValidationErrors"
//     *          )
//     *      ),
//     *      @OA\Response(
//     *          response=200,
//     *          description="Success",
//     *              @OA\JsonContent(
//     *                  @OA\Property(property="status", type="boolean"),
//     *              )
//     *       ),
//     *
//     *)
//     */
//    public function update(CreateTeamRequest $request, Team $team)
//    {
//        $team->fill($request->all());
//
//        if(!$team->update()){
//            return ['success' => false];//todo
//        }
//        return ['success' => true];
//    }
//
//    /**
//     * @OA\Delete(
//     *      path="/api/teams/{id}",
//     *      tags={"Команды"},
//     *      summary="удаление команды",
//     *      @OA\Parameter(
//     *         name="id",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *      @OA\Response(
//     *          response=200,
//     *         description="Success",
//     *              @OA\JsonContent(
//     *                  @OA\Property(property="status", type="boolean"),
//     *              )
//     *          ),
//     *       ),
//     *)
//     */
//    public function destroy(Team $team)
//    {
//        $team->delete();
//
//        return ['success' => true];
//    }
//
//    /**
//     * @OA\Post(
//     *      path="/api/teams/factory/{count}",
//     *      tags={"Команды"},
//     *      summary="Создание команд с рандомными данными",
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
//        Team::factory($count)->create();
//        return ['success' => true];
//    }
}
