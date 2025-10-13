<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('verification_file')) {
            Schema::create('verification_file', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('user_id');
                $table->string('file_name', 225);
                $table->string('original_file_name', 225)->nullable();
                $table->string('file_url', 225);
                $table->dateTime('file_upload_date')->useCurrent();
                $table->dateTime('verification_update')->nullable();
                $table->string('file_type', 225);
                $table->integer('verification_status')->default(0);
                $table->string('comments', 225)->nullable();
                $table->integer('file_side')->default(0);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('verification_file');
    }
};
