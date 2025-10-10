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
        if (!Schema::hasTable('documents')) {
            Schema::create('documents', function (Blueprint $table) {
                $table->id(); // int(11) AUTO_INCREMENT PRIMARY KEY
                $table->string('document_name', 225)->nullable(); // varchar(225) NULL
                $table->string('document_slug', 225)->nullable(); // varchar(225) NULL
                $table->longText('document_content')->nullable(); // longtext NULL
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
        // Commented out to prevent data loss on rollback
        // Schema::dropIfExists('documents');
    }
};
