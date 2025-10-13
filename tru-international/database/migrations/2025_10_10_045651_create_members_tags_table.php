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
        // ✅ Check first before creating the table
        if (!Schema::hasTable('members_tags')) {
            Schema::create('members_tags', function (Blueprint $table) {
                $table->increments('id');
                $table->string('tags_id', 255);
                $table->string('tags_name', 255);
                $table->string('tags_emoji', 512)->nullable();
            });
        } else {
            // Optional: log info for clarity (Laravel log file)
            info('Table "members_tags" already exists — skipping migration.');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('members_tags');
    }
};
