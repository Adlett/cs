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
        Schema::create('temp_team_players', function (Blueprint $table) {
            $table->id();

            $table->integer('temp_team_id');
            $table->integer('temp_match_id');
            $table->integer('player_id');
            $table->integer('administrator_id')->nullable()->comment('ID игрока, который пригласил');
            $table->integer('status')->default(\App\Helpers\StatusHelper::MATCH_STATUS_SEARCH);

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
        Schema::dropIfExists('temp_team_players');
    }
};
