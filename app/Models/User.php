<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $table = 'tbl_user';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'user_name',
        'fullname',
        'phone_number',
        'email',
        'address',
        'profession',
        'password',
        'slug',
        'role_id',
        'user_img',
        'remember_token',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relationship to Role model
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Alias for compatibility: name -> fullname or user_name
     */
    public function getNameAttribute()
    {
        return $this->attributes['fullname'] ?? $this->attributes['user_name'] ?? null;
    }

    /**
     * Alias for compatibility: id -> user_id
     */
    public function getIdAttribute()
    {
        return $this->attributes['user_id'] ?? null;
    }

    /**
     * Alias for compatibility: Phone -> phone_number
     */
    public function getPhoneAttribute()
    {
        return $this->attributes['phone_number'] ?? null;
    }
}

