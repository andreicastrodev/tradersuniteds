<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_companies extends Model
{
    protected $table = 'rating_board_companies';

    protected $fillable = [
        'company_name',
        'company_website',
        'company_directory',
        'created_user',
        'created_date',
        'updated_user',
        'updated_date',
        'assigned_users'
    ];

    public $timestamps = false;

    // ✅ One company has one details row
    public function details()
    {
        return $this->hasOne(rating_board_companies_details::class, 'company_id', 'id');
    }

    public function regulatory_reputation()
    {
        return $this->hasOne(rating_board_companies_regulatory_reputation::class, 'company_id', 'id');
    }
}
