<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies_reviews_replies extends Model
{
    protected $table = 'rating_board_companies_reviews_replies';

    protected $fillable = [
        'review_id',
        'company_id',
        'reply_text',
        'created_by_user_id',
        'created_user',
        'created_date',  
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
}

