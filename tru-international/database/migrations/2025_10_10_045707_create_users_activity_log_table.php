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
        // ✅ Only create if it does NOT exist
        if (!Schema::hasTable('users_activity_log')) {
            Schema::create('users_activity_log', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('user_id');
                $table->string('title', 225)->nullable();
                $table->string('message', 225)->nullable();
                $table->dateTime('created_date')->nullable();
            });
        } else {
            // Optional: useful for logging/debugging
            info('Table "users_activity_log" already exists — skipping migration.');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('users_activity_log');
    }
};
