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
        // ✅ Only create the table if it doesn’t already exist
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->increments('id');
                $table->string('email', 225)->nullable();
                $table->string('password', 225)->nullable();
                $table->integer('email_verified')->default(0);
                $table->integer('Profile_skip')->default(0);
                $table->integer('survey_category')->default(0);
                $table->string('zoho_account_id', 45)->nullable();
                $table->integer('user_flg')->default(0);
                $table->integer('block_flg')->default(0);
                $table->integer('delete_flg')->default(0);
                $table->dateTime('created_date')->nullable();
                $table->integer('created_user')->default(0);
                $table->dateTime('updated_date')->nullable();
                $table->integer('updated_user')->default(0);
                $table->dateTime('Loggin_start')->nullable();
                $table->string('ticket', 45)->nullable();
                $table->string('lead_source', 225)->nullable();
                $table->string('membership_type', 45)->nullable();
                $table->dateTime('membership_created')->nullable();
                $table->dateTime('membership_end')->nullable();
                $table->integer('CommuniTrade_ID')->nullable();
                $table->string('CommuniTrade_Email', 45)->nullable();
                $table->string('CommuniTrade_Name', 225)->nullable();
                $table->string('CommuniTrade_Profile', 225)->nullable();
                $table->integer('communiTrade_activity_score')->default(0);
                $table->integer('communiTrade_connection')->default(0);
                $table->integer('communiTrade_contribution')->default(0);
                $table->integer('communiTrade_participation')->default(0);
                $table->dateTime('updated_controller')->nullable();
                $table->string('referred_by', 255)->nullable();
                $table->string('zoho_contact_id', 45)->nullable();
                $table->string('ad_subchannel', 255)->default('0');
                $table->string('tracking_link', 225)->default('0');
                $table->integer('no_attempt')->default(0);
            });
        } else {
            // Optional for debugging/logging
            info('Table "users" already exists — skipping migration.');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('users');
    }
};
