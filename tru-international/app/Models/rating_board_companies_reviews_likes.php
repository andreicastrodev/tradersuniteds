<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies_reviews_likes extends Model
{
    protected $table = 'rating_board_companies_reviews_likes';

    protected $fillable = [
        'review_id',
        'user_id',
        'created_date',
        'created_user',
        'updated_date',
        'updated_user',
        'delete_flg'
    ];

    public $timestamps = false;

    // ✅ Each like belongs to one review
    public function review()
    {
        return $this->belongsTo(rating_board_companies_reviews::class, 'review_id', 'id');
    }

    // ✅ Each like belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}

