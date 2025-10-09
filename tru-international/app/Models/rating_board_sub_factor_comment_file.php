<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_sub_factor_comment_file extends Model
{
    protected $table = 'rating_board_sub_factor_comment_file';

    protected $fillable = [
        'rating_board_sub_factor_comment_id',
        'file_name',
        'file_original_name',
        'mime_type',
        'delete_flg',
        'size',
    ];

    public $timestamps = false;

    public function comment()
    {
        return $this->belongsTo(rating_board_sub_factor_comment::class, 'rating_board_sub_factor_comment_id');
    }
}
