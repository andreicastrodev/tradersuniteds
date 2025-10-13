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
        // ✅ Only create the table if it doesn't already exist
        if (!Schema::hasTable('media_kit_request')) {
            Schema::create('media_kit_request', function (Blueprint $table) {
                $table->increments('id');
                $table->string('full_name', 225)->nullable();
                $table->string('email', 225)->nullable();
                $table->string('phone', 225)->nullable();
                $table->dateTime('created_date')->nullable();
            });
        } else {
            // Optional logging (helps track which tables were skipped)
            info('Table "media_kit_request" already exists — skipping migration.');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('media_kit_request');
    }
};
