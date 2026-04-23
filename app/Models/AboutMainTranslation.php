<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutMainTranslation extends Model
{
    protected $table = 'tbl_about_main_translations';

    protected $fillable = [
        'about_main_id',
        'locale',
        'breadcrumb_title',
        'section_title',
        'section_content',
        'story_title',
        'story_subtitle',
        'testimonial_title',
        'testimonial_subtitle',
    ];

    public function aboutMain()
    {
        return $this->belongsTo(AboutMain::class, 'about_main_id');
    }
}
