<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies_reviews_shares extends Model
{
    protected $table = 'rating_board_companies_reviews_shares';

    protected $fillable = [
        'review_id',
        'user_id',
        'share_type',
        'created_date',
        'created_user',
        'updated_date',
        'updated_user',
        'delete_flg'
    ];

    public $timestamps = false;

    // ✅ Each share belongs to one review
    public function review()
    {
        return $this->belongsTo(rating_board_companies_reviews::class, 'review_id', 'id');
    }

    // ✅ Each share belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}

