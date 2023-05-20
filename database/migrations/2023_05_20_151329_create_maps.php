<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maps', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('display_name');
            $table->timestamps();
        });

        $items = [
            [
                "id" => 8,
                "name" => "de_inferno",
                "display_name" => "Inferno",
            ],
            [
                "id" => 9,
                "name" => "de_ancient",
                "display_name" => "Ancient",
            ],
            [
                "id" => 10,
                "name" => "de_mirage",
                "display_name" => "Mirage",
            ],
            [
                "id" => 11,
                "name" => "de_nuke",
                "display_name" => "Nuke",
            ],
            [
                "id" => 12,
                "name" => "de_overpass",
                "display_name" => "Overpass",
            ],
            [
                "id" => 13,
                "name" => "de_dust2",
                "display_name" => "Dust II",
            ],
            [
                "id" => 14,
                "name" => "de_vertigo",
                "display_name" => "Vertigo",
            ]
        ];

        DB::table('maps')->insert($items);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('maps');
    }
};
