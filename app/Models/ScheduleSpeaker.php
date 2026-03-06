<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleSpeaker extends Model
{
    protected $table = 'tbl_schedule_speaker';
    protected $primaryKey = 'schedule_speaker_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'schedule_id', 
        'speaker_id', 
        'priority',
        'price'
    ];

    /**
     * Define relationship to Schedule.
     */
    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id', 'schedule_id');
    }

    /**
     * Define relationship to Speaker.
     */
    public function speaker()
    {
        return $this->belongsTo(Speaker::class, 'speaker_id', 'speaker_id');
    }
}
