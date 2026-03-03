<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Role extends Model
{
    use Sluggable;
     /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */

    protected $table = 'tbl_role';
    protected $primaryKey = 'role_id';

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'role_name'
            ]
        ];
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'role_name', 'group_role'
    ];
}
