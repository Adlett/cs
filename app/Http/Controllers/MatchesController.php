<?php

namespace App\Http\Controllers;

use App\Http\Requests\Match\CreateMatchRequest;
use App\Models\Matches;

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
}
