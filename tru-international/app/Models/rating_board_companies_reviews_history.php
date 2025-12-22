<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies_reviews_history extends Model
{
    protected $table = 'rating_board_companies_reviews_history';

    protected $fillable = [
        'review_id',
        'user_id',
        'review_title',
        'review_body',
        'rating',
        'is_ongoing',
        'experience_start',
        'experience_end',
        'file_dispute',
        'is_anonymous',
        'edited_date',
        'edited_by_user_id',
    ];

    public $timestamps = false;

    /**
     * Get the review that this history entry belongs to
     */
    public function review()
    {
        return $this->belongsTo(rating_board_companies_reviews::class, 'review_id', 'id');
    }

    /**
     * Get the user who made the edit
     */
    public function editedBy()
    {
        return $this->belongsTo(User::class, 'edited_by_user_id', 'id');
    }
}
