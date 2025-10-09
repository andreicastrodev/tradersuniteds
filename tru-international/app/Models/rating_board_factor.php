<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_factor extends Model
{
    protected $table = 'rating_board_factor'; // Specify the table name if it's different from the default naming convention

    protected $fillable = [
        'rating_factor_name',
        'rating_factor_weight',
        'delete_flg',
        'created_date',
        'created_user',
        'updated_user',
        'updated_date',
    ];

    // If you don't want to use timestamps, you can set the following property to false
    public $timestamps = false;

    // You can define relationships with other models here
    public function sub_factors()
    {
        return $this->hasMany(rating_board_sub_factor::class, 'rating_factor_id');
    }
}
