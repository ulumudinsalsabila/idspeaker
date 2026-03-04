<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Role;
use App\Models\Topic;

class Speaker extends Model
{
    use Sluggable;
     /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */

    protected $table = 'tbl_speakers';

    protected $primaryKey = 'speaker_id';

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'speaker_name'
            ]
        ];
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $fillable = [
        'speaker_name', 'email', 'phone', 'description', 'short_bio', 'profession',
        'instagram', 'facebook', 'twitter', 'linkedin', 'youtube', 'website',
        'img_speaker', 'cv_path', 'location', 'experience_years',
        'slug', 'user_id', 'base_price'
    ];

    protected $casts = [
        'base_price' => 'integer',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function role() {
        return $this->belongsTo(Role::class, 'role_id', 'user_id');
    }

    public function topics() {
        return $this->belongsToMany(Topic::class, 'tbl_topic_speaker', 'speaker_id', 'topic_id');
    }

    public static function getSpeakerDetails()
    {
        return self::select(
                'tbl_speakers.speaker_name',
                'tbl_speakers.profession',
                'tbl_speakers.description',
                'tbl_speakers.img_speaker',
                'tbl_speakers.slug',
                'tbl_speakers.user_id',
                'tbl_user.fullname as under',
                'tbl_role.role_name',
                'tbl_role.group_role',
                DB::raw("GROUP_CONCAT(DISTINCT tbl_topic.topic_name ORDER BY tbl_topic.topic_name ASC SEPARATOR ', ') as topic_names"),
                DB::raw("GROUP_CONCAT(DISTINCT tbl_category.category_name ORDER BY tbl_category.category_name ASC SEPARATOR ', ') as category_names")
            )
            ->leftJoin('tbl_user', 'tbl_speakers.user_id', '=', 'tbl_user.user_id')
            ->leftJoin('tbl_role', 'tbl_user.role_id', '=', 'tbl_role.role_id')
            ->leftJoin('tbl_topic_speaker', 'tbl_speakers.speaker_id', '=', 'tbl_topic_speaker.speaker_id')
            ->leftJoin('tbl_topic', 'tbl_topic_speaker.topic_id', '=', 'tbl_topic.topic_id')
            ->leftJoin('tbl_category', 'tbl_topic.category_id', '=', 'tbl_category.category_id')
            ->groupBy(
                'tbl_speakers.speaker_name',
                'tbl_speakers.profession',
                'tbl_speakers.user_id',
                'tbl_speakers.description',
                'tbl_speakers.img_speaker',
                'tbl_speakers.slug',
                'tbl_user.fullname',
                'tbl_role.role_name',
                'tbl_role.group_role'
            );
    }
}
