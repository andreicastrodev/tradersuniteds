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
        'rating'

    ];

    public $timestamps = false;

    // ✅ Each details record belongs to one company
    public function company()
    {
        return $this->belongsTo(rating_board_companies::class, 'company_id', 'id');
    }
}
