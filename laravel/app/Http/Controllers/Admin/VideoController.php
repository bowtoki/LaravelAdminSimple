<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VideoRequest;
use App\Models\Category;
use App\Models\Video;
use Illuminate\Http\Request;
use App\Services\Admin\VideoService;
use App\Services\Admin\CategoryService;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    protected $videoService;
    protected $categoryService;

    public function __construct(VideoService $videoService, CategoryService $categoryService)
    {
        $this->videoService = $videoService;
        $this->categoryService = $categoryService;
    }

    public function index(Request $request)
    {
        $filters = $request->all(
            'keyword',
            'category_id',
            'status',
            'dateRange'
        );
        $videos = $this->videoService->list($filters,10);
        $categories = Category::orderBy('id', 'DESC')->get();

        return view('admin.videos.index', [
            'videos' => $videos,
            'categories' => $categories,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        $categories = Category::orderBy('id', 'DESC')->get();
        return view('admin.videos.create', [
            'video' => new Video(),
            'categories' => $categories
        ]);
    }

    public function store(VideoRequest $request)
    {
        $flag = $this->videoService->create($request);

        if($flag) {
            return redirect()->route(route: 'admin.videos.index')->with('success', 'Video created successfully.');
        }else{
            return redirect()->route('admin.videos.index')->with('error', 'Failed to create video.');
        }
    }

    public function edit(Video $video)
    {
        $categories = Category::orderBy('id', 'DESC')->get();
        $video = $video->load(['thumbnails' => function($q) {
            $q->orderBy('order', 'asc');
        }, 'categories']);

        $thumbnails = $video->setupOldThumbsForEdit($video->thumbnails);

        return view('admin.videos.create', [
            'video' => $video,
            'thumbnails' => $thumbnails,
            'categories' => $categories,
        ]);
    }

    public function update(VideoRequest $request, Video $video)
    {
        $flag = $this->videoService->update($video, $request);
        if($flag) {
            return redirect()->route('admin.videos.index')->with('success', 'Video updated successfully.');
        }else{
            return redirect()->route('admin.videos.index')->with('error', 'Failed to update video.');
        }
    }

    public function bulkUpdate(Request $request)
    {
        $flag = $this->videoService->bulkUpdate($request);
        if($flag) {
            return redirect()->route('admin.videos.index')->with('success', 'Video updated successfully.');
        }else{
            return redirect()->route('admin.videos.index')->with('error', 'Failed to update video.');
        }
    }

    public function destroy(video $video)
    {
        $flag = $this->videoService->delete($video);
        if($flag) {
            return redirect()->route('admin.videos.index')->with('success', 'Video deleted successfully.');
        }else{
            return redirect()->back()->with('error', 'Failed to delete video.');
        }
    }

    public function bulkDelete(Request $request) {
        $success = $this->videoService->bulkDelete($request->input('ids'));

        return response()->json([
            'data' => $success,
            'message' => 'Delete domains successfully.'
        ]);
    }

    public function getStreamUrl(Request $request)
    {
        $video = Video::find($request->video_id);

        if (!$video || !in_array($video->status, ['published', 'ready'])) {
            return response()->json([
                'message' => 'Video not found or not published/ready'
            ], 404);
        } elseif (!$video->isHlsReady()) {
            return response()->json([
                'message' => 'Please select processing to cut hls'
            ], 404);
        }
        $nodeStreamUrl = config('app.hls_server_url');
        $streamUrl = "{$nodeStreamUrl}/hls/{$video->id}/master.m3u8";

        return response()->json([
            'id' => $video->id,
            'url' => $streamUrl
        ]);
    }
}
