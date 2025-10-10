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
        if (!Schema::hasTable('documents_content')) {
            Schema::create('documents_content', function (Blueprint $table) {
                $table->id(); // int(11) AUTO_INCREMENT PRIMARY KEY
                $table->string('content_name', 225)->nullable(); // varchar(225) NULL
                $table->longText('content')->nullable(); // longtext NULL
                $table->string('content_slug', 225)->nullable(); // varchar(225) NULL
                $table->integer('delete_flg')->default(0); // int(2) NOT NULL DEFAULT 0
                $table->dateTime('created_date')->nullable(); // datetime NULL
                $table->integer('created_user')->default(0); // int(11) NOT NULL DEFAULT 0
                $table->dateTime('updated_date')->nullable(); // datetime NULL
                $table->integer('updated_user')->default(0); // int(11) NOT NULL DEFAULT 0
                $table->integer('document_id')->default(0); // int(11) NOT NULL DEFAULT 0

                // (Optional) Add foreign key constraint if documents table exists
                // $table->foreign('document_id')->references('id')->on('documents')->onDelete('cascade');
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
        // Commented out to preserve data
        // Schema::dropIfExists('documents_content');
    }
};