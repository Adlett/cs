<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tournament\CreateTournamentRequest;
use App\Models\Tournaments;
use Illuminate\Http\Request;

class TournamentsController extends Controller
{


    /**
     * @OA\Get(
     *      path="/api/tournaments",
     *      tags={"Турниры"},
     *      summary="Список турниров",
     *      description="Список турниров",
     *
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              type="array", @OA\Items(ref="#/components/schemas/League"),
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
        return Tournaments::all();
    }

    /**
     * Store a newly created tournament in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateTournamentRequest $request)
    {
        $model = new Tournaments();
        $model->fill($request->all());

        if(!$model->save()){
            return ['success' => false];//todo
        }
        return ['success' => true];
    }

    /**
     * Display the specified tournament.
     *
     * @param  \App\Models\Tournaments  $tournament
     * @return \Illuminate\Http\Response
     */
    public function show(Tournaments $tournament)
    {
        return $tournament;
    }

    /**
     * Update the specified tournament in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tournaments  $tournament
     * @return \Illuminate\Http\Response
     */
    public function update(CreateTournamentRequest $request, Tournaments $tournament)
    {
        $tournament->fill($request->all());

        if(!$tournament->update()){
            return ['success' => false];//todo
        }
        return ['success' => true];
    }

    /**
     * Remove the specified tournament from storage.
     *
     * @param  \App\Models\Tournaments  $tournaments
     * @return \Illuminate\Http\Response
     */
    public function destroy(Tournaments $tournament)
    {
        $tournament->delete();
        return ['success' => true];
    }
}
