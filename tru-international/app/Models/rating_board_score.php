<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_score extends Model
{
    protected $table = 'rating_board_score';

    protected $fillable = [
        'rating_board_company_id',
        'rating_board_sub_factor_id',
        'rating_board_criteria_id',
        'delete_flg',
        'created_date',
        'created_user',
        'updated_user',
        'updated_date',
    ];

    public $timestamps = false;
    public function criteria()
    {
        return $this->belongsTo(rating_board_criteria::class, 'rating_board_criteria_id');
    }

}
