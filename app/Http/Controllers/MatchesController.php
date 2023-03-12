<?php

namespace App\Http\Controllers;

use App\Http\Requests\Match\CreateVetoeRequest;
use App\Models\Matches;
use Illuminate\Http\Request;

class MatchesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Matches::all();
    }


    /**
     * Store a newly created match in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateVetoeRequest $request)
    {
        $model = new Matches();

        $model->fill($request->all());
        if(!$model->save()){
            return ['success' => false];//todo
        }
        return ['success' => true];
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Matches  $matches
     * @return \Illuminate\Http\Response
     */
    public function show(Matches $match)
    {
        return $match;
    }



    /**
     * Update match
     *
     * @Response(
     *    code: 200
     *    description: updated match
     *    ref: Matches
     * )
     */
    public function update(CreateVetoeRequest $request, Matches $match)
    {
        $match->fill($request->all());
        $match->update();
    }

    /**
     * Remove the specified match from storage.
     *
     * @param  \App\Models\Matches  $match
     * @return \Illuminate\Http\Response
     */
    public function destroy(Matches $match)
    {
        $match->delete();
        return ['success' => true];
    }
}
