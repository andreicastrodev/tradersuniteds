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
        // ✅ Only create if table does NOT exist
        if (!Schema::hasTable('users_information')) {
            Schema::create('users_information', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('user_id');
                $table->string('first_name', 225)->nullable();
                $table->string('middle_name', 225)->nullable();
                $table->string('last_name', 225)->nullable();
                $table->date('birth_date')->nullable();
                $table->string('phone_code', 45)->nullable();
                $table->string('phone_number', 225)->nullable();
                $table->string('address_line_1', 225)->nullable();
                $table->string('state', 225)->nullable();
                $table->string('city', 225)->nullable();
                $table->string('country_code', 225)->nullable();
                $table->string('country', 225)->nullable();
                $table->string('zip_code', 225)->nullable();
                $table->longText('profile_img')->nullable();
                $table->string('displayed_name', 225)->nullable();
                $table->string('trading_experience', 225)->nullable();
                $table->string('business_unit', 225)->nullable();
                $table->longText('identification_file')->nullable();
                $table->integer('verification_status')->nullable();
                $table->dateTime('identification_update')->nullable();
                $table->longText('identification_file_controller')->nullable();
                $table->longText('img_controller')->nullable();
                $table->integer('circle_tag_sync')->default(0);
                $table->integer('synchronous_flag')->default(0);
            });
        } else {
            // Optional log (can be removed)
            info('Table "users_information" already exists — skipping migration.');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('users_information');
    }
};
