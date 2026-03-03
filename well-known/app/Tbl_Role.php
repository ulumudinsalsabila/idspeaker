<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tbl_Role extends Model
{
    use HasFactory;

    protected $table = 'tbl_role';
    protected $primaryKey = 'role_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'role_name',
        'group_role',
    ];

    /**
     * Relationship to User model
     */
    public function users()
    {
        return $this->hasMany(Tbl_User::class, 'role_id', 'role_id');
    }
}

