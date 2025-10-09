<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class rating_board_user extends Authenticatable
{
    use Notifiable;

    protected $table = 'rating_board_user'; // specify your table name

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'user_lvl',
        'user_created',
        'created_date',
        'user_updated',
        'updated_date',
        'background_img_color'
    ];

    protected $hidden = [
        'password',
    ];

    public $timestamps = false; // since your timestamp columns are named differently
}