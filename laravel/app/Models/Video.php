<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use App\Concern\LogsAction;

class Video extends Model
{
    use HasFactory, SoftDeletes, LogsAction;

    const STATUS_DRAFT = 'draft';
    const STATUS_PROCESSING = 'processing';
    const STATUS_PUBLISHED = 'published';
    const STATUS_CONVERTED = 'converted';
    const STATUS_READY = 'ready';
    const STATUS_ERROR_CONVERTED = 'error_converted';

    protected $fillable = [
        'name',
        'description',
        'url',
        'user_id',
        'status',
        'size',
        'duration',
        'metadata',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    protected $attributesToLog = [
        'name',
        'description',
        'status',
    ];

    protected $relationsToLog = [
        'thumbnails' => ['id', 'url'],
    ];

    protected static function booted()
    {
        static::deleting(function ($video) {
            if (!$video->isForceDeleting()) {
                $video->categories()->each(function ($category) {
                    $category->pivot->delete();
                });
            }
        });
    }

    public function setupOldThumbsForEdit($oldThumbnails = []) {
        $newThumnails = [];
        if(count($oldThumbnails)) {
            foreach($oldThumbnails as $thumbnail) {
                $tempArr = explode('/', $thumbnail->url);
                $pathThumbnail = config('media.image.storage_disk') . '/' . $thumbnail->url;
                $size = Storage::exists($pathThumbnail) ? Storage::size($pathThumbnail): 0;
                $newThumnails[] = [
                    'id' => $thumbnail->id,
                    'name' => $tempArr[count($tempArr) - 1],
                    'url' => asset('storage/' . $thumbnail->url),
                    'size' => $size,
                ];
            }
        }

        return $newThumnails;
    }

    public function thumbnails() {
        return $this->hasMany(VideoThumbnail::class);
    }

    public function categories() {
        return $this->belongsToMany(Category::class)
            ->using(CategoryVideo::class)
            ->wherePivotNull('deleted_at')
            ->withTimestamps();;
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function isHlsReady(): bool
    {
        $videoName = pathinfo($this->url, PATHINFO_FILENAME);
        $m3u8Path = "{$videoName}/master.m3u8";

        return Storage::disk('hls')->exists($m3u8Path);
    }
}
