<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies_regulatory_reputation extends Model
{
    protected $table = 'rating_board_companies_regulatory_reputation';

    protected $fillable = [
        'company_id',
        'name',
        'acronym',
        'delete_flg',
        'created_user',
        'created_date',
        'updated_user',
        'updated_date'
    ];

    public $timestamps = false;

    // ✅ Each details record belongs to one company
    public function company()
    {
        return $this->belongsTo(rating_board_companies::class, 'company_id', 'id');
    }
}
