<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class verification_file extends Model
{
    protected $table = 'verification_file';
    protected $fillable = [
        'user_id',
        'original_file_name',
        'file_name',
        'file_url',
        'file_upload_date',
        'verification_update', 
        'file_type',
        'verification_status',
        'file_side',
        'comments'
    ];
    public $timestamps = false;
}
