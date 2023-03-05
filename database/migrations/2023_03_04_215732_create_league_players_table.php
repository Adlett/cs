<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('league_players', function (Blueprint $table) {
            $table->id();
            $table->integer('league_id')->comment('leagues.id');
            $table->integer('player_id')->comment('players.id');
            $table->float('win_rate')->comment('% Побед');
            $table->integer('league_points')->comment('Очки лиги');
            $table->integer('prize_points')->comment('Призовые очки');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('league_players');
    }
};
