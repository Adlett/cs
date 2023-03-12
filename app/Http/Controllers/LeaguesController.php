<?php

namespace App\Http\Controllers;

use App\Http\Requests\League\CreateLeagueRequest;
use App\Models\Leagues;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class LeaguesController extends Controller
{

    /**
     * @Response(
     *    code: 200
     *    description: List of leagues
     *    ref: League
     * )
     */
    public function index()
    {
        return Leagues::all();
    }

    /**
     * Store a newly created league in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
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
     * Display the specified league.
     *
     * @param  \App\Models\Leagues  $leagues
     * @return \Illuminate\Http\Response
     */
    public function show(Leagues $league)
    {
        return $league->append('players')->toArray();
    }


    /**
     * Update info about league
     *
     * @Parameter({
     *     name: 'id',
     *     description: This is a longer description for the route which will be visible once the panel is expanded,
     *     tags: Authentication,Users
     * })
     * @Response(
     *    code: 200
     *    description: updated league
     *    ref: League
     * )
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
     * Remove the specified league from storage.
     *
     * @param  \App\Models\Leagues  $leagues
     * @return \Illuminate\Http\Response
     */
    public function destroy(Leagues $league)
    {
        $league->delete();
        return ['success' => true];
    }
}
