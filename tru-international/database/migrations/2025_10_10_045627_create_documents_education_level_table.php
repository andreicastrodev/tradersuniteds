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
        if (!Schema::hasTable('documents_education_level')) {
            Schema::create('documents_education_level', function (Blueprint $table) {
                $table->id(); // int(11) AUTO_INCREMENT PRIMARY KEY
                $table->string('name_level', 225)->nullable(); // varchar(225) NULL
                $table->integer('education_topic_id')->nullable()->default(0); // int(11) NULL DEFAULT 0
                $table->integer('sort_id')->nullable(); // int(11) NULL
                $table->string('ct_level_id', 245)->nullable(); // varchar(245) NULL
                $table->integer('delete_flg')->default(0); // int(2) NOT NULL DEFAULT 0
                $table->dateTime('created_date')->nullable(); // datetime NULL
                $table->integer('created_user')->default(0); // int(11) NOT NULL DEFAULT 0
                $table->dateTime('updated_date')->nullable(); // datetime NULL
                $table->integer('updated_user')->default(0); // int(11) NOT NULL DEFAULT 0
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::dropIfExists('documents_education_level');
    }
};