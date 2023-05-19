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
        Schema::table('temp_matches', function (Blueprint $table) {
            $table->integer('format')->default(\App\Models\TempMatch::FORMAT_BEST_OF_1);
            $table->string('password')->nullable();
            $table->tinyInteger('is_rate')->default(0);
            $table->integer('owner_player_id')->nullable();
            $table->integer('mode')->default(\App\Models\TempMatch::MODE_5_VS_5);
            $table->integer('map_id')->nullable();
            $table->string('name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_matches', function (Blueprint $table) {
            $table->dropColumn('format');
            $table->dropColumn('password');
            $table->dropColumn('is_rate');
            $table->dropColumn('owner_player_id');
            $table->dropColumn('mode');
            $table->dropColumn('map_id');
            $table->dropColumn('name');
        });
    }
};
