<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $table = 'tbl_schedule';
    protected $primaryKey = 'schedule_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'session_name', 
        'is_offline', 
        'address', 
        'date', 
        'time_start', 
        'time_end', 
        'topic_id', 
        'event_id'
    ];

    /**
     * Define relationship to the Event model.
     */
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }

    /**
     * Define relationship to ScheduleSpeaker.
     */
    public function speakers()
    {
        return $this->hasMany(ScheduleSpeaker::class, 'schedule_id', 'schedule_id');
    }

    /**
     * Define relationship to Topic.
     */
    public function topic()
    {
        return $this->belongsTo(Topic::class, 'topic_id', 'topic_id');
    }
}
