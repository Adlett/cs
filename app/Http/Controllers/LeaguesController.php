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
        $id = $league->id;
        $playerIds = LeaguePlayers::where('league_id', '=', $id)->select('player_id')->value('player_id');

        $l = Player::where('id' ,'=', $playerIds)->get();
//        return $l;
//        dd($playerIds);
        return $league->append('players');
        return \request()->getQueryString();
//        return 'qqqqq';
        return $leagues;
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
