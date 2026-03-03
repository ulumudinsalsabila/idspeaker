<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model {
    use HasFactory;
    protected $table = 'tbl_quotation';
    protected $primaryKey = 'quotation_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'payment_id',
        'company_name',
        'company_address',
    ];
}
