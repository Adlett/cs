<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tournament\CreateTournamentRequest;
use App\Models\Tournaments;
use Illuminate\Http\Request;

class TournamentsController extends Controller
{
//    /**
//     * @OA\Get(
//     *      path="/api/tournaments",
//     *      tags={"Турниры"},
//     *      summary="Список турниров",
//     *      description="Список турниров",
//     *
//     *
//     *      @OA\Response(
//     *          response=200,
//     *          description="Success",
//     *          @OA\JsonContent(
//     *              type="array", @OA\Items(ref="#/components/schemas/Tournament"),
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
//        return Tournaments::all();
//    }
//
//    /**
//     * @OA\Post(
//     *      path="/api/tournaments",
//     *      tags={"Турниры"},
//     *      summary="Создание турнира",
//     *      @OA\RequestBody(
//     *          @OA\MediaType(
//     *             mediaType="application/json",
//     *             @OA\Schema(
//     *                 ref="#/components/schemas/Tournament"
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
//    public function store(CreateTournamentRequest $request)
//    {
//        $model = new Tournaments();
//        $model->fill($request->all());
//
//        if(!$model->save()){
//            return ['success' => false];//todo
//        }
//        return ['success' => true];
//    }
//
//    /**
//     * @OA\Get(
//     *      path="/api/tournaments/{id}",
//     *      tags={"Турниры"},
//     *      summary="Просмотр турнира",
//     *      @OA\Parameter(
//     *         name="id",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *      @OA\Response(
//     *          response=200,
//     *         description="Success",
//     *              @OA\JsonContent(
//     *                  ref="#components/schemas/Tournament",
//     *              )
//     *          ),
//     *       ),
//     *)
//     */
//    public function show(Tournaments $tournament)
//    {
//        return $tournament;
//    }
//
//    /**
//     * @OA\Put(
//     *      path="/api/tournaments/{id}",
//     *      tags={"Турниры"},
//     *      summary="редактирование турнира",
//     *      @OA\Parameter(
//     *         name="id",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *     @OA\RequestBody(
//     *          @OA\MediaType(
//     *             mediaType="application/json",
//     *             @OA\Schema(
//     *                 ref="#/components/schemas/Tournament"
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
//    public function update(CreateTournamentRequest $request, Tournaments $tournament)
//    {
//        $tournament->fill($request->all());
//
//        if(!$tournament->update()){
//            return ['success' => false];//todo
//        }
//        return ['success' => true];
//    }
//
//    /**
//     * @OA\Delete(
//     *      path="/api/tournaments/{id}",
//     *      tags={"Турниры"},
//     *      summary="удаление турнира",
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
//    public function destroy(Tournaments $tournament)
//    {
//        $tournament->delete();
//        return ['success' => true];
//    }
//
//
//    /**
//     * @OA\Post(
//     *      path="/api/tournaments/factory/{count}",
//     *      tags={"Турниры"},
//     *      summary="Создание турниров с рандомными данными",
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
//        Tournaments::factory($count)->create();
//        return ['success' => true];
//    }
}
