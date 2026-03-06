<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;

class Guest extends Model
{
     /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */

    protected $table = 'tbl_guest';
    protected $primaryKey = 'guest_id';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'guest_id', 'guest_name', 'email', 'phone_number'
    ];

    public static function validateGuestData(array $data) {
        $validator = Validator::make($data, [
            'guest_data.guest_id' => 'required|string|max:10',
			'guest_data.guest_name' => 'required|string|max:255',
			'guest_data.email' => 'required|string|email|max:255',
			'guest_data.phone_number' => 'required|string|max:50',
        ]);

        $validator->setAttributeNames([
            'guest_data.guest_id' => 'ID Guest',
            'guest_data.guest_name' => 'Nama Lengkap',
            'guest_data.email' => 'Email',
            'guest_data.phone_number' => 'No Handphone',
        ]);

        return $validator;
    }
}
