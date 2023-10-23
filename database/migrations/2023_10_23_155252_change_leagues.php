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
        Schema::table('leagues', function (Blueprint $table) {
            $table->string('banner_url')->nullable();
            $table->string('avatar_url')->nullable();
            $table->dropColumn(['banner_img_id', 'avatar_img_id']);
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
            $table->integer('banner_img_id')->nullable();
            $table->integer('avatar_img_id')->nullable();
            $table->dropColumn(['banner_url', 'avatar_url']);
        });
    }
};
