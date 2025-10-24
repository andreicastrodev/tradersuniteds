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
        if (Schema::hasTable('rating_board_companies_reviews')) {
            Schema::table('rating_board_companies_reviews', function (Blueprint $table) {
                if (!Schema::hasColumn('rating_board_companies_reviews', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->after('company_id')->nullable();
                    // Optional foreign key
                    // $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
                }

                if (!Schema::hasColumn('rating_board_companies_reviews', 'delete_flg')) {
                    $table->boolean('delete_flg')->default(0)->after('is_anonymous');
                }

                // ✅ Add rating column if it doesn't exist
                if (!Schema::hasColumn('rating_board_companies_reviews', 'rating')) {
                    $table->tinyInteger('rating')->default(0)->after('delete_flg');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // if (Schema::hasTable('rating_board_companies_reviews')) {
        //     Schema::table('rating_board_companies_reviews', function (Blueprint $table) {
        //         if (Schema::hasColumn('rating_board_companies_reviews', 'user_id')) {
        //             $table->dropColumn('user_id');
        //         }
        //         if (Schema::hasColumn('rating_board_companies_reviews', 'delete_flg')) {
        //             $table->dropColumn('delete_flg');
        //         }
        //         if (Schema::hasColumn('rating_board_companies_reviews', 'rating')) {
        //             $table->dropColumn('rating');
        //         }
        //     });
        // }
    }
};
