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
        Schema::table('players', function (Blueprint $table) {
            $table->integer('rating')->nullable()->change();
            $table->float('country_id')->nullable()->change();
            $table->integer('win_rate')->nullable()->change();
            $table->integer('city_id')->nullable()->change();
            $table->integer('team_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('players', function (Blueprint $table) {
            $table->integer('rating')->change();
            $table->float('country_id')->change();
            $table->integer('win_rate')->change();
            $table->integer('city_id')->change();
            $table->integer('team_id')->change();
        });
    }
};
