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
        // Check if table already exists
        if (Schema::hasTable('rating_board_claim_request')) {
            return;
        }

        Schema::create('rating_board_claim_request', function (Blueprint $table) {
            $table->id();
            $table->string('user_email');
            $table->string('company_id');
            $table->string('company_url');
            $table->dateTime('created_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rating_board_claim_request');
    }
};
