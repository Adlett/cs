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
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('nickname');
            $table->integer('rating')->comment('MMR');
            $table->float('win_rate')->comment('Процент побед');
            $table->integer('country_id')->comment('Страна');
            $table->integer('city_id')->comment('Город');
            $table->string('steam_id')->comment('Steam ID');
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
        Schema::dropIfExists('players');
    }
};
