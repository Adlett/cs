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
        Schema::create('vetoes', function (Blueprint $table) {
            $table->id();
            $table->integer('team_id')->nullable();
            $table->integer('player_id')->nullable();
            $table->integer('match_id')->nullable();
            $table->string('map', 100)->nullable();
            $table->enum('ban_or_pick', ['BAN', 'PICK']);
            $table->timestamps();

            $table->comment('Голосование');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vetoes');
    }
};
