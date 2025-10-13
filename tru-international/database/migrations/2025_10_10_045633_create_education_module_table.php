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
        // ✅ Only create if table doesn't exist
        if (!Schema::hasTable('education_module')) {
            Schema::create('education_module', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name_module', 225)->nullable();
                $table->integer('education_course_id')->nullable(false);
                $table->integer('sort_id')->nullable();
                $table->string('ct_module_id', 245)->nullable();
                $table->integer('delete_flg')->default(0);
                $table->dateTime('created_date')->nullable();
                $table->integer('created_user')->default(0);
                $table->dateTime('updated_date')->nullable();
                $table->integer('updated_user')->default(0);
            });
        } else {
            // Optional: log info to Laravel log file
            info('Table "education_module" already exists — skipping migration.');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('education_module');
    }
};
