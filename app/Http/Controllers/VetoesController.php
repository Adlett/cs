<?php

namespace App\Http\Controllers;

use App\Http\Requests\Match\CreateVetoeRequest;
use App\Models\Vetoe;
use Illuminate\Http\Request;

class VetoesController extends Controller
{
    /**
     * Display a listing of the vetoes.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Vetoe::all();
    }

    /**
     * Store a newly created vetoe in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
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
     * Display the specified vetoe.
     *
     * @param  \App\Models\Vetoe  $vetoe
     * @return \Illuminate\Http\Response
     */
    public function show(Vetoe $vetoe)
    {
        return $vetoe;
    }

    /**
     * Update the specified vetoe in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Vetoe  $vetoe
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Vetoe $vetoe)
    {
        $vetoe->fill($request->all());

        if(!$vetoe->update()){
            return ['success' => false];//todo
        }
        return ['success' => true];
    }

    /**
     * Remove the specified vetoe from storage.
     *
     * @param  \App\Models\Vetoe  $vetoe
     * @return \Illuminate\Http\Response
     */
    public function destroy(Vetoe $vetoe)
    {
        $vetoe->delete();

        return ['success' => true];
    }
}
