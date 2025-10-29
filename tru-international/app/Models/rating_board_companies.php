<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies extends Model
{
    protected $table = 'rating_board_companies';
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

    public $timestamps = false;

}
