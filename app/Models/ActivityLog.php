<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_log';

    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'description',
    ];

    public static function log(string $action, string $subjectType, $subjectId = null, ?string $description = null)
    {
        $userId = null;
        try {
            if (auth()->check()) {
                $userId = auth()->user()->getKey();
            }
        } catch (\Throwable $e) {
        }
        return self::create([
            'user_id' => $userId,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId ? (string) $subjectId : null,
            'description' => $description,
        ]);
    }
}
