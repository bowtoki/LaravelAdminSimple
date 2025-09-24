<?php

namespace App\Services\Admin;

use App\Models\Video;
use App\Concern\ModelFilterTrait;
use App\Jobs\ProcessConvertVideoHLS;
use App\Models\VideoThumbnail;
use App\Services\Media\ImageStoreService;
use App\Services\Media\VideoStoreService;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VideoService
{
    use ModelFilterTrait;

    protected $imageStoreService;
    protected $videoStoreService;

    public function __construct(ImageStoreService $imageStoreService, VideoStoreService $videoStoreService)
    {
        $this->imageStoreService = $imageStoreService;
        $this->videoStoreService = $videoStoreService;
    }

    public function list($conditions = [], $limit = null)
    {
        $searchable = [
            'keyword' => function ($query, $keyword) {
                $query->where('name', 'like', '%' . $keyword . '%');
            },
            'status' => function ($query, $value) {
                $query->where('status', $value);
            },
            'category_id' => function ($query, $value) {
                $query->whereHas('categories', function($q) use ($value) {
                    $q->where('category_id', $value);
                });
            },
            'dateRange'  => function ($query, $value) {
                [$startDate, $endDate] = getDataDateRangePicker($value);

                if ($startDate && $endDate) {
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                }
            },
        ];
        $sortable = ['id', 'name'];

        $query = Video::query()->where('user_id', Auth::user()->id)->with([
            'thumbnails' => function($q) {
                $q->where('order', 0);
            },
            'categories',
        ]);

        return $this->filterModels($query, $searchable, $sortable, ['id', 'DESC'], $conditions, $limit);
    }
    public function create($request)
    {
        DB::beginTransaction();
        try {
            $payload = $request->only(['name', 'description', 'status']);
            $payload['user_id'] = auth()->user()->id ?? 1;
            $video = Video::create($payload);
            if ($request->file('video')) {
                $storagePath = $this->videoStoreService->upload('', $request->file('video'), $video->id);
                if ($storagePath) {
                    $video->update([
                        'url' => $storagePath
                    ]);
                }
            }
            if($video->id) {
                $categoryIds = $request->input('category_ids');
                if (!empty($categoryIds)) {
                    $video->categories()->attach($categoryIds);
                }

                $thumbnails = $request->hasFile('thumbnails') ? $request->file('thumbnails') : [];
                $thumnailPath = [];
                if(count($thumbnails)) {
                    foreach($thumbnails as $index => $thumnail) {
                        $thumnailPath[] = [
                            'url' => $this->imageStoreService->uploadWebp('videos', $thumnail),
                            'order' => $index,
                        ];
                    }
                }
                if (!empty($thumnailPath)) {
                    $video->thumbnails()->createMany($thumnailPath);
                }
                $video->logCreated();
            }
            DB::commit();
            if ($video && $video->status == 'processing') {
                ProcessConvertVideoHLS::dispatch($video->url, $video->id);
            }
            return true;
        } catch (Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            return false;
        }
    }

    public function update($video, $request)
    {
        DB::beginTransaction();
        try {
            $payload = $this->videoStoreService->setupPayloadVideo($request, $video);
            if (isset($payload['status'])) {
                if ($payload['status'] === 'processing' && $video->status === 'ready') {
                    unset($payload['status']);
                }
                if ($payload['status'] === 'published' && !in_array($video->status, ['ready', 'draft'])) {
                    unset($payload['status']);
                }
                if ($video->status === 'processing') {
                    unset($payload['status']);
                }
            }
            $video->load('thumbnails');
            $oldStatus = $video->status;
            $oldData = $video->toArrayWithRelations();
            $flag = $video->update($payload);
            if ($flag && ($oldStatus === 'error_converted' || $video->status === 'processing')) {
                ProcessConvertVideoHLS::dispatch($video->url, $video->id);
            }

            if ($flag) {
                $catetoryIds = $request->input('category_ids');
                $video->categories()->sync($catetoryIds);

                // Cập nhật quan hệ thumbnails
                $oldThumbnailIds = $video->thumbnails->pluck('id')->toArray();
                $oldThumbnailKeepIds = [];
                $payloadOldThumbnails = [];
                $payloadNewThumbnails = [];

                $this->videoStoreService->setupPayloadThumbnails(
                    $request,
                    $video,
                    $oldThumbnailKeepIds,
                    $payloadOldThumbnails,
                    $payloadNewThumbnails
                );

                if (count($payloadNewThumbnails)) {
                    $video->thumbnails()->createMany($payloadNewThumbnails);
                }

                if (count($payloadOldThumbnails)) {
                    VideoThumbnail::upsert($payloadOldThumbnails, ['id'], ['order']);
                }

                $oldThumbnailDeletedIds = array_diff($oldThumbnailIds, $oldThumbnailKeepIds);
                $this->videoStoreService->deleteOldThumbnails($video, $oldThumbnailDeletedIds);

                $video->load('thumbnails');
                $newData = $video->toArrayWithRelations();
                $video->logUpdated($oldData, $newData);
            }

            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            return false;
        }
    }

    public function bulkUpdate($request)
    {
        DB::beginTransaction();
        try {
            $ids = json_decode($request->input('ids'));
            Video::whereIn('id', $ids)->update(['status' => $request->input('status')]);
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            return false;
        }
    }
    public function bulkDelete($ids)
    {
        $videos = Video::whereIn('id', $ids)->get();

        foreach ($videos as $video) {
            $video->delete();
        }

        return $video;
    }

    public function delete(Video $video)
    {
        DB::beginTransaction();
        try {
            $video->logDeleted();
            $video->delete();
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            return false;
        }
    }
}
