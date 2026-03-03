<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class EventCategory extends Model
{
    protected $table = 'tbl_event_category';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'event_category_name'
    ];

    public function event(){
        return $this->hasMany(Event::class, 'event_category_id', 'event_category_id');
    }
}
