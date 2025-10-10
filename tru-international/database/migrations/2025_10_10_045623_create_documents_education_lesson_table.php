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
        if (!Schema::hasTable('documents_education_lesson')) {
            Schema::create('documents_education_lesson', function (Blueprint $table) {
                $table->id(); // int(11) AUTO_INCREMENT PRIMARY KEY
                $table->string('name_lesson', 225); // varchar(225) NOT NULL
                $table->longText('content_lesson')->nullable(); // longtext NULL
                $table->integer('time_lesson'); // int(11) NOT NULL
                $table->integer('education_module_id'); // int(11) NOT NULL
                $table->string('slug_lesson', 225)->nullable(); // varchar(225) NULL
                $table->string('meta_title', 225)->nullable(); // varchar(225) NULL
                $table->string('meta_description', 225)->nullable(); // varchar(225) NULL
                $table->integer('sort_id')->nullable(); // int(11) NULL
                $table->string('ct_lesson_id', 245)->nullable(); // varchar(245) NULL
                $table->integer('delete_flg')->default(0); // int(2) NOT NULL DEFAULT 0
                $table->dateTime('created_date')->nullable(); // datetime NULL
                $table->integer('created_user')->default(0); // int(11) NOT NULL DEFAULT 0
                $table->dateTime('updated_date')->nullable(); // datetime NULL
                $table->integer('updated_user')->default(0); // int(11) NOT NULL DEFAULT 0

                // (Optional) Define relationship if education_module_id references another table
                // $table->foreign('education_module_id')->references('id')->on('education_modules')->onDelete('cascade');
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
        // Commented out to protect existing data
        // Schema::dropIfExists('documents_education_lesson');
    }
};
