<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('rating_board_company_rankings')) {
            Schema::create('rating_board_company_rankings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')
                      ->constrained('rating_board_companies')
                      ->onDelete('cascade');
                $table->integer('rank_position')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rating_board_company_rankings');
    }
};
