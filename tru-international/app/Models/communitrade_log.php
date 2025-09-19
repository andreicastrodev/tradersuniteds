<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class communitrade_log extends Model
{
    protected $table = 'communitrade_log'; // Specify the table name if it's different from the default naming convention

    protected $fillable = [
        'user_id',
        'communitrade_first_log'
    ];

    // If you don't want to use timestamps, you can set the following property to false
    public $timestamps = false;

    // You can define relationships with other models here
}
