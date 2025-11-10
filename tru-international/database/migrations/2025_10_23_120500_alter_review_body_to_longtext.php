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
                // ✅ Safely modify column without Doctrine DBAL
                if (Schema::hasColumn('rating_board_companies_reviews', 'review_body')) {
                    // Temporarily drop it
                    $table->dropColumn('review_body');
                }
            });

            Schema::table('rating_board_companies_reviews', function (Blueprint $table) {
                // ✅ Recreate as LONGTEXT
                $table->longText('review_body')->after('review_title')->nullable();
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
        //         if (Schema::hasColumn('rating_board_companies_reviews', 'review_body')) {
        //             $table->dropColumn('review_body');
        //         }
        //     });

        //     Schema::table('rating_board_companies_reviews', function (Blueprint $table) {
        //         // ✅ Recreate as string(255)
        //         $table->string('review_body', 255)->after('review_title')->nullable();
        //     });
        // }
    }
};
