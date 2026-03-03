<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentReceipt extends Model {
    use HasFactory;
    protected $table = 'tbl_receipt_payment';
    protected $primaryKey = 'receipt_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'payment_id',
        'img_path'
    ];

    /**
     * Define relationship to the Event model.
     */
    public function payment() {
        return $this->belongsTo(Payment::class, 'payment_id', 'payment_id');
    }
}
