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
        if (!Schema::hasTable('verification_view_log')) {
            Schema::create('verification_view_log', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('user_id');
                $table->string('file_name', 225);
                $table->string('file_url', 225);
                $table->dateTime('view_date')->useCurrent();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('verification_view_log');
    }
};
