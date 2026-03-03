<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventDetailItem extends Model
{
    protected $table = 'tbl_event_detail_item';

    protected $fillable = [
        'event_id',
        'item_name',
        'description',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }
}
