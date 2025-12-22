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
        'created_by_user_id', // Company admin user ID
        'delete_flg',
        'created_date',
        'created_user',
        'updated_date',
        'updated_user',
    ];

    public $timestamps = false;

    /**
     * Get the review that this reply belongs to
     */
    public function review()
    {
        return $this->belongsTo(rating_board_companies_reviews::class, 'review_id');
    }

    /**
     * Get the user (company admin) who created this reply
     */
        public function createdBy()
    {
        return $this->belongsTo(rating_board_user::class, 'created_by_user_id');
    }

    /**
     * Get the edit history for this reply
     */
    public function history()
    {
        return $this->hasMany(rating_board_companies_reviews_replies_history::class, 'reply_id', 'id')
                    ->orderBy('edited_date', 'desc');
    }
}

