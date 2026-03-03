<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutStory extends Model
{
    protected $table = 'tbl_about_story';

    protected $fillable = ['year', 'title', 'description', 'sort_order'];

    public static function ordered()
    {
        return self::orderBy('sort_order')->orderBy('id')->get();
    }
}
