<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tag extends Model
{
    use SoftDeletes;

    const DISABLE = 1;
    const ACTIVE = 2;
    protected $fillable = [
        'id',
        'name',
        'domain_id',
        'status'
    ];

    protected static function booted()
    {
        static::deleting(function ($tag) {
            if (! $tag->isForceDeleting()) {
                $tag->videos()->each(function ($video) {
                    $video->pivot->delete();
                });
            }
        });
    }

    public function domain()
    {
        return $this->belongsTo(Domain::class);
    }

    public function videos()
    {
        return $this->belongsToMany(Video::class, 'tags_videos')
                ->using(TagVideo::class)
                ->wherePivotNull('deleted_at')
                ->withTimestamps();
    }

}
