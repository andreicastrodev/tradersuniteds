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
        if (Schema::hasTable('rating_board_companies_reviews_likes')) {
            // Table already exists — skip creation
            return;
        }

        Schema::create('rating_board_companies_reviews_likes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('review_id');
            $table->unsignedBigInteger('user_id');
            $table->dateTime('created_date')->nullable();
            $table->unsignedBigInteger('created_user')->nullable();
            $table->dateTime('updated_date')->nullable();
            $table->unsignedBigInteger('updated_user')->nullable();
            $table->boolean('delete_flg')->default(0);

            // Optional foreign keys
            // $table->foreign('review_id')->references('id')->on('rating_board_companies_reviews')->onDelete('cascade');
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // ✅ Ensure one like per user per review
            $table->unique(['review_id', 'user_id'], 'unique_review_user_like');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ✅ Drop table only if it exists
        // if (Schema::hasTable('rating_board_companies_reviews_likes')) {
        //     Schema::dropIfExists('rating_board_companies_reviews_likes');
        // }
    }
};

