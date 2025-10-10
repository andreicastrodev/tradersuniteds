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
        Schema::create('verification_view_log', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->string('file_name', 225);
            $table->dateTime('view_date');
            $table->string('file_url', 225);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::dropIfExists('verification_view_log');
    }
};