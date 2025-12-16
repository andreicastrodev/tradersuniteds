<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating_board_broker extends Model
{
    protected $table = 'rating_board_broker';
    
    protected $fillable = [
        'broker_name',
        'broker_email',
        'password',
        'password_reset_otp',
        'password_reset_otp_expires_at',
        'broker_number',
        'broker_website',
        'company_id',
        'created_date',
        'created_user',
        'updated_date',
        'updated_user'
    ];

    public $timestamps = false;

    // Relationship: broker belongs to a company
    public function company()
    {
        return $this->belongsTo(rating_board_companies::class, 'company_id', 'id');
    }
}

