<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies_reviews extends Model
{
    protected $table = 'rating_board_companies_reviews';

    protected $fillable = [
        'company_id',
        'user_id',
        'review_title',
        'review_body',
        'is_ongoing',
        'experience_start',
        'experience_end',
        'file_dispute',
        'is_anonymous',
        'created_date',
        'created_user',
        'updated_date',
        'updated_user',
        'delete_flg',
        'rating',
        'is_flag'

    ];

    public $timestamps = false;

    // ✅ Each review belongs to one company
    public function company()
    {
        return $this->belongsTo(rating_board_companies::class, 'company_id', 'id');
    }

    // ✅ Each review belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // ✅ Each review has many likes
    public function likes()
    {
        return $this->hasMany(rating_board_companies_reviews_likes::class, 'review_id', 'id')
            ->where('delete_flg', 0);
    }

    // ✅ Each review has many shares
    public function shares()
    {
        return $this->hasMany(rating_board_companies_reviews_shares::class, 'review_id', 'id')
            ->where('delete_flg', 0);
    }
public function replies()
{
    return $this->hasMany(rating_board_companies_reviews_replies::class, 'review_id', 'id')
                ->where('delete_flg', 0);
}

// Optional: load user with replies
public function repliesWithUser()
{
    return $this->hasMany(rating_board_companies_reviews_replies::class, 'review_id', 'id')
                ->where('delete_flg', 0)
                ->with('createdBy');
}

// ✅ Each review has many edit history entries
public function history()
{
    return $this->hasMany(rating_board_companies_reviews_history::class, 'review_id', 'id')
                ->orderBy('edited_date', 'desc');
}
}
