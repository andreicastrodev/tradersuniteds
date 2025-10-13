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
        // ✅ Check first if table does not exist
        if (!Schema::hasTable('page_contents')) {
            Schema::create('page_contents', function (Blueprint $table) {
                $table->increments('id'); // Primary key, AUTO_INCREMENT
                $table->string('page_name', 225);
                $table->integer('page_section');
                $table->integer('content_div');
                $table->string('content_title', 225);
                $table->string('content_title_colored', 225);
                $table->string('content_title_2', 225)->nullable();
                $table->string('content_description', 225);
                $table->string('content_description_2', 225)->nullable();
                $table->longText('content_image')->nullable();
                $table->dateTime('created_date')->nullable();
                $table->integer('created_user')->nullable();
                $table->dateTime('updated_date')->nullable();
                $table->integer('updated_user')->nullable();
            });
        } else {
            // Optional logging for awareness
            info('Table "page_contents" already exists — skipping migration.');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('page_contents');
    }
};
