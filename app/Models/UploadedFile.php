<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadedFile extends Model
{
    protected $fillable = [
        'filename',
        'extension',
        'mime_type',
        'content',
        'uploaded_by'
    ];

    protected $casts = [
        'content' => 'binary',
    ];
}
