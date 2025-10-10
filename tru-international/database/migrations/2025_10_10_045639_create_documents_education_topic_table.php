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
        Schema::create('documents_education_topic', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name_topic', 225)->nullable();
            $table->integer('delete_flg')->default(0);
            $table->dateTime('created_date')->nullable();
            $table->integer('created_user')->default(0);
            $table->dateTime('updated_date')->nullable();
            $table->integer('updated_user')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::dropIfExists('documents_education_topic');
    }
};
