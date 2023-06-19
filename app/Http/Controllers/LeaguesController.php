<?php

namespace App\Http\Controllers;

use App\Http\Requests\League\CreateLeagueRequest;
use App\Models\Leagues;

class LeaguesController extends Controller
{

//    /**
//     * @OA\Get(
//     *      path="/api/leagues",
//     *      tags={"Лиги"},
//     *      summary="Список лиг",
//     *      description="Returns list of projects",
//     *      @OA\Response(
//     *          response=200,
//     *         description="Success",
//     *           @OA\JsonContent(
//     *                   type="array", @OA\Items(ref="#/components/schemas/League"),
// *              )
//     *       )
//     *     )
//     */
//    public function index()
//    {
//        return Leagues::all()->append('players');
//    }
//
//    /**
//     * @OA\Get(
//     *      path="/api/leagues/{id}",
//     *      tags={"Лиги"},
//     *      summary="Просмотр лиги",
//     *      @OA\Parameter(
//     *         name="id",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *      @OA\Response(
//     *          response=200,
//     *         description="Success",
//     *              @OA\JsonContent(
//     *                  ref="#components/schemas/League",
//     *              )
//     *          ),
//     *       ),
//     *)
//     */
//    public function show(Leagues $league)
//    {
//        return $league->append('players')->toArray();
//    }
//
//
//
//    /**
//     * @OA\Post(
//     *      path="/api/leagues/factory/{count}",
//     *      tags={"Лиги"},
//     *      summary="Создание лиг с рандомными данными",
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
//        Leagues::factory($count)->create();
//        return ['success' => true];
//    }
}
