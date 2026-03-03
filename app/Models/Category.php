<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Category extends Model
{
    use Sluggable;
     /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */

    protected $table = 'tbl_category';
    protected $primaryKey = 'category_id';

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'category_name'
            ]
        ];
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'category_name', 'slug'
    ];

    /**
     * Relationship
     */
    public function topic()
    {
        return $this->hasMany(Category::class, 'category_id', 'category_id');
    }
}
