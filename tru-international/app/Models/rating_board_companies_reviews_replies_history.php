<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies_reviews_replies_history extends Model
{
    protected $table = 'rating_board_companies_reviews_replies_history';

    protected $fillable = [
        'reply_id',
        'review_id',
        'company_id',
        'reply_text',
        'edited_date',
        'edited_by_user_id',
    ];

    public $timestamps = false;

    /**
     * Get the reply that this history entry belongs to
     */
    public function reply()
    {
        return $this->belongsTo(rating_board_companies_reviews_replies::class, 'reply_id', 'id');
    }

    /**
     * Get the user who made the edit
     */
    public function editedBy()
    {
        return $this->belongsTo(rating_board_user::class, 'edited_by_user_id', 'id');
    }
}
