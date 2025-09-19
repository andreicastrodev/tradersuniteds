<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class media_kit_request extends Model
{
    protected $table = 'media_kit_request'; // Specify the table name if it's different from the default naming convention

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'created_date'
    ];

    // If you don't want to use timestamps, you can set the following property to false
    public $timestamps = false;

    // You can define relationships with other models here
}
