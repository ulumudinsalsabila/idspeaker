<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutTestimonial extends Model
{
    protected $table = 'tbl_about_testimonial';

    protected $fillable = ['name', 'role', 'image', 'quote', 'sort_order'];

    public static function ordered()
    {
        return self::orderBy('sort_order')->orderBy('id')->get();
    }
}
