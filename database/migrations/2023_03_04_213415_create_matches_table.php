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
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->integer('mode')->comment('Режим');
            $table->integer('region_id')->comment('Регион');
            $table->integer('format')->comment('Формат');
            $table->string('ip_address', 30)->nullable();
            $table->integer('status');
            $table->integer('team1_id')->nullable()->comment('teams.id');
            $table->integer('team2_id')->nullable()->comment('teams.id');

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
        Schema::dropIfExists('matches');
    }
};
