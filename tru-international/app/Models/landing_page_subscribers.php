<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class landing_page_subscribers extends Model
{
    protected $table = 'landing_page_subscribers'; // Specify the table name if it's different from the default naming convention

    protected $fillable = [
        'email',
        'created_date'
    ];

    // If you don't want to use timestamps, you can set the following property to false
    public $timestamps = false;

    // You can define relationships with other models here
}
