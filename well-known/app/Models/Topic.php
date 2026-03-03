<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Topic extends Model
{
    use Sluggable;
     /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */

    protected $table = 'tbl_topic';
    protected $primaryKey = 'topic_id';

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'topic_name'
            ]
        ];
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'topic_name', 'slug', 'category_id'
    ];

    /**
     * Relationship
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }
}
