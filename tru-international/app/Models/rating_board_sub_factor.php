<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_sub_factor extends Model
{
    protected $table = 'rating_board_sub_factor';

    protected $fillable = [
        'rating_factor_id',
        'rating_sub_factor_name',
        'rating_sub_factor_description',
        'rating_sub_factor_weight',
        'delete_flg',
        'created_date',
        'created_user',
        'updated_user',
        'updated_date',
    ];

    public $timestamps = false;

    // Relationship to criteria
    public function criteria()
    {
        return $this->hasMany(rating_board_criteria::class, 'rating_sub_factor_id');
    }

    // Optional: belongs to rating_board_factor
    public function factor()
    {
        return $this->belongsTo(rating_board_factor::class, 'rating_factor_id');
    }
}
