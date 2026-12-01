<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Widget extends Model
{
    protected $table = 'widgets';

    protected $fillable = [
        'title',
        'description',
        'widget_code',
        'is_active',
        'page',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function getWidget($code)
    {
        return static::where('widget_code', $code)->where('is_active', 1)->first();
    }
}
