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
        // ✅ Check if table already exists
        if (Schema::hasTable('rating_board_companies_reviews_history')) {
            // Table already exists — skip creation
            return;
        }

        Schema::create('rating_board_companies_reviews_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('review_id'); // Reference to the review being edited
            $table->unsignedBigInteger('user_id'); // User who made the edit
            
            // Store the previous values before edit
            $table->string('review_title', 500)->nullable();
            $table->longText('review_body')->nullable();
            $table->tinyInteger('rating')->nullable();
            $table->boolean('is_ongoing')->nullable();
            $table->date('experience_start')->nullable();
            $table->date('experience_end')->nullable();
            $table->boolean('file_dispute')->nullable();
            $table->boolean('is_anonymous')->nullable();
            
            // Metadata
            $table->dateTime('edited_date')->nullable(); // When this edit was made
            $table->unsignedBigInteger('edited_by_user_id')->nullable(); // User who made the edit
            
            // Optional foreign keys
            // $table->foreign('review_id')->references('id')->on('rating_board_companies_reviews')->onDelete('cascade');
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ✅ Drop table only if it exists
        // if (Schema::hasTable('rating_board_companies_reviews_history')) {
        //     Schema::dropIfExists('rating_board_companies_reviews_history');
        // }
    }
};
