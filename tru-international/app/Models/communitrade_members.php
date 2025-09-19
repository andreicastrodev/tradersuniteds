<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class communitrade_members extends Model
{
    protected $table = 'communitrade_members'; // Specify the table name if it's different from the default naming convention

    protected $fillable = [
        'communitrade_id',
        'name',
        'is_admin',
        'avatar_url',
        'bio',
        'comment_count',
        'headline',
        'invitation_status',
        'is_deleted',
        'last_seen_at',
        'locale',
        'member_since',
        'member_tags',
        'is_moderator',
        'posts_count',
        'profile_confirmed_at',
        'trading_experience',
        'public_uid',
        'spaces_count',
        'gamification_current_level',
        'gamification_current_level_name',
        'gamification_level_progress',
        'gamification_points_to_next_level',
        'gamification_total_points'
    ];

    // If you don't want to use timestamps, you can set the following property to false
    public $timestamps = false;

    // You can define relationships with other models here
}
