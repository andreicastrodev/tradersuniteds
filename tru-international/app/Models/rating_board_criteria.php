<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_criteria extends Model
{
    protected $table = 'rating_board_criteria';

    protected $fillable = [
        'rating_sub_factor_id',
        'rating_board_criteria_name',
        'rating_board_criteria_description',
        'rating_board_criteria_score',
        'delete_flg',
        'created_date',
        'created_user',
        'updated_user',
        'updated_date',
    ];

    public $timestamps = false;

    public function sub_factor()
    {
        return $this->belongsTo(rating_board_sub_factor::class, 'rating_sub_factor_id');
    }
}
