<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;

class PlayersController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/players",
     *      tags={"Игроки"},
     *      summary="Список игроков",
     *      description="Список игроков",
     *
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              type="array", @OA\Items(ref="#/components/schemas/Player"),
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
        return Player::all()->append('leagues');
    }

    /**
     * Display the specified player.
     *
     * @param  \App\Models\Player  $player
     */
    public function show(Player $player)
    {
        return $player->append('leagues');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Player  $player
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Player $player)
    {
        //
    }
}
