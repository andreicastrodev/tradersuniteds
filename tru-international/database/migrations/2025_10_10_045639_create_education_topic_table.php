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
        // ✅ Create table only if it doesn't exist
        if (!Schema::hasTable('education_topic')) {
            Schema::create('education_topic', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name_topic', 225)->nullable();
                $table->integer('delete_flg')->default(0);
                $table->dateTime('created_date')->nullable();
                $table->integer('created_user')->default(0);
                $table->dateTime('updated_date')->nullable();
                $table->integer('updated_user')->default(0);
            });
        } else {
            // Optional: log info to storage/logs/laravel.log
            info('Table "education_topic" already exists — skipping migration.');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('education_topic');
    }
};
