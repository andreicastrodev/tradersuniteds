<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommunitradeMembersTable extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('communitrade_members')) {
            Schema::create('communitrade_members', function (Blueprint $table) {
                $table->id(); 
                $table->integer('communitrade_id');
                $table->string('name')->nullable();
                $table->boolean('is_admin')->default(false);
                $table->string('avatar_url', 500)->nullable();
                $table->string('bio', 500)->nullable();
                $table->integer('comment_count')->default(0);
                $table->string('headline')->nullable();
                $table->string('invitation_status', 50)->nullable();
                $table->boolean('is_deleted')->default(false);
                $table->dateTime('last_seen_at')->nullable();
                $table->string('locale', 10)->nullable();
                $table->dateTime('member_since')->nullable();
                $table->string('member_tags')->nullable();
                $table->boolean('is_moderator')->default(false);
                $table->integer('posts_count')->default(0);
                $table->dateTime('profile_confirmed_at')->nullable();
                $table->string('trading_experience')->nullable();
                $table->string('public_uid', 100)->nullable();
                $table->integer('spaces_count')->default(0);
                $table->integer('gamification_current_level')->default(0);
                $table->string('gamification_current_level_name')->nullable();
                $table->integer('gamification_level_progress')->default(0);
                $table->integer('gamification_points_to_next_level')->default(0);
                $table->integer('gamification_total_points')->default(0);

                $table->integer('activity_score')->default(0);
                $table->integer('presence')->default(0);
                $table->integer('contribution')->default(0);
                $table->integer('participation')->default(0);
                $table->integer('communitrade_synced')->default(0);

                $table->timestamps(); 
            });
        }
    }

    public function down(): void
    {
        
    }
}
