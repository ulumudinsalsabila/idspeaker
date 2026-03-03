<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutMain extends Model
{
    protected $table = 'tbl_about_main';

    protected $fillable = [
        'breadcrumb_title',
        'section_title',
        'section_content',
        'story_title',
        'story_subtitle',
        'testimonial_title',
        'testimonial_subtitle',
    ];

    public static function getContent()
    {
        return self::first() ?? new self;
    }
}
