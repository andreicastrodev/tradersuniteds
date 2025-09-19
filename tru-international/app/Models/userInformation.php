<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class userInformation extends Model
{
    protected $table = 'users_information';

    protected $fillable = [
        'user_id',
        'first_name',
        'middle_name',
        'last_name',
        'birth_date',
        'phone_code',
        'phone_number',
        'address_line_1',
        'address_line_2',
        'city',
        'country_code',
        'country',
        'zip_code',
        'profile_img',
        'displayed_name',
        'trading_experience',
        'verification_status',
        'identification_file_controller',
        'identification_file',
        'synchronous_flag'
    ];

    public $timestamps = false;
}
