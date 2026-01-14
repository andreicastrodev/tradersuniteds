<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rating_board_company_details_seo extends Model
{
     protected $table = 'company_details_seo';

    public $timestamps = false;

    protected $fillable = [
        'company_details_id',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'meta_robots',
        'og_title',
        'og_description',
        'og_image',
    ];

    /**
     * 🔗 SEO belongs to one company detail
     */
    public function companyDetails()
    {
        return $this->belongsTo(
            rating_board_companies_details::class,
            'company_details_id',
            'id'
        );
    }
}
