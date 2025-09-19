<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class documentsContent extends Model
{
    protected $table = 'documents_content'; // Specify the table name if it's different from the default naming convention

    protected $fillable = [
        'content_name',
        'content',
        'content_slug',
        'document_id',
        'delete_flg',
        'created_date',
        'created_user',
        'updated_date',
        'updated_user'
    ];

    // If you don't want to use timestamps, you can set the following property to false
    public $timestamps = false;

    // You can define relationships with other models here
}
