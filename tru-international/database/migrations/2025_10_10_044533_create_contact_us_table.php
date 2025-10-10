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
        Schema::create('contact_us', function (Blueprint $table) {
            $table->id(); // id INT(11) AUTO_INCREMENT PRIMARY KEY
            $table->string('company_name', 45)->nullable();
            $table->string('first_name', 225)->nullable();
            $table->string('last_name', 225)->nullable();
            $table->string('email', 225)->nullable();
            $table->string('phone_number', 45)->nullable();
            $table->string('message', 225)->nullable();
            $table->dateTime('created_date')->nullable();
            $table->string('tracking_link', 255)->nullable();
            $table->integer('message_subject')->default(0)->nullable();
            $table->string('social_media_account', 225)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('contact_us');
    }
};
