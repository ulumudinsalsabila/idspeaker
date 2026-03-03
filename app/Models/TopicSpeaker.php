<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class TopicSpeaker extends Model
{
    use Sluggable;
     /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */

    protected $table = 'tbl_topic_speaker';

    public function sluggable(): array
    {
        return [
            // 'slug' => [
            //     'source' => 'speaker_id'
            // ]
        ];
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'speaker_id', 'topic_id'
    ];
}
