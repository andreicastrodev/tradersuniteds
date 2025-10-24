<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rating_board_company_rankings extends Model
{
   use HasFactory;

    protected $table = 'rating_board_company_rankings';

    protected $fillable = [
        'company_id',
        'rank_position',
    ];

    /**
     * Get the company associated with the ranking.
     */
    public function company()
    {
        return $this->belongsTo(rating_board_companies::class, 'company_id');
    }
}
