<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoPage extends Model
{
    protected $table = 'seo_pages';

    protected $fillable = [
        'page',
        'meta_title',
        'meta_keywords',
        'meta_description',
    ];

    public static function getByPage($page)
    {
        return static::where('page', $page)->first();
    }
}
