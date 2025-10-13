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
        if (!Schema::hasTable('user_ip_address')) {
            Schema::create('user_ip_address', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('user_id')->nullable();
                $table->string('user_email', 255)->nullable();
                $table->string('user_ip', 45)->nullable();
                $table->string('ip_country', 100)->nullable();
                $table->integer('controller')->default(0);
                $table->dateTime('created_date')->useCurrent();
                $table->dateTime('last_login_date')->nullable();
                $table->dateTime('last_visit')->useCurrent()->useCurrentOnUpdate();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('user_ip_address');
    }
};
