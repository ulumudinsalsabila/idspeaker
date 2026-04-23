<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutStory extends Model
{
    protected $table = 'tbl_about_story';

    protected $fillable = [
        'year',
        'sort_order'
    ];

    protected $with = ['translations'];

    public function translations()
    {
        return $this->hasMany(AboutStoryTranslation::class, 'about_story_id');
    }

    public function currentTranslation()
    {
        $locale = app()->getLocale();

        $translations = $this->relationLoaded('translations')
            ? $this->translations
            : $this->translations()->get();

        return $translations->firstWhere('locale', $locale)
            ?? $translations->firstWhere('locale', 'id');
    }

    // 🔥 auto access
    public function __get($key)
    {
        if ($key === 'translations') {
            return parent::__get($key);
        }

        $translation = $this->currentTranslation();

        if ($translation && array_key_exists($key, $translation->getAttributes())) {
            return $translation->$key;
        }

        return parent::__get($key);
    }

    public static function ordered()
    {
        return self::with('translations')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
}
