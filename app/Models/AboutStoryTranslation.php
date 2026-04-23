<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutStoryTranslation extends Model
{
    protected $table = 'tbl_about_story_translations';

    protected $fillable = [
        'about_story_id',
        'locale',
        'title',
        'description',
    ];

    public function story()
    {
        return $this->belongsTo(AboutStory::class, 'about_story_id');
    }
}
