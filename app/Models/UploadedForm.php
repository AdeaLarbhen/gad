<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadedForm extends Model
{
    protected $table = 'uploaded_forms';

    protected $fillable = [
        'title',
        'description',
        'stored_path',
        'original_name',
        'mime_type',
        'size_bytes',
    ];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
        ];
    }
}
