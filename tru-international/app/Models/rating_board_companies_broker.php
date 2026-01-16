<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies_broker extends Model
{
    protected $table = 'rating_board_companies_broker';

    protected $fillable = [
        'company_id',
        'company_name',
        'company_website',
        'company_directory',
        'created_user',
        'created_date',
        'updated_user',
        'updated_date',
        'assigned_users',
    ];

    public $timestamps = false;

    // One company broker has one details row
    public function details()
    {
        return $this->hasOne(rating_board_companies_details_broker::class, 'company_broker_id', 'id');
    }
}

