<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies extends Model
{
    protected $table = 'rating_board_companies';
    protected $fillable = [
        'company_name',
        'company_website',
        'company_directory',
        'created_user',
        'created_date',
        'updated_user',
        'updated_date',
        'assigned_users'
    ];

    public $timestamps = false;

}
