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
        if (Schema::hasTable('rating_board_companies_reviews')) {
            // Table already exists — skip creation
            return;
        }

        Schema::create('rating_board_companies_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->string('review_title', 225);
            $table->string('review_body', 225);
            $table->boolean('is_ongoing')->default(0);
            $table->date('experience_start')->nullable();
            $table->date('experience_end')->nullable();
            $table->boolean('file_dispute')->default(0);
            $table->boolean('is_anonymous')->default(0);
            $table->dateTime('created_date')->nullable();
            $table->unsignedBigInteger('created_user')->nullable();
            $table->dateTime('updated_date')->nullable();
            $table->unsignedBigInteger('updated_user')->nullable();

            // Optional foreign key to companies table
            // $table->foreign('company_id')->references('id')->on('rating_board_companies')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ✅ Drop table only if it exists
        // if (Schema::hasTable('rating_board_companies_reviews')) {
        //     Schema::dropIfExists('rating_board_companies_reviews');
        // }
    }
};
