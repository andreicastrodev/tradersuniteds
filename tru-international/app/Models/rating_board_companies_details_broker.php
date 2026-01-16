<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies_details_broker extends Model
{
    protected $table = 'rating_board_companies_details_broker';

    protected $fillable = [
        'company_broker_id',
        'name',
        'registered_address',
        'overview',
        'image_url',
        'rich_text',
        'created_date',
        'created_user',
        'updated_date',
        'updated_user',
        'claimed',
    ];

    public $timestamps = false;

    // Each details record belongs to one company broker
    public function company()
    {
        return $this->belongsTo(rating_board_companies_broker::class, 'company_broker_id', 'id');
    }
}

