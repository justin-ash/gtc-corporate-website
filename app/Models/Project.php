<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';

    protected $fillable = [
        'project_name',
        'slug',
        'short_description',
        'icon',
        'detail_text',
        'project_location',
        'project_type',
        'established_date',
        'website',
        'thumbnail',
        'banner',
        'gallery',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'gallery' => 'array',
            'established_date' => 'date',
        ];
    }
}
