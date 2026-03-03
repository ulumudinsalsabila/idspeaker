<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    protected $table = 'tbl_status';
    protected $primaryKey = 'status_id';

    protected $fillable = [
        'system_code', 'status_name', 'description'
    ];

    public function event() {
        return $this->hasMany(Event::class, 'status_id', 'status_id');
    }
}
