<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies extends Model
{
    protected $table = 'rating_board_companies'; // Specify the table name if it's different from the default naming convention

    protected $fillable = [
        'company_name',
        'company_website',
        'created_date',
        'company_directory',
        'company_img',
        'company_location',
        'company_overview',
        'company_tru_rating',
        'company_cor_rating',
        'company_mcr_rating'
    ];

    // If you don't want to use timestamps, you can set the following property to false
    public $timestamps = false;

    // You can define relationships with other models here
}
