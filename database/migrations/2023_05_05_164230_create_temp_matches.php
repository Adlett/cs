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
        Schema::create('temp_matches', function (Blueprint $table) {
            $table->id();

            $table->integer('status')->default(\App\Helpers\StatusHelper::MATCH_STATUS_SEARCH);
            $table->integer('temp_team1_id')->nullable();
            $table->integer('temp_team2_id')->nullable();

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
        Schema::dropIfExists('temp_matches');
    }
};
