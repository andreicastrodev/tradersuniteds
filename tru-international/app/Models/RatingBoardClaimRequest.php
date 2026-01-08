<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RatingBoardClaimRequest extends Model
{
    protected $table = 'rating_board_claim_request';

    protected $fillable = [
        'user_email',
        'company_id',
        'company_url',
        'created_date'
    ];

    public $timestamps = true;
}
