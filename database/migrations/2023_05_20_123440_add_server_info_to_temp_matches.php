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
            $table->string('server_ip', 20)->nullable();
            $table->string('server_port', 20)->nullable();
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
            $table->dropColumn('server_ip');
            $table->dropColumn('server_port');
        });
    }
};
