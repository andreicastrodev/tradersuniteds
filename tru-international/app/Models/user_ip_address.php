<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class user_ip_address extends Model
{
    protected $table = 'user_ip_address';

    protected $fillable = [
        'user_id',
        'user_email',
        'user_ip',
        'ip_country',
        'controller',
        'created_date',
        'last_login_date',
        'last_visit'
    ];

    public $timestamps = false;
}
