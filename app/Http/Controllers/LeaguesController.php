<?php

namespace App\Http\Controllers;

use App\Models\LeaguePlayers;
use App\Models\Leagues;
use App\Models\Player;
use Illuminate\Http\Request;

class LeaguesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //

        return Leagues::all();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Leagues  $leagues
     * @return \Illuminate\Http\Response
     */
    public function show(Leagues $league)
    {
        return $league->append('players')->toArray();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Leagues  $leagues
     * @return \Illuminate\Http\Response
     */
    public function edit(Leagues $leagues)
    {
        return '2222';
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Leagues  $leagues
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Leagues $leagues)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Leagues  $leagues
     * @return \Illuminate\Http\Response
     */
    public function destroy(Leagues $leagues)
    {
        //
    }
}
