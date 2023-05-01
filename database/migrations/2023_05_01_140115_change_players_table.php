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
            $table->integer('user_id')->nullable()->change();
            $table->integer('rating')->comment('MMR')->nullable()->change();
            $table->float('win_rate')->comment('Процент побед')->nullable()->change();
            $table->integer('country_id')->comment('Страна')->nullable()->change();
            $table->integer('city_id')->comment('Город')->nullable()->change();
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
            $table->integer('user_id');
            $table->integer('rating')->comment('MMR');
            $table->float('win_rate')->comment('Процент побед');
            $table->integer('country_id')->comment('Страна');
            $table->integer('city_id')->comment('Город');
        });
    }
};
