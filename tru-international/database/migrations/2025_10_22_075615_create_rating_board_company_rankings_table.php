<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Check if table already exists to avoid duplicate errors
        if (!Schema::hasTable('rating_board_company_rankings')) {
            Schema::create('rating_board_company_rankings', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('company_id'); // compatible with rating_board_companies.id (int(11))
                $table->integer('rank_position')->nullable();
                $table->timestamps();

                // Foreign key to rating_board_companies.id
                $table->foreign('company_id')
                    ->references('id')
                    ->on('rating_board_companies')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rating_board_company_rankings');
    }
};
