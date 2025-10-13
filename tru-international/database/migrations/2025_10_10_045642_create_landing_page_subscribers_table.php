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
        // ✅ Create only if table does not already exist
        if (!Schema::hasTable('landing_page_subscribers')) {
            Schema::create('landing_page_subscribers', function (Blueprint $table) {
                $table->increments('id');
                $table->string('email', 225)->nullable();
                $table->dateTime('created_date')->nullable();
            });
        } else {
            // Optional: log info message (useful for debugging)
            info('Table "landing_page_subscribers" already exists — skipping migration.');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('landing_page_subscribers');
    }
};
