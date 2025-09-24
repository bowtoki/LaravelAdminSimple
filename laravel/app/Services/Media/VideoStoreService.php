<?php

namespace App\Services\Media;

use App\Models\VideoThumbnail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Jobs\ProcessConvertVideoHLS;
use Exception;

class VideoStoreService
{
    protected $imageStoreService;

    public function __construct(ImageStoreService $imageStoreService)
    {
        $this->imageStoreService = $imageStoreService;
    }

    private function storage()
    {
        return Storage::disk(config('media.videos.storage_disk'));
    }

    protected function deleteOldFiles($oldFiles)
    {
        try {
            $this->storage()->delete($oldFiles);
        } catch (Exception $e) {
            // dd($e->getMessage());
            throw $e;
        }
    }

    public function setupPayloadVideo($request, $video) {
        $payload = $request->only(['name', 'description', 'status']);
        $payload['user_id'] = auth()->user()->id ?? $video->user_id;
        $payload['updated_at'] = now();
        if(is_null($request->input('old_video')) && $request->hasFile('video')) {
            $payload['url'] = $this->upload('', $request->file('video'), $video->id);
            $this->deleteOldFiles($video->url);
        }

        return $payload;
    }

    public function setupPayloadThumbnails($request, $video, &$oldThumbnailKeepIds = [], &$payloadOldThumbnails = [], &$payloadNewThumbnails = []) {
        $allThumbnails = json_decode($request->input('all_thumbnail'));
        $files = $request->hasFile('thumbnails') ? collect($request->file('thumbnails')) : collect([]);
        $filesByOriginalName = $files->keyBy->getClientOriginalName()->toArray();
        if(count($allThumbnails)) {
            foreach($allThumbnails as $index => $thumb) {
                if(property_exists($thumb, 'id')) {
                    $oldThumbnailKeepIds[] = $thumb->id;
                    $payloadOldThumbnails[] = [
                        'id' => $thumb->id,
                        'video_id' => $video->id,
                        'url' => '',
                        'order' => $index
                    ];
                }else{
                    $payloadNewThumbnails[] = [
                        'url' => $this->imageStoreService->uploadWebp('videos', $filesByOriginalName[$thumb->upload->filename]),
                        'order' => $index,
                    ];
                }
            }
        }
    }

    public function deleteOldThumbnails($video, $oldThumbnailDeletedIds) {
        if(count($oldThumbnailDeletedIds)) {
            $video = $video->load(['thumbnails' => function($q) use ($oldThumbnailDeletedIds) {
                $q->whereIn('id', $oldThumbnailDeletedIds);
            }]);
            $urlThumnailsDeleted = $video->thumbnails->pluck('url')->toArray();
            $this->deleteOldFiles($urlThumnailsDeleted);
            VideoThumbnail::where('video_id', $video->id)->whereIn('id', $oldThumbnailDeletedIds)->delete();
        }
    }

    public function upload($prefixFolder, $file, $id)
    {
        try {
            $folder = $this->folder($prefixFolder);
            $fileName = $this->constructFileName($id, $file->getClientOriginalExtension());
            $storedFilePath = $folder . '/' . $fileName;
            $this->storage()->put($storedFilePath, $file->get(), 'public');

            return $storedFilePath;
        } catch (Exception $e) {
            throw $e;
            return null;
        }
    }

    private function folder($prefixFolder)
    {
        $folder = config('media.videos.base_folder') . $prefixFolder;

        $this->storage()->makeDirectory($folder);

        return $folder;
    }

    private function constructFileName($fileName, $extension)
    {
        return strtolower("{$fileName}.{$extension}");
    }

    private function selectFields() {
        return [
            'name',
            'status',
            'created_at',
            'updated_at',
        ];
    }
}
