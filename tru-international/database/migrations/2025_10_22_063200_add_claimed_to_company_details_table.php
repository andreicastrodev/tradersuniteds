<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddClaimedToCompanyDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
     public function up(): void
    {
        Schema::table('rating_board_companies_details', function (Blueprint $table) {
            if (!Schema::hasColumn('rating_board_companies_details', 'claimed')) {
                $table->tinyInteger('claimed')->default(0)->after('registered_address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rating_board_companies_details', function (Blueprint $table) {
            if (Schema::hasColumn('rating_board_companies_details', 'claimed')) {
                $table->dropColumn('claimed');
            }
        });
    }
}
