<?php

namespace App\Http\Controllers;

use App\Http\Requests\Vetoe\CreateVetoeRequest;
use App\Models\Vetoe;
use Illuminate\Http\Request;

class VetoesController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/vetoes",
     *      tags={"Голосование"},
     *      summary="Список голосов",
     *      description="Список голосов",
     *
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              type="array", @OA\Items(ref="#/components/schemas/Vetoe"),
     *          ),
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
        return Vetoe::all();
    }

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
        $model = new Vetoe();
        $model->fill($request->all());

        if(!$model->save()){
            return ['success' => false];//todo
        }
        return ['success' => true];
    }

    /**
     * @OA\Get(
     *      path="/api/vetoes/{id}",
     *      tags={"Голосование"},
     *      summary="Просмотр голоса",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     ),
     *      @OA\Response(
     *          response=200,
     *         description="Success",
     *              @OA\JsonContent(
     *                  ref="#components/schemas/Vetoe",
     *              )
     *          ),
     *       ),
     *)
     */
    public function show(Vetoe $vetoe)
    {
        return $vetoe;
    }


    /*public function update(Request $request, Vetoe $vetoe)
    {
        $vetoe->fill($request->all());

        if(!$vetoe->update()){
            return ['success' => false];//todo
        }
        return ['success' => true];
    }


    public function destroy(Vetoe $vetoe)
    {
        $vetoe->delete();

        return ['success' => true];
    }*/

    /**
     * @OA\Post(
     *      path="/api/vetoes/factory/{count}",
     *      tags={"Голосование"},
     *      summary="Создание голоса с рандомными данными",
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
        Vetoe::factory($count)->create();
        return ['success' => true];
    }
}
