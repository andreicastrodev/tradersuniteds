<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_score_notification extends Model
{
    protected $table = 'rating_board_score_notification';

    protected $fillable = [
        'rating_board_company_id',
        'rating_board_sub_factor_id',
        'rating_board_score_id',
        'rating_board_previous_criteria_id',
        'rating_board_new_criteria_id',
        'delete_flg',
        'created_date',
        'created_user',
        'updated_user',
        'updated_date',
    ];

    public $timestamps = false;

}
