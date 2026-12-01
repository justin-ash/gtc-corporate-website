<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    protected $table = 'milestones';

    protected $fillable = [
        'title',
        'description',
        'year',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }
}
