<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class userActivityLog extends Model
{
    protected $table = 'users_activity_log'; // Specify the table name if it's different from the default naming convention

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'created_date'
    ];

    // If you don't want to use timestamps, you can set the following property to false
    public $timestamps = false;

    // You can define relationships with other models here
}
