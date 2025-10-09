<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_sub_factor_comment extends Model
{
    protected $table = 'rating_board_sub_factor_comment';

    protected $fillable = [
        'rating_board_company_id',
        'rating_board_sub_factor_id',
        'rating_board_sub_factor_comment',
        'comment_rows',
        'delete_flg',
        'created_date',
        'created_user',
        'updated_user',
        'updated_date',
    ];

    public $timestamps = false;
    public function user()
    {
        return $this->belongsTo(rating_board_user::class, 'created_user');
    }
    public function files()
    {
        return $this->hasMany(rating_board_sub_factor_comment_file::class, 'rating_board_sub_factor_comment_id');
    }

}
