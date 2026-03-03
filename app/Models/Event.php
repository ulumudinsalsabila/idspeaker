<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Cviebrock\EloquentSluggable\Sluggable;

class Event extends Model
{
    use Sluggable;
     /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */

    protected $table = 'tbl_event';
    protected $primaryKey = 'event_id';

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'event_name'
            ]
        ];
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'event_id',
        'event_name',
        'event_category_id',
        'description',
        'short_description',
        'location_type',
        'duration_days',
        'duration_sessions',
        'status_id',
        'payment_id',
        'is_package_program',
        'price',
        'user_reservation_id',
        'slug',
        'event_poster'
    ];

    public static function validateEventData(array $data) {
        $validator = Validator::make($data, [
            'event_name' => 'required|string|max:255',
			'event_category_id' => 'required|integer',
			'description' => 'nullable|string',
			'event_poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
			'user_reservation_id' => 'required|string',

			'schedules' => 'required|array|min:1',
			'schedules.*.session_name' => 'required|string|max:255',
			'schedules.*.is_offline' => 'required|boolean',
			'schedules.*.address' => 'required_if:schedules.*.is_offline,true',
			'schedules.*.date' => 'required|date_format:d-m-Y',
			'schedules.*.time_start' => 'required|date_format:H:i',
			'schedules.*.time_end' => 'required|date_format:H:i|after:schedules.*.time_start',
			'schedules.*.topic_id' => 'required|integer',

			'schedules.*.speakers' => 'required|array|min:1',
			'schedules.*.speakers.*.speaker_id' => 'required|integer',
			'schedules.*.speakers.*.priority' => 'required|integer',
        ], [
            'schedules.*.address.required_if' => 'Kolom Alamat wajib diisi bila sesi offline.',
        ]);

        $validator->setAttributeNames([
            'event_name' => 'Nama Acara',
            'event_category_id' => 'Bidang Acara',
            'description' => 'Deskripsi',
            'event_poster' => 'Poster Acara',
            'user_reservation_id' => 'ID Reservasi Pengguna',
            'schedules.*.session_name' => 'Nama Sesi',
            'schedules.*.is_offline' => 'Tipe',
            'schedules.*.date' => 'Tanggal',
            'schedules.*.time_start' => 'Waktu Mulai',
            'schedules.*.time_end' => 'Waktu Selesai',
            'schedules.*.topic_id' => 'Topik',
            'schedules.*.speakers' => 'Pembicara',
        ]);

        // Custom validation to ensure each session has a priority 1 speaker
        $validator->after(function ($validator) use ($data) {
            foreach ($data['schedules'] as $index => $schedule) {
                $hasPriorityOne = collect($schedule['speakers'])->contains('priority', 1);

                if (!$hasPriorityOne) {
                    $validator->errors()->add("schedules.$index.speakers", "Sesi {$schedule['session_name']} harus memiliki pembicara utama.");
                }
            }
        });

        return $validator;
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'event_id');
    }

    public function detailItems()
    {
        return $this->hasMany(EventDetailItem::class, 'event_id', 'event_id')->orderBy('sort_order');
    }

    public function eventCategory() {
        return $this->belongsTo(EventCategory::class, 'event_category_id', 'event_category_id');
    }

    public function status() {
        return $this->belongsTo(Status::class, 'status_id', 'status_id');
    }
}
