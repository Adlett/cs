<?php

namespace App\Http\Controllers;

use App\Http\Requests\League\CreateLeagueRequest;
use App\Models\Leagues;

class LeaguesController extends Controller
{

    /**
     * @OA\Get(
     *      path="/api/leagues",
     *      tags={"Лиги"},
     *      summary="Список лиг",
     *      description="Returns list of projects",
     *      @OA\Response(
     *          response=200,
     *         description="Success",
     *           @OA\JsonContent(
     *                   type="array", @OA\Items(ref="#/components/schemas/League"),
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
        return Leagues::all()->append('players');
    }

    /**
     * @OA\Post(
     *      path="/api/leagues",
     *      tags={"Лиги"},
     *      summary="Создание лиги",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 ref="#/components/schemas/League"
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
 *          )),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthenticated"
     *      )
     *)
     */
    public function store(CreateLeagueRequest $request)
    {
        $model = new Leagues();

        $model->fill($request->all());
        if(!$model->save()){
            return ['success' => false];//todo
        }
        return ['success' => true];
    }

    /**
     * @OA\Get(
     *      path="/api/leagues/{id}",
     *      tags={"Лиги"},
     *      summary="Просмотр лиги",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     ),
     *      @OA\Response(
     *          response=200,
     *         description="Success",
     *              @OA\JsonContent(
     *                  ref="#components/schemas/League",
     *              )
     *          ),
     *       ),
     *)
     */
    public function show(Leagues $league)
    {
        return $league->append('players')->toArray();
    }


    /**
     * @OA\Put(
     *      path="/api/leagues/{id}",
     *      tags={"Лиги"},
     *      summary="редактирование лиги",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     ),
     *     @OA\RequestBody(
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 ref="#/components/schemas/League"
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
     *          description="Success",
 *              @OA\JsonContent(
 *                  @OA\Property(property="status", type="boolean"),
 *              )
     *       ),
     *
     *)
     */
    public function update(CreateLeagueRequest $request, Leagues $league)
    {
        $league->fill($request->all());
        if($league->update()){
            return ['success' => true];
        }
        return ['success' => false];
    }

    /**
     * @OA\Delete(
     *      path="/api/leagues/{id}",
     *      tags={"Лиги"},
     *      summary="удаление лиги",
     *      @OA\Parameter(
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
     *)
     */
    public function destroy(Leagues $league)
    {
        $league->delete();
        return ['success' => true];
    }


    /**
     * @OA\Post(
     *      path="/api/leagues/factory/{count}",
     *      tags={"Лиги"},
     *      summary="Создание лиг с рандомными данными",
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
        Leagues::factory($count)->create();
        return ['success' => true];
    }
}
