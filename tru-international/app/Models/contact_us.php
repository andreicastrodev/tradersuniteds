<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class contact_us extends Model
{
    protected $table = 'contact_us'; // Specify the table name if it's different from the default naming convention

    protected $fillable = [
        'company_name',
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'message',
        'created_date',
        'message_subject',
        'tracking_link',
        'social_media_account'
    ];

    // If you don't want to use timestamps, you can set the following property to false
    public $timestamps = false;

    // You can define relationships with other models here
}
