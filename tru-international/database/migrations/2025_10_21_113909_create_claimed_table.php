<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('rating_board_companies_details')) {
            Schema::table('rating_board_companies_details', function (Blueprint $table) {
                if (!Schema::hasColumn('rating_board_companies_details', 'claimed')) {
                    $table->tinyInteger('claimed')->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        // if (Schema::hasTable('rating_board_companies_details')) {
        //     Schema::table('rating_board_companies_details', function (Blueprint $table) {
        //         if (Schema::hasColumn('rating_board_companies_details', 'claimed')) {
        //             $table->dropColumn('claimed');
        //         }
        //     });
        // }
    }
};
