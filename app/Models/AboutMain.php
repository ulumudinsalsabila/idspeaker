<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutMain extends Model
{
    protected $table = 'tbl_about_main';

    protected $with = ['translations'];

    public static function getContent()
    {
        return self::with('translations')->first() ?? new self;
    }

    public function translations()
    {
        return $this->hasMany(AboutMainTranslation::class, 'about_main_id');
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
}
