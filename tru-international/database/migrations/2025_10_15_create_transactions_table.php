<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
    if (!Schema::hasTable('transactions')) {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id');
            $table->string('stripe_session_id')->unique();
            $table->string('stripe_customer_id')->nullable();
            $table->string('stripe_subscription_id')->nullable();
            
            // Plan Information
            $table->string('plan_name'); // 'standard', 'prime', 'pro'
            $table->string('plan_duration'); // 'annual', 'two_year'
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('usd');
            
            // Payment Status
            $table->enum('status', ['pending', 'completed', 'failed', 'cancelled', 'refunded'])->default('pending');
            $table->enum('payment_method', ['card', 'bank_transfer', 'other'])->default('card');
            
            // Dates
            $table->timestamp('payment_date')->nullable();
            $table->timestamp('subscription_start')->nullable();
            $table->timestamp('subscription_end')->nullable();
            
            // Additional Info
            $table->json('stripe_metadata')->nullable();
            $table->text('notes')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            
            $table->timestamps();
            
                // Foreign Keys
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // Indexes
            $table->index(['user_id', 'status']);
            $table->index(['stripe_session_id']);
            $table->index(['plan_name', 'plan_duration']);
            });
        }
    }

    public function down()
    {
        // Schema::dropIfExists('transactions');
    }
};
