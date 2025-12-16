<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies_details extends Model
{
    protected $table = 'rating_board_companies_details';

    protected $fillable = [
        'company_id',
        'name',
        'email',
        'overview',
        'claimed',
        'image_url',
        'rich_text',
        'created_user',
        'created_date',
        'updated_user',
        'updated_date',
         'publish_status'

    ];

    public $timestamps = false;

    // ✅ Each details record belongs to one company
    public function company()
    {
        return $this->belongsTo(rating_board_companies::class, 'company_id', 'id');
    }
}
