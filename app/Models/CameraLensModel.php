<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CameraLensModel extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'price',
        'repair_notes',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }
}
