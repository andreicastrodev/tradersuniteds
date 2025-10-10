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
        if (!Schema::hasTable('documents_education_course')) {
            Schema::create('documents_education_course', function (Blueprint $table) {
                $table->id(); // int(11) AUTO_INCREMENT PRIMARY KEY
                $table->string('name_course', 225)->nullable(); // varchar(225) NULL
                $table->string('description_course', 225)->nullable(); // varchar(225) NULL
                $table->integer('education_topic_id'); // int(11) NOT NULL
                $table->integer('education_level_id'); // int(11) NOT NULL
                $table->longText('course_thumbnail')->nullable(); // longtext NULL
                $table->string('meta_description', 225)->nullable(); // varchar(225) NULL
                $table->string('course_slug', 45)->nullable(); // varchar(45) NULL
                $table->integer('sort_id')->nullable(); // int(11) NULL
                $table->integer('delete_flg')->default(0); // int(2) NOT NULL DEFAULT 0
                $table->dateTime('created_date')->nullable(); // datetime NULL
                $table->integer('created_user')->default(0); // int(11) NOT NULL DEFAULT 0
                $table->dateTime('updated_date')->nullable(); // datetime NULL
                $table->integer('updated_user')->default(0); // int(11) NOT NULL DEFAULT 0

                // Optional: define relationships if these IDs reference other tables
                // $table->foreign('education_topic_id')->references('id')->on('education_topics')->onDelete('cascade');
                // $table->foreign('education_level_id')->references('id')->on('education_levels')->onDelete('cascade');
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
        // Commented out to prevent data loss
        // Schema::dropIfExists('documents_education_course');
    }
};