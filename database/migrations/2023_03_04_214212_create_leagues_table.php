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
        Schema::create('leagues', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('banner_img_id')->nullable()->comment('files.id');
            $table->integer('avatar_img_id')->nullable()->comment('files.id');
            $table->integer('mode')->nullable()->comment('Режим');
            $table->integer('prize_fund')->nullable()->comment('Призовой фонд');
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->integer('restrictions')->nullable()->comment('Ограничения');
            $table->integer('status')->nullable();
            $table->string('description')->nullable();
            $table->string('organizer')->nullable()->comment('Организатор');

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
        Schema::dropIfExists('leagues');
    }
};
